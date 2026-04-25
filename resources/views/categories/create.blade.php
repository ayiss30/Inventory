@extends('layouts.app')

@section('content')

<div class="card p-4">

<h4>Tambah Kategori</h4>

<form method="POST" action="/categories/store">
    @csrf
    <input type="text" name="name" class="form-control mb-3" placeholder="Nama kategori">
    <button class="btn btn-custom">Simpan</button>
</form>

</div>

@endsection