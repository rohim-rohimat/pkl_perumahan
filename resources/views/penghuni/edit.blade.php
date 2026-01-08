@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">Edit Penghuni</h3>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('penghuni.update', $penghuni->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ $penghuni->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $penghuni->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ $penghuni->no_hp }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" required>{{ $penghuni->alamat }}</textarea>
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>

</div>
@endsection
