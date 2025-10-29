@extends('layouts.app')

@section('title','Tambah Penerbit')

@section('content')
<div class="container col-md-6 mt-4">

    <div class="p-3 rounded-3 text-center mb-4"
         style="background: linear-gradient(to right, #ff77c3, #ff9ad0);
                color:white; font-size:22px; font-weight:700;">
        ➕ Tambah Penerbit
    </div>

    <div class="card shadow-lg p-4 rounded-4">
        <form action="{{ route('publishers.store') }}" method="POST">
            @csrf
           {{-- Nama Penerbit --}}
            <label class="fw-bold" style="color:#d63384;">Nama Penerbit</label>
            <input type="text" name="name" placeholder="Masukkan nama penerbit"
                   class="form-control mb-3" required>
            {{-- Alamat Penerbit (baru ditambahkan) --}}
            <label class="fw-bold" style="color:#d63384;">Alamat Penerbit</label>
            <textarea name="address" placeholder="Masukkan alamat penerbit"
                      class="form-control mb-4" rows="3" required></textarea>

            <div class="text-center">
                <button type="submit" class="btn px-4"
                        style="background:#ff4fa3; color:white; font-weight:600; border-radius:10px;">
                    ✅ Simpan
                </button>
                <a href="{{ route('publishers.index') }}" class="btn btn-secondary"
                   style="border-radius:10px;">⬅ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
