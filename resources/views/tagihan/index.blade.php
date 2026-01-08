@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Tagihan</h3>

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('tagihan.create') }}" class="btn btn-primary">
            + Tambah Tagihan
        </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Unit</th>
                        <th>Jenis Tagihan</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="180px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tagihans as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $t->unit->nama_lengkap }}</td>

                        <td>{{ ucfirst($t->jenis_tagihan) }}</td>

                        <td>Rp {{ number_format($t->jumlah) }}</td>

                        <td>{{ $t->tanggal_tagihan }}</td>

                        <td>
                            @if ($t->status_pembayaran == 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-danger">Belum Bayar</span>
                            @endif
                        </td>

                        <td>
                            {{-- Tombol Bayar (USER SAJA) --}}
                            @if(auth()->user()->role === 'user' && $t->status_pembayaran === 'belum_bayar')
                                <a href="{{ route('pembayaran.index', $t->id_tagihan) }}"
                                class="btn btn-success btn-sm mb-1">
                                    Bayar
                                </a>
                            @endif

                            {{-- Aksi ADMIN --}}
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('tagihan.edit', $t->id_tagihan) }}" 
                                class="btn btn-warning btn-sm mb-1">
                                    Edit
                                </a>

                                <form class="d-inline" 
                                    method="POST" 
                                    action="{{ route('tagihan.destroy', $t->id_tagihan) }}"
                                    onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Tidak ada data tagihan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
