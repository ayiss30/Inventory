@extends('layouts.app')

@section('content')

<div class="card p-4">

<h4>Edit Kategori</h4>

<form method="POST" action="/categories/update/{{ $category->id }}">
    @csrf
    <input type="text" name="name" value="{{ $category->name }}" class="form-control mb-3">
    <button class="btn btn-custom">Update</button>
</form>

</div>

@endsection