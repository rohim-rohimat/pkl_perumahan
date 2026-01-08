@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">Pembayaran Tagihan</h3>

    <div class="row">

        {{-- =====================
            KIRI : DATA TAGIHAN
        ===================== --}}
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Unit</th>
                            <td>{{ $tagihan->unit->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Tagihan</th>
                            <td>{{ ucfirst($tagihan->jenis_tagihan) }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Tagihan</th>
                            <td>Rp {{ number_format($tagihan->jumlah) }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Tagihan</th>
                            <td>{{ $tagihan->tanggal_tagihan }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-danger">
                                    Belum Bayar
                                </span>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>

        {{-- =====================
            KANAN : FORM BAYAR
        ===================== --}}
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Form Pembayaran
                </div>

                <div class="card-body">
                    <form action="{{ route('pembayaran.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id_tagihan" value="{{ $tagihan->id_tagihan }}">

                        {{-- Tanggal otomatis --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Bayar</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ now()->format('d-m-Y') }}"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran"
                                    id="metode"
                                    class="form-control"
                                    required>
                                <option value="">-- Pilih --</option>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                                <option value="e-wallet">E-Wallet</option>
                            </select>
                        </div>

                        {{-- Jumlah muncul kalau cash --}}
                        <div class="mb-3" id="jumlahBox" style="display:none;">
                            <label class="form-label">Jumlah Bayar</label>
                            <input type="number"
                                   name="jumlah_bayar"
                                   class="form-control"
                                   placeholder="Masukkan nominal">
                        </div>

                        <button class="btn btn-success w-100">
                            Bayar
                        </button>

                        <a href="{{ route('tagihan.index') }}"
                           class="btn btn-secondary w-100 mt-2">
                            Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- JS tampilkan jumlah kalau cash --}}
<script>
document.getElementById('metode').addEventListener('change', function () {
    document.getElementById('jumlahBox').style.display =
        this.value === 'cash' ? 'block' : 'none';
});
</script>
@endsection
