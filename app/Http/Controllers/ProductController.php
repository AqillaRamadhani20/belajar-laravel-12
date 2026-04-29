<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function get_product()
    {
        // Data simulasi (Video #5)
        $data_toko = [
            'nama_toko' => 'AQIL GANTENG',
            'alamat'    => 'Perak sebelah omahe amad',
            'type'      => 'Toko Kelontong'
        ];

        return view('pages.product', compact('data_toko'));
    }

    public function tambahProduct()
    {
        return view('pages.add_product');
    }
}