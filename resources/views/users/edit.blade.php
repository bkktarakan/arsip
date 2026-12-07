@extends('layouts.app')

@section('title', 'Edit Akun Pengguna - KARDUS')
@section('page_title', 'Edit Akun Pengguna')

@section('content')
<div class="d-flex flex-column gap-3" style="max-width: 860px; margin: 0 auto;">

    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-navy">Edit Akun Pengguna</h4>
            <p class="small mb-0" style="color: var(--text-muted);">Perbarui informasi akun, hak akses, atau reset password untuk <strong>{{ $user->name }}</strong></p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="card border-0 card-accent-colorful">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                    <span class="form-step-badge step-blue">1</span>
                    <span>Identitas &amp; Kredensial Login</span>
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-medium">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-medium">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>

                <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                    <span class="form-step-badge step-green">2</span>
                    <span>Hak Akses &amp; Relasi Pegawai</span>
                </h6>

                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-medium">Role / Hak Akses <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="pegawai" {{ old('role', $user->role) === 'pegawai' ? 'selected' : '' }}>Pegawai (Lihat Surat Milik Sendiri)</option>
                            <option value="petugas_arsip" {{ old('role', $user->role) === 'petugas_arsip' ? 'selected' : '' }}>Petugas Arsip (Lihat Semua &amp; Kelola Fisik)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-medium">Hubungkan ke Data Pegawai</label>
                        <select name="pegawai_id" class="form-select select-pegawai" data-placeholder="-- Opsional: Pilih Data Pegawai --">
                            <option value="">-- Tidak Dihubungkan --</option>
                            @foreach($pegawais as $pegawai)
                                <option value="{{ $pegawai->id }}" {{ old('pegawai_id', $user->pegawai_id) == $pegawai->id ? 'selected' : '' }}>
                                    {{ $pegawai->nama }}{{ $pegawai->jabatan ? ' — ' . $pegawai->jabatan : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-navy px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-check-lg"></i>
                        <span>Perbarui Akun</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
