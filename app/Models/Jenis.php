<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;   // ← tambahkan
use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{
    use HasFactory;   // ← tambahkan

    protected $table = 'jenis';

    protected $fillable = [
        'user_id',
        'nama_jenis',
    ];

    public function produk()
    {
        return $this->hasMany(Produk::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}