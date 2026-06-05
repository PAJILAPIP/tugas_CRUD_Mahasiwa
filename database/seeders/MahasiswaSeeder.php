<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nim'      => '2411531008',
                'nama'     => 'Muhammad Fazil Afif',
                'jurusan'  => 'Informatika',
                'email'    => 'fazil@example.com',
                'no_hp'    => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'      => '2411531010',
                'nama'     => 'Rizan Oesvan',
                'jurusan'  => 'Informatika',
                'email'    => 'rizan@example.com',
                'no_hp'    => '082345678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'      => '2411532001',
                'nama'     => 'Imam Ramadhan',
                'jurusan'  => 'Informatika',
                'email'    => 'imam@example.com',
                'no_hp'    => '083456789012',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}