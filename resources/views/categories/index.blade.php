@extends('layouts.app')
@section('title','Kategori')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Kategori</h3>
  <form action="{{ route('categories.index') }}" method="GET" class="d-flex mb-4">
    <input type="text" name="q" class="form-control me-2" placeholder="Cari kategori..." value="{{ request('q') }}">
    <button class="btn btn-primary">Cari</button>
</form>

  <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
</div>
<form method="GET" class="mb-3">
  <div class="input-group">
   
</form>
<table class="table">
  <thead><tr><th>Nama</th><th>Aksi</th></tr></thead>
  <tbody>
    @forelse($categories as $c)
      <tr>
        <td>{{ $c->name }}</td>
        <td>
          <a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('categories.destroy', $c) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="2">Tidak ada kategori</td></tr>
    @endforelse
  </tbody>
</table>
<div class="d-flex justify-content-end">{{ $categories->links() }}</div>
@endsection
