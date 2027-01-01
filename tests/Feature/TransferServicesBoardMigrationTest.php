<?php

namespace Tests\Feature;

use App\Enums\WorkflowStatus;
use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class TransferServicesBoardMigrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const string POWER_OF_ATTORNEY = 'Surat kuasa bertanda tangan di atas meterai Rp10.000, asli (bila diwakilkan)';

    public function test_publishes_the_change_of_owner_from_a_company_to_a_person_at_the_end_of_the_list(): void
    {
        $service = Service::query()->where('slug', 'balik-nama-perusahaan')->sole();

        $this->assertSame('Balik nama dari perusahaan ke pribadi', $service->nama);
        $this->assertSame(WorkflowStatus::Published, $service->status);
        $this->assertNotNull($service->terbit_pada);
        $this->assertSame(1, Service::query()->where('urutan', '>=', $service->urutan)->count());
        $this->assertSame(['Loket 3', 'layanan', true, false, false], [$service->loket, $service->jenis, $service->cek_fisik, $service->non_tunai, $service->diwakilkan]);
        $this->assertSame(['Cap basah perusahaan'], $service->label);
        $this->assertSame([
            ['id' => 'p1', 'dokumen' => 'Surat pelepasan hak dari perusahaan', 'jumlah' => '1 lembar'],
            ['id' => 'p2', 'dokumen' => 'Kuitansi jual beli bercap stempel basah perusahaan (asli)', 'jumlah' => '1 lembar'],
            ['id' => 'p3', 'dokumen' => 'Fotokopi KTP pemilik baru', 'jumlah' => '2 lembar'],
            ['id' => 'p4', 'dokumen' => 'Fotokopi STNK dan BPKB (lampirkan yang asli)', 'jumlah' => '2 lembar'],
            ['id' => 'p5', 'dokumen' => 'Map (warna bebas)', 'jumlah' => '1 buah'],
            ['id' => 'p6', 'dokumen' => 'Bawa kendaraan untuk cek fisik', 'jumlah' => '—'],
        ], $service->persyaratan);
        $this->assertSame(['Membeli kendaraan bekas milik perusahaan', 'Kendaraan perusahaan dijual kepada perorangan'], $service->situasi);
        $this->assertStringContainsString('kop surat perusahaan', $service->catatan);
        $this->assertSame([['oleh' => 'PINTU', 'aksi' => 'menerbitkan dari papan persyaratan loket atas keputusan pemilik', 'ke' => 'terbit']],
            array_map(fn (array $step): array => array_diff_key($step, ['waktu' => true]), $service->riwayat));
        $this->assertSame('balik-nama-perusahaan', $this->getJson('/api/public/layanan')->assertOk()->json('*.slug')[Service::query()->count() - 1]);
    }

    public function test_lets_the_change_of_owner_within_the_city_be_represented_with_a_power_of_attorney(): void
    {
        $service = Service::query()->where('slug', 'balik-nama')->sole();

        $this->assertTrue($service->diwakilkan);
        $this->assertCount(7, $service->persyaratan);
        $this->assertSame(['id' => 'p7', 'dokumen' => self::POWER_OF_ATTORNEY, 'jumlah' => '1 lembar'], $service->persyaratan[6]);
        $this->assertSame('Kuitansi pembelian bertanda tangan di atas meterai Rp10.000', $service->persyaratan[3]['dokumen']);
    }

    public function test_leaves_a_slug_staff_already_took(): void
    {
        $migration = $this->migration();
        $migration->down();
        Service::factory()->withStatus(WorkflowStatus::Published)->create(['slug' => 'balik-nama-perusahaan', 'nama' => 'Versi petugas']);

        $migration->up();

        $this->assertSame(['Versi petugas'], Service::query()->where('slug', 'balik-nama-perusahaan')->pluck('nama')->all());
    }

    /**
     * @param  array<string, mixed>  $change
     */
    #[TestWith([['diwakilkan' => true]])]
    #[TestWith([['persyaratan' => [['id' => 'p1', 'dokumen' => 'Fotokopi KTP', 'jumlah' => '2 lembar'], ['id' => 'x', 'dokumen' => 'Surat KUASA bila diwakilkan', 'jumlah' => '1 lembar']]]])]
    public function test_leaves_a_change_of_owner_staff_already_opened_to_representatives(array $change): void
    {
        $migration = $this->migration();
        $migration->down();
        $service = Service::query()->where('slug', 'balik-nama')->sole();
        $service->forceFill($change)->save();
        $before = $service->fresh()->only(['diwakilkan', 'persyaratan']);

        $migration->up();

        $this->assertSame($before, $service->fresh()->only(['diwakilkan', 'persyaratan']));
    }

    public function test_takes_an_id_no_requirement_uses_yet(): void
    {
        $migration = $this->migration();
        $migration->down();
        $service = Service::query()->where('slug', 'balik-nama')->sole();
        $service->forceFill(['persyaratan' => array_map(
            fn (string $id): array => ['id' => $id, 'dokumen' => "Berkas {$id}", 'jumlah' => '1 lembar'],
            ['p1', 'p2', 'p3', 'p4', 'p5', 'p7'],
        )])->save();

        $migration->up();

        $this->assertSame(['p1', 'p2', 'p3', 'p4', 'p5', 'p7', 'p6'], array_column($service->fresh()->persyaratan, 'id'));
    }

    public function test_runs_without_a_change_of_owner_service(): void
    {
        $migration = $this->migration();
        $migration->down();
        Service::query()->where('slug', 'balik-nama')->delete();

        $migration->up();

        $this->assertSame(0, Service::query()->where('slug', 'balik-nama')->count());
        $this->assertSame(1, Service::query()->where('slug', 'balik-nama-perusahaan')->count());
    }

    public function test_takes_back_only_what_no_one_changed_since(): void
    {
        $migration = $this->migration();
        $original = Service::query()->where('slug', 'balik-nama')->sole();
        $requirements = array_slice($original->persyaratan, 0, -1);

        $migration->down();

        $this->assertSame(0, Service::query()->where('slug', 'balik-nama-perusahaan')->count());
        $this->assertSame([false, $requirements], [$original->fresh()->diwakilkan, $original->fresh()->persyaratan]);

        $migration->up();
        $company = Service::query()->where('slug', 'balik-nama-perusahaan')->sole();
        $company->moveTo(WorkflowStatus::Archived, 'Administrator', 'mengarsipkan');
        $company->save();
        $ownerChange = $original->fresh();
        $ownerChange->forceFill(['persyaratan' => [...$ownerChange->persyaratan, ['id' => 'p8', 'dokumen' => 'Berkas tambahan petugas', 'jumlah' => '1 lembar']]])->save();

        $migration->down();

        $this->assertSame(1, Service::query()->where('slug', 'balik-nama-perusahaan')->count());
        $this->assertTrue($ownerChange->fresh()->diwakilkan);
        $this->assertCount(8, $ownerChange->fresh()->persyaratan);
    }

    private function migration(): Migration
    {
        $this->assertSame(1, Service::query()->where('slug', 'balik-nama-perusahaan')->count());

        return require database_path('migrations/2027_01_01_143955_update_transfer_services_from_requirement_boards.php');
    }
}
