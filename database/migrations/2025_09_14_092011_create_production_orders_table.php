<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Membuat tabel 'production_orders'
        Schema::create('production_orders', function (Blueprint $table) {
            // Kolom id sebagai primary key auto-increment (setara dengan: INT AUTO_INCREMENT PRIMARY KEY)
            $table->id();

            // Kolom untuk data produksi
            $table->date('basic_start_date')->nullable();
            $table->string('order_number')->nullable()->comment('Nomor Order');
            $table->string('order_type', 100)->nullable();
            $table->string('production_supervisor')->nullable();
            $table->string('material_code')->nullable();
            $table->string('plant_code', 100)->nullable();
            $table->string('production_version', 50)->nullable();

            // Kolom numerik untuk kuantitas menggunakan tipe data decimal
            $table->decimal('order_quantity', 18, 4)->nullable();
            $table->decimal('delivered_quantity', 18, 4)->nullable();
            $table->decimal('confirmed_yield_quantity', 18, 4)->nullable();

            // Kolom status dan unit
            $table->string('unit_of_measure', 50)->nullable();
            $table->string('system_status', 100)->nullable();

            // Kolom untuk mencatat masalah/trouble
            $table->string('trouble_category')->nullable();
            $table->text('trouble_description')->nullable();

            // Kolom created_at dan updated_at secara otomatis
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Menghapus tabel 'production_orders' jika migrasi di-rollback
        Schema::dropIfExists('production_orders');
    }
};
