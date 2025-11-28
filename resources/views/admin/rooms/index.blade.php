@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Kamar</h2>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-success">Tambah Kamar</a>
</div>

<div class="row">
    @foreach($rooms as $room)
    <div class="col-md-4 mb-3">
        <div class="card card-room">
            @php $img = $room->image ?? 'https://source.unsplash.com/600x400/?hotel,room,' . $room->id; @endphp
            <img src="{{ $img }}" class="card-img-top" alt="{{ $room->title }}">
            <div class="card-body">
                <h5>{{ $room->title }}</h5>
                <p class="small-muted">Rp {{ number_format($room->price,0,',','.') }} • Kapasitas {{ $room->capacity }}</p>
                <div class="mt-2">
                    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
