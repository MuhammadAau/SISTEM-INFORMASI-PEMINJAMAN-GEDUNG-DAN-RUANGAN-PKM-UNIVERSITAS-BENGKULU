<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CPeminjaman;

class CPeminjamanController extends Controller
{
    public function index()
    {
        // Ambil data peminjaman beserta relasi fasilitas dan user
        $cpeminjaman = CPeminjaman::with(['fasilitas', 'user'])->get();

        // Kembalikan view dengan data peminjaman
        return view('cpeminjaman.index', compact('cpeminjaman'));
    }

    public function update(Request $request, $id)
    {
        // Temukan data peminjaman berdasarkan id
        $peminjaman = CPeminjaman::findOrFail($id);
    
        // Validasi status peminjaman yang ingin diubah
        $request->validate([
            'status' => 'required|in:digunakan,ditolak,dikembalikan',
        ]);
    
        if ($request->status == 'digunakan') {
            // Pastikan fasilitas tidak sudah digunakan di tanggal yang sama
            $isConflict = CPeminjaman::where('fasilitas_id', $peminjaman->fasilitas_id)
                ->where('borrow_date', $peminjaman->borrow_date)
                ->where('s_peminjaman', 'digunakan')
                ->exists();
    
            if ($isConflict) {
                return back()->withErrors([
                    'status' => 'Fasilitas sudah digunakan pada tanggal ini.',
                ]);
            }
        }
    
        // Update status peminjaman
        $peminjaman->s_peminjaman = $request->status;
        $peminjaman->save();
    
        // Update status fasilitas jika peminjaman diterima
        if ($request->status == 'digunakan') {
            $peminjaman->fasilitas->status = 'Dipinjam';
            $peminjaman->fasilitas->save();
        } elseif ($request->status == 'dikembalikan') {
            $peminjaman->fasilitas->status = 'Tersedia';
            $peminjaman->fasilitas->save();
        }
    
        // Redirect kembali dengan pesan sukses
        return redirect()->route('pengajuan.index')->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    public function store(Request $request)
{
    // Validasi file yang diupload
    $request->validate([
        'file' => 'required|file|mimes:pdf|max:10240', // validasi file (misalnya PDF dengan ukuran maksimal 10MB)
    ]);

    // Cek apakah ada file yang diunggah
    if ($request->hasFile('file')) {
        // Ambil file yang diunggah
        $file = $request->file('file');
        
        // Simpan file ke storage/public/keperluan
        $filePath = $file->store('keperluan', 'public');

        // Simpan data peminjaman dan file_path ke database
        CPeminjaman::create([
            'keperluan' => $filePath,
            // Misalnya data lainnya:
            'fasilitas_id' => $request->fasilitas_id, // contoh, pastikan ada input fasilitas_id pada form
            'user_id' => $request->user_id,           // contoh, pastikan ada input user_id pada form
            'borrow_date' => $request->borrow_date,   // contoh, pastikan ada input borrow_date pada form
            'return_date' => $request->return_date,   // contoh, pastikan ada input return_date pada form
            's_peminjaman' => 'digunakan',            // bisa disesuaikan
        ]);
    }

    // Kembali ke halaman sebelumnya dengan pesan sukses
    return back()->with('success', 'File berhasil diunggah!');
}


}
