@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- ALERT --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>🏠 Tambah Unit Rumah</h3>
        <a href="{{ route('unit_rumah.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('unit_rumah.store') }}" method="POST">
                @csrf

                {{-- 1. Nama Unit --}}
                <div class="mb-3">
                    <label for="nama_unit" class="form-label">Nama Unit</label>
                    <input type="text" name="nama_unit" id="nama_unit" 
                           class="form-control @error('nama_unit') is-invalid @enderror" 
                           value="{{ old('nama_unit') }}" required>
                    @error('nama_unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 2. Blok --}}
                <div class="mb-3">
                    <label for="blok" class="form-label">Blok</label>
                    <input type="text" name="blok" id="blok" 
                           class="form-control @error('blok') is-invalid @enderror" 
                           value="{{ old('blok') }}" required>
                    @error('blok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 3. No Rumah --}}
                <div class="mb-3">
                    <label for="no_rumah" class="form-label">No Rumah</label>
                    <input type="text" name="no_rumah" id="no_rumah" 
                           class="form-control @error('no_rumah') is-invalid @enderror" 
                           value="{{ old('no_rumah') }}" required>
                    @error('no_rumah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <hr>
                
                {{-- 🔑 4. KOLOM PENGHUNI (Dipilih dari daftar User) --}}
                <div class="mb-3">
                    <label for="user_id" class="form-label">Penghuni (Pemilik Unit)</label>
                    <select name="user_id" id="user_id" 
                            class="form-control @error('user_id') is-invalid @enderror">
                        
                        <option value="">- Pilih Penghuni (Kosongkan jika belum ada) -</option>
                        
                        {{-- Memastikan variabel $users ada sebelum di-loop --}}
                        @if (isset($users))
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{-- Menggunakan $user->name sesuai dengan kode Blade index Anda --}}
                                    {{ $user->name }} 
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                {{-- Akhir Kolom Penghuni --}}


                {{-- 5. Status --}}
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" 
                            class="form-control @error('status') is-invalid @enderror" required>
                        <option value="">- Pilih Status -</option>
                        <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                        <option value="Kosong" {{ old('status') == 'Kosong' ? 'selected' : '' }}>Kosong</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Unit
                </button>

            </form>

        </div>
    </div>

</div>
@endsection