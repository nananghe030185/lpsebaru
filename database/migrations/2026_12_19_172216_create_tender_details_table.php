<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tender_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('tender_id');
            $table->string('uraian_singkat_pekerjaan', 500)->nullable();
            $table->string('satuan_kerja')->nullable();
            $table->boolean('oap')->default(false);
            $table->double('pagu')->default(0);
            $table->string('jenis_kontrak')->nullable();
            $table->string('lokasi_pekerjaan',500)->nullable();
            $table->string('kualifikasi_usaha')->nullable();
            $table->integer('peserta_tender')->default(0);
            $table->timestamp('mulai')->nullable();
            $table->timestamp('sampai')->nullable();
            $table->string('pemenang')->nullable();
            $table->string('alamat_pemenang')->nullable();
            $table->double('harga_penawaran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tender_details');
    }
};
