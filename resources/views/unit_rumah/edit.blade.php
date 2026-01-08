@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Edit Unit Rumah</h3>
        <a href="{{ route('unit_rumah.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('unit_rumah.update', $unit->id_unit) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Unit</label>
                    <input type="text" name="nama_unit" class="form-control" 
                        value="{{ $unit->nama_unit }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penghuni (User)</label>
                    <select name="user_id" class="form-control">
                        <option value="">-- Tidak Ada Penghuni --</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" 
                                {{ $unit->user_id == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Blok</label>
                    <input type="number" name="blok" class="form-control" 
                        value="{{ $unit->blok }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Rumah</label>
                    <input type="number" name="no_rumah" class="form-control"
                        value="{{ $unit->no_rumah }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Kosong" {{ $unit->status == 'Kosong' ? 'selected' : '' }}>Kosong</option>
                        <option value="Terisi" {{ $unit->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>

            </form>

        </div>
    </div>

</div>
@endsection
