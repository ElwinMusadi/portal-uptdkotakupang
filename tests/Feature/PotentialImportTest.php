<?php

namespace Tests\Feature;

use App\Actions\BuildPotentialSummary;
use App\Actions\ReadPotentialRows;
use App\Enums\DashboardModule;
use App\Models\Activity;
use App\Models\PotentialImport;
use App\Models\PotentialVehicle;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PotentialImportTest extends TestCase
{
    use LazilyRefreshDatabase;

    private User $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-10-16 03:00:00');
        $this->employee = User::factory()->withModules(DashboardModule::Pemetaan)->create(['name' => 'Petugas Pemetaan']);
    }

    public function test_returns_401_to_guests_and_403_to_employees_without_the_module(): void
    {
        $import = PotentialImport::factory()->unfinished()->create();
        $vehicle = PotentialVehicle::factory()->create();
        $requests = [
            ['GET', '/api/pemetaan/impor'],
            ['POST', '/api/pemetaan/impor'],
            ['POST', "/api/pemetaan/impor/{$import->id}/baris"],
            ['POST', "/api/pemetaan/impor/{$import->id}/selesai"],
            ['GET', '/api/pemetaan/ringkasan'],
            ['GET', '/api/pemetaan/kendaraan'],
            ['GET', "/api/pemetaan/kendaraan/{$vehicle->id}"],
            ['DELETE', '/api/pemetaan/impor/lama'],
        ];

        foreach ([...$requests, ['DELETE', '/api/pemetaan/impor']] as [$method, $uri]) {
            $this->json($method, $uri)->assertUnauthorized();
        }
        $this->actingAs(User::factory()->withModules(DashboardModule::Penerimaan)->create());
        foreach ($requests as [$method, $uri]) {
            $this->json($method, $uri)->assertForbidden()->assertExactJson(['message' => 'Modul Pemetaan PKB belum ditugaskan kepada Anda.']);
        }
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor')
            ->assertForbidden()
            ->assertExactJson(['message' => 'Hanya Administrator yang dapat menghapus data potensi PKB.']);
    }

    public function test_imports_a_file_in_parts_and_replaces_the_data_before_it(): void
    {
        $older = PotentialImport::factory()->create(['jumlah' => 1, 'diterima' => 1, 'selesai_pada' => '2026-10-01 00:00:00', 'tampil' => true]);
        PotentialVehicle::factory()->for($older, 'import')->create();
        $dropped = PotentialImport::factory()->unfinished()->discarded()->create();
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertOk()->assertJsonPath('impor.id', $older->id)->assertJsonPath('sisaDataLama', 0);

        $started = $this->start(3)->assertCreated()
            ->assertJsonPath('impor.jumlah', 3)
            ->assertJsonPath('impor.diterima', 0)
            ->assertJsonPath('impor.selesai', null)
            ->assertJsonPath('impor.diimporOleh', 'Petugas Pemetaan')
            ->assertJsonPath('impor.tampil', false)
            ->assertJsonPath('barisPerBagian', 1000);
        $id = $started->json('impor.id');

        $this->part($id, 0, [$this->row(), $this->row(['NOPOL' => 'dh 2 b'])])->assertOk()->assertExactJson(['diterima' => 2, 'jumlah' => 3]);
        $this->assertSame(2, (int) DB::table('potential_summaries')->where('potential_import_id', $id)->sum('kendaraan'));
        $this->actingAs($this->employee)->postJson("/api/pemetaan/impor/{$id}/selesai")
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['impor' => 'Baru 2 dari 3 baris yang diterima.']);
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertJsonPath('impor.id', $older->id);
        $this->part($id, 2, [$this->row(['NOPOL' => 'DH 3 C'])])->assertOk()->assertExactJson(['diterima' => 3, 'jumlah' => 3]);

        $this->actingAs($this->employee)->postJson("/api/pemetaan/impor/{$id}/selesai")
            ->assertOk()
            ->assertJsonPath('id', $id)
            ->assertJsonPath('tanggalPenetapan', '2026-10-16')
            ->assertJsonPath('selesai', '2026-10-16T03:00:00+00:00')
            ->assertJsonPath('tampil', false);
        $this->getJson('/api/public/pemetaan')->assertExactJson(['tersedia' => false]);

        $this->assertSame('2026-10-16 03:00:00', $older->fresh()->dihapus_pada?->toDateTimeString());
        $this->assertSame('2026-10-16 02:30:00', $dropped->fresh()->dihapus_pada?->toDateTimeString());
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertJsonPath('impor.id', $id)->assertJsonPath('sisaDataLama', 1);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertModelMissing($older);
        $this->assertModelMissing($dropped);
        $this->assertSame(['DH1234AB', 'DH2B', 'DH3C'], PotentialVehicle::query()->orderBy('urut')->pluck('nopol')->all());
        $this->assertSame([1, 2, 3], PotentialVehicle::query()->orderBy('urut')->pluck('urut')->all());
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertJsonPath('impor.id', $id)->assertJsonPath('sisaDataLama', 0);
        $this->actingAs($this->employee)->getJson('/api/pemetaan/ringkasan')->assertJsonPath('jumlah.kendaraan', 3)->assertJsonPath('jumlah.kelompok.menunggak', 3);
        $this->assertSame([$id], DB::table('potential_summaries')->distinct()->pluck('potential_import_id')->all());
        $activity = Activity::query()->sole();
        $this->assertSame(['mengimpor', 'Data potensi PKB penetapan 16 Okt 2026 (3 kendaraan)', 'pemetaan'], [$activity->action, $activity->target, $activity->module->value]);
        $this->actingAs($this->employee)->postJson("/api/pemetaan/impor/{$id}/selesai")->assertUnprocessable()->assertJsonValidationErrors(['impor' => 'Impor ini sudah selesai.']);
        $this->part($id, 3, [$this->row()])->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Impor ini sudah selesai.']);
        $this->part($id, 2, [$this->row(['NOPOL' => 'DH 3 C'])])->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Impor ini sudah selesai.']);
    }

    public function test_accepts_the_last_part_sent_again_without_saving_it_twice(): void
    {
        $id = $this->start(4)->json('impor.id');
        $part = [$this->row(), $this->row(['NOPOL' => 'DH 2 B'])];
        $this->part($id, 0, $part)->assertOk()->assertExactJson(['diterima' => 2, 'jumlah' => 4]);

        $this->part($id, 0, $part)->assertOk()->assertExactJson(['diterima' => 2, 'jumlah' => 4]);
        $this->part($id, 1, [$this->row(['NOPOL' => 'DH 2 B'])])->assertOk()->assertExactJson(['diterima' => 2, 'jumlah' => 4]);

        $this->assertSame(['DH1234AB', 'DH2B'], PotentialVehicle::query()->orderBy('urut')->pluck('nopol')->all());
        $this->assertSame(2, (int) DB::table('potential_summaries')->where('potential_import_id', $id)->sum('kendaraan'));
        $this->part($id, 0, [$this->row()])->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Bagian berkas tidak berurutan: berikutnya baris 3.']);
        $this->part($id, 1, $part)->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Bagian berkas tidak berurutan: berikutnya baris 3.']);

        $this->start(1)->assertCreated();
        $this->part($id, 0, $part)->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Impor ini dibatalkan karena impor lain dimulai atau datanya dihapus. Mulai impor lagi.']);
    }

    public function test_reads_every_column_and_works_out_the_place_wheels_group_due_month_and_amount_due(): void
    {
        $id = $this->start(5)->json('impor.id');

        $this->part($id, 0, [
            $this->row(['KELURAHAN' => 'BAKUNASE II', 'KECAMATAN' => 'OEBOBO']),
            $this->row(['JENIS' => 'SPM R3', 'KEPATUHAN' => 'Taat Membayar Pajak', 'SD NOTICE' => '2027-03-01', 'KTP' => '', 'TELEPON' => '']),
            $this->row(['JENIS' => 'MINIBUS', 'KELURAHAN' => '', 'KECAMATAN' => '', 'KEPATUHAN' => 'Terlambat Membayar 5 Hari', 'SD NOTICE' => '2026-13-01', 'TGL PENETAPAN' => '16-10-2026']),
            $this->row(['JENIS' => '', 'KELURAHAN' => 'KUPANG BARU', 'KEPATUHAN' => 'Pajak Berlaku Sampai Dengan Hari Ini 1', 'BOBOT' => '', 'TAHUN BUAT' => '-', 'CYL' => '']),
            $this->row(['KEPATUHAN' => 'Sesuatu Yang Lain', 'ALAMAT' => str_repeat('A', 300), 'NAMA' => '  Pemilik   Lima ', 'KELURAHAN' => 'oesapa']),
        ])->assertOk();

        $rows = PotentialVehicle::query()->orderBy('urut')->get();
        $first = $rows[0];
        $this->assertSame(
            ['DH1234AB', 'Pemilik Satu', '5371010101010001', '081234567890', 'BAKUNASE II', 'KOTA RAJA', 'OEBOBO', 'r2', 2020, 125, 18500000, 1.05, 245000, 24500, 245000, 58800, 573300, 'menunggak', 10, '2025-10-20', '2029-10-20', '2026-10-16', 'SIAP BAYAR | SIAP BAYAR', 'STPD', 'PETUGAS SATU'],
            [$first->nopol, $first->nama, $first->ktp, $first->telepon, $first->kelurahan, $first->kecamatan, $first->kecamatan_berkas, $first->roda->value, $first->tahun_buat, $first->cyl, $first->njkb, $first->bobot,
                $first->pokok_pajak, $first->denda_berjalan, $first->pokok_tunggak, $first->denda_tunggak, $first->tagihan, $first->kelompok->value, $first->bulan_jatuh_tempo,
                $first->sd_notice->toDateString(), $first->sd_stnk->toDateString(), $first->tanggal_penetapan->toDateString(), $first->dtd_status, $first->dtd_kegiatan, $first->dtd_petugas],
        );
        $this->assertSame(['r3', 'taat', 0, 3, null, null], [$rows[1]->roda->value, $rows[1]->kelompok->value, $rows[1]->tagihan, $rows[1]->bulan_jatuh_tempo, $rows[1]->ktp, $rows[1]->telepon]);
        $this->assertSame(['r4', '', 'terlambat', null, null], [$rows[2]->roda->value, $rows[2]->kecamatan, $rows[2]->kelompok->value, $rows[2]->sd_notice, $rows[2]->tanggal_penetapan]);
        $this->assertSame([null, '', 'KUPANG BARU', 'jatuh-tempo', null, null, null], [$rows[3]->roda, $rows[3]->kecamatan, $rows[3]->kelurahan, $rows[3]->kelompok->value, $rows[3]->bobot, $rows[3]->tahun_buat, $rows[3]->cyl]);
        $this->assertSame(['lainnya', 255, 'Pemilik Lima', 'OESAPA', 'KELAPA LIMA'], [$rows[4]->kelompok->value, mb_strlen($rows[4]->alamat), $rows[4]->nama, $rows[4]->kelurahan, $rows[4]->kecamatan]);
        $this->assertSame('2026-10-16', PotentialImport::query()->sole()->tanggal_penetapan->toDateString());

        $stored = DB::table('potential_vehicles')->orderBy('urut')->first();
        $this->assertNotSame('5371010101010001', $stored->ktp);
        $this->assertStringNotContainsString('081234567890', (string) $stored->telepon);
    }

    public function test_keeps_the_columns_the_workbook_adds_and_leaves_them_empty_for_the_older_table(): void
    {
        $id = $this->start(2)->json('impor.id');

        $this->part($id, 0, [
            $this->row([
                'POKOK PAJAK' => '202125', 'STS KENDARAAN DTD' => 'SIAP BAYAR : SIAP BAYAR', 'KET GIAT DTD' => '', 'PETUGAS DTD' => '',
                'KODE UPT' => '010', 'KODE KEC' => '53.71.02', 'TARIF' => '0.012', 'TOTAL' => '530425', 'POKOK PAJAK NOR' => '245000',
                'DENDA BERJALAN NOR' => '29400', 'POKOK TUNGGAK NOR' => '245000', 'DENDA TUNGGAK NOR' => '58800', 'TOTAL NOR' => '578200',
                'DITARIK PADA' => '2026-10-17T21:45:10.000Z',
            ]),
            $this->row(),
        ])->assertOk();

        [$workbook, $table] = PotentialVehicle::query()->orderBy('urut')->get();
        $this->assertSame(
            ['010', '53.71.02', 0.012, 530425, 245000, 29400, 245000, 58800, 578200, '2026-10-17 21:45:10', 202125, 'SIAP BAYAR : SIAP BAYAR', '', ''],
            [$workbook->kode_upt, $workbook->kode_kec, $workbook->tarif, $workbook->total, $workbook->pokok_pajak_nor, $workbook->denda_berjalan_nor,
                $workbook->pokok_tunggak_nor, $workbook->denda_tunggak_nor, $workbook->total_nor, $workbook->ditarik_pada->utc()->toDateTimeString(),
                $workbook->pokok_pajak, $workbook->dtd_status, $workbook->dtd_kegiatan, $workbook->dtd_petugas],
        );
        $this->assertSame(['', '', null, 0, 0, 0, null], [$table->kode_upt, $table->kode_kec, $table->tarif, $table->total, $table->pokok_pajak_nor, $table->total_nor, $table->ditarik_pada]);
        $this->assertSame([573300 - 245000 + 202125, 573300], [$workbook->tagihan, $table->tagihan]);
    }

    public function test_refuses_a_file_that_is_not_the_potential_data(): void
    {
        $this->actingAs($this->employee)->postJson('/api/pemetaan/impor', ['berkas' => 'STS.xls', 'kolom' => ['NO', 'NOPOL'], 'jumlah' => 3])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['kolom' => 'Berkas ini bukan Data Potensi dari sistem BPAD: susunan kolomnya tidak dikenali.']);
        $this->actingAs($this->employee)->postJson('/api/pemetaan/impor', ['berkas' => 'Data.xls', 'kolom' => ReadPotentialRows::HEADER, 'jumlah' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['jumlah' => 'Berkas tidak berisi baris kendaraan.']);
        $this->assertSame(0, PotentialImport::query()->count());
    }

    public function test_refuses_parts_out_of_order_too_long_or_unreadable(): void
    {
        $id = $this->start(3)->json('impor.id');

        $this->part($id, 1, [$this->row()])->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Bagian berkas tidak berurutan: berikutnya baris 1.']);
        $this->part($id, 0, [$this->row(), $this->row(), $this->row(), $this->row()])->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Berkas berisi lebih dari 3 baris yang disebutkan.']);
        $this->part($id, 0, [$this->row(), array_slice($this->row(), 0, 40)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['baris' => 'Baris 2 tidak berisi 53 kolom seperti berkas Data Potensi.']);
        $this->part($id, 0, [$this->row(), [...array_slice($this->row(), 0, 52), ['x']]])->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Baris 2 tidak bisa dibaca.']);
        $this->part($id, 0, array_fill(0, 1001, $this->row()))->assertUnprocessable()->assertJsonValidationErrors(['baris' => 'Satu bagian berisi paling banyak 1000 baris.']);

        $this->assertSame([0, 0], [PotentialVehicle::query()->count(), PotentialImport::query()->sole()->diterima]);
        $this->assertSame(0, DB::table('potential_summaries')->count());
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertExactJson(['impor' => null, 'sisaDataLama' => 0]);
    }

    public function test_starting_an_import_drops_one_left_unfinished(): void
    {
        $left = PotentialImport::factory()->unfinished(5)->create(['diterima' => 1]);
        PotentialVehicle::factory()->for($left, 'import')->create();
        $dropped = PotentialImport::factory()->unfinished()->discarded()->create();
        $current = PotentialImport::factory()->create();

        $id = $this->start(2)->assertCreated()->json('impor.id');

        $this->assertSame('2026-10-16 03:00:00', $left->fresh()->dihapus_pada?->toDateTimeString());
        $this->assertSame('2026-10-16 02:30:00', $dropped->fresh()->dihapus_pada?->toDateTimeString());
        $this->assertNull($current->fresh()->dihapus_pada);
        $this->assertNull(PotentialImport::query()->findOrFail($id)->dihapus_pada);
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertJsonPath('impor.id', $current->id)->assertJsonPath('sisaDataLama', 1);

        // Removal waits while the new import receives its parts.
        config(['pintu.potensi.seconds_after_a_part' => 60]);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 1, 'tunggu' => true]);
        $this->travel(60)->seconds();
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 1, 'tunggu' => true]);
        $this->assertSame(1, PotentialVehicle::query()->count());
        $this->travel(1)->seconds();
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertModelMissing($left);
        $this->assertModelExists($current);
        $this->assertSame(0, PotentialVehicle::query()->count());
    }

    public function test_refuses_parts_and_finishing_of_an_import_dropped_by_another(): void
    {
        $first = $this->start(2)->json('impor.id');
        $this->part($first, 0, [$this->row()])->assertOk();
        $this->start(1)->assertCreated();

        $message = 'Impor ini dibatalkan karena impor lain dimulai atau datanya dihapus. Mulai impor lagi.';
        $this->part($first, 1, [$this->row()])->assertUnprocessable()->assertJsonValidationErrors(['baris' => $message]);
        $this->actingAs($this->employee)->postJson("/api/pemetaan/impor/{$first}/selesai")->assertUnprocessable()->assertJsonValidationErrors(['impor' => $message]);
        $this->assertNull(PotentialImport::query()->findOrFail($first)->selesai_pada);

        $finished = PotentialImport::factory()->unfinished(1)->create(['diterima' => 1, 'dihapus_pada' => now()]);
        $this->actingAs($this->employee)->postJson("/api/pemetaan/impor/{$finished->id}/selesai")->assertUnprocessable()->assertJsonValidationErrors(['impor' => $message]);
    }

    public function test_counts_the_summary_part_by_part_as_a_count_of_the_whole_file_would(): void
    {
        $id = $this->start(4)->json('impor.id');
        $this->part($id, 0, [$this->row(), $this->row(['KELURAHAN' => 'NAIKOTEN I'])])->assertOk();
        $this->part($id, 2, [$this->row(['NOPOL' => 'DH 9 Z', 'STS KENDARAAN DTD' => 'Siap Bayar : janji minggu depan']), $this->row(['POKOK PAJAK' => '300.000'])])->assertOk();

        $counted = $this->summaryRows($id);
        $this->assertCount(2, $counted);
        $oesapa = collect($counted)->firstWhere('kelurahan', 'OESAPA');
        $this->assertSame([3, 'SIAP BAYAR', 245000 + 245000 + 300000], [$oesapa['kendaraan'], $oesapa['hasil_kunjungan'], $oesapa['pokok_pajak']]);
        $this->assertSame(573300 * 3 + 628300, (int) DB::table('potential_summaries')->where('potential_import_id', $id)->sum('tagihan'));

        app(BuildPotentialSummary::class)->store(PotentialImport::query()->findOrFail($id));
        $this->assertSame($counted, $this->summaryRows($id));
    }

    public function test_removes_data_replaced_or_deleted_a_batch_of_ids_at_a_time_within_the_time_of_a_request(): void
    {
        config(['pintu.potensi.rows_per_delete' => 2, 'pintu.potensi.seconds_per_request' => 0]);
        $later = PotentialImport::factory()->create(['jumlah' => 1, 'diterima' => 1, 'dihapus_pada' => '2026-10-16 02:50:00']);
        PotentialVehicle::factory()->for($later, 'import')->create();
        $earlier = PotentialImport::factory()->create(['jumlah' => 5, 'diterima' => 5, 'dihapus_pada' => '2026-10-16 02:40:00']);
        $ids = PotentialVehicle::factory()->count(5)->for($earlier, 'import')->create()->modelKeys();
        DB::table('potential_summaries')->insert(['potential_import_id' => $earlier->id, 'kecamatan' => '', 'kelurahan' => '', 'kelompok' => 'taat', 'tahun_tunggak' => 0, 'jenis' => '', 'hasil_kunjungan' => '', 'kendaraan' => 5, 'pokok_pajak' => 0, 'denda_berjalan' => 0, 'pokok_tunggak' => 0, 'denda_tunggak' => 0, 'tagihan' => 0]);
        $current = PotentialImport::factory()->create(['jumlah' => 2, 'diterima' => 2, 'selesai_pada' => '2026-10-16 02:45:00']);
        PotentialVehicle::factory()->count(2)->for($current, 'import')->create();
        $receiving = PotentialImport::factory()->unfinished()->create(['diterima' => 1, 'updated_at' => '2026-10-16 02:57:59']);
        PotentialVehicle::factory()->for($receiving, 'import')->create();

        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertJsonPath('impor.id', $current->id)->assertJsonPath('sisaDataLama', 6);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 4, 'tunggu' => false]);
        $this->assertSame([$ids[2], $ids[3], $ids[4]], $earlier->vehicles()->orderBy('id')->pluck('id')->all());
        $this->assertSame([$ids[2], $ids[4], 1], [$earlier->fresh()->hapus_dari, $earlier->fresh()->hapus_sampai, $later->vehicles()->count()]);
        $this->assertNull($later->fresh()->hapus_sampai);
        $this->actingAs($this->employee)->getJson('/api/pemetaan/impor')->assertJsonPath('sisaDataLama', 4);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 2, 'tunggu' => false]);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 1, 'tunggu' => false]);
        $this->assertModelMissing($earlier);
        $this->assertNull($later->fresh()->hapus_sampai);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 0, 'tunggu' => false]);

        $this->assertModelMissing($later);
        $this->assertSame(0, DB::table('potential_summaries')->count());
        $this->assertSame([2, 1], [$current->vehicles()->count(), $receiving->vehicles()->count()]);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertSame(0, Activity::query()->count());

        config(['pintu.potensi.seconds_per_request' => 15]);
        $current->update(['dihapus_pada' => now()]);
        $empty = PotentialImport::factory()->unfinished()->discarded()->create(['updated_at' => '2026-10-16 02:00:00']);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertModelMissing($current);
        $this->assertModelMissing($empty);
        $this->assertSame(1, PotentialVehicle::query()->count());
    }

    public function test_starts_no_batch_expected_to_end_after_the_time_of_a_request(): void
    {
        config(['pintu.potensi.rows_per_delete' => 1, 'pintu.potensi.seconds_per_request' => 9]);
        $discarded = PotentialImport::factory()->discarded()->create(['jumlah' => 5, 'diterima' => 5]);
        PotentialVehicle::factory()->count(5)->for($discarded, 'import')->create();
        DB::listen(function (QueryExecuted $query): void {
            if (str_starts_with($query->sql, 'delete from "potential_vehicles"')) {
                $this->travel(3)->seconds();
            }
        });

        // Each batch takes 3 seconds: after two, a third would end after 9.
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 3, 'tunggu' => false]);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 1, 'tunggu' => false]);
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertModelMissing($discarded);
    }

    public function test_removes_an_import_without_rows_at_once_and_counts_no_more_rows_left_than_it_received(): void
    {
        config(['pintu.potensi.rows_per_delete' => 1, 'pintu.potensi.seconds_per_request' => 0]);
        $empty = PotentialImport::factory()->unfinished()->discarded()->create(['updated_at' => '2026-10-16 02:00:00']);
        $gapped = PotentialImport::factory()->create(['jumlah' => 2, 'diterima' => 2, 'dihapus_pada' => '2026-10-16 02:40:00']);
        PotentialVehicle::factory()->for($gapped, 'import')->create(['id' => 100]);
        PotentialVehicle::factory()->for($gapped, 'import')->create(['id' => 105]);

        // The empty import goes without a batch, so the one batch of the
        // request goes to the next import, whose ids skip a few numbers.
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertExactJson(['sisa' => 2, 'tunggu' => false]);
        $this->assertModelMissing($empty);
        $this->assertSame([101, 105, [105]], [$gapped->fresh()->hapus_dari, $gapped->fresh()->hapus_sampai, $gapped->vehicles()->pluck('id')->all()]);
    }

    public function test_removes_nothing_while_another_removal_runs(): void
    {
        $discarded = PotentialImport::factory()->discarded()->create(['jumlah' => 2, 'diterima' => 2]);
        PotentialVehicle::factory()->count(2)->for($discarded, 'import')->create();
        $lock = Cache::lock('pemetaan:hapus-data-lama', 60);
        $this->assertTrue($lock->get());

        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 2, 'tunggu' => true]);
        $this->assertSame(2, PotentialVehicle::query()->count());

        $lock->release();
        $this->actingAs($this->employee)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertTrue(Cache::lock('pemetaan:hapus-data-lama', 60)->get());
    }

    public function test_the_migration_marks_every_import_but_the_one_shown_for_removal(): void
    {
        $migration = require database_path('migrations/2027_01_02_024322_add_gradual_import_columns_to_potential_tables.php');
        $migration->down();
        $older = PotentialImport::query()->create(['berkas' => 'a.xlsx', 'jumlah' => 1, 'selesai_pada' => '2026-10-01 00:00:00']);
        $shown = PotentialImport::query()->create(['berkas' => 'b.xlsx', 'jumlah' => 1, 'selesai_pada' => '2026-10-18 00:00:00']);
        $left = PotentialImport::query()->create(['berkas' => 'c.xlsx', 'jumlah' => 1]);

        $migration->up();

        $this->assertSame([true, false, true], [$older->fresh()->dihapus_pada !== null, $shown->fresh()->dihapus_pada !== null, $left->fresh()->dihapus_pada !== null]);
        $this->assertSame($shown->id, PotentialImport::current()?->id);

        $migration->down();
        PotentialImport::query()->delete();
        $only = PotentialImport::query()->create(['berkas' => 'd.xlsx', 'jumlah' => 1]);
        $migration->up();
        $this->assertNotNull($only->fresh()->dihapus_pada);
    }

    public function test_administrators_delete_the_data_shown(): void
    {
        $administrator = User::factory()->administrator()->create();
        $this->actingAs($administrator)->deleteJson('/api/pemetaan/impor')->assertNotFound();
        $current = PotentialImport::factory()->create(['jumlah' => 2, 'diterima' => 2]);
        PotentialVehicle::factory()->count(2)->for($current, 'import')->create();

        $this->actingAs($administrator)->deleteJson('/api/pemetaan/impor')->assertNoContent();

        $this->assertSame('2026-10-16 03:00:00', $current->fresh()->dihapus_pada?->toDateTimeString());
        $this->assertSame(['menghapus', 'Data potensi PKB penetapan 16 Okt 2026 (2 kendaraan)'], [Activity::query()->sole()->action, Activity::query()->sole()->target]);
        $this->actingAs($administrator)->getJson('/api/pemetaan/impor')->assertExactJson(['impor' => null, 'sisaDataLama' => 2]);
        $this->actingAs($administrator)->deleteJson('/api/pemetaan/impor')->assertNotFound();
        $this->actingAs($administrator)->deleteJson('/api/pemetaan/impor/lama')->assertOk()->assertExactJson(['sisa' => 0, 'tunggu' => false]);
        $this->assertModelMissing($current);
        $this->assertSame(0, PotentialVehicle::query()->count());
    }

    public function test_administrators_show_the_data_on_the_portal_and_take_it_off(): void
    {
        $administrator = User::factory()->administrator()->create();
        $this->actingAs($administrator)->patchJson('/api/pemetaan/impor', ['tampil' => true])->assertNotFound();
        $current = PotentialImport::factory()->create(['jumlah' => 2]);
        $unfinished = PotentialImport::factory()->unfinished()->create();

        $this->actingAs($this->employee)->patchJson('/api/pemetaan/impor', ['tampil' => true])
            ->assertForbidden()
            ->assertExactJson(['message' => 'Hanya Administrator yang dapat menampilkan pemetaan PKB di portal.']);
        $this->actingAs($administrator)->patchJson('/api/pemetaan/impor')->assertUnprocessable()->assertJsonValidationErrors(['tampil' => 'Pilih apakah pemetaan tampil di portal.']);
        $this->actingAs($administrator)->patchJson('/api/pemetaan/impor', ['tampil' => 'ya'])->assertUnprocessable()->assertJsonValidationErrors(['tampil' => 'Pilih apakah pemetaan tampil di portal.']);
        $this->actingAs($administrator)->patchJson('/api/pemetaan/impor', ['tampil' => true])->assertOk()->assertJsonPath('id', $current->id)->assertJsonPath('tampil', true);
        $this->assertFalse($unfinished->fresh()->tampil);
        $this->actingAs($administrator)->patchJson('/api/pemetaan/impor', ['tampil' => true])->assertOk();
        $this->actingAs($administrator)->patchJson('/api/pemetaan/impor', ['tampil' => false])->assertOk()->assertJsonPath('tampil', false);

        $this->assertSame(
            [['menampilkan', 'Data potensi PKB penetapan 16 Okt 2026 (2 kendaraan) di portal'], ['menyembunyikan', 'Data potensi PKB penetapan 16 Okt 2026 (2 kendaraan) dari portal']],
            Activity::query()->oldest('id')->get()->map(fn (Activity $activity): array => [$activity->action, $activity->target])->all(),
        );
    }

    /**
     * The summary rows of an import, without their ids and keys, in order.
     *
     * @return list<array<string, mixed>>
     */
    private function summaryRows(string $id): array
    {
        return DB::table('potential_summaries')->where('potential_import_id', $id)->orderBy('kelurahan')->get()
            ->map(fn (object $row): array => array_diff_key((array) $row, ['id' => true, 'kunci' => true]))->all();
    }

    private function start(int $rows): TestResponse
    {
        return $this->actingAs($this->employee)->postJson('/api/pemetaan/impor', ['berkas' => 'Data Potensi.xls', 'kolom' => ReadPotentialRows::HEADER, 'jumlah' => $rows]);
    }

    /**
     * @param  list<list<mixed>>  $rows
     */
    private function part(string $id, int $first, array $rows): TestResponse
    {
        return $this->actingAs($this->employee)->postJson("/api/pemetaan/impor/{$id}/baris", ['mulai' => $first, 'baris' => $rows]);
    }

    /**
     * A row of the .xls table, without the columns the .xlsx workbook adds,
     * with some columns changed.
     *
     * @param  array<string, string>  $changes
     * @return list<string>
     */
    private function row(array $changes = []): array
    {
        $row = array_combine(ReadPotentialRows::HEADER, [
            'DH 1234 AB', 'Pemilik Satu', '5371010101010001', '081234567890', 'Jl. Melati No. 1', '001', '002', 'OESAPA', 'KELAPA LIMA', 'SEPEDA MOTOR',
            'HONDA', 'VARIO 125', 'MSN123', 'RKA123', '2020', 'PUTIH', 'HITAM', 'PERTALITE', '2026-10-16', 'Kota Kupang', 'PRIBADI', '125', 'C1',
            '2029-10-20', '2025-10-20', '-- TIDAK ADA PERUBAHAN --', '18.500.000', '0', '1.050', '26', '12', '12', '1', '1',
            '245.000', '24.500', '245.000', '58.800', 'Menunggak 1 Tahun', 'Segera Membayar Pajak di SAMSAT Terdekat', 'SIAP BAYAR | SIAP BAYAR', 'STPD', 'PETUGAS SATU',
            '', '', '', '', '', '', '', '', '', '',
        ]);

        return array_values(array_replace($row, $changes));
    }
}
