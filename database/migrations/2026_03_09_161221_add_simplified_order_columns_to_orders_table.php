<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add columns for simplified order flow as requested
            // product_id is nullable because existing orders don't have it (they use order_items)
            $table->unsignedBigInteger('product_id')->nullable()->after('user_id'); 
            $table->string('nama_makanan')->nullable()->after('product_id');
            $table->decimal('qty', 14, 2)->nullable()->after('nama_makanan');
            $table->decimal('harga', 14, 2)->nullable()->after('qty');
            $table->decimal('total_harga', 14, 2)->nullable()->after('harga'); // Redundant with total_price but requested
            $table->string('pilihan_pesan')->nullable()->after('total_harga'); // istirahat_pertama, istirahat_kedua
            $table->string('status')->nullable()->default('pending')->after('pilihan_pesan'); // pending
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'product_id',
                'nama_makanan',
                'qty',
                'harga',
                'total_harga',
                'pilihan_pesan',
                'status'
            ]);
        });
    }
};
