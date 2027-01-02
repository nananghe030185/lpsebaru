<?php

namespace Database\Seeders;

use App\Models\Groups;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        

        $this->call(KlpdSeeder::class);
        $this->call(LpseSeeder::class);
        $this->call(GroupSeeder::class);
        $this->call(SatkerSeeder1::class);
        $this->call(SatkerSeeder2::class);
        $this->call(SatkerSeeder3::class);
        $this->call(SatkerSeeder4::class);
        $this->call(SatkerSeeder5::class);
        // $this->call(SatkerSeeder::class);
        $this->call(PengaturanSeeder::class);
        $this->call(SirupSeeder::class);

        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'status' => true,
            'group_id' => 1, // Assuming group_id 1 exists
            'system_reserve' => 1
        ]);
        DB::statement('
        CREATE EXTENSION IF NOT EXISTS pg_trgm
        ');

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
