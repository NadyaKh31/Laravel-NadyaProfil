@extends('layouts.main')

@section('content')
<div class="card card-soft p-4 p-md-5">
    <span class="badge badge-green-soft rounded-pill px-3 py-2 mb-2 align-self-start">Contact</span>
    <h1 class="fw-bold mb-3" style="color: #ad1457;">Hubungi Saya</h1>
    <form>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" class="form-control rounded-3" placeholder="Masukkan nama kamu">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control rounded-3" placeholder="nama@email.com">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Pesan</label>
            <textarea class="form-control rounded-3" rows="3" placeholder="Tulis pesan kamu di sini..."></textarea>
        </div>
        <button type="submit" class="btn btn-soft-pink px-4 py-2 rounded-pill">Kirim Pesan</button>
    </form>
</div>
@endsection