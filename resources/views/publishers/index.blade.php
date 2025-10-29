@extends('layouts.app')
@section('title','Penerbit')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Penerbit</h3>
  <form action="{{ route('publishers.index') }}" method="GET" class="d-flex mb-4">
    <input type="text" name="q" class="form-control me-2" placeholder="Cari penerbit..." value="{{ request('q') }}">
    <button class="btn btn-primary">Cari</button>
</form>

  <a href="{{ route('publishers.create') }}" class="btn btn-primary">Tambah Penerbit</a>
</div>
<table class="table">
  <thead><tr><th>Nama</th><th>Alamat</th><th>Aksi</th></tr></thead>
  <tbody>
    @forelse($publishers as $p)
      <tr>
        <td>{{ $p->name }}</td>
        <td>{{ $p->address }}</td>
        <td>
          <a href="{{ route('publishers.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('publishers.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3">Tidak ada penerbit</td></tr>
    @endforelse
  </tbody>
</table>
<div class="d-flex justify-content-end">{{ $publishers->links() }}</div>
@endsection
