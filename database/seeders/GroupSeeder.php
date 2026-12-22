<?php

namespace Database\Seeders;

use App\Models\Groups;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Groups::create(['name' => 'Super Admin', 'description' => 'Kelompok yang mempunyai akases penuh seluruh bagian aplikasi']);
        Groups::create(['name' => 'Non Member', 'description' => 'Kelompok User yang belum membayar membership']);
        Groups::create(['name' => 'Trial', 'description' => 'Kelompok user yang baru masuk dan belum membayar membership dan dalam masa percobaan']);
        Groups::create(['name' => 'Personal', 'description' => 'Kelompok User yang membayar tipe perorangan 350rb']);
        Groups::create(['name' => 'Premium', 'description' => 'Kelompok User yang membayar tipe Premium 1200rb']);
        Groups::create(['name' => 'Corporate', 'description' => 'Kelompok User yang membayar tipe Corporate 2000rb']);
        Groups::create(['name' => 'GMT', 'description' => 'Kelompok User yang berada di GMT']);
    }
}
