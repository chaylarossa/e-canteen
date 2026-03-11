<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user->stand_id) {
            abort(403, 'Anda belum memiliki stand.');
        }

        $menus = Menu::where('stand_id', $user->stand_id)->latest()->paginate(10);
        return view('penjual.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('stand_id', Auth::user()->stand_id)->orderBy('name')->get();
        return view('penjual.menus.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|in:available,out_of_stock',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'variations' => 'array',
            'variations.*.name' => 'nullable|string|max:100',
            'variations.*.price' => 'nullable|numeric|min:0',
            'variations.*.note' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        
        // Ensure category belongs to user's stand
        $category = Category::where('id', $request->category_id)
            ->where('stand_id', $user->stand_id)
            ->firstOrFail();

        $data = [
            'stand_id' => $user->stand_id,
            'category_id' => $category->id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
            'type' => 'makanan', // Default type, can be updated later if category has type
            'stock' => $request->stock,
            'variations' => $this->buildVariations($request),
        ];

        $data['photo'] = $this->compressAndStore($request->file('image'));

        Menu::create($data);

        $redirect = $request->input('redirect', 'index');
        if ($redirect === 'create') {
            return redirect()->route('penjual.menus.create')->with('success', 'Menu berhasil ditambahkan. Tambah menu lagi.');
        }

        return redirect()->route('penjual.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        if ($menu->stand_id != Auth::user()->stand_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('penjual.menus.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        if ($menu->stand_id != Auth::user()->stand_id) {
            abort(403, 'Unauthorized action.');
        }
        $categories = Category::where('stand_id', Auth::user()->stand_id)->orderBy('name')->get();
        return view('penjual.menus.edit', compact('menu', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        if ($menu->stand_id != Auth::user()->stand_id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|in:available,out_of_stock',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'variations' => 'array',
            'variations.*.name' => 'nullable|string|max:100',
            'variations.*.price' => 'nullable|numeric|min:0',
            'variations.*.note' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();

        // Ensure category belongs to user's stand
        $category = Category::where('id', $request->category_id)
            ->where('stand_id', $user->stand_id)
            ->firstOrFail();

        $data = [
            'category_id' => $category->id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
            'stock' => $request->stock,
            'variations' => $this->buildVariations($request),
        ];

        if ($request->hasFile('image')) {
            if ($menu->photo) {
                Storage::disk('public')->delete($menu->photo);
            }
            $data['photo'] = $this->compressAndStore($request->file('image'));
        }

        $menu->update($data);

        return redirect()->route('penjual.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        if ($menu->stand_id != Auth::user()->stand_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($menu->photo) {
            Storage::disk('public')->delete($menu->photo);
        }

        $menu->delete();

        return redirect()->route('penjual.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function buildVariations(Request $request): ?array
    {
        $variations = collect($request->input('variations', []))
            ->map(function ($row) {
                return [
                    'name' => trim($row['name'] ?? ''),
                    'price' => $row['price'] !== null && $row['price'] !== '' ? (float) $row['price'] : null,
                    'note' => trim($row['note'] ?? ''),
                ];
            })
            ->filter(fn ($row) => $row['name'] !== '')
            ->values()
            ->all();

        return empty($variations) ? null : $variations;
    }

    private function compressAndStore(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'menus/' . Str::uuid() . '.' . $extension;

        $imageData = @file_get_contents($file->getRealPath());
        $resource = $imageData ? @imagecreatefromstring($imageData) : null;

        if (!$resource) {
            return $file->store('menus', 'public');
        }

        $tempPath = sys_get_temp_dir() . '/' . Str::uuid() . '.' . $extension;

        switch ($extension) {
            case 'png':
                imagepng($resource, $tempPath, 8);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    imagewebp($resource, $tempPath, 80);
                    break;
                }
                // fallthrough to jpeg if webp not supported
            default:
                imagejpeg($resource, $tempPath, 80);
                break;
        }

        imagedestroy($resource);

        Storage::disk('public')->put($filename, file_get_contents($tempPath));
        @unlink($tempPath);

        return $filename;
    }
}
