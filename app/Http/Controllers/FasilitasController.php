<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\CPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data fasilitas
        $fasilitas = Fasilitas::all();

        // $fasilitas = Fasilitas::with(['cpeminjaman' => function ($query) {
        //     $query->sedangDigunakan();
        // }])->get();
        return view('fasilitas.index', compact('fasilitas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'type' => 'required|in:Gedung,Ruangan',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'required|string', // Akan disimpan sebagai JSON
            'condition' => 'required|in:Baik,Rusak',
            'status' => 'required|in:Tersedia,Dipinjam',
        ]);

        // Simpan gambar jika ada
        $imagePath = $request->file('image') 
            ? $request->file('image')->store('fasilitas', 'public') 
            : null;

        // Tambahkan data ke tabel
        Fasilitas::create([
            'image' => $imagePath,
            'type' => $request->type,
            'name' => $request->name,
            'capacity' => $request->capacity,
            'facilities' => json_encode(explode(',', $request->facilities)), // Simpan fasilitas sebagai JSON array
            'condition' => $request->condition,
            'status' => $request->status,
        ]);

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        // Validasi data input
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'type' => 'required|in:Gedung,Ruangan',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'required|string', // Akan disimpan sebagai JSON
            'condition' => 'required|in:Baik,Rusak',
            'status' => 'required|in:Tersedia,Dipinjam',
        ]);

        // Perbarui gambar jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage
            if ($fasilitas->image) {
                Storage::disk('public')->delete($fasilitas->image);
            }
            $fasilitas->image = $request->file('image')->store('fasilitas', 'public');
        }

        // Perbarui data di tabel
        $fasilitas->update([
            'type' => $request->type,
            'name' => $request->name,
            'capacity' => $request->capacity,
            'facilities' => json_encode(explode(',', $request->facilities)), // Simpan fasilitas sebagai JSON array
            'condition' => $request->condition,
            'status' => $request->status,
        ]);

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        // Hapus gambar jika ada
        if ($fasilitas->image) {
            Storage::disk('public')->delete($fasilitas->image);
        }

        // Hapus data dari tabel
        $fasilitas->delete();

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    public function dashboard()
    {
        $totalGedung = DB::table('fasilitas')->where('type', 'Gedung')->count();
        $totalRuangan = DB::table('fasilitas')->where('type', 'Ruangan')->count();

        $totalpeminjaman = DB::table('cpeminjaman')->count();
    
        // Ambil data role counts
        $roleCounts = DB::table('users')
            ->select('role', DB::raw('count(*) as count'))
            ->groupBy('role')
            ->get();
    
        return view('dashboard', compact('totalGedung', 'totalRuangan', 'roleCounts', 'totalpeminjaman'));
    }
    public function show($id)
    {
        $facility = Fasilitas::findOrFail($id);
        $usages = CPeminjaman::where('facility_id', $id)->pluck('borrow_date');

        return response()->json([
            'facility' => $facility,
            'usages' => $usages
        ]);
    }
}
