<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Gives PINTU its final logo (B1 Ruang, D-104) in the Aplikasi & Situs list,
 * whose rows keep the address of the logo that came with the first list. The
 * new file has its own name because browsers and the domain's edge keep
 * images by address. A logo staff uploaded or removed is left as it is.
 */
return new class extends Migration
{
    private const string OLD_LOGO = 'assets/img/aplikasi/pintu-240.webp';

    private const string NEW_LOGO = 'assets/img/aplikasi/pintu-b1-240.webp';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('agency_apps')->where('logo', self::OLD_LOGO)->update(['logo' => self::NEW_LOGO]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('agency_apps')->where('logo', self::NEW_LOGO)->update(['logo' => self::OLD_LOGO]);
    }
};
