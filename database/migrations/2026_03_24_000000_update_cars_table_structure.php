<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('cars', function (Blueprint $table) {
            // 1. Đổi tên cột make thành description
            $table->renameColumn('make', 'description');

            // 2. Thêm cột image (nullable để tránh lỗi dữ liệu cũ chưa có ảnh)
            $table->string('image')->nullable()->after('model');
        });
    }

    public function down()
    {
        Schema::table('cars', function (Blueprint $table) {
            // Hoàn tác lại các thay đổi nếu rollback
            $table->renameColumn('description', 'make');
            $table->dropColumn('image');
        });
    }
};