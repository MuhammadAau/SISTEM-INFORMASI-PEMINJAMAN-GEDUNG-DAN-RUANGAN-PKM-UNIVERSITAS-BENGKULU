<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CPeminjaman extends Model
{
    use HasFactory;

    // Nama tabel yang sesuai dengan migrasi
    protected $table = 'cpeminjaman';

    // Kolom yang dapat diisi
    protected $fillable = [
        'fasilitas_id',
        'user_id',
        'borrow_date',
        'return_date',
        's_peminjaman',
        'keperluan',
    ];

    // Relasi ke model Fasilitas
    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class);
    }

    // Relasi ke model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Scope untuk mendapatkan peminjaman yang sedang digunakan

}
