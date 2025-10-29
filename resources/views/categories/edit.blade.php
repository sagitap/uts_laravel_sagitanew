@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container col-md-6 mt-4">
    <div class="card shadow-lg p-4 rounded-4">
        <h4 class="text-center mb-3" style="color:#cc0077;">✏ Edit Kategori</h4>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="fw-bold" style="color:#d63384;">Nama Kategori</label>
            <input type="text" name="name" class="form-control mb-3" value="{{ $category->name }}" required>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">✅ Update</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">⬅ Kembali</a>
            </div>

        </form>
    </div>
</div>
@endsection
