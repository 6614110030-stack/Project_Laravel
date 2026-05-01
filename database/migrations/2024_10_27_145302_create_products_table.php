<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // รหัสสินค้าที่ไม่ซ้ำกัน
            $table->string('name'); // ชื่อสินค้า
            $table->text('description')->nullable(); // คำอธิบายสินค้า
            $table->decimal('price', 8, 2); // ราคาสินค้า
            $table->integer('stock'); // จำนวนสินค้าคงคลัง
            $table->timestamps(); // วันที่สร้างและอัปเดต
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
