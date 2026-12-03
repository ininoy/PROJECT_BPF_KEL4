<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_baju',
        'kategori',
        'harga',
        'stok',
        'gambar',
        'is_hot',
    ];
}