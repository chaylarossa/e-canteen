<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('stand_id')->constrained('stands');
            $table->enum('pickup_session', ['istirahat_1', 'istirahat_2']);
            $table->enum('payment_method', ['saldo', 'cash']);
            $table->enum('payment_status', ['pending', 'paid'])->default('pending');
            $table->enum('order_status', ['menunggu', 'sedang_disiapkan', 'siap_diambil', 'selesai', 'expired'])->default('menunggu');
            $table->decimal('total_price', 14, 2);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['stand_id', 'pickup_session']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
