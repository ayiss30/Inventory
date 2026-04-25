@extends('layouts.app')

@section('content')

<div class="card card-custom p-4 bg-white">

<h4>📂 Kategori</h4>

<a href="/categories/create" class="btn btn-custom mb-3">+ Tambah</a>

<table class="table">
<tr>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

@foreach($categories as $c)
<tr>
    <td>{{ $c->name }}</td>
    <td>
        <a href="/categories/edit/{{ $c->id }}" class="btn btn-warning btn-sm">Edit</a>
        <a href="/categories/delete/{{ $c->id }}" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
@endforeach

</table>

</div>

@endsection