<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:tahap-tender')]
#[Description('Command description')]
class TahapTender extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // DB::statement('
        // CREATE EXTENSION IF NOT EXISTS pg_trgm
        // ');

        DB::table('tender_tahap_tender')->insert([
            [
                'name' => 'Pengumuman Prakualifikasi'
            ],
            [
                'name' => 'Download Dokumen Kualifikasi'
            ],
            [
                'name' => 'Penjelasan Dokumen Prakualifikasi'
            ],
            [
                'name' => 'Kirim Persyaratan Kualifikasi'
            ],
            [
                'name' => 'Evaluasi Dokumen Kualifikasi'
            ],
            [
                'name' => 'Pembuktian Kualifikasi'
            ],
            [
                'name' => 'Penetapan Hasil Kualifikasi'
            ],
            [
                'name' => 'Pengumuman Hasil Prakualifikasi'
            ],
            [
                'name' => 'Masa Sanggah Prakualifikasi'
            ],
            [
                'name' => 'Download Dokumen Pemilihan'
            ],
            [
                'name' => 'Pemberian Penjelasan'
            ],
            [
                'name' => 'Upload Dokumen Penawaran'
            ],
            [
                'name' => 'Pembukaan dan Evaluasi Penawaran File I: Administrasi dan Teknis'
            ],
            [
                'name' => 'Pengumuman Hasil Evaluasi Administrasi dan Teknis'
            ],
            [
                'name' => 'Pembukaan dan Evaluasi Penawaran File II: Harga'
            ],
            [
                'name' => 'Penetapan Pemenang'
            ],
            [
                'name' => 'Pengumuman Pemenang'
            ],
            [
                'name' => 'Masa Sanggah'
            ],
            [
                'name' => 'Klarifikasi dan Negosiasi Teknis dan Biaya'
            ],
            [
                'name' => 'Surat Penunjukan Penyedia Barang/Jasa'
            ],
            [
                'name' => 'Penandatanganan Kontrak'
            ],
            [
                'name' => 'Evaluasi Administrasi, Kualifikasi, Teknis, dan Harga'
            ],
            [
                'name' => 'Pembukaan dan Evaluasi Penawaran File I: Administrasi, Dokumen Kualifikasi, dan Teknis'
            ],
            [
                'name' => 'Pembukaan Dokumen Penawaran'
            ],
            [
                'name' => 'Pengumuman Pascakualifikasi'
            ],
            [
                'name' => 'Seleksi Batal'
            ],
            [
                'name' => 'Seleksi Gagal'
            ],
            [
                'name' => 'Tender Batal'
            ],
            [
                'name' => 'Tender Gagal'
            ],
            [
                'name' => 'Tender Sudah Selesai'
            ],
            [
                'name' => 'Tidak Ada Jadwal'
            ]            
        ]);
    }
}
