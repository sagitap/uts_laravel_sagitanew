@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<style>
    body {
        background-color: #ffe6f2 !important;
    }

    .card-custom {
        background: #fff;
        border-radius: 15px;
        border: none;
        transition: 0.3s ease-in-out;
    }

    .card-custom:hover {
        transform: translateY(-6px);
        box-shadow: 0px 10px 25px rgba(255, 105, 180, 0.3);
    }

    .card-header-custom {
        background-color: #ff99cc;
        color: white;
        font-weight: bold;
        border-radius: 15px 15px 0 0;
        text-align: center;
        font-size: 20px;
    }

    .btn-pink {
        background-color: #ff66b2;
        color: white;
        border-radius: 30px;
        padding: 10px 20px;
        border: none;
        transition: 0.3s;
    }

    .btn-pink:hover {
        background-color: #ff1a8c;
        box-shadow: 0px 8px 20px rgba(255, 26, 140, 0.4);
        transform: translateY(-3px);
    }

    .btn-secondary {
        border-radius: 30px;
    }

    label {
        font-weight: 600;
        color: #cc0066;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card card-custom shadow">
                <div class="card-header card-header-custom">
                    ➕ Tambah Buku Baru
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('books.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Judul Buku</label>
                            <input type="text" name="title" class="form-control" placeholder="Masukkan judul buku" required>
                        </div>

                        <div class="mb-3">
                            <label>ISBN</label>
                            <input type="text" name="isbn" class="form-control" placeholder="Masukkan nomor ISBN" required>
                        </div>

                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Penerbit</label>
                            <select name="publisher_id" class="form-control" required>
                                <option value="">-- Pilih Penerbit --</option>
                                @foreach($publishers as $publisher)
                                    <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                                @endforeach
                            </select>
                        </div>
<div class="mb-3">
    <label>Stok Buku</label>
    <input type="number" name="stock" class="form-control" placeholder="Masukkan jumlah stok" value="0" min="0" required>
</div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-pink">💾 Simpan</button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary ms-2">⬅ Kembali</a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
