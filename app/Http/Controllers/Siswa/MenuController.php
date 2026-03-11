<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Stand;

class MenuController extends Controller
{
    public function show(Stand $stand)
    {
        $menus = $stand->menus()->where('status', 'available')->get();
        return view('siswa.menus.show', compact('stand', 'menus'));
    }
}
