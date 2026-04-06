<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::table('mfs')->insert([
            ['mf_name' => 'HONDA'],
            ['mf_name' => 'TOYOTA'],
            ['mf_name' => 'MITSUBISHI'],
            ['mf_name' => 'BMW'],
            ['mf_name' => 'VINFAST'],
            ['mf_name' => 'SUZUKI'],
        ]);
    }
}
