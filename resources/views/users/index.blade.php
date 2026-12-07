@extends('layouts.app')

@section('title', 'Pegawai & Pengguna - KARDUS')
@section('page_title', 'Pegawai & Pengguna')

@push('styles')
<style>
    @media (min-width: 992px) {
        .users-desktop-table col.col-no { width: 52px; }
        .users-desktop-table col.col-identitas { width: 28%; }
        .users-desktop-table col.col-jabatan { width: 25%; }
        .users-desktop-table col.col-username { width: 126px; }
        .users-desktop-table col.col-role { width: 122px; }
        .users-desktop-table col.col-arsip { width: 88px; }
        .users-desktop-table col.col-aksi { width: 92px; }
    }

    @media (min-width: 992px) and (max-width: 1199.98px) {
        .users-desktop-table col.col-no { width: 44px; }
        .users-desktop-table col.col-username { width: 110px; }
        .users-desktop-table col.col-role { width: 110px; }
        .users-desktop-table col.col-arsip { width: 78px; }
        .users-desktop-table col.col-aksi { width: 84px; }
    }

    .users-desktop-table .nomor-surat-pill {
        max-width: 100%;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        overflow: hidden;
    }

    .users-desktop-table .nomor-surat-pill > span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-navy" style="letter-spacing: -0.02em;">Pegawai &amp; Akun Pengguna</h4>
            <p class="small mb-0" style="color: var(--text-muted);">Kelola profil pegawai (NIP, jabatan, wilayah kerja) sekaligus akun login &amp; hak akses dalam satu tempat</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-sm btn-navy px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.82rem; border-radius: 10px;">
            <i class="bi bi-person-plus-fill"></i>
            <span>Tambah Pegawai &amp; Akun</span>
        </a>
    </div>

    <!-- Main Unified Table Card -->
    <div class="card border-0 card-accent-colorful kardus-surface-card">
        <div class="card-body p-3 p-xl-4">
            <form method="GET" action="{{ route('users.index') }}" class="kardus-filter-bar mb-3">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" style="height: 34px; font-size: 0.79rem;" placeholder="Cari nama, NIP, jabatan, username..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="role" class="form-select form-select-sm bg-white" style="height: 34px; font-size: 0.79rem;" onchange="this.form.submit()">
                            <option value="">Semua Hak Akses</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="petugas_arsip" {{ request('role') === 'petugas_arsip' ? 'selected' : '' }}>Petugas Arsip</option>
                            <option value="pegawai" {{ request('role') === 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="wilayah_kerja_id" class="form-select form-select-sm bg-white" style="height: 34px; font-size: 0.79rem;" onchange="this.form.submit()">
                            <option value="">Semua Wilayah Kerja</option>
                            @foreach($wilayahKerjas as $wk)
                                <option value="{{ $wk->id }}" {{ (string) request('wilayah_kerja_id') === (string) $wk->id ? 'selected' : '' }}>
                                    {{ $wk->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-1 justify-content-md-end">
                        <button type="submit" class="btn btn-sm btn-light border px-3 fw-semibold flex-grow-1 flex-md-grow-0" style="height: 34px; font-size: 0.78rem; border-radius: 8px;">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>
                        @if(request()->anyFilled(['search', 'role', 'wilayah_kerja_id']))
                            <a href="{{ route('users.index') }}" class="btn btn-light btn-sm border d-inline-flex align-items-center justify-content-center text-danger" style="height: 34px; width: 34px; border-radius: 8px;" title="Reset Filter">
                                <i class="bi bi-x-lg" style="font-size: 0.74rem;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="table-responsive kardus-table-shell mobile-card-table-wrap">
                <table class="table table-hover table-header-fresh align-middle mb-0 mobile-card-table kardus-table-fixed users-desktop-table" style="width: 100%;">
                <colgroup>
                    <col class="col-no">
                    <col class="col-identitas">
                    <col class="col-jabatan">
                    <col class="col-username">
                    <col class="col-role">
                    <col class="col-arsip">
                    <col class="col-aksi">
                </colgroup>
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Pegawai</th>
                        <th>Jabatan &amp; Wilayah Kerja</th>
                        <th class="text-center">Username</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Arsip</th>
                        <th class="text-center">Aksi</th>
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
                            <td class="text-center cell-hide-mobile">
                                <span class="d-inline-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; border-radius: 7px; background: #f1f5f9; color: var(--royal-navy); font-size: 0.75rem;">
                                    {{ $users->firstItem() + $index }}
                                </span>
                            </td>
                            <td class="cell-primary-mobile">
                                <div class="d-flex align-items-center gap-2.5" style="min-width: 0;">
                                    <span class="avatar-pastel av-{{ $avIdx }} flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.76rem;">
                                        {{ strtoupper(mb_substr($u->name, 0, 2)) }}
                                    </span>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="fw-bold text-navy small d-flex align-items-center gap-1 flex-wrap" style="line-height: 1.35;">
                                            <span class="text-truncate" title="{{ $u->name }}">{{ $u->name }}</span>
                                            @if($u->id === auth()->id())
                                                <span class="badge badge-muted-soft" style="font-size: 0.62rem;">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Jabatan / Wilker">
                                @if($u->pegawai)
                                    <div style="min-width: 0;">
                                        @if($u->pegawai->jabatan)
                                            <div class="fw-semibold text-navy small text-truncate" title="{{ $u->pegawai->jabatan }}">{{ $u->pegawai->jabatan }}</div>
                                        @endif
                                        <div class="text-truncate {{ $u->pegawai->jabatan ? 'mt-1' : 'fw-medium text-navy' }}" style="font-size: {{ $u->pegawai->jabatan ? '0.72rem' : '0.78rem' }}; color: {{ $u->pegawai->jabatan ? 'var(--text-muted)' : 'var(--royal-navy)' }};" title="{{ $u->pegawai->wilayahKerja->nama ?? 'Belum ditetapkan' }}">
                                            <i class="bi bi-geo-alt-fill me-1" style="color: #f97316; font-size: 0.68rem;"></i>{{ $u->pegawai->wilayahKerja->nama ?? 'Belum ditetapkan' }}
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center" data-label="Username">
                                @if($u->username)
                                    <span class="nomor-surat-pill nomor-surat-copyable" title="Klik untuk menyalin username" data-kardus-copy="{{ $u->username }}" data-kardus-copy-label="Username">
                                        <span>{{ $u->username }}</span>
                                        <i class="bi bi-clipboard copy-hint-icon flex-shrink-0"></i>
                                    </span>
                                @else
                                    <span class="nomor-surat-pill">-</span>
                                @endif
                            </td>
                            <td class="text-center" data-label="Role">
                                <span class="badge {{ $roleBadgeClass }}" style="font-size: 0.7rem; padding: 5px 10px;">
                                    {{ $u->role_label }}
                                </span>
                            </td>
                            <td class="text-center" data-label="Arsip">
                                @if($u->pegawai)
                                    <a href="{{ route('surats.index', ['search' => $u->pegawai->nama]) }}" class="badge badge-keluar text-decoration-none" style="font-size: 0.7rem; padding: 4px 8px;">
                                        {{ $u->pegawai->surats_count ?? 0 }} surat
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap" data-label="Aksi">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                    <a href="{{ route('users.edit', $u) }}" class="action-icon-btn edit" title="Ubah Data & Akun">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if($u->id !== auth()->id())
                                        @php
                                            $deleteUserPayload = [
                                                'title' => 'Hapus Akun Pengguna?',
                                                'message' => 'Akun login ini akan dihapus permanen. Riwayat arsip surat yang sudah tercatat tetap aman.',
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
                            <td colspan="7" class="text-center py-5 text-muted small cell-empty-mobile">
                                Tidak ada data pegawai atau akun pengguna yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3 pt-2 border-top" style="border-color: #f1f5f9 !important;">
                <small class="text-muted" style="font-size: 0.79rem;">Total: <strong class="text-navy">{{ $users->total() }}</strong> akun pengguna</small>
                <div>{{ $users->links() }}</div>
            </div>
        </div>
    </div>

    <!-- Unlinked Legacy Pegawai Section (only shown if any Pegawai has no login account yet) -->
    @if(isset($unlinkedPegawais) && $unlinkedPegawais->isNotEmpty())
    <div class="card border-0 overflow-hidden" style="border: 1px solid #fde68a !important;">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: #fffbeb; border-bottom: 1px solid #fde68a;">
            <div>
                <h6 class="fw-bold mb-0 text-navy small">
                    <i class="bi bi-person-exclamation text-warning me-1"></i>
                    Data Pegawai Belum Memiliki Akun Login ({{ $unlinkedPegawais->count() }})
                </h6>
                <small class="text-muted" style="font-size: 0.74rem;">Klik "Buat Akun" untuk langsung melengkapi kredensial login pegawai di bawah ini.</small>
            </div>
        </div>
        <div class="table-responsive mobile-card-table-wrap">
            <table class="table table-hover align-middle mb-0 mobile-card-table kardus-table-fixed" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 32%;">Nama Pegawai</th>
                        <th>Jabatan &amp; Wilker</th>
                        <th class="text-center" style="width: 96px;">Arsip</th>
                        <th class="text-center" style="width: 158px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unlinkedPegawais as $p)
                        <tr>
                            <td class="ps-4 cell-primary-mobile">
                                <div class="fw-bold text-navy small">{{ $p->nama }}</div>
                            </td>
                            <td data-label="Jabatan / Wilker">
                                @if($p->jabatan)
                                    <div class="small text-navy fw-semibold">{{ $p->jabatan }}</div>
                                @endif
                                <div style="font-size: {{ $p->jabatan ? '0.71rem' : '0.78rem' }}; color: {{ $p->jabatan ? 'var(--text-muted)' : 'var(--royal-navy)' }};">
                                    <i class="bi bi-geo-alt-fill me-1" style="color: #f97316; font-size: 0.65rem;"></i>{{ $p->wilayahKerja->nama ?? '-' }}
                                </div>
                            </td>
                            <td class="text-center" data-label="Arsip">
                                <span class="badge badge-muted-soft">{{ $p->surats_count ?? 0 }} surat</span>
                            </td>
                            <td class="text-center text-nowrap" data-label="Aksi">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                    <a href="{{ route('users.create', ['pegawai_id' => $p->id]) }}" class="btn btn-sm btn-navy px-2.5 py-1" style="font-size: 0.74rem; border-radius: 8px;">
                                        <i class="bi bi-person-plus me-1"></i>Buat Akun
                                    </a>
                                    @php
                                        $delPegPayload = [
                                            'title' => 'Hapus Data Pegawai?',
                                            'message' => 'Data pegawai ini akan dihapus permanen jika belum terkait arsip surat.',
                                            'itemLabel' => $p->nama,
                                            'formId' => 'delete-pegawai-form-' . $p->id,
                                        ];
                                    @endphp
                                    <form id="delete-pegawai-form-{{ $p->id }}" action="{{ route('pegawai.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="action-icon-btn danger" title="Hapus Pegawai" data-kardus-delete="{{ json_encode($delPegPayload) }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
