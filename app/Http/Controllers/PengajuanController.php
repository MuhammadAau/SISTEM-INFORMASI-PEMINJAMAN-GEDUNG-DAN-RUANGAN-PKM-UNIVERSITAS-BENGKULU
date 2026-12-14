<?php

namespace App\Http\Controllers;

use App\Models\CPeminjaman;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengajuan = CPeminjaman::with(['user', 'fasilitas'])->where('s_peminjaman', 'diajukan')->get();
        return view('pengajuan.index', compact('pengajuan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Temukan pengajuan peminjaman berdasarkan ID
        $cpeminjaman = CPeminjaman::findOrFail($id);
    
        // Validasi input status
        $request->validate([
            'status' => 'required|in:digunakan,ditolak',
        ]);
    
        // Cek status yang dipilih
        if ($request->status == 'digunakan') {
            // Update status pengajuan peminjaman
            $cpeminjaman->s_peminjaman = 'digunakan';
            
            // Update status fasilitas yang dipinjam
            $fasilitas = $cpeminjaman->fasilitas; // Ambil fasilitas yang dipinjam
            $fasilitas->status = 'Dipinjam'; // Ubah status fasilitas menjadi "Dipinjam"
            $fasilitas->save();  // Simpan perubahan status fasilitas
        } else {
            // Jika status ditolak, tidak ada perubahan pada status fasilitas
            $cpeminjaman->s_peminjaman = 'ditolak';
        }
    
        // Simpan perubahan pada pengajuan peminjaman
        $cpeminjaman->save();
    
        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }
    
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
