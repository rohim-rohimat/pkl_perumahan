@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">Dashboard</h3>

    <div class="row">

        <!-- Total Unit -->
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Unit</h5>
                    <p class="card-text fs-2">{{ $totalUnit }}</p>
                </div>
            </div>
        </div>

        <!-- Unit Terisi -->
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Unit Terisi</h5>
                    <p class="card-text fs-2">{{ $unitTerisi }}</p>
                </div>
            </div>
        </div>

        <!-- Unit Kosong -->
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-secondary h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Unit Kosong</h5>
                    <p class="card-text fs-2">{{ $unitKosong }}</p>
                </div>
            </div>
        </div>

    </div>
    </div>

@endsection
