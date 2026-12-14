<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fasilitas;
use App\Models\Cpeminjaman;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan halaman daftar fasilitas.
     */
    public function index()
    {
        $fasilitas = Fasilitas::all();
        return view('ppeminjman.index', compact('fasilitas'));
    }

    /**
     * Menyimpan pengajuan peminjaman.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'fasilitas_id' => 'required|exists:fasilitas,id',
            'tanggal' => 'required|date',
            'keperluan' => 'required|file|mimes:pdf|max:2048',
        ]);

        // Upload file keperluan
        $keperluanPath = $request->file('keperluan')->store('keperluan', 'public');

        // Simpan data ke tabel cpeminjaman
        Cpeminjaman::create([
            'fasilitas_id' => $request->fasilitas_id,
            'user_id' => Auth::id(),
            'borrow_date' => $request->tanggal,
            's_peminjaman' => 'diajukan',
            'keperluan' => $keperluanPath,
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('ppeminjman.index')->with('success', 'Pengajuan peminjaman berhasil diajukan.');
    }
    public function cekKetersediaan(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'fasilitas_id' => 'required|exists:fasilitas,id',
    ]);

    $tanggal = $request->tanggal;
    $fasilitasId = $request->fasilitas_id;

    // Periksa apakah fasilitas tersedia pada tanggal tersebut
    $tersedia = Cpeminjaman::where('fasilitas_id', $fasilitasId)
        ->where('borrow_date', $tanggal)
        ->whereIn('s_peminjaman', ['diajukan', 'digunakan'])
        ->doesntExist();

    return response()->json(['tersedia' => $tersedia]);
}

}
