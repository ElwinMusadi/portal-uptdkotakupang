<?php

namespace Tests\Feature;

use App\Models\AgencyApp;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PintuAppLogoMigrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_replaces_only_the_logo_that_came_with_the_first_list_and_back(): void
    {
        $app = AgencyApp::query()->where('nama', 'PINTU')->sole();
        $this->assertSame('assets/img/aplikasi/pintu-b1-240.webp', $app->logo);
        $this->assertFileExists(public_path($app->logo));
        $others = AgencyApp::query()->whereKeyNot($app->getKey())->pluck('logo', 'id')->all();

        $this->migration()->down();
        $this->assertSame('assets/img/aplikasi/pintu-240.webp', $app->refresh()->logo);

        $this->migration()->up();
        $this->assertSame('assets/img/aplikasi/pintu-b1-240.webp', $app->refresh()->logo);
        $this->assertSame($others, AgencyApp::query()->whereKeyNot($app->getKey())->pluck('logo', 'id')->all());
    }

    public function test_leaves_a_logo_staff_uploaded_or_removed(): void
    {
        $app = AgencyApp::query()->where('nama', 'PINTU')->sole();

        foreach (['https://bucket.test/aplikasi/2027/01/pintu.png', null] as $logo) {
            $app->update(['logo' => $logo]);

            $this->migration()->up();

            $this->assertSame($logo, $app->refresh()->logo);
        }
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2027_01_02_083841_update_pintu_logo_in_agency_apps_table.php');
    }
}
