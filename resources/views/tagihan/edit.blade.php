@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Edit Tagihan</h3>

    <div class="card shadow mt-3">
        <div class="card-body">

            <form action="{{ route('tagihan.update', $tagihan->id_tagihan) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Unit Rumah</label>
                    <select name="id_unit" class="form-control" required>
                        <option value="">-- Pilih Unit --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id_unit }}"
                                {{ $tagihan->id_unit == $unit->id_unit ? 'selected' : '' }}>
                                {{ $unit->blok }} - {{ $unit->no_rumah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Tagihan</label>
                    <select name="jenis_tagihan" class="form-control">
                        <option value="keamanan" {{ $tagihan->jenis_tagihan == 'keamanan' ? 'selected' : '' }}>Keamanan</option>
                        <option value="kebersihan" {{ $tagihan->jenis_tagihan == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                        <option value="sampah" {{ $tagihan->jenis_tagihan == 'sampah' ? 'selected' : '' }}>Sampah</option>
                        <option value="lainnya" {{ $tagihan->jenis_tagihan == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Tagihan</label>
                    <input type="number" name="jumlah" class="form-control"
                           value="{{ $tagihan->jumlah }}" required>
                </div>

                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>
@endsection
