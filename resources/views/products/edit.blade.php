@extends('layouts.app')

@section('content')

<div class="card card-custom p-4 bg-white">

<h4>✏️ Edit Produk</h4>

<form method="POST" action="/products/update/{{ $product->id }}">
    @csrf

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ $product->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" value="{{ $product->price }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">
    </div>



    <button class="btn btn-custom">Update</button>
    <a href="/products" class="btn btn-secondary">Kembali</a>

</form>

</div>

@endsection