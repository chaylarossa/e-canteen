<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Stand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::with(['stand', 'category'])->latest()->paginate(10);
        return view('admin.foods.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $stands = Stand::all();
        return view('admin.foods.create', compact('categories', 'stands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stand_id' => 'required|exists:stands,id',
            'category_id' => 'required|exists:categories,id', // or just use type if not migrated fully
            'description' => 'nullable|string',
            'status' => 'required|in:tersedia,habis',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle Photo Upload
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        // Backward compatibility for type column if needed
        $category = Category::find($request->category_id);
        $data['type'] = $category ? $category->name : 'Other';

        Menu::create($data);

        return redirect()->route('admin.foods.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu) // Note: route parameter is likely 'food' but typehint works if binding correct
    {
        return view('admin.foods.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        $categories = Category::all();
        $stands = Stand::all();
        return view('admin.foods.edit', compact('menu', 'categories', 'stands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stand_id' => 'required|exists:stands,id',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|in:tersedia,habis',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($menu->photo) {
                Storage::disk('public')->delete($menu->photo);
            }
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        // Update type for legacy
        $category = Category::find($request->category_id);
        $data['type'] = $category ? $category->name : $menu->type;

        $menu->update($data);

        return redirect()->route('admin.foods.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        if ($menu->photo) {
            Storage::disk('public')->delete($menu->photo);
        }
        
        $menu->delete();
        return redirect()->route('admin.foods.index')->with('success', 'Menu berhasil dihapus.');
    }
}
