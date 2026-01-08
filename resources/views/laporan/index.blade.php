@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        @if(auth()->user()->role === 'admin')
        <h3>Daftar Laporan</h3>
            <a href="{{ route('laporan.create') }}" class="btn btn-primary">
                + Tambah Laporan
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->user()->role === 'admin')
        {{-- Tabel untuk admin --}}
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Isi</th>
                            <th>Dibuat Oleh</th>
                            <th width="180px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $laporan)
                        <tr>
                            <td>{{ $loop->iteration }}</td> 
                            <td>{{ $laporan->judul }}</td>
                            <td>{{ $laporan->isi }}</td>
                            <td>{{ $laporan->user->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('laporan.edit', $laporan->id_laporan) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <form action="{{ route('laporan.destroy', $laporan->id_laporan) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Tidak ada data laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
        {{-- Card untuk user, lebih informatif --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Daftar Informasi & Pengumuman</h3>
        </div>

        <div class="row">
            @forelse ($laporans as $laporan)
                <div class="col-md-6 mb-4">
                    <div class="card border-primary shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">{{ $laporan->judul }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ Str::limit($laporan->isi, 200) }}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Dibuat oleh: {{ $laporan->user->name ?? '-' }}
                            </small>
                            <small class="text-muted">
                                {{ $laporan->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Tidak ada laporan.</p>
            @endforelse
        </div>
    @endif

</div>
@endsection
