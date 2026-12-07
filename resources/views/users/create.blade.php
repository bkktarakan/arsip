@extends('layouts.app')

@section('title', 'Tambah Pegawai & Pengguna - KARDUS')
@section('page_title', 'Tambah Pegawai & Pengguna')

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 860px; margin: 0 auto;">

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-navy">Tambah Pegawai &amp; Akun Pengguna</h4>
            <p class="small mb-0" style="color: var(--text-muted);">Catat profil kepegawaian sekaligus kredensial login dalam satu formulir</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border px-3 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="card border-0 card-accent-colorful">
        <div class="card-body p-3 p-md-4 p-lg-5">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="sync_pegawai" value="1">
                @if(isset($prefillPegawai) && $prefillPegawai)
                    <input type="hidden" name="pegawai_id" value="{{ $prefillPegawai->id }}">
                @endif

                <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                    <span class="form-step-badge step-blue">1</span>
                    <span>Identitas Pegawai &amp; Penempatan</span>
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <label class="form-label small fw-medium">Nama Lengkap (Beserta Gelar) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: dr. Aryanti, MM, MKM" value="{{ old('name', $prefillPegawai->nama ?? '') }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-medium">NIP <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="nip" class="form-control" placeholder="Contoh: 198709212010121003" value="{{ old('nip', $prefillPegawai->nip ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Jabatan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Epidemiolog Kesehatan Ahli Muda" value="{{ old('jabatan', $prefillPegawai->jabatan ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Wilayah Kerja</label>
                        <select name="wilayah_kerja_id" class="form-select select-wilker" data-placeholder="-- Pilih Wilayah Kerja --">
                            <option value="">-- Tidak Ditentukan --</option>
                            @foreach($wilayahKerjas as $wk)
                                <option value="{{ $wk->id }}" {{ old('wilayah_kerja_id', $prefillPegawai->wilayah_kerja_id ?? '') == $wk->id ? 'selected' : '' }}>
                                    {{ $wk->nama }}{{ $wk->kode ? ' (' . $wk->kode . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                    <span class="form-step-badge step-green">2</span>
                    <span>Akun Login &amp; Hak Akses</span>
                </h6>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-medium">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: aryanti" value="{{ old('username') }}" required>
                        <div class="form-text small">Huruf, angka, `-`, atau `_`</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-medium">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="nama@bkk-tarakan.go.id" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-medium">Role / Hak Akses <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="pegawai" {{ old('role', 'pegawai') === 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                            <option value="petugas_arsip" {{ old('role') === 'petugas_arsip' ? 'selected' : '' }}>Petugas Arsip</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-light border px-4" style="border-radius: 10px;">Batal</a>
                    <button type="submit" class="btn btn-navy px-4 d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                        <i class="bi bi-check-lg"></i>
                        <span>Simpan Pegawai &amp; Akun</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
