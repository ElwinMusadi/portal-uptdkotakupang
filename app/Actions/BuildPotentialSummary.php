<?php

namespace App\Actions;

use App\Enums\Kecamatan;
use App\Enums\TaxCompliance;
use App\Enums\VehicleWheels;
use App\Models\PotentialImport;
use App\Models\PotentialVehicle;
use Illuminate\Support\Facades\DB;

/**
 * The Pemetaan PKB summary of an import (D-052). While the rows arrive, each
 * part's vehicles are counted once per due month, kelurahan, wheel class,
 * compliance group, years in arrears, type and visit outcome and added to
 * the groups counted before (D-103), so finishing the import needs no count
 * over the whole file, which ran past the 504 in production; the summary
 * for one due month or all is then built from those few thousand rows: the
 * vehicles per wheel class and compliance group with the tax and fines due
 * and in arrears, for the city, each kecamatan and each kelurahan; the
 * vehicles per years in arrears and per type; the outcomes of the
 * door-to-door visits; and the vehicles per due month. Vehicles whose
 * kelurahan is empty or unknown are counted under an empty kecamatan.
 */
class BuildPotentialSummary
{
    /**
     * Rows saved at once.
     */
    private const int ROWS_PER_INSERT = 300;

    /**
     * Vehicles read at once when the summary is counted anew.
     */
    private const int ROWS_PER_READ = 1000;

    /**
     * The columns of a vehicle the summary reads.
     */
    private const array COLUMNS = ['bulan_jatuh_tempo', 'kecamatan', 'kelurahan', 'roda', 'kelompok', 'tahun_tunggak', 'jenis', 'dtd_status', ...self::AMOUNTS];

    /**
     * The amounts summed per group.
     */
    private const array AMOUNTS = ['pokok_pajak', 'denda_berjalan', 'pokok_tunggak', 'denda_tunggak', 'tagihan'];

    /**
     * Count the import's vehicles for its summary anew, e.g. after the rules
     * of counting change.
     */
    public function store(PotentialImport $import): void
    {
        DB::table('potential_summaries')->where('potential_import_id', $import->getKey())->delete();

        PotentialVehicle::query()->whereBelongsTo($import, 'import')->toBase()->select(['id', ...self::COLUMNS])
            ->chunkById(self::ROWS_PER_READ, fn ($vehicles) => $this->count($import, $vehicles->map(fn (object $vehicle): array => (array) $vehicle)->all()));
    }

