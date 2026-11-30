@extends('layouts.main')

@section('content')
<div class="card card-soft p-4 p-md-5">
    <span class="badge badge-green-soft rounded-pill px-3 py-2 mb-2 align-self-start">Portofolio</span>
    <h1 class="fw-bold mb-2" style="color: #ad1457;">Daftar Project</h1>
    <p class="text-muted mb-4">Beberapa project dan latihan pengembangan yang telah dikerjakan.</p>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="p-4 rounded-4 h-100" style="background-color: #f1f8f2; border: 1px solid #a5d6a7;">
                <h5 class="fw-bold" style="color: #2e7d32;">Website Profile Laravel 12</h5>
                <p class="mb-0 small">Aplikasi web multi-halaman dengan Blade layout, routing controller, dan styling Bootstrap.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 rounded-4 h-100" style="background-color: #fff5f8; border: 1px solid #ffb6c1;">
                <h5 class="fw-bold" style="color: #ad1457;">Dashboard & Laporan Data</h5>
                <p class="mb-0 small">Pengolahan data dan tampilan grafik/tabel informatif.</p>
            </div>
        </div>
    </div>
</div>
@endsection