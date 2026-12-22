<?php

namespace Database\Seeders;

use App\Models\Groups;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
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
    }
}
