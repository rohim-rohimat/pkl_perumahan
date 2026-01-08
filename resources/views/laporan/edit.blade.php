@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Laporan</h3>

    <form action="{{ route('laporan.update', $laporan->id_laporan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ $laporan->judul }}" required>
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi Laporan</label>
            <textarea name="isi" id="isi" class="form-control" rows="5" required>{{ $laporan->isi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="dibuat_oleh" class="form-label">Dibuat Oleh</label>
            <select name="dibuat_oleh" id="dibuat_oleh" class="form-select" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $laporan->dibuat_oleh == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
