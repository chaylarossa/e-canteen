<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Menu;
use App\Models\Stand;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $standId = $request->query('stand');
        $search = $request->query('q');

        $query = Menu::with('stand', 'category');

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($standId && $standId !== 'semua') {
            $query->where('stand_id', $standId);
        }

        // Only show available menus or handle status display in view
        // $query->where('status', 'tersedia'); // Optional: hide out of stock? Usually better to show as grayed out.

        $menus = $query->latest()->paginate(12)->withQueryString();
        $stands = Stand::all();

        return view('siswa.home', [
            'menus' => $menus,
            'stands' => $stands,
            'activeStand' => $standId ?? 'semua',
            'search' => $search,
        ]);
    }
}
