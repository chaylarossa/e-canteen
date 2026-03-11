<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjual = Auth::user();
        if (!$penjual || !$penjual->stand_id) {
            abort(403, 'Akses ditolak.');
        }

        $categories = Category::where('stand_id', $penjual->stand_id)
            ->withCount('menus')
            ->orderBy('name')
            ->paginate(10);

        return view('penjual.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penjual.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $penjual = Auth::user();
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->where(function ($query) use ($penjual) {
                    return $query->where('stand_id', $penjual->stand_id);
                }),
            ],
        ]);

        Category::create([
            'stand_id' => $penjual->stand_id,
            'name' => $request->name,
        ]);

        return redirect()->route('penjual.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $penjual = Auth::user();
        if ($category->stand_id !== $penjual->stand_id) {
            abort(403);
        }

        return view('penjual.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $penjual = Auth::user();
        if ($category->stand_id !== $penjual->stand_id) {
            abort(403);
        }

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->where(function ($query) use ($penjual) {
                    return $query->where('stand_id', $penjual->stand_id);
                })->ignore($category->id),
            ],
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('penjual.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $penjual = Auth::user();
        if ($category->stand_id !== $penjual->stand_id) {
            abort(403);
        }

        $category->delete();

        return redirect()->route('penjual.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
