@extends('layouts.app')

@section('content')

<div class="card card-custom p-4 bg-white">

<h4>➕ Tambah Produk</h4>

<form method="POST" action="/products/store">
    @csrf

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control">
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control">
    </div>


    <button class="btn btn-custom">Simpan</button>
    <a href="/products" class="btn btn-secondary">Kembali</a>

</form>

</div>

@endsection