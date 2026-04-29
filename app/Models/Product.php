<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Konfigurasi Tabel (Video #6)
    protected $table = 'tabel_produk';
    protected $primaryKey = 'id_produk';
    
    // Keamanan Data
    protected $guarded = ['id_produk'];
}