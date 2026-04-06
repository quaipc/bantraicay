<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Food;

// Clean all existing foods to make it match exactly the layout
Food::truncate();

// Create Mồng tơi
Food::create([
    'name' => 'Mồng tơi',
    'category' => 'Rau hữu cơ',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/mong_toi.png',
    'description' => 'Mồng tơi tươi sạch, hữu cơ.',
    'sodium' => '10mg',
    'fiber' => '2g',
    'vitamin_c' => '17mg'
]);
Food::create([
    'name' => 'Mồng tơi',
    'category' => 'Sản phẩm nổi bật',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/mong_toi.png',
    'description' => 'Mồng tơi tươi sạch, hữu cơ.',
    'sodium' => '10mg',
    'fiber' => '2g',
    'vitamin_c' => '17mg'
]);

// Bắp Cải
$categories = ['Rau hữu cơ', 'Thực phẩm khô', 'Sản phẩm nổi bật'];
foreach ($categories as $cat) {
    Food::create([
        'name' => 'Bắp cải',
        'category' => $cat,
        'price' => 15000,
        'original_price' => 20000,
        'image' => '/images/bap_cai.png',
        'description' => 'Bắp cải giòn ngon, 100% organic.',
        'sodium' => '5mg',
        'fiber' => '3g',
        'vitamin_c' => '25mg'
    ]);
}

// Nho Xanh
Food::create([
    'name' => 'Nho xanh',
    'category' => 'Hoa quả',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/nho_xanh.png',
    'description' => 'Nho xanh không hạt ngọt mát.',
    'sodium' => '2mg',
    'fiber' => '1g',
    'vitamin_c' => '5mg'
]);
Food::create([
    'name' => 'Nho xanh',
    'category' => 'Rau hữu cơ',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/nho_xanh.png',
    'description' => 'Nho xanh không hạt ngọt mát.',
    'sodium' => '2mg',
    'fiber' => '1g',
    'vitamin_c' => '5mg'
]);

// Dứa
Food::create([
    'name' => 'Dứa',
    'category' => 'Hoa quả',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/dua.png',
    'description' => 'Dứa thơm ngon gọt sẵn.',
    'sodium' => '1mg',
    'fiber' => '2g',
    'vitamin_c' => '40mg'
]);
Food::create([
    'name' => 'Dứa',
    'category' => 'Rau hữu cơ',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/dua.png',
    'description' => 'Dứa thơm ngon gọt sẵn.',
    'sodium' => '1mg',
    'fiber' => '2g',
    'vitamin_c' => '40mg'
]);

// Củ dền
Food::create([
    'name' => 'Củ dền',
    'category' => 'Rau hữu cơ',
    'price' => 12000,
    'original_price' => 15000,
    'image' => '/images/cu_den.png',
    'description' => 'Củ dền đỏ bổ máu hữu cơ.',
    'sodium' => '7mg',
    'fiber' => '3g',
    'vitamin_c' => '5mg'
]);

echo "Database successfully recreated with all layout matching data!";
