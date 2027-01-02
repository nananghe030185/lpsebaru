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
        Schema::table('blogs', function(Blueprint $table){
            $table->index(['title','content']);
        });
        Schema::table('fokus_lelangs', function(Blueprint $table){
            $table->index(['lelang_id']);
        });
        Schema::table('fokus_tenders', function(Blueprint $table){
            $table->index(['tender_id']);
        });
        Schema::table('inboxes', function(Blueprint $table){
            $table->index(['sender','message']);
        });
        Schema::table('klpdis', function(Blueprint $table){
            $table->index(['nama_klpdi']);
        });
        Schema::table('lelangs', function(Blueprint $table){
            $table->index(['kode_rup','lokasi','nama_paket','satuan_kerja']);
        });
        Schema::table('outboxes', function(Blueprint $table){
            $table->index(['recipient','message']);
        });
        Schema::table('penyedias', function(Blueprint $table){
            $table->index(['nama_perusahaan','alamat','email','telepon','handphone']);
        });
        Schema::table('satkers', function(Blueprint $table){
            $table->index(['kode_satker','nama_satker']);
        });
        Schema::table('sirups', function(Blueprint $table){
            $table->index(['nama_klpd_sirup']);
        });
        Schema::table('tender_keywords', function(Blueprint $table){
            $table->index(['tender_id']);
        });
        Schema::table('tenders', function(Blueprint $table){
            $table->index(['tender_id','nama_paket','kategori']);
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
