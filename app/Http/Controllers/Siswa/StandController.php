<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Stand;
use Illuminate\Http\Request;

class StandController extends Controller
{
    public function index(Request $request)
    {
        $selectedStandId = $request->query('stand'); // Get 'stand' from URL
        $search = $request->query('q');

        $stands = Stand::all();

        // If no stand is selected, default to the first one so menus are always per stand
        if (!$selectedStandId && $stands->isNotEmpty()) {
            $selectedStandId = $stands->first()->id;
        }

        $menus = Menu::query();

        if ($selectedStandId) {
            $menus->where('stand_id', $selectedStandId);
        }

        if ($search) {
            $menus->where('name', 'like', '%' . $search . '%');
        }

        $menus = $menus->where('status', 'available')->latest()->get();

        return view('siswa.stands.index', compact('menus', 'stands', 'selectedStandId', 'search'));
    }
}
