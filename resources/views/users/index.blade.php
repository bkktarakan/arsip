@extends('layouts.app')

@section('title', 'Kelola Akun Pengguna - KARDUS')
@section('page_title', 'Akun Pengguna')

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h4 class="fw-bold mb-0 text-navy" style="letter-spacing: -0.02em;">Kelola Akun Pengguna</h4>
                <span class="badge px-2 py-1" style="background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; font-size: 0.7rem; border-radius: 999px;">
                    {{ $stats['total'] }} Total
                </span>
                <span class="badge px-2 py-1" style="background: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff; font-size: 0.7rem; border-radius: 999px;">
                    {{ $stats['admin'] }} Admin
                </span>
                <span class="badge badge-masuk px-2 py-1" style="font-size: 0.7rem;">
                    {{ $stats['petugas_arsip'] }} Petugas Arsip
                </span>
                <span class="badge badge-keluar px-2 py-1" style="font-size: 0.7rem;">
                    {{ $stats['pegawai'] }} Pegawai
                </span>
            </div>
            <p class="small mb-0" style="color: var(--text-muted);">Kelola akun login, hak akses (role), serta keterkaitan dengan data pegawai</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-sm btn-navy px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.82rem;">
            <i class="bi bi-person-plus-fill"></i>
            <span>Tambah Akun</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="card border-0 card-accent-colorful overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, username, email, atau NIP..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Hak Akses (Role)</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="petugas_arsip" {{ request('role') === 'petugas_arsip' ? 'selected' : '' }}>Petugas Arsip</option>
                        <option value="pegawai" {{ request('role') === 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm px-3">Filter</button>
                    @if(request()->anyFilled(['search', 'role']))
                        <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border px-3">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-header-fresh align-middle mb-0" style="min-width: 820px;">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 52px;">No</th>
                        <th>Nama Pengguna</th>
                        <th style="width: 160px;">Username</th>
                        <th style="width: 150px;" class="text-center">Role</th>
                        <th>Pegawai Terhubung</th>
                        <th class="text-end pe-4" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                        @php
                            $avIdx = abs(crc32($u->name)) % 5;
                            $roleBadgeClass = match ($u->role) {
                                'admin' => 'badge-sifat-rahasia',
                                'petugas_arsip' => 'badge-masuk',
                                default => 'badge-keluar',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">
                                <span class="d-inline-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; border-radius: 7px; background: #f1f5f9; color: var(--royal-navy); font-size: 0.75rem;">
                                    {{ $users->firstItem() + $index }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-pastel av-{{ $avIdx }}" style="width: 34px; height: 34px; font-size: 0.76rem;">
                                        {{ strtoupper(mb_substr($u->name, 0, 2)) }}
                                    </span>
                                    <div>
                                        <div class="fw-bold text-navy small">
                                            {{ $u->name }}
                                            @if($u->id === auth()->id())
                                                <span class="badge badge-muted-soft ms-1" style="font-size: 0.62rem;">Anda</span>
                                            @endif
                                        </div>
                                        <div style="font-size: 0.72rem; color: var(--text-muted);">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($u->username)
                                    <span class="nomor-surat-pill nomor-surat-copyable" title="Klik untuk menyalin username" data-kardus-copy="{{ $u->username }}" data-kardus-copy-label="Username">
                                        <span>{{ $u->username }}</span>
                                        <i class="bi bi-clipboard copy-hint-icon"></i>
                                    </span>
                                @else
                                    <span class="nomor-surat-pill">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $roleBadgeClass }}" style="font-size: 0.7rem; padding: 5px 10px;">
                                    {{ $u->role_label }}
                                </span>
                            </td>
                            <td>
                                @if($u->pegawai)
                                    <div class="fw-semibold text-navy small">{{ $u->pegawai->nama }}</div>
                                    <div style="font-size: 0.71rem; color: var(--text-muted);">
                                        <i class="bi bi-geo-alt-fill me-1" style="color: #f97316; font-size: 0.66rem;"></i>{{ $u->pegawai->wilayahKerja->nama ?? 'Belum ditetapkan' }}
                                    </div>
                                @else
                                    <span class="badge badge-muted-soft" style="font-size: 0.7rem;">Tidak terhubung</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('users.edit', $u) }}" class="action-icon-btn edit" title="Ubah Akun">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if($u->id !== auth()->id())
                                        @php
                                            $deleteUserPayload = [
                                                'title' => 'Hapus Akun Pengguna?',
                                                'message' => 'Akun ini akan dihapus permanen dan tidak lagi bisa masuk ke sistem.',
                                                'itemLabel' => $u->name . ($u->username ? ' (@' . $u->username . ')' : ''),
                                                'formId' => 'delete-user-form-' . $u->id,
                                            ];
                                        @endphp
                                        <form id="delete-user-form-{{ $u->id }}" action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="action-icon-btn danger" title="Hapus Akun" data-kardus-delete="{{ json_encode($deleteUserPayload) }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted small">
                                Tidak ada akun pengguna yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3 px-4">
            <small class="text-muted">Total: <strong>{{ $users->total() }}</strong> akun pengguna</small>
            <div>{{ $users->links() }}</div>
        </div>
    </div>

</div>
@endsection
