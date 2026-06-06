@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Visualisasi Charts</h1>
    <p class="mb-4">Berikut adalah tampilan grafik data statistical website.</p>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Area Chart Penjualan / Pengunjung</h6>
        </div>
        <div class="card-body">
            <div class="text-center py-5 text-muted">
                <i class="fas fa-chart-area fa-3x mb-3"></i>
                <p>Grafik siap dikoneksikan dengan Chart.js</p>
            </div>
        </div>
    </div>
</div>
@endsection