@extends('layouts.app')

@section('title', 'Ganti Password - KARDUS')
@section('page_title', 'Ganti Password')

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 560px; margin: 0 auto;">

    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-navy">Ganti Password</h4>
            <p class="small mb-0" style="color: var(--text-muted);">Perbarui kata sandi akun <strong>{{ Auth::user()->username ?? Auth::user()->email }}</strong> secara berkala</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm border px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Beranda</span>
        </a>
    </div>

    <div class="card border-0 card-accent-colorful">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-medium">Password Saat Ini <span class="text-danger">*</span></label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Masukkan password saat ini" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium">Password Baru <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-medium">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('dashboard') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-navy px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Simpan Password Baru</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
