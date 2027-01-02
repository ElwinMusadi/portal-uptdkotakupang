<?php

namespace App\Actions;

use App\Enums\DashboardModule;
use App\Models\PotentialImport;
use App\Models\PotentialVehicle;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Imports BPAD's potential-tax file for Pemetaan PKB (D-052) in parts: the
 * dashboard announces how many rows the file has, sends them a part at a
 * time in the file's order, then finishes. The finished import replaces the
 * data before it (the owner's decision); starting an import drops any import
 * left unfinished.
 *
 * No request may run long (D-103): the production gateway answers 504 after
 * a while, and the 512 MiB database needs minutes to count or delete a
 * year's file at once. So the summary grows with each part, and an import
 * replaced, dropped or deleted is only marked at once; the dashboard then
 * asks to remove its rows a batch at a time until none are left. The rows go
 * in the order of their ids, which follow one another within an import, so
 * a batch reads neighbouring pages of the table instead of rows scattered
 * over all of it, and nothing counts the table's rows on the way.
 */
class ImportPotentialVehicles
{
    /**
     * Rows per part sent by the dashboard, at most.
     */
    public const int ROWS_PER_PART = 1000;

    /**
     * Rows per insert, under SQLite's limit on bound values.
     */
    private const int ROWS_PER_INSERT = 200;

    /**
     * Why a part or finishing is refused once another import started or the
     * data was deleted.
     */
    private const string DROPPED = 'Impor ini dibatalkan karena impor lain dimulai atau datanya dihapus. Mulai impor lagi.';

    /**
     * The lock that lets one removal run at a time, e.g. when a request the
     * gateway gave up on still runs while the dashboard asks again.
     */
    private const string PURGE_LOCK = 'pemetaan:hapus-data-lama';

    public function __construct(private ReadPotentialRows $readRows, private BuildPotentialSummary $summary, private RecordActivity $recordActivity) {}

    /**
     * Start an import of a file with this many rows.
     */
    public function start(User $user, string $file, int $rows): PotentialImport
    {
        return DB::transaction(function () use ($user, $file, $rows): PotentialImport {
            PotentialImport::query()->unfinished()->update(['dihapus_pada' => now()]);

            return PotentialImport::query()->create(['berkas' => $file, 'jumlah' => $rows, 'diimpor_oleh' => $user->getKey()]);
        });
    }

    /**
     * Save the next part of the file's rows, the first being the file's row
     * after the ones already received, and add them to the summary. The last
     * part saved may be sent again, when its answer was lost (e.g. a 504
     * while the server still saved it): it is accepted without saving it
     * twice.
     *
     * @param  list<list<string>>  $rows
     *
     * @throws ValidationException when the import is finished or dropped, the part is out of order or too long, or a row cannot be read
     */
    public function add(PotentialImport $import, int $first, array $rows): PotentialImport
    {
        return DB::transaction(function () use ($import, $first, $rows): PotentialImport {
            $import = PotentialImport::query()->lockForUpdate()->findOrFail($import->getKey());
            $again = $first + count($rows) === $import->diterima;

            $problem = match (true) {
                $import->dihapus_pada !== null => self::DROPPED,
                $import->selesai_pada !== null => 'Impor ini sudah selesai.',
                $again => null,
                $first !== $import->diterima => 'Bagian berkas tidak berurutan: berikutnya baris '.($import->diterima + 1).'.',
                $import->diterima + count($rows) > $import->jumlah => "Berkas berisi lebih dari {$import->jumlah} baris yang disebutkan.",
                default => null,
            };
            if ($problem !== null) {
                throw ValidationException::withMessages(['baris' => $problem]);
            }
            if ($again) {
                return $import;
            }

            $saved = $this->readRows->handle($rows, $first, $import->getKey());
            foreach (array_chunk($saved, self::ROWS_PER_INSERT) as $chunk) {
                PotentialVehicle::query()->insert($chunk);
            }
            $this->summary->count($import, $saved);
            $import->update([
                'diterima' => $import->diterima + count($rows),
                'tanggal_penetapan' => $import->tanggal_penetapan ?? collect($saved)->pluck('tanggal_penetapan')->filter()->first(),
            ]);

            return $import;
        });
    }

    /**
     * Finish the import once every row arrived: it replaces the data before
     * it, whose rows are removed afterwards.
     *
     * @throws ValidationException when the import is finished or dropped, or rows are missing
     */
    public function finish(PotentialImport $import, User $user): PotentialImport
    {
        return DB::transaction(function () use ($import, $user): PotentialImport {
            $import = PotentialImport::query()->lockForUpdate()->findOrFail($import->getKey());

            $problem = match (true) {
                $import->dihapus_pada !== null => self::DROPPED,
                $import->selesai_pada !== null => 'Impor ini sudah selesai.',
                $import->diterima !== $import->jumlah => "Baru {$import->diterima} dari {$import->jumlah} baris yang diterima.",
                default => null,
            };
            if ($problem !== null) {
                throw ValidationException::withMessages(['impor' => $problem]);
            }

            $import->update(['selesai_pada' => now()]);
            PotentialImport::query()->whereKeyNot($import->getKey())->whereNull('dihapus_pada')->update(['dihapus_pada' => now()]);
            $this->recordActivity->handle($user, DashboardModule::Pemetaan, 'mengimpor', $this->title($import));

            return $import;
        });
    }

    /**
     * Delete the data Pemetaan PKB shows, e.g. on request of a taxpayer or
     * to start over. It disappears at once; its rows are removed afterwards.
     */
    public function delete(PotentialImport $import, User $user): void
    {
        DB::transaction(function () use ($import, $user): void {
            $import->update(['dihapus_pada' => now()]);
            $this->recordActivity->handle($user, DashboardModule::Pemetaan, 'menghapus', $this->title($import));
        });
    }

    /**
     * Remove rows of the imports replaced, dropped or deleted, the oldest
     * first, a batch of ids at a time, and each import once its rows are
     * gone. A request does at least one batch and starts none it expects to
     * end after its time is up. Nothing is removed while an import receives
     * its parts or another removal runs: the dashboard waits and asks again.
     *
     * @return array{sisa: int, tunggu: bool}
     */
    public function purge(): array
    {
        $lock = Cache::lock(self::PURGE_LOCK, 60);
        if ($this->importing() || ! $lock->get()) {
            return ['sisa' => $this->left(), 'tunggu' => true];
        }

        try {
            $this->removeBatches();
        } finally {
            $lock->release();
        }

        return ['sisa' => $this->left(), 'tunggu' => false];
    }

    /**
     * About how many rows of the imports replaced, dropped or deleted are
     * left, without counting the table: the rows an import received until
     * its removal starts, then its ids not yet passed. Ids skipped by an
     * insert that failed make this a little more than the rows left.
     */
    public function left(): int
    {
        return (int) PotentialImport::query()->discarded()->get(['diterima', 'hapus_dari', 'hapus_sampai'])->sum(
            fn (PotentialImport $import): int => $import->hapus_sampai === null
                ? $import->diterima
                : min($import->diterima, $import->hapus_sampai - (int) $import->hapus_dari + 1),
        );
    }

    /**
     * Whether an import received a part a moment ago, or has just started.
     */
    private function importing(): bool
    {
        return PotentialImport::query()->unfinished()
            ->where('updated_at', '>=', now()->subSeconds((int) config('pintu.potensi.seconds_after_a_part')))
            ->exists();
    }

    /**
     * The batches of one request. An import's ids are found once, when its
     * removal starts: no row is added to it after it was marked. A batch cut
     * short (e.g. the process stopped) is simply done again: it finds its
     * rows gone, and a batch reaching past the import's last id leaves the
     * rows of other imports alone.
     */
    private function removeBatches(): void
    {
        $size = (int) config('pintu.potensi.rows_per_delete');
        $seconds = (float) config('pintu.potensi.seconds_per_request');
        $started = $this->clock();
        $last = 0.0;
        $batches = 0;
        $timeUp = function () use (&$batches, &$last, $started, $seconds): bool {
            return $batches > 0 && $this->clock() - $started + $last >= $seconds;
        };

        foreach (PotentialImport::query()->discarded()->oldest('dihapus_pada')->get() as $import) {
            if ($timeUp()) {
                return;
            }
            if ($import->hapus_sampai === null) {
                $ids = PotentialVehicle::query()->where('potential_import_id', $import->getKey())->toBase()->selectRaw('min(id) as awal, max(id) as akhir')->first();
                $import->update(['hapus_dari' => $ids?->awal ?? 1, 'hapus_sampai' => $ids?->akhir ?? 0]);
            }

            while ($import->hapus_dari <= $import->hapus_sampai) {
                if ($timeUp()) {
                    return;
                }
                $begun = $this->clock();
                $to = $import->hapus_dari + $size - 1;
                PotentialVehicle::query()->where('potential_import_id', $import->getKey())->whereBetween('id', [$import->hapus_dari, $to])->delete();
                $import->update(['hapus_dari' => $to + 1]);
                $last = $this->clock() - $begun;
                $batches++;
            }

            $import->delete();
        }
    }

    /**
     * Seconds, to the millisecond, by the application's clock (which tests
     * can move).
     */
    private function clock(): float
    {
        return now()->getPreciseTimestamp(3) / 1000;
    }

    /**
     * "Data potensi PKB penetapan 16 Okt 2026 (28.725 kendaraan)".
     */
    public function title(PotentialImport $import): string
    {
        $date = $import->tanggal_penetapan === null ? '' : ' penetapan '.Carbon::parse($import->tanggal_penetapan)->locale('id')->translatedFormat('j M Y');

        return 'Data potensi PKB'.$date.' ('.number_format($import->jumlah, 0, ',', '.').' kendaraan)';
    }
}
