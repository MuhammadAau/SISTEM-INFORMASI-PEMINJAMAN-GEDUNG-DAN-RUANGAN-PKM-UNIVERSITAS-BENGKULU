<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CPeminjaman;

class HpeminjamController extends Controller
{
    // Menampilkan halaman riwayat peminjaman
    public function index()
    {
        $userId = auth()->id(); // Mendapatkan ID user yang sedang login
        $peminjaman = CPeminjaman::where('user_id', $userId)
            ->with('fasilitas')
            ->orderBy('borrow_date', 'desc')
            ->get();

        return view('Hpeminjam.index', compact('peminjaman'));
    }

    // Fungsi untuk mencetak data per baris

}

