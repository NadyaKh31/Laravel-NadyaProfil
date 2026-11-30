@extends('layouts.main')

@section('content')
<div class="card card-soft p-4 p-md-5">
    <span class="badge badge-green-soft rounded-pill px-3 py-2 mb-3 align-self-start">MyProfile</span>
    <h1 class="fw-bold mb-3" style="color: #ad1457;">Selamat Datang</h1>
    <p class="lead mb-4">
        Ini adalah website profile milik <strong>Nadya Khairunnisa</strong> yang dibangun menggunakan framework <strong>Laravel 12.
    </p>
    <div class="d-flex flex-wrap gap-2">
        <a href="/about" class="btn btn-soft-pink px-4 py-2 rounded-pill">Tentang Saya</a>
        <a href="/portfolio" class="btn btn-outline-success px-4 py-2 rounded-pill">Lihat Portfolio</a>
    </div>
</div>
@endsection