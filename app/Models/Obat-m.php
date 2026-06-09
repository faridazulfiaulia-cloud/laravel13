<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    /**
     * Karena nama tabel di migration kamu menggunakan awalan underscore (`_obat`),
     * kita wajib mendeklarasikannya di sini agar Laravel tidak otomatis mencari tabel bernama `obats`.
     */
    protected $table = '_obat';

    /**
     * Kolom-kolom yang diizinkan untuk diisi secara massal (Mass Assignment)
     */
    protected $fillable = [
        'nama_obat',
        'jumlah_obat',
        'tanggal_order',
        'estimasi_tiba',
        'status',
    ];
}