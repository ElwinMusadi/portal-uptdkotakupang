<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Removing the rows of Data Potensi replaced or deleted in the order of their
 * ids (D-103). The first delete by import, a thousand rows at a time in the
 * order of an index on the place, read rows scattered over hundreds of
 * megabytes, so the 512 MiB production database took longer than a request
 * may. An import's rows arrive in the file's order, so their ids follow one
 * another: "hapus_dari" is the next id still to remove and "hapus_sampai"
 * the import's last id, both found once when its removal starts.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('potential_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('hapus_dari')->nullable();
            $table->unsignedBigInteger('hapus_sampai')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('potential_imports', function (Blueprint $table) {
            $table->dropColumn(['hapus_dari', 'hapus_sampai']);
        });
    }
};
