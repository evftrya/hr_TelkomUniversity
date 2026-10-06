<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RefWorkPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
<<<<<<< HEAD
        // DB::table('ref_work_positions')->insert([
        //     [
        //         'position_name' => 'Fakultas',
        //         'singkatan' => 'FAK',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'position_name' => 'Prodi',
        //         'singkatan' => 'PRD',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
=======
        DB::table('Ref_work_positions')->insert([
            [
                'position_name' => 'Fakultas',
                'singkatan' => 'FAK',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'position_name' => 'Prodi',
                'singkatan' => 'PRD',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
>>>>>>> 2a0fb4d68bec001f6006d5d9d457a631778c7791
    }
}
