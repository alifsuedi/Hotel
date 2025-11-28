@extends('layouts.app')

@section('content')
<h2>{{ $room->exists ? 'Edit' : 'Tambah' }} Kamar</h2>

<div class="card p-3">
    <form method="POST" action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}">
        @csrf
        @if($room->exists)
            @method('PUT')
        @endif
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input name="title" class="form-control" required value="{{ old('title', $room->title) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control">{{ old('description', $room->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (per malam)</label>
                <input name="price" class="form-control" required value="{{ old('price', $room->price) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kapasitas</label>
                <input name="capacity" class="form-control" required value="{{ old('capacity', $room->capacity ?? 2) }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Image URL (opsional)</label>
            <input name="image" class="form-control" value="{{ old('image', $room->image) }}">
        </div>
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

@endsection
