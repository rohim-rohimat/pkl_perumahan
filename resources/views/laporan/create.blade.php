@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- ALERT --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>📝 Tambah Laporan</h3>
        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('laporan.store') }}" method="POST">
                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Laporan</label>
                    <input type="text" 
                           name="judul" id="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul') }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Isi Laporan --}}
                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Laporan</label>
                    <textarea name="isi" id="isi" rows="5"
                              class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi') }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Laporan
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
