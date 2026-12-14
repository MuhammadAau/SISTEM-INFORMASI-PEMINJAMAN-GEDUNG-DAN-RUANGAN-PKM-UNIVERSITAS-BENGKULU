<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $fillable = [
        'image', 'type', 'name', 'capacity', 'facilities', 'condition', 'status',
    ];

    protected $casts = [
        'facilities' => 'array', // Menyimpan data sebagai array
    ];

    public function cpeminjamans()
    {
        return $this->hasMany(CPeminjaman::class);
    }
}
