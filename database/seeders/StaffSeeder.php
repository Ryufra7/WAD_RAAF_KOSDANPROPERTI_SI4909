<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('staff_kos')->updateOrInsert(
            ['nama' => 'Mei'],
            [
                'hp' => '081234',
                'area' => 'Lantai 1',
                'tugas' => 'Membersihkan kamar'
            ]
        );

        DB::table('staff_kos')->updateOrInsert(
            ['nama' => 'Cay'],
            [
                'hp' => '082345',
                'area' => 'Lantai 2',
                'tugas' => 'Membersihkan lorong'
            ]
        );

        DB::table('staff_kos')->updateOrInsert(
            ['nama' => 'Yaya'],
            [
                'hp' => '083456',
                'area' => 'Dapur',
                'tugas' => 'Membersihkan dapur'
            ]
        );
    }
}
