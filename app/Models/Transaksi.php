<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transaksis';

    protected $fillable = [
        'user_id',
        'kantong_id',
        'kategori_id',
        'jenis',
        'nominal',
        'tanggal_transaksi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tanggal_transaksi' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kantong()
    {
        return $this->belongsTo(Kantong::class)->withTrashed();
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class)->withTrashed();
    }
}