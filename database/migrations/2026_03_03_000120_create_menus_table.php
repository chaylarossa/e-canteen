<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stand_id')->constrained('stands');
            $table->string('name');
            $table->decimal('price', 14, 2);
            $table->string('photo')->nullable();
            $table->enum('status', ['available', 'out_of_stock'])->default('available');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['stand_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
