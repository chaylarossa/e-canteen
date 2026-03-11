<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        // Get all menus with null category_id
        $menus = DB::table('menus')->whereNull('category_id')->get();

        foreach ($menus as $menu) {
            if (!$menu->stand_id) {
                continue;
            }

            // Fallback to 'Makanan' if type is missing, though database probably requires it? 
            // Previous migrations show type has default 'makanan', so it should be there.
            $type = $menu->type ?? 'makanan';

            $categoryName = match($type) {
                'makanan' => 'Makanan',
                'minuman' => 'Minuman',
                'jajanan' => 'Jajanan',
                default => ucfirst($type),
            };

            // Check if category exists for this stand
            $category = DB::table('categories')
                ->where('stand_id', $menu->stand_id)
                ->where('name', $categoryName)
                ->first();

            $categoryId = null;

            if ($category) {
                $categoryId = $category->id;
            } else {
                $categoryId = DB::table('categories')->insertGetId([
                    'stand_id' => $menu->stand_id,
                    'name' => $categoryName,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            DB::table('menus')
                ->where('id', $menu->id)
                ->update(['category_id' => $categoryId]);
        }
    }

    public function down(): void
    {
       // Optional: Set category_id back to null if needed
    }
};
