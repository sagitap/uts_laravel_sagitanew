@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Penerbit</h2>

    <form action="{{ route('publishers.update', $publisher->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Nama Penerbit</label>
            <input type="text" name="name" class="form-control" value="{{ $publisher->name }}" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $publisher->address }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
