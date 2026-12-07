@extends('layouts.app')

@section('title', 'Edit Wilayah Kerja')

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 800px; margin: 0 auto;">

    <div class="d-flex justify-content-between align-items-center bg-white p-3 p-md-4 rounded-4 shadow-sm border">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('wilayah-kerja.index') }}" class="text-decoration-none">Wilayah Kerja</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Wilayah Kerja</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-0 text-slate-900">Ubah Data Wilayah Kerja</h4>
        </div>
        <a href="{{ route('wilayah-kerja.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('wilayah-kerja.update', $wilayahKerja) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode Wilayah</label>
                        <input type="text" name="kode" class="form-control" value="{{ old('kode', $wilayahKerja->kode) }}">
                        <div class="form-text small">Singkatan atau kode resmi unit</div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nama Wilayah Kerja <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $wilayahKerja->nama) }}" required>
                        <div class="form-text small">Nama lengkap unit kerja atau pos pelayanan</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
                    <a href="{{ route('wilayah-kerja.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-emerald px-4 shadow">
                        <i class="bi bi-check-lg"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
