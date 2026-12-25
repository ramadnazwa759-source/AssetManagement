<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            // Hapus foreign key lokasi yang lama
            $table->dropForeign(['id_lokasi']);
        });

        Schema::table('aset', function (Blueprint $table) {
            // Izinkan aset tetap tersimpan tanpa referensi lokasi
            $table->string('id_lokasi', 25)->nullable()->change();

            // Lokasi yang dihapus tidak akan menghapus data aset
            $table->foreign('id_lokasi')
                ->references('id_lokasi')
                ->on('lokasi_aset')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            // Hapus foreign key baru
            $table->dropForeign(['id_lokasi']);
        });

        Schema::table('aset', function (Blueprint $table) {
            // Kembalikan relasi lama
            $table->string('id_lokasi', 25)->nullable(false)->change();

            $table->foreign('id_lokasi')
                ->references('id_lokasi')
                ->on('lokasi_aset')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
