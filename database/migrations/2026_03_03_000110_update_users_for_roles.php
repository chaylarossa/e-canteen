<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['penjual', 'siswa'])->default('siswa')->after('password');
            $table->foreignId('stand_id')->nullable()->after('role')->constrained('stands');
            $table->decimal('balance', 14, 2)->default(0)->after('stand_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['stand_id']);
            $table->dropColumn(['role', 'stand_id', 'balance']);
        });
    }
};
