<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_aset', function (Blueprint $table) {
            $table->id('id_riwayat');

            $table->string('kode_aset', 25);

            $table->string('jenis_aktivitas', 50);

            $table->dateTime('tanggal_aktivitas');

            $table->string('kondisi_sebelumnya', 30)->nullable();
            $table->string('kondisi_sesudahnya', 30)->nullable();

            $table->string('status_sebelumnya', 30)->nullable();
            $table->string('status_sesudahnya', 30)->nullable();

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('kode_aset')
                ->references('kode_aset')
                ->on('aset')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index(['kode_aset', 'tanggal_aktivitas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_aset');
    }
};