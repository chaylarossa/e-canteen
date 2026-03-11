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
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('stand_id')->nullable()->after('id')->constrained('stands')->onDelete('cascade');
            
            // Drop global unique constraint on name if exists
            try {
                $table->dropUnique('categories_name_unique');
            } catch (\Exception $e) {
                // If index name is different or doesn't exist, ignore
            }
            
            // Add unique constraint per stand
            $table->unique(['stand_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['stand_id']);
            $table->dropUnique(['stand_id', 'name']);
            $table->dropColumn('stand_id');
            $table->unique('name');
        });
    }
};
