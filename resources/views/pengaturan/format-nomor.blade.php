@extends('layouts.app')

@section('title', 'Format Nomor Surat - KARDUS')
@section('page_title', 'Format Nomor Surat')

@push('styles')
<style>
    .format-surface-card {
        border-radius: 16px !important;
        border: 1px solid #e6ecf5 !important;
        box-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.07) !important;
    }

    .format-preview-banner {
        background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 55%, #f5f3ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 14px;
        padding: 20px 22px;
    }

    .format-preview-output {
        font-size: 1.35rem;
        font-weight: 800;
        color: #162a68;
        letter-spacing: 0.01em;
        word-break: break-all;
        font-variant-numeric: tabular-nums;
    }

    .token-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #dbe4f0;
        font-size: 0.77rem;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .token-chip:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
        transform: translateY(-1px);
    }

    .token-chip code {
        color: #2563eb;
        font-weight: 700;
        font-size: 0.76rem;
        background: #eff6ff;
        padding: 1px 5px;
        border-radius: 5px;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-3" id="vueFormatNomorApp">

    <div class="row g-3">
        <!-- Main Editor Column -->
        <div class="col-lg-8">
            <div class="card border-0 card-accent-colorful format-surface-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold text-navy mb-1" style="font-size: 1.18rem; letter-spacing: -0.02em;">
                                Pengaturan Format Nomor Surat
                            </h5>
                            <small class="text-muted">Atur pola penomoran surat otomatis untuk agenda surat baru yang dicatat pegawai maupun petugas arsip.</small>
                        </div>
                        <span class="badge badge-masuk px-2.5 py-1.5" style="font-size: 0.7rem;">
                            <i class="bi bi-shield-check me-1"></i>Petugas Arsip &amp; Admin
                        </span>
                    </div>

                    <!-- Live Preview Banner -->
                    <div class="format-preview-banner mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.06em; color: #1d4ed8;">
                                <i class="bi bi-eye-fill me-1"></i>Pratinjau Hasil Nomor Surat
                            </span>
                            <span v-if="!hasSeqToken" class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.69rem;">
                                Wajib menyertakan {no} atau {no3}
                            </span>
                            <span v-else class="badge badge-masuk" style="font-size: 0.69rem;">
                                <i class="bi bi-check-circle-fill me-1"></i>Format Valid
                            </span>
                        </div>
                        <div class="format-preview-output mb-3">
                            [[ previewResult ]]
                        </div>
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <label class="form-label mb-1" style="font-size: 0.71rem; color: #475569; font-weight: 600;">Simulasi Kode</label>
                                <select v-model="simKode" class="form-select form-select-sm bg-white" style="height: 32px; font-size: 0.78rem;">
                                    @forelse($sampleKodes as $sk)
                                        <option value="{{ $sk->kode }}">{{ $sk->kode }}</option>
                                    @empty
                                        <option value="SR.04.02">SR.04.02</option>
                                        <option value="KU.02.01">KU.02.01</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label mb-1" style="font-size: 0.71rem; color: #475569; font-weight: 600;">Simulasi No. Urut</label>
                                <input type="number" v-model.number="simNo" min="1" max="9999" class="form-control form-control-sm bg-white" style="height: 32px; font-size: 0.78rem;">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label mb-1" style="font-size: 0.71rem; color: #475569; font-weight: 600;">Simulasi Tanggal</label>
                                <input type="date" v-model="simTanggal" class="form-control form-control-sm bg-white" style="height: 32px; font-size: 0.78rem;">
                            </div>
                        </div>
                    </div>

                    <!-- Form Input Format -->
                    <form action="{{ route('format-nomor.update') }}" method="POST" id="formatNomorForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="formatNomorInput" class="form-label small fw-bold text-navy">
                                Pola Format Nomor Surat <span class="text-danger">*</span>
                            </label>
                            <input
                                ref="formatInput"
                                id="formatNomorInput"
                                type="text"
                                name="format_nomor_surat"
                                v-model="template"
                                class="form-control fw-semibold"
                                style="height: 44px; font-size: 0.96rem; letter-spacing: 0.01em;"
                                placeholder="Contoh: {kode}/C.X.16/{no}/{tahun}"
                                maxlength="120"
                                required
                            >
                            <div class="form-text" style="font-size: 0.75rem;">
                                Ketik teks kode instansi langsung (mis. <code>C.X.16</code>) dan kombinasikan dengan variabel dinamis di bawah ini.
                            </div>
                        </div>

                        <!-- Clickable Variable Chips -->
                        <div class="mb-4">
                            <div class="small fw-semibold text-navy mb-2">Klik Variabel untuk Menyisipkan:</div>
                            <div class="d-flex flex-wrap gap-2">
                                <button
                                    v-for="item in tokens"
                                    :key="item.code"
                                    type="button"
                                    class="token-chip"
                                    @click="insertToken(item.code)"
                                    :title="item.desc"
                                >
                                    <code>[[ item.code ]]</code>
                                    <span>[[ item.label ]]</span>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                            <button
                                type="submit"
                                name="reset_default"
                                value="1"
                                class="btn btn-sm btn-light border px-3 py-2 small fw-semibold"
                                style="border-radius: 10px;"
                            >
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Kembalikan Default
                            </button>

                            <button
                                type="submit"
                                class="btn btn-sm btn-navy px-4 py-2 small fw-semibold d-inline-flex align-items-center gap-2"
                                style="border-radius: 10px;"
                                :disabled="!hasSeqToken"
                            >
                                <i class="bi bi-check-lg"></i>
                                <span>Simpan Format Nomor Surat</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Guide Column -->
        <div class="col-lg-4 d-flex flex-column gap-3">
            <!-- Info & Last Updated -->
            <div class="card border-0 format-surface-card">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-navy mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill text-primary"></i>
                        <span>Catatan Penerapan</span>
                    </h6>
                    <ul class="small text-muted ps-3 mb-3 d-flex flex-column gap-1.5" style="font-size: 0.77rem;">
                        <li>Format yang disimpan otomatis dipakai saat mencatat <strong>Agenda Surat baru</strong> oleh seluruh pengguna.</li>
                        <li>Nomor surat pada arsip lama yang sudah tersimpan <strong>tidak ikut berubah</strong> agar riwayat arsip tetap konsisten.</li>
                        <li>Variabel <code>{no}</code> atau <code>{no3}</code> wajib ada agar setiap surat tetap mendapat nomor urut otomatis.</li>
                    </ul>

                    <div class="p-2.5 px-3 rounded-3 border small" style="background: #f8fafd; border-color: #e6ecf5 !important; font-size: 0.75rem;">
                        <div class="d-flex justify-content-between gap-2 mb-1">
                            <span class="text-muted">Format Aktif</span>
                            <span class="fw-bold text-navy text-end">{{ $currentFormat }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Terakhir diubah</span>
                            <span class="text-navy text-end">
                                @if($setting && $setting->updated_at)
                                    {{ $setting->updated_at->format('d/m/Y H:i') }}
                                    @if($setting->updater)
                                        ({{ $setting->updater->name }})
                                    @endif
                                @else
                                    Default sistem
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mountEl = document.getElementById('vueFormatNomorApp');
    if (!mountEl || typeof Vue === 'undefined') return;

    const { createApp, ref, computed } = Vue;
    const romanMonths = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    createApp({
        delimiters: ['[[', ']]'],
        setup() {
            const template = ref(@json(old('format_nomor_surat', $currentFormat)));
            const simKode = ref(@json($sampleKodes->first()->kode ?? 'SR.04.02'));
            const simNo = ref(12);
            const simTanggal = ref(@json(date('Y-m-d')));
            const formatInput = ref(null);

            const tokens = [
                { code: '{kode}', label: 'Kode Klasifikasi', desc: 'Kode klasifikasi arsip surat (mis. SR.04.02)' },
                { code: '{no}', label: 'No. Urut', desc: 'Nomor urut otomatis (1, 2, 12)' },
                { code: '{no3}', label: 'No. Urut 3 Digit', desc: 'Nomor urut 3 digit (001, 002, 012)' },
                { code: '{tahun}', label: 'Tahun', desc: 'Tahun surat 4 digit (2026)' },
                { code: '{bulan}', label: 'Bulan Angka', desc: 'Bulan 2 digit (01-12)' },
                { code: '{bulan_romawi}', label: 'Bulan Romawi', desc: 'Bulan angka Romawi (I-XII)' },
            ];

            const renderPreview = (tpl) => {
                const raw = (tpl || '').trim() || @json($defaultFormat);
                const d = simTanggal.value ? new Date(simTanggal.value + 'T00:00:00') : new Date();
                const year = isNaN(d.getTime()) ? String(new Date().getFullYear()) : String(d.getFullYear());
                const month = isNaN(d.getTime()) ? (new Date().getMonth() + 1) : (d.getMonth() + 1);
                const noVal = Math.max(1, parseInt(simNo.value, 10) || 1);
                const noStr = String(noVal);
                const no3Str = noStr.padStart(3, '0');

                return raw
                    .replaceAll('{kode}', simKode.value || 'SR.04.02')
                    .replaceAll('{no3}', no3Str)
                    .replaceAll('{no}', noStr)
                    .replaceAll('{tahun}', year)
                    .replaceAll('{bulan_romawi}', romanMonths[month] || 'I')
                    .replaceAll('{bulan}', String(month).padStart(2, '0'));
            };

            const previewResult = computed(() => renderPreview(template.value));
            const hasSeqToken = computed(() => {
                const v = template.value || '';
                return v.includes('{no}') || v.includes('{no3}');
            });

            const insertToken = (code) => {
                const input = formatInput.value;
                if (input && typeof input.selectionStart === 'number') {
                    const start = input.selectionStart;
                    const end = input.selectionEnd;
                    const val = template.value || '';
                    template.value = val.slice(0, start) + code + val.slice(end);
                    Vue.nextTick(() => {
                        input.focus();
                        const pos = start + code.length;
                        input.setSelectionRange(pos, pos);
                    });
                } else {
                    template.value = (template.value || '') + code;
                }
            };

            return {
                template,
                simKode,
                simNo,
                simTanggal,
                formatInput,
                tokens,
                previewResult,
                hasSeqToken,
                insertToken,
            };
        },
    }).mount(mountEl);
});
</script>
@endpush
