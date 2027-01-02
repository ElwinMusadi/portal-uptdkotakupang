<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CopyrightYearMigrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const string LINE_2026 = '© 2026 UPTD Pendapatan Daerah Wilayah Kota Kupang · BPAD Provinsi NTT';

    public function test_gives_a_saved_site_document_with_the_old_line_the_new_year_and_back(): void
    {
        $saved = ['deskripsi' => 'Deskripsi petugas.', 'hakCipta' => self::LINE_2026] + Setting::INITIAL_SITE;
        $setting = Setting::query()->forceCreate(['name' => Setting::SITE, 'value' => $saved, 'updated_at' => '2026-10-13 23:13:33']);

        $this->migration()->up();

        $this->assertEquals(['deskripsi' => 'Deskripsi petugas.'] + Setting::INITIAL_SITE, Setting::site());
        $this->assertSame('2026-10-13 23:13:33', $setting->refresh()->updated_at->toDateTimeString());

        $this->migration()->down();

        $this->assertEquals($saved, Setting::site());
    }

    #[TestWith(['© 2026 Samsat Kota Kupang'])]
    #[TestWith([''])]
    public function test_leaves_a_line_an_administrator_wrote(string $line): void
    {
        Setting::query()->forceCreate(['name' => Setting::SITE, 'value' => ['hakCipta' => $line] + Setting::INITIAL_SITE]);

        $this->migration()->up();

        $this->assertSame($line, Setting::site()['hakCipta']);
    }

    public function test_saves_nothing_while_the_site_document_was_never_saved(): void
    {
        $this->migration()->up();

        $this->assertDatabaseMissing('settings', ['name' => Setting::SITE]);
        $this->assertStringStartsWith('© 2027 ', Setting::site()['hakCipta']);
    }

    /**
     * Login Pegawai and Aktivasi write the line themselves, without the
     * portal's footer that follows Pengaturan Situs.
     */
    public function test_writes_one_copyright_year_on_every_page(): void
    {
        $years = [];
        foreach (File::allFiles(resource_path('views')) as $file) {
            preg_match_all('/© (\d{4})/u', $file->getContents(), $matches);
            $years = [...$years, ...$matches[1]];
        }

        $this->assertGreaterThan(20, count($years));
        $this->assertSame(['2027'], array_values(array_unique($years)));
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2027_01_02_102748_update_copyright_year_in_site_settings.php');
    }
}
