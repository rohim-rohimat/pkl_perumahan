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
        <h3>💰 Tambah Tagihan</h3>
        <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('tagihan.store') }}" method="POST">
                @csrf

                {{-- Unit Rumah --}}
                <div class="mb-3">
                    <div class="mb-3">
                    <label class="form-label">Unit Rumah</label>
                    <select name="id_unit"
                        class="form-control @error('id_unit') is-invalid @enderror"
                        required>

                        <option value="">-- Pilih Unit --</option>

                        @foreach ($units as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->nama_unit }}
                                - Blok {{ $u->blok }}
                                No {{ $u->no_rumah }}
                                @if ($u->penghuni)
                                    - {{ $u->penghuni->name }}
                                @else
                                    - (Belum Ada Penghuni)
                                @endif
                            </option>
                        @endforeach

                    </select>

                    @error('id_unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jenis Tagihan --}}
                <div class="mb-3">
                    <label class="form-label">Jenis Tagihan</label>
                    <select name="jenis_tagihan" 
                            class="form-control @error('jenis_tagihan') is-invalid @enderror" required>
                        <option value="kebersihan">Kebersihan</option>
                        <option value="keamanan">Keamanan</option>
                        <option value="air">Air</option>
                        <option value="listrik">Listrik</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                    @error('jenis_tagihan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jumlah --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" 
                           class="form-control @error('jumlah') is-invalid @enderror"
                           value="{{ old('jumlah') }}" required>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Tagihan
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
