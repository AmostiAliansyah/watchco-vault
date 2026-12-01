<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
    'merk_jam', 'tipe_jam', 'harga', 'stok', 'gambar',
    'movement', 'style', 'diameter', 'ref_number', 'gender', 
    'water_resistance', 'calibre', 'power_reserve', 'material', 
    'function', 'strap', 'dial'
    ];
}
