<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Importing Data Potensi without long requests (D-103). An import that is
 * replaced, dropped or deleted is only marked "dihapus_pada" at once; its
 * rows are then removed a little at a time. The summary is counted part by
 * part while the rows arrive, each group found again by its "kunci".
 *
 * Imports other than the one shown now (e.g. the import left unfinished in
 * production on 2027-01-01 after the 504) are marked at once, so their rows
 * go the next time Pemetaan PKB is opened.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('potential_imports', function (Blueprint $table) {
            $table->timestamp('dihapus_pada')->nullable();
        });
        Schema::table('potential_summaries', function (Blueprint $table) {
            $table->char('kunci', 40)->nullable();
            $table->unique(['potential_import_id', 'kunci']);
        });

        $current = DB::table('potential_imports')->whereNotNull('selesai_pada')->orderByDesc('selesai_pada')->orderByDesc('id')->value('id');
        DB::table('potential_imports')
            ->when($current !== null, fn ($query) => $query->where('id', '!=', $current))
            ->update(['dihapus_pada' => now()]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('potential_summaries', function (Blueprint $table) {
            $table->dropUnique(['potential_import_id', 'kunci']);
            $table->dropColumn('kunci');
        });
        Schema::table('potential_imports', function (Blueprint $table) {
            $table->dropColumn('dihapus_pada');
        });
    }
};
