<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Brings the change-of-owner services in line with the counter's requirement
 * boards the owner photographed (D-102): a published service for a vehicle
 * owned by a company passing to a person, with the company's release letter
 * ("surat pelepasan hak"), and, on the change of owner within Kota Kupang,
 * the power of attorney the board allows when someone is represented. Staff
 * can still change both in Dashboard › Persyaratan Layanan.
 */
return new class extends Migration
{
    /**
     * The service this migration adds.
     */
    private const string COMPANY_SLUG = 'balik-nama-perusahaan';

    /**
     * The workflow step this migration records in the new service's history.
     */
    private const string STEP = 'menerbitkan dari papan persyaratan loket atas keputusan pemilik';

    /**
     * The requirement added to the change of owner within Kota Kupang.
     */
    private const string POWER_OF_ATTORNEY = 'Surat kuasa bertanda tangan di atas meterai Rp10.000, asli (bila diwakilkan)';

    /**
     * Run the migrations. A slug already taken is left as it is, and so is a
     * change of owner staff have already opened to representatives.
     */
    public function up(): void
    {
        $now = now();

        if (! DB::table('services')->where('slug', self::COMPANY_SLUG)->exists()) {
            $requirements = [
                ['Surat pelepasan hak dari perusahaan', '1 lembar'],
                ['Kuitansi jual beli bercap stempel basah perusahaan (asli)', '1 lembar'],
                ['Fotokopi KTP pemilik baru', '2 lembar'],
                ['Fotokopi STNK dan BPKB (lampirkan yang asli)', '2 lembar'],
                ['Map (warna bebas)', '1 buah'],
                ['Bawa kendaraan untuk cek fisik', '—'],
            ];

            DB::table('services')->insert([
                'id' => (string) Str::ulid(),
                'nama' => 'Balik nama dari perusahaan ke pribadi',
                'slug' => self::COMPANY_SLUG,
                'ringkasan' => 'Ganti pemilik kendaraan atas nama perusahaan menjadi atas nama pribadi (BBN).',
                'loket' => 'Loket 3',
                'jenis' => 'layanan',
                'cek_fisik' => true,
                'non_tunai' => false,
                'diwakilkan' => false,
                'label' => json_encode(['Cap basah perusahaan']),
                'persyaratan' => json_encode(array_map(
                    fn (array $requirement, int $index): array => ['id' => 'p'.($index + 1), 'dokumen' => $requirement[0], 'jumlah' => $requirement[1]],
                    $requirements,
                    array_keys($requirements),
                )),
                'situasi' => json_encode(['Membeli kendaraan bekas milik perusahaan', 'Kendaraan perusahaan dijual kepada perorangan']),
                'catatan' => 'Surat pelepasan hak dibuat di atas kop surat perusahaan, ditandatangani pimpinan, dan dicap basah perusahaan.',
                'unggulan' => false,
                'urutan' => (int) (DB::table('services')->max('urutan') ?? -1) + 1,
                'status' => 'terbit',
                'penyedia' => 'Seksi Verifikasi',
                'pemeriksa' => '',
                'catatan_revisi' => '',
                'terbit_pada' => $now,
                'riwayat' => json_encode([['waktu' => $now->toIso8601String(), 'oleh' => 'PINTU', 'aksi' => self::STEP, 'ke' => 'terbit']]),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $service = DB::table('services')->where('slug', 'balik-nama')->first(['id', 'diwakilkan', 'persyaratan']);
        $requirements = json_decode($service?->persyaratan ?? '[]', true) ?: [];

        if ($service === null || $service->diwakilkan || collect($requirements)->contains(fn (array $item): bool => Str::contains($item['dokumen'] ?? '', 'kuasa', true))) {
            return;
        }

        DB::table('services')->where('id', $service->id)->update([
            'diwakilkan' => true,
            'persyaratan' => json_encode([...$requirements, ['id' => $this->freeId($requirements), 'dokumen' => self::POWER_OF_ATTORNEY, 'jumlah' => '1 lembar']]),
            'updated_at' => $now,
        ]);
    }

    /**
     * Reverse the migrations: the new service only while its latest workflow
     * step is still this migration's, and the power of attorney only while it
     * is still the last requirement.
     */
    public function down(): void
    {
        foreach (DB::table('services')->where('slug', self::COMPANY_SLUG)->get(['id', 'riwayat']) as $company) {
            $history = json_decode($company->riwayat, true) ?: [];

            if (($history[0]['aksi'] ?? null) === self::STEP) {
                DB::table('services')->where('id', $company->id)->delete();
            }
        }

        $service = DB::table('services')->where('slug', 'balik-nama')->first(['id', 'persyaratan']);
        $requirements = json_decode($service?->persyaratan ?? '[]', true) ?: [];

        if ($service !== null && (end($requirements)['dokumen'] ?? null) === self::POWER_OF_ATTORNEY) {
            DB::table('services')->where('id', $service->id)->update([
                'diwakilkan' => false,
                'persyaratan' => json_encode(array_slice($requirements, 0, -1)),
            ]);
        }
    }

    /**
     * The first id like "p7" that no requirement of the service uses yet.
     *
     * @param  list<array<string, string>>  $requirements
     */
    private function freeId(array $requirements): string
    {
        $taken = array_column($requirements, 'id');
        $number = 1;

        while (in_array("p{$number}", $taken, true)) {
            $number++;
        }

        return "p{$number}";
    }
};
