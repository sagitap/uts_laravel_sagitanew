@extends('layouts.app')

@section('title','Tambah Kategori')

@section('content')
<div class="container col-md-6 mt-4">

    <div class="p-3 rounded-3 text-center mb-4"
         style="background: linear-gradient(to right, #ff77c3, #ff9ad0);
                color:white; font-size:22px; font-weight:700;">
        ➕ Tambah Kategori
    </div>

    <div class="card shadow-lg p-4 rounded-4">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <label class="fw-bold" style="color:#d63384;">Nama Kategori</label>
            <input type="text" name="name" placeholder="Masukkan nama kategori"
                   class="form-control mb-3" required>

            <div class="text-center">
                <button type="submit" class="btn px-4"
                        style="background:#ff4fa3; color:white; font-weight:600; border-radius:10px;">
                    ✅ Simpan
                </button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary"
                   style="border-radius:10px;">⬅ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
