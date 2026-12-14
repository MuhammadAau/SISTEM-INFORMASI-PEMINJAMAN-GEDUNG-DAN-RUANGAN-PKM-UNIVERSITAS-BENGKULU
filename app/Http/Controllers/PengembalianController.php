<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cpeminjaman;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    /**
     * Menampilkan daftar pengajuan peminjaman yang dapat dikembalikan.
     */
    public function index()
    {
        // Data peminjaman yang statusnya "digunakan" atau "diajukan"
        $peminjaman = Cpeminjaman::with('fasilitas', 'user')
            ->where('user_id', Auth::id())
            ->whereIn('s_peminjaman', ['digunakan', 'diajukan'])
            ->get();
    
        return view('ppengembalian.index', compact('peminjaman'));
    }
    

    /**
     * Menyimpan pengajuan pengembalian.
     */
    public function store(Request $request)
    {
        // Temukan peminjaman berdasarkan id yang diberikan
        $peminjaman = CPeminjaman::findOrFail($request->peminjaman_id);
    
        // Pastikan hanya peminjaman yang sedang digunakan yang bisa dikembalikan
        if ($peminjaman->s_peminjaman != 'digunakan') {
            return redirect()->back()->with('error', 'Peminjaman tidak dapat dikembalikan.');
        }
    
        // Ubah status peminjaman menjadi 'dikembalikan'
        $peminjaman->s_peminjaman = 'selesai';
        $peminjaman->return_date = now();
        $peminjaman->save();
    
        // Ubah status fasilitas menjadi 'Tersedia'
        $fasilitas = $peminjaman->fasilitas;
        $fasilitas->status = 'Tersedia';
        $fasilitas->save();
    
        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Peminjaman berhasil dikembalikan.');
    }
}
