@extends('layouts.main')

@section('content')
<div class="card card-soft p-4 p-md-5">
    <span class="badge badge-green-soft rounded-pill px-3 py-2 mb-2 align-self-start">Services</span>
    <h1 class="fw-bold mb-4" style="color: #ad1457;">Layanan Kami</h1>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background-color: #fff5f8; border: 1px solid #ffb6c1;">
                <h5 class="fw-bold" style="color: #ad1457;">Web Development</h5>
                <p class="mb-0 small">Pembuatan website responsif dan aplikasi web berbasis PHP, Laravel, HTML, CSS, dan JavaScript.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background-color: #f1f8f2; border: 1px solid #a5d6a7;">
                <h5 class="fw-bold" style="color: #2e7d32;">Database & System</h5>
                <p class="mb-0 small">Perancangan struktur database relasional, laporan data, serta analisis kebutuhan sistem.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background-color: #fff5f8; border: 1px solid #ffb6c1;">
                <h5 class="fw-bold" style="color: #ad1457;">UI & Data Visual</h5>
                <p class="mb-0 small">Penyajian antarmuka bersih serta visualisasi data yang mudah dipahami pengguna.</p>
            </div>
        </div>
    </div>
</div>
@endsection