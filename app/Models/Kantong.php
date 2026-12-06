<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kantong extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kantongs';

    protected $fillable = [
        'user_id',
        'nama',
        'saldo',
    ];

    protected function casts(): array
    {
        return [
            'saldo' => 'decimal:2',
        ];
    }

    // Relasi: Satu kantong dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}