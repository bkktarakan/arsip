@extends('layouts.app')

@section('title', 'Tambah Kode Klasifikasi - KARDUS')
@section('page_title', 'Tambah Klasifikasi Arsip')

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

    .klas-quick-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #dce4f0;
        font-size: 0.74rem;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .klas-quick-chip:hover {
        border-color: #86efac;
        background: #f0fdf4;
        color: #15803d;
    }

    .klas-quick-chip.is-active {
        border-color: #22c55e;
        background: #dcfce7;
        color: #15803d;
    }

    .subsub-row-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 12px 14px;
        transition: border-color 0.15s ease;
    }

    .subsub-row-card:focus-within {
        border-color: #86efac;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
    }

    .preview-hierarchy-table th {
        background: #f8fafd;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .preview-hierarchy-table td {
        font-size: 0.81rem;
        vertical-align: top;
    }

    @media (max-width: 767.98px) {
        .preview-hierarchy-table thead {
            display: none;
        }
        .preview-hierarchy-table,
        .preview-hierarchy-table tbody,
        .preview-hierarchy-table tr,
        .preview-hierarchy-table td {
            display: block;
            width: 100% !important;
        }
        .preview-hierarchy-table td {
            border-left: 0 !important;
            border-right: 0 !important;
        }
        .preview-hierarchy-table td[data-label]::before {
            content: attr(data-label);
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 4px;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-3" id="vueKlasifikasiCreate">

    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h5 class="fw-bold text-navy mb-1" style="font-size: 1.2rem; letter-spacing: -0.02em;">
                Tambah Kode Klasifikasi Arsip
            </h5>
            <small class="text-muted">Susun klasifikasi arsip secara berjenjang: Pokok Masalah, Sub Masalah, dan Sub-sub Masalah.</small>
        </div>
        <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-sm btn-light border px-3 py-2" style="border-radius: 10px; font-size: 0.8rem;">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('kode-klasifikasi.store') }}" method="POST">
        @csrf

        <div class="card border-0 card-accent-colorful klas-surface-card mb-3">
            <div class="card-body p-3 p-md-4 d-flex flex-column gap-4">

                <!-- 1. POKOK MASALAH -->
                <div class="klas-step-box">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <h6 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                            <span class="form-step-badge step-blue">1</span>
                            <span>Pokok Masalah</span>
                        </h6>
                        <small class="text-muted" style="font-size: 0.74rem;">Contoh: <strong>KP</strong> — Kepegawaian</small>
                    </div>

                    @if(!empty($existingPokoks))
                    <div class="mb-3">
                        <div class="small text-muted mb-1.5" style="font-size: 0.73rem;">Pilih dari Pokok Masalah yang sudah ada (opsional):</div>
                        <div class="d-flex flex-wrap gap-1.5">
                            <button
                                v-for="p in existingPokoks"
                                :key="p.kode_pokok"
                                type="button"
                                class="klas-quick-chip"
                                :class="{ 'is-active': kodePokok.toUpperCase() === p.kode_pokok }"
                                @click="selectPokok(p)"
                            >
                                <span class="text-primary fw-bold">[[ p.kode_pokok ]].</span>
                                <span>[[ p.pokok_masalah || 'Isi uraian' ]]</span>
                            </button>
                        </div>
                    </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-navy">Kode Pokok <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="kode_pokok"
                                v-model="kodePokok"
                                @input="kodePokok = kodePokok.toUpperCase()"
                                class="form-control fw-bold"
                                placeholder="KP"
                                maxlength="20"
                                required
                            >
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold text-navy">Uraian Pokok Masalah <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="pokok_masalah"
                                v-model="pokokMasalah"
                                class="form-control"
                                placeholder="Contoh: Kepegawaian"
                                maxlength="255"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- 2. SUB MASALAH -->
                <div class="klas-step-box">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <h6 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                            <span class="form-step-badge step-green">2</span>
                            <span>Sub Masalah</span>
                        </h6>
                        <small class="text-muted" style="font-size: 0.74rem;">Contoh: <strong>01</strong> — Pengadaan Pegawai</small>
                    </div>

                    <div v-if="filteredSubs.length > 0" class="mb-3">
                        <div class="small text-muted mb-1.5" style="font-size: 0.73rem;">Pilih dari Sub Masalah di bawah <strong>[[ kodePokok ]]</strong> (opsional):</div>
                        <div class="d-flex flex-wrap gap-1.5">
                            <button
                                v-for="s in filteredSubs"
                                :key="s.kode_pokok + '.' + s.kode_sub"
                                type="button"
                                class="klas-quick-chip"
                                :class="{ 'is-active': kodeSub === s.kode_sub }"
                                @click="selectSub(s)"
                            >
                                <span class="text-success fw-bold">[[ s.kode_sub ]].</span>
                                <span>[[ s.sub_masalah || 'Isi uraian' ]]</span>
                            </button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-navy">Kode Sub <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="kode_sub"
                                v-model="kodeSub"
                                class="form-control fw-bold"
                                placeholder="01"
                                maxlength="20"
                                required
                            >
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold text-navy">Uraian Sub Masalah <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="sub_masalah"
                                v-model="subMasalah"
                                class="form-control"
                                placeholder="Contoh: Pengadaan Pegawai"
                                maxlength="255"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- 3. SUB-SUB MASALAH (Bisa Tambah Banyak Sekaligus) -->
                <div class="klas-step-box">
                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
                        <h6 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                            <span class="form-step-badge step-purple">3</span>
                            <span>Sub-sub Masalah</span>
                        </h6>
                        <button type="button" class="btn btn-sm btn-navy px-3 py-1.5 d-inline-flex align-items-center gap-1" style="font-size: 0.76rem; border-radius: 9px;" @click="addSubSub">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Baris Sub-sub Masalah</span>
                        </button>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <div v-for="(row, idx) in subSubs" :key="row._key" class="subsub-row-card">
                            <div class="row g-2 align-items-end">
                                <div class="col-sm-4 col-md-3">
                                    <label class="form-label mb-1" style="font-size: 0.73rem; font-weight: 600; color: #475569;">Kode Sub-sub <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        :name="'sub_subs[' + idx + '][kode_sub_sub]'"
                                        v-model="row.kode_sub_sub"
                                        class="form-control form-control-sm fw-bold"
                                        style="height: 36px;"
                                        placeholder="01.01"
                                        maxlength="30"
                                        required
                                    >
                                </div>
                                <div class="col-sm-8 col-md-6">
                                    <label class="form-label mb-1" style="font-size: 0.73rem; font-weight: 600; color: #475569;">Uraian Sub-sub Masalah <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        :name="'sub_subs[' + idx + '][sub_sub_masalah]'"
                                        v-model="row.sub_sub_masalah"
                                        class="form-control form-control-sm"
                                        style="height: 36px;"
                                        placeholder="Contoh: Penyusunan Formasi dan Kebutuhan Pegawai"
                                        maxlength="255"
                                        required
                                    >
                                </div>
                                <div class="col-md-3 d-flex align-items-center justify-content-between justify-content-md-end gap-2">
                                    <span class="nomor-surat-pill" style="font-size: 0.73rem;" title="Kode lengkap yang akan disimpan">
                                        [[ formatFullKode(row.kode_sub_sub) ]]
                                    </span>
                                    <button
                                        v-if="subSubs.length > 1"
                                        type="button"
                                        class="action-icon-btn danger"
                                        title="Hapus baris"
                                        @click="removeSubSub(idx)"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Preview Struktur 3 Kolom -->
                <div>
                    <div class="small fw-bold text-navy mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-table text-primary"></i>
                        <span>Pratinjau Struktur Klasifikasi</span>
                    </div>
                    <div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 11px;">
                        <table class="table table-bordered preview-hierarchy-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 24%;">Pokok Masalah</th>
                                    <th style="width: 28%;">Sub Masalah</th>
                                    <th>Sub-sub Masalah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="Pokok Masalah">
                                        <div class="fw-bold text-navy">[[ (kodePokok || 'KP').toUpperCase() ]].</div>
                                        <div class="text-secondary">[[ pokokMasalah || 'Kepegawaian' ]]</div>
                                    </td>
                                    <td data-label="Sub Masalah">
                                        <div class="fw-bold text-navy">[[ kodeSub || '01' ]].</div>
                                        <div class="text-secondary">[[ subMasalah || 'Pengadaan Pegawai' ]]</div>
                                    </td>
                                    <td data-label="Sub-sub Masalah">
                                        <div v-for="(row, idx) in subSubs" :key="'prev-' + row._key" class="d-flex align-items-baseline justify-content-between gap-2" :class="{ 'mt-1.5 pt-1.5 border-top': idx > 0 }">
                                            <div>
                                                <span class="fw-bold text-navy">[[ normalizeSubSub(row.kode_sub_sub) || '01.01' ]].</span>
                                                <span class="text-secondary ms-1">[[ row.sub_sub_masalah || 'Uraian sub-sub masalah...' ]]</span>
                                            </div>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle flex-shrink-0" style="font-size: 0.68rem;">
                                                [[ formatFullKode(row.kode_sub_sub) ]]
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('kode-klasifikasi.index') }}" class="btn btn-light border px-4 py-2 small fw-semibold" style="border-radius: 10px;">Batal</a>
                    <button type="submit" class="btn btn-navy px-4 py-2 small fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px;">
                        <i class="bi bi-check-lg"></i>
                        <span>Simpan Klasifikasi ([[ subSubs.length ]] Kode)</span>
                    </button>
                </div>

            </div>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mountEl = document.getElementById('vueKlasifikasiCreate');
    if (!mountEl || typeof Vue === 'undefined') return;

    const { createApp, ref, computed } = Vue;
    const oldSubSubs = @json(old('sub_subs', []));
    const existingPokoks = @json($existingPokoks ?? []);
    const existingSubs = @json($existingSubs ?? []);

    createApp({
        delimiters: ['[[', ']]'],
        setup() {
            let keyCounter = 1;
            const kodePokok = ref(@json(old('kode_pokok', '')));
            const pokokMasalah = ref(@json(old('pokok_masalah', '')));
            const kodeSub = ref(@json(old('kode_sub', '')));
            const subMasalah = ref(@json(old('sub_masalah', '')));

            const initialRows = Array.isArray(oldSubSubs) && oldSubSubs.length > 0
                ? oldSubSubs.map(r => ({
                    _key: keyCounter++,
                    kode_sub_sub: r.kode_sub_sub || '',
                    sub_sub_masalah: r.sub_sub_masalah || '',
                }))
                : [{ _key: keyCounter++, kode_sub_sub: '', sub_sub_masalah: '' }];

            const subSubs = ref(initialRows);

            const filteredSubs = computed(() => {
                const kp = (kodePokok.value || '').trim().toUpperCase();
                if (!kp) return [];
                return existingSubs.filter(s => s.kode_pokok === kp);
            });

            const selectPokok = (p) => {
                kodePokok.value = p.kode_pokok;
                if (p.pokok_masalah) pokokMasalah.value = p.pokok_masalah;
            };

            const selectSub = (s) => {
                kodeSub.value = s.kode_sub;
                if (s.sub_masalah) subMasalah.value = s.sub_masalah;
                if (subSubs.value.length === 1 && !subSubs.value[0].kode_sub_sub) {
                    subSubs.value[0].kode_sub_sub = s.kode_sub + '.01';
                }
            };

            const normalizeSubSub = (rawSubSub) => {
                const sub = (kodeSub.value || '').trim().replace(/^\.+|\.+$/g, '');
                const ss = (rawSubSub || '').trim().replace(/^\.+|\.+$/g, '');
                if (!ss) return '';
                if (sub && !ss.includes('.')) return sub + '.' + ss;
                return ss;
            };

            const formatFullKode = (rawSubSub) => {
                const kp = ((kodePokok.value || '').trim().replace(/^\.+|\.+$/g, '') || 'KP').toUpperCase();
                const sub = (kodeSub.value || '').trim().replace(/^\.+|\.+$/g, '') || '01';
                const ss = normalizeSubSub(rawSubSub) || (sub + '.01');
                return kp + '.' + ss;
            };

            const addSubSub = () => {
                const sub = (kodeSub.value || '').trim().replace(/^\.+|\.+$/g, '');
                let nextCode = '';
                if (sub) {
                    const nextNum = String(subSubs.value.length + 1).padStart(2, '0');
                    nextCode = sub + '.' + nextNum;
                }
                subSubs.value.push({
                    _key: keyCounter++,
                    kode_sub_sub: nextCode,
                    sub_sub_masalah: '',
                });
            };

            const removeSubSub = (idx) => {
                if (subSubs.value.length > 1) {
                    subSubs.value.splice(idx, 1);
                }
            };

            return {
                existingPokoks,
                kodePokok,
                pokokMasalah,
                kodeSub,
                subMasalah,
                subSubs,
                filteredSubs,
                selectPokok,
                selectSub,
                normalizeSubSub,
                formatFullKode,
                addSubSub,
                removeSubSub,
            };
        },
    }).mount(mountEl);
});
</script>
@endpush
