@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">Daftar Produk</div>
    <div class="card-body">
        <div class="alert alert-primary">
            <strong>Nama Toko:</strong> {{ $data_toko['nama_toko'] }} <br>
            <strong>Alamat:</strong> {{ $data_toko['alamat'] }} <br>
            <strong>Tipe:</strong> {{ $data_toko['type'] }}
        </div>

        <hr>

        <a href="/product/tambah" class="btn btn-primary mb-3">Tambah Data</a>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Laptop ROG</td>
                    <td>25</td>
                    <td>Rp 15.000.000</td>
                    <td>
                        <button class="btn btn-warning btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection