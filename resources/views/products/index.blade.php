@extends('layouts.app')

@section('content')

<div class="card card-custom p-4 bg-white">

    <div class="d-flex justify-content-between mb-3 align-items-center">
    <h4>📦 Manajemen Produk</h4>

    <div>
        <a href="/categories" class="btn btn-secondary me-2">Kategori</a>
        <a href="/products/create" class="btn btn-custom">+ Tambah</a>
    </div>
</div>

    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stock</th>
                <th>Kategori</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>Rp {{ number_format($p->price) }}</td>
                <td>
                    <span class="badge bg-success">{{ $p->stock }}</span>
                </td>
                <td>{{ $p->category ?? '-' }}</td>
                <td>
                    <a href="/products/edit/{{ $p->id }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/products/delete/{{ $p->id }}" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection