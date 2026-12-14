<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fasilitas;

class RoomController extends Controller
{
    public function index()
    {
        // Mengambil semua fasilitas
        $fasilitas = Fasilitas::all();
        return view('rooms.index', compact('fasilitas'));
    }
}

