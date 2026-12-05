<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategoris';

    protected $fillable = [
        'user_id',
        'nama',
        'jenis', // 'pemasukan' atau 'pengeluaran'
    ];

    // Relasi: Satu kategori dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}