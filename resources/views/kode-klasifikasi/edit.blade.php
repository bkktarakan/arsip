@extends('layouts.app')

@section('title', 'Edit Kode Klasifikasi')

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 800px; margin: 0 auto;">

    <div class="d-flex justify-content-between align-items-center bg-white p-3 p-md-4 rounded-4 shadow-sm border">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kode-klasifikasi.index') }}" class="text-decoration-none">Kode Klasifikasi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Kode</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-0 text-slate-900">Ubah Kode Klasifikasi</h4>
        </div>
        <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('kode-klasifikasi.update', $kodeKlasifikasi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode Klasifikasi <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control" value="{{ old('kode', $kodeKlasifikasi->kode) }}" required style="font-family: var(--code-font);">
                        <div class="form-text small">Pola klasifikasi sesuai tata naskah dinas Kemenkes</div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Deskripsi / Pokok Masalah <span class="text-danger">*</span></label>
                        <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $kodeKlasifikasi->deskripsi) }}" required>
                        <div class="form-text small">Uraian masalah atau urusan arsip</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
                    <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-emerald px-4 shadow">
                        <i class="bi bi-check-lg"></i> Perbarui Kode
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
