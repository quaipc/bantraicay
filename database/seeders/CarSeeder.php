<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 10 bản ghi mẫu với factory.
        Car::factory()->count(10)->create();

        // Thêm dữ liệu tĩnh (nếu cần) như ví dụ:
        // Car::create([
        //     'make' => 'Toyota',
        //     'model' => 'Corolla',
        //     'produced_on' => '2018-01-01',
        // ]);
    }
}
