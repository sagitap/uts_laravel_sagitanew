@extends('layouts.app')
@section('title', 'Daftar Buku')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>📚 Daftar Buku</h3>
    <form action="{{ route('books.index') }}" method="GET" class="d-flex mb-4">
    <input type="text" name="q" class="form-control me-2" placeholder="Cari buku.." value="{{ $q }}">
    <button class="btn btn-primary">Cari</button>
</form>

    <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku</a>
</div>


    <table class="table table-striped">
        <thead>
            <tr>
                <th>Judul</th>
                <th>ISBN</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->isbn }}</td>
                <td>{{ $book->category->name }}</td>
                <td>{{ $book->publisher->name }}</td>
                <td>{{ $book->year }}</td>
                <td>{{ $book->stock }}</td>
                <td>
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('books.destroy', $book->id) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">Tidak ada data buku</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $books->links() }}

</div>
@endsection
