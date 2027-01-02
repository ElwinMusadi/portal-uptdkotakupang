<?php

namespace App\Actions;

use App\Enums\DashboardModule;
use App\Models\PotentialImport;
use App\Models\PotentialVehicle;
use App\Models\User;
use Illuminate\Support\Carbon;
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
 * asks to remove its rows a batch at a time until none are left.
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
     * after the ones already received, and add them to the summary.
     *
     * @param  list<list<string>>  $rows
     *
     * @throws ValidationException when the import is finished or dropped, the part is out of order or too long, or a row cannot be read
     */
    public function add(PotentialImport $import, int $first, array $rows): PotentialImport
    {
        return DB::transaction(function () use ($import, $first, $rows): PotentialImport {
            $import = PotentialImport::query()->lockForUpdate()->findOrFail($import->getKey());

            $problem = match (true) {
                $import->dihapus_pada !== null => self::DROPPED,
                $import->selesai_pada !== null => 'Impor ini sudah selesai.',
                $first !== $import->diterima => 'Bagian berkas tidak berurutan: berikutnya baris '.($import->diterima + 1).'.',
                $import->diterima + count($rows) > $import->jumlah => "Berkas berisi lebih dari {$import->jumlah} baris yang disebutkan.",
                default => null,
            };
            if ($problem !== null) {
                throw ValidationException::withMessages(['baris' => $problem]);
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
     * Remove rows of the imports replaced, dropped or deleted, a batch at a
     * time, starting no batch once the time of one request is up, and the
     * imports left without rows. Returns how many rows are still left.
     */
    public function purge(): int
    {
        $size = (int) config('pintu.potensi.rows_per_delete');
        $until = now()->addSeconds((int) config('pintu.potensi.seconds_per_request'));

        foreach (PotentialImport::query()->discarded()->oldest('dihapus_pada')->pluck('id') as $id) {
            while (PotentialVehicle::query()->where('potential_import_id', $id)->limit($size)->delete() === $size) {
                if (now()->gte($until)) {
                    break 2;
                }
            }
        }
        PotentialImport::query()->discarded()->whereDoesntHave('vehicles')->delete();

        return $this->left();
    }

    /**
     * Rows of the imports replaced, dropped or deleted not removed yet.
     */
    public function left(): int
    {
        return PotentialVehicle::query()->whereIn('potential_import_id', PotentialImport::query()->discarded()->select('id'))->count();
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
