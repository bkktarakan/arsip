@extends('layouts.app')

@section('title', 'Tambah Pegawai & Staf')

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 900px; margin: 0 auto;">

    <div class="d-flex justify-content-between align-items-center bg-white p-3 p-md-4 rounded-4 shadow-sm border">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}" class="text-decoration-none">Pegawai</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Baru</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-0 text-slate-900">Tambah Data Pegawai & Staf Baru</h4>
        </div>
        <a href="{{ route('pegawai.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('pegawai.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: dr. Aryanti, MM, MKM" value="{{ old('nama') }}" required>
                        <div class="form-text small">Nama pegawai beserta gelar akademik</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Induk Pegawai (NIP)</label>
                        <input type="text" name="nip" class="form-control" placeholder="Contoh: 197508122002122001" value="{{ old('nip') }}">
                        <div class="form-text small">18 digit NIP pegawai (jika PNS/P3K)</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jabatan Kedinasan</label>
                        <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Koordinator Wilayah Kerja / Staf" value="{{ old('jabatan') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Wilayah Kerja Penempatan</label>
                        <select name="wilayah_kerja_id" class="form-select select-wilker" data-placeholder="-- Cari & Pilih Wilayah Kerja Penempatan --">
                            <option value="">-- Tidak Ditentukan / Kantor Induk --</option>
                            @foreach($wilayahKerjas as $wk)
                                <option value="{{ $wk->id }}" 
                                        data-data='{"value": {{ $wk->id }}, "text": "{{ addslashes($wk->nama) }}", "kode": "{{ $wk->kode ?? '' }}"}'
                                        {{ old('wilayah_kerja_id') == $wk->id ? 'selected' : '' }}>
                                    {{ $wk->nama }} {{ $wk->kode ? '(' . $wk->kode . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
                    <a href="{{ route('pegawai.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-emerald px-4 shadow">
                        <i class="bi bi-check-lg"></i> Simpan Pegawai
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