    /**
     * Add vehicles to the import's summary. A visit outcome is the part
     * before the officer's note, "SIAP BAYAR | …" in the .xls table and
     * "SIAP BAYAR : …" in the .xlsx workbook (D-064), in capitals so that
     * "Rusak Berat" counts as "RUSAK BERAT". Each group is found again by a
     * key of what it counts.
     *
     * @param  array<int, array<string, mixed>>  $vehicles
     */
    public function count(PotentialImport $import, array $vehicles): void
    {
        $rows = [];
        foreach ($vehicles as $vehicle) {
            $group = [
                'bulan' => $vehicle['bulan_jatuh_tempo'] === null ? null : (int) $vehicle['bulan_jatuh_tempo'],
                'kecamatan' => (string) $vehicle['kecamatan'],
                'kelurahan' => (string) $vehicle['kelurahan'],
                'roda' => $vehicle['roda'] === null ? null : (string) $vehicle['roda'],
                'kelompok' => (string) $vehicle['kelompok'],
                'tahun_tunggak' => (int) $vehicle['tahun_tunggak'],
                'jenis' => (string) $vehicle['jenis'],
                'hasil_kunjungan' => mb_strtoupper(trim(preg_split('/[|:]/', (string) $vehicle['dtd_status'], 2)[0])),
            ];
            $key = sha1(json_encode(array_values($group), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
            $rows[$key] ??= ['potential_import_id' => $import->getKey(), 'kunci' => $key, ...$group, 'kendaraan' => 0, ...array_fill_keys(self::AMOUNTS, 0)];
            $rows[$key]['kendaraan']++;
            foreach (self::AMOUNTS as $column) {
                $rows[$key][$column] += (int) $vehicle[$column];
            }
        }

        foreach (array_chunk(array_keys($rows), self::ROWS_PER_INSERT) as $keys) {
            $counted = DB::table('potential_summaries')->where('potential_import_id', $import->getKey())->whereIn('kunci', $keys)->get(['kunci', 'kendaraan', ...self::AMOUNTS]);
            foreach ($counted as $before) {
                foreach (['kendaraan', ...self::AMOUNTS] as $column) {
                    $rows[$before->kunci][$column] += (int) $before->{$column};
                }
            }
            DB::table('potential_summaries')->upsert(
                array_map(fn (string $key): array => $rows[$key], $keys),
                ['potential_import_id', 'kunci'],
                ['kendaraan', ...self::AMOUNTS],
            );
        }
    }

    /**
     * @return array{jumlah: array<string, mixed>, kecamatan: list<array<string, mixed>>, tunggakan: list<array{tahun: int, kendaraan: int, pokokTunggak: int, dendaTunggak: int}>, jenis: list<array{jenis: string, roda: ?string, kendaraan: int}>, kunjungan: list<array{hasil: string, kendaraan: int}>, bulan: list<array{bulan: int, kendaraan: int}>}
     */
    public function handle(PotentialImport $import, ?int $month): array
    {
        $rows = DB::table('potential_summaries')->where('potential_import_id', $import->getKey())->get();

        $city = $this->empty();
        $areas = [];
        $arrears = [];
        $types = [];
        $outcomes = [];
        $months = [];
        foreach ($rows as $row) {
            $count = (int) $row->kendaraan;
            if ($row->bulan !== null) {
                $months[(int) $row->bulan] = ($months[(int) $row->bulan] ?? 0) + $count;
            }
            if ($month !== null && (int) $row->bulan !== $month) {
                continue;
            }

            $this->add($city, $row);
            $areas[$row->kecamatan]['angka'] ??= $this->empty();
            $this->add($areas[$row->kecamatan]['angka'], $row);
            $areas[$row->kecamatan]['kelurahan'][$row->kelurahan] ??= $this->empty();
            $this->add($areas[$row->kecamatan]['kelurahan'][$row->kelurahan], $row);

            $years = (int) $row->tahun_tunggak;
            $arrears[$years] ??= ['tahun' => $years, 'kendaraan' => 0, 'pokokTunggak' => 0, 'dendaTunggak' => 0];
            $arrears[$years]['kendaraan'] += $count;
            $arrears[$years]['pokokTunggak'] += (int) $row->pokok_tunggak;
            $arrears[$years]['dendaTunggak'] += (int) $row->denda_tunggak;

            $types[$row->jenis."\0".$row->roda] ??= ['jenis' => $row->jenis, 'roda' => $row->roda, 'kendaraan' => 0];
            $types[$row->jenis."\0".$row->roda]['kendaraan'] += $count;

            if ($row->hasil_kunjungan !== '') {
                $outcomes[$row->hasil_kunjungan] = ($outcomes[$row->hasil_kunjungan] ?? 0) + $count;
            }
        }
        ksort($arrears);
        ksort($months);
        usort($types, fn (array $a, array $b): int => [$b['kendaraan'], $a['jenis']] <=> [$a['kendaraan'], $b['jenis']]);
        uksort($outcomes, fn (string $a, string $b): int => [$outcomes[$b], $a] <=> [$outcomes[$a], $b]);

        return [
            'jumlah' => $city,
            'kecamatan' => $this->kecamatan($areas),
            'tunggakan' => array_values($arrears),
            'jenis' => $types,
            'kunjungan' => array_map(fn (string $outcome, int $count): array => ['hasil' => $outcome, 'kendaraan' => $count], array_keys($outcomes), $outcomes),
            'bulan' => array_map(fn (int $number, int $count): array => ['bulan' => $number, 'kendaraan' => $count], array_keys($months), $months),
        ];
    }

    /**
     * The kecamatan in their official order, those not placed last, each
     * with its kelurahan by name.
     *
     * @param  array<string, array{angka: array<string, mixed>, kelurahan: array<string, array<string, mixed>>}>  $areas
     * @return list<array<string, mixed>>
     */
    private function kecamatan(array $areas): array
    {
        $order = [...array_column(Kecamatan::cases(), 'value'), ''];

        return array_values(array_filter(array_map(function (string $key) use ($areas): ?array {
            if (! isset($areas[$key])) {
                return null;
            }
            ksort($areas[$key]['kelurahan']);

            return [
                'kunci' => $key,
                'nama' => Kecamatan::tryFrom($key)?->label() ?? 'Tanpa kelurahan',
                ...$areas[$key]['angka'],
                'kelurahan' => array_map(
                    fn (string $name, array $figures): array => ['nama' => $name, ...$figures],
                    array_map('strval', array_keys($areas[$key]['kelurahan'])),
                    $areas[$key]['kelurahan'],
                ),
            ];
        }, $order)));
    }

    /**
     * @return array<string, mixed>
     */
    private function empty(): array
    {
        return [
            'kendaraan' => 0,
            'roda' => array_fill_keys([...array_column(VehicleWheels::cases(), 'value'), 'lain'], 0),
            'kelompok' => array_fill_keys(array_column(TaxCompliance::cases(), 'value'), 0),
            'pokokPajak' => 0,
            'dendaBerjalan' => 0,
            'pokokTunggak' => 0,
            'dendaTunggak' => 0,
            'tagihan' => 0,
        ];
    }

    /**
     * @param  array<string, mixed>  $figures
     */
    private function add(array &$figures, object $row): void
    {
        $count = (int) $row->kendaraan;
        $figures['kendaraan'] += $count;
        $figures['roda'][$row->roda ?? 'lain'] += $count;
        $figures['kelompok'][$row->kelompok] += $count;
        $figures['pokokPajak'] += (int) $row->pokok_pajak;
        $figures['dendaBerjalan'] += (int) $row->denda_berjalan;
        $figures['pokokTunggak'] += (int) $row->pokok_tunggak;
        $figures['dendaTunggak'] += (int) $row->denda_tunggak;
        $figures['tagihan'] += (int) $row->tagihan;
    }
}
