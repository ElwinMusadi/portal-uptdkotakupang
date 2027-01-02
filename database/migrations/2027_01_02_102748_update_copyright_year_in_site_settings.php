<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The footer's copyright year becomes 2027. Pengaturan Situs keeps the whole
 * line once it is saved, and the portal shows that instead of its HTML, so a
 * saved document still carrying the text it started with follows the new one.
 * A line an administrator wrote stays, and so does the document's time.
 */
return new class extends Migration
{
    private const string LINE_2026 = '© 2026 UPTD Pendapatan Daerah Wilayah Kota Kupang · BPAD Provinsi NTT';

    private const string LINE_2027 = '© 2027 UPTD Pendapatan Daerah Wilayah Kota Kupang · BPAD Provinsi NTT';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->replace(self::LINE_2026, self::LINE_2027);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->replace(self::LINE_2027, self::LINE_2026);
    }

    private function replace(string $from, string $to): void
    {
        $site = DB::table('settings')->where('name', 'situs')->first();
        $value = $site === null ? null : json_decode($site->value, true);
        if (($value['hakCipta'] ?? null) !== $from) {
            return;
        }

        $value['hakCipta'] = $to;
        DB::table('settings')->where('name', 'situs')->update(['value' => json_encode($value)]);
    }
};
