@extends('layouts.app')

@section('title', 'Edit Kode Klasifikasi - KARDUS')
@section('page_title', 'Ubah Klasifikasi Arsip')

@push('styles')
<style>
    .klas-surface-card {
        border-radius: 16px !important;
        border: 1px solid #e6ecf5 !important;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07) !important;
    }

    .klas-step-box {
        background: #f8fafd;
        border: 1px solid #e6ecf5;
        border-radius: 13px;
        padding: 16px 18px;
    }
</style>
@endpush

@php
    $parts = array_values(array_filter(explode('.', (string) $kodeKlasifikasi->kode), fn ($p) => $p !== ''));
    $defaultKodePokok = old('kode_pokok', $kodeKlasifikasi->kode_pokok ?: ($parts[0] ?? ''));
    $defaultPokokMasalah = old('pokok_masalah', $kodeKlasifikasi->pokok_masalah ?? '');
    $defaultKodeSub = old('kode_sub', $kodeKlasifikasi->kode_sub ?: ($parts[1] ?? ''));
    $defaultSubMasalah = old('sub_masalah', $kodeKlasifikasi->sub_masalah ?? '');
    $defaultKodeSubSub = old('kode_sub_sub', $kodeKlasifikasi->kode_sub_sub ?: (isset($parts[2]) ? $parts[1] . '.' . implode('.', array_slice($parts, 2)) : ''));
    $defaultSubSubMasalah = old('sub_sub_masalah', $kodeKlasifikasi->sub_sub_masalah ?: $kodeKlasifikasi->deskripsi);
@endphp

@section('content')
<div class="d-flex flex-column gap-3" id="vueKlasifikasiEdit" style="max-width: 880px; margin: 0 auto;">

    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h5 class="fw-bold text-navy mb-1" style="font-size: 1.2rem; letter-spacing: -0.02em;">
                Ubah Kode Klasifikasi Arsip
            </h5>
            <small class="text-muted">Perbarui struktur Pokok Masalah, Sub Masalah, dan Sub-sub Masalah untuk kode <strong>{{ $kodeKlasifikasi->kode }}</strong>.</small>
        </div>
        <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-sm btn-light border px-3 py-2" style="border-radius: 10px; font-size: 0.8rem;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="card border-0 card-accent-colorful klas-surface-card">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kode-klasifikasi.update', $kodeKlasifikasi) }}" method="POST" class="d-flex flex-column gap-3">
                @csrf
                @method('PUT')

                <!-- Live Full Code Preview -->
                <div class="p-3 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: linear-gradient(90deg, #f0fdf4 0%, #eff6ff 100%); border: 1px solid #dbeafe;">
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.68rem; letter-spacing: 0.06em; color: #1d4ed8;">Kode Klasifikasi Lengkap</div>
                        <div class="fw-bold text-navy" style="font-size: 1.15rem;">[[ fullKodePreview ]]</div>
                    </div>
                    <span class="badge badge-keluar px-2.5 py-1.5" style="font-size: 0.72rem;">Otomatis Dirangkai</span>
                </div>

                <!-- 1. Pokok Masalah -->
                <div class="klas-step-box">
                    <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <span class="form-step-badge step-blue">1</span>
                        <span>Pokok Masalah</span>
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-navy">Kode Pokok <span class="text-danger">*</span></label>
                            <input type="text" name="kode_pokok" v-model="kodePokok" @input="kodePokok = kodePokok.toUpperCase()" class="form-control fw-bold" placeholder="KP" maxlength="20" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold text-navy">Uraian Pokok Masalah <span class="text-danger">*</span></label>
                            <input type="text" name="pokok_masalah" v-model="pokokMasalah" class="form-control" placeholder="Contoh: Kepegawaian" maxlength="255" required>
                        </div>
                    </div>
                </div>

                <!-- 2. Sub Masalah -->
                <div class="klas-step-box">
                    <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <span class="form-step-badge step-green">2</span>
                        <span>Sub Masalah</span>
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-navy">Kode Sub <span class="text-danger">*</span></label>
                            <input type="text" name="kode_sub" v-model="kodeSub" class="form-control fw-bold" placeholder="01" maxlength="20" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold text-navy">Uraian Sub Masalah <span class="text-danger">*</span></label>
                            <input type="text" name="sub_masalah" v-model="subMasalah" class="form-control" placeholder="Contoh: Pengadaan Pegawai" maxlength="255" required>
                        </div>
                    </div>
                </div>

                <!-- 3. Sub-sub Masalah -->
                <div class="klas-step-box">
                    <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                        <span class="form-step-badge step-purple">3</span>
                        <span>Sub-sub Masalah</span>
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-navy">Kode Sub-sub <span class="text-danger">*</span></label>
                            <input type="text" name="kode_sub_sub" v-model="kodeSubSub" class="form-control fw-bold" placeholder="01.01" maxlength="30" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold text-navy">Uraian Sub-sub Masalah <span class="text-danger">*</span></label>
                            <input type="text" name="sub_sub_masalah" v-model="subSubMasalah" class="form-control" placeholder="Contoh: Penyusunan Formasi dan Kebutuhan Pegawai" maxlength="255" required>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light border px-4 py-2 small fw-semibold" style="border-radius: 10px;">Batal</a>
                    <button type="submit" class="btn btn-navy px-4 py-2 small fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                        <i class="bi bi-check-lg"></i>
                        <span>Perbarui Klasifikasi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mountEl = document.getElementById('vueKlasifikasiEdit');
    if (!mountEl || typeof Vue === 'undefined') return;

    const { createApp, ref, computed } = Vue;
    createApp({
        delimiters: ['[[', ']]'],
        setup() {
            const kodePokok = ref(@json($defaultKodePokok));
            const pokokMasalah = ref(@json($defaultPokokMasalah));
            const kodeSub = ref(@json($defaultKodeSub));
            const subMasalah = ref(@json($defaultSubMasalah));
            const kodeSubSub = ref(@json($defaultKodeSubSub));
            const subSubMasalah = ref(@json($defaultSubSubMasalah));

            const fullKodePreview = computed(() => {
                const kp = ((kodePokok.value || '').trim().replace(/^\.+|\.+$/g, '') || 'KP').toUpperCase();
                const sub = (kodeSub.value || '').trim().replace(/^\.+|\.+$/g, '');
                let ss = (kodeSubSub.value || '').trim().replace(/^\.+|\.+$/g, '');
                if (ss && sub && !ss.includes('.')) {
                    ss = sub + '.' + ss;
                }
                if (ss) return kp + '.' + ss;
                if (sub) return kp + '.' + sub;
                return kp;
            });

            return { kodePokok, pokokMasalah, kodeSub, subMasalah, kodeSubSub, subSubMasalah, fullKodePreview };
        },
    }).mount(mountEl);
});
</script>
@endpush
