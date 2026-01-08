@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Unit Rumah</h3>
        <a href="{{ route('unit_rumah.create') }}" class="btn btn-primary">
            + Tambah Unit
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID Unit</th>
                        <th>Nama Unit</th>
                        <th>Penghuni</th>
                        <th>Blok</th>
                        <th>No. Rumah</th>
                        <th>Status</th>
                        <th width="180px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($unitRumah as $unit)
                    <tr>
                        {{-- PERBAIKAN: Menggunakan $loop->iteration untuk nomor urut dari 1 --}}
                        <td>{{ $loop->iteration }}</td> 

                        <td>{{ $unit->nama_unit }}</td>
                        <td>
                            {{-- Menampilkan nama penghuni jika relasi 'penghuni' ada dan tidak null --}}
                            {{ $unit->penghuni ? $unit->penghuni->name : '-' }} 
                        </td>
                        <td>{{ $unit->blok }}</td>
                        <td>{{ $unit->no_rumah }}</td>
                        
                        {{-- START: LOGIKA STATUS 2 KONDISI --}}
                        <td>
                            @if ($unit->penghuni)
                                {{-- KONDISI 1: JIKA ADA PENGHUNI, TAMPILKAN SEBAGAI TERISI --}}
                                <span class="badge bg-success">Terisi</span>
                            @else
                                {{-- KONDISI 2: JIKA TIDAK ADA PENGHUNI, TAMPILKAN SEBAGAI KOSONG --}}
                                <span class="badge bg-secondary">Kosong</span>
                            @endif
                        </td>
                        {{-- END: LOGIKA STATUS 2 KONDISI --}}

                        <td>
                            <a href="{{ route('unit_rumah.edit', $unit->id_unit) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('unit_rumah.destroy', $unit->id_unit) }}" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Tidak ada data unit rumah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection