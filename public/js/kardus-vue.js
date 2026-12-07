/**
 * KARDUS Vue 3 Progressive UI Engine
 * Provides reactive Topbar Quick Search (Ctrl+K), Floating Toast Stack,
 * Modern Delete Confirm Modal, Remind Pegawai Modal, Quick Preview Drawer,
 * Drag-and-Drop Lampiran Uploader, Live Nomor Surat Preview, and Animated KPI Counters.
 */
(function () {
    'use strict';

    if (typeof Vue === 'undefined') {
        console.warn('Vue 3 belum termuat.');
        return;
    }

    const { createApp, reactive, ref, computed, watch, onMounted, onBeforeUnmount, nextTick } = Vue;

    // Shared reactive global UI state
    const uiState = reactive({
        toasts: [],
        confirmModal: {
            open: false,
            title: 'Konfirmasi Hapus',
            message: 'Apakah Anda yakin ingin menghapus data ini?',
            itemLabel: '',
            confirmText: 'Ya, Hapus',
            formId: null,
            onConfirm: null,
        },
        drawer: {
            open: false,
            surat: null,
        },
    });

    let toastCounter = 0;

    function pushToast(message, type = 'success', duration = 3600) {
        if (!message) return;
        const id = ++toastCounter;
        uiState.toasts.push({ id, message, type });
        setTimeout(() => {
            const idx = uiState.toasts.findIndex((t) => t.id === id);
            if (idx !== -1) uiState.toasts.splice(idx, 1);
        }, duration);
    }

    function copyText(text, label = 'Teks') {
        if (!text) return;
        const done = () => pushToast(`${label} berhasil disalin: ${text}`, 'success', 2600);
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopy(text, done));
        } else {
            fallbackCopy(text, done);
        }
    }

    function fallbackCopy(text, cb) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            if (cb) cb();
        } catch (e) {
            // ignore
        }
        document.body.removeChild(ta);
    }

    // Expose clean global API for Blade pages
    window.KardusUI = {
        toast: pushToast,
        copy: copyText,
        confirmDelete(opts = {}) {
            uiState.confirmModal.title = opts.title || 'Hapus Arsip Surat';
            uiState.confirmModal.message = opts.message || 'Data yang dihapus tidak dapat dikembalikan.';
            uiState.confirmModal.itemLabel = opts.itemLabel || '';
            uiState.confirmModal.confirmText = opts.confirmText || 'Ya, Hapus';
            uiState.confirmModal.formId = opts.formId || null;
            uiState.confirmModal.onConfirm = opts.onConfirm || null;
            uiState.confirmModal.open = true;
        },
        openPreviewDrawer(surat) {
            uiState.drawer.surat = surat || null;
            uiState.drawer.open = true;
        },
        closeAll() {
            uiState.confirmModal.open = false;
            uiState.drawer.open = false;
        },
    };

    document.addEventListener('DOMContentLoaded', () => {
        // 1. Mount Global Vue 3 Overlays (Toasts, Confirm Delete Modal, Remind Modal, Quick Preview Drawer)
        const globalMount = document.getElementById('kardusGlobalUi');
        if (globalMount) {
            createApp({
                setup() {
                    const dismissToast = (id) => {
                        const idx = uiState.toasts.findIndex((t) => t.id === id);
                        if (idx !== -1) uiState.toasts.splice(idx, 1);
                    };

                    const closeConfirm = () => {
                        uiState.confirmModal.open = false;
                    };

                    const executeConfirm = () => {
                        const formId = uiState.confirmModal.formId;
                        const fn = uiState.confirmModal.onConfirm;
                        uiState.confirmModal.open = false;
                        if (formId) {
                            const form = document.getElementById(formId);
                            if (form) form.submit();
                        } else if (typeof fn === 'function') {
                            fn();
                        }
                    };

                    const closeDrawer = () => {
                        uiState.drawer.open = false;
                    };

                    const copyNomor = (nomor) => {
                        copyText(nomor, 'Nomor surat');
                    };

                    const onKeydown = (e) => {
                        if (e.key === 'Escape') {
                            window.KardusUI.closeAll();
                        }
                    };

                    onMounted(() => {
                        window.addEventListener('keydown', onKeydown);
                        // Trigger initial Laravel flash toasts if present
                        const flashSuccess = globalMount.dataset.flashSuccess;
                        const flashError = globalMount.dataset.flashError;
                        if (flashSuccess) pushToast(flashSuccess, 'success', 4200);
                        if (flashError) pushToast(flashError, 'error', 5000);
                    });

                    onBeforeUnmount(() => {
                        window.removeEventListener('keydown', onKeydown);
                    });

                    return {
                        state: uiState,
                        dismissToast,
                        closeConfirm,
                        executeConfirm,
                        closeDrawer,
                        copyNomor,
                    };
                },
                template: `
                    <div>
                        <!-- Floating Toast Stack -->
                        <div class="kardus-toast-stack" aria-live="polite">
                            <transition-group name="k-toast">
                                <div v-for="t in state.toasts" :key="t.id" class="kardus-toast" :class="'is-' + t.type">
                                    <div class="kardus-toast-icon">
                                        <i v-if="t.type === 'success'" class="bi bi-check-circle-fill"></i>
                                        <i v-else-if="t.type === 'error'" class="bi bi-exclamation-triangle-fill"></i>
                                        <i v-else class="bi bi-info-circle-fill"></i>
                                    </div>
                                    <div class="kardus-toast-msg">{{ t.message }}</div>
                                    <button type="button" class="kardus-toast-close" @click="dismissToast(t.id)" aria-label="Tutup">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </transition-group>
                        </div>

                        <!-- Modern Confirm Delete Modal -->
                        <transition name="k-fade">
                            <div v-if="state.confirmModal.open" class="kardus-modal-backdrop" @click.self="closeConfirm">
                                <div class="kardus-modal-card" role="dialog" aria-modal="true">
                                    <div class="kardus-modal-icon is-danger">
                                        <i class="bi bi-trash3-fill"></i>
                                    </div>
                                    <h5 class="fw-bold text-navy mb-1" style="font-size: 1.08rem;">{{ state.confirmModal.title }}</h5>
                                    <p class="small text-muted mb-2">{{ state.confirmModal.message }}</p>
                                    <div v-if="state.confirmModal.itemLabel" class="kardus-modal-pill mb-3">
                                        {{ state.confirmModal.itemLabel }}
                                    </div>
                                    <div class="d-flex justify-content-center gap-2 mt-3">
                                        <button type="button" class="btn btn-light border px-3 py-2 small fw-semibold" style="border-radius: 10px;" @click="closeConfirm">
                                            Batal
                                        </button>
                                        <button type="button" class="btn btn-danger px-4 py-2 small fw-semibold" style="border-radius: 10px;" @click="executeConfirm">
                                            <i class="bi bi-trash3 me-1"></i>{{ state.confirmModal.confirmText }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </transition>

                        <!-- Quick Preview Slide-Over Drawer -->
                        <transition name="k-drawer">
                            <div v-if="state.drawer.open && state.drawer.surat" class="kardus-drawer-backdrop" @click.self="closeDrawer">
                                <aside class="kardus-drawer-panel" role="dialog" aria-modal="true">
                                    <div class="kardus-drawer-header">
                                        <div>
                                            <span class="badge mb-1" :class="state.drawer.surat.jenis_surat === 'Masuk' ? 'badge-masuk' : 'badge-keluar'" style="font-size: 0.68rem; padding: 4px 9px;">
                                                <i :class="state.drawer.surat.jenis_surat === 'Masuk' ? 'bi bi-arrow-down-left' : 'bi bi-arrow-up-right'"></i>
                                                NASKAH {{ state.drawer.surat.jenis_surat.toUpperCase() }}
                                            </span>
                                            <h6 class="fw-bold text-navy mb-0 mt-1" style="font-size: 1rem;">Pratinjau Cepat Agenda</h6>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-light border rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" @click="closeDrawer" aria-label="Tutup">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <div class="kardus-drawer-body">
                                        <div class="p-3 rounded-3 mb-3 d-flex align-items-center justify-content-between gap-2" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                                            <div class="overflow-hidden">
                                                <div style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.05em; color: #4338ca; font-weight: 700;">Nomor Surat</div>
                                                <div class="fw-bold text-navy text-truncate" style="font-size: 0.98rem;">{{ state.drawer.surat.nomor_surat }}</div>
                                            </div>
                                            <button type="button" class="btn btn-sm bg-white border px-2.5 py-1.5 small fw-semibold flex-shrink-0" style="border-radius: 8px; color: #3730a3;" @click="copyNomor(state.drawer.surat.nomor_surat)">
                                                <i class="bi bi-clipboard me-1"></i>Salin
                                            </button>
                                        </div>

                                        <div class="mb-3">
                                            <div class="kardus-meta-label">Perihal / Indeks Berkas</div>
                                            <div class="fw-semibold text-navy" style="font-size: 0.92rem; line-height: 1.45;">{{ state.drawer.surat.indeks_berkas }}</div>
                                        </div>

                                        <div v-if="state.drawer.surat.isi_ringkas" class="mb-3">
                                            <div class="kardus-meta-label">Isi Ringkas</div>
                                            <div class="small text-secondary" style="line-height: 1.5;">{{ state.drawer.surat.isi_ringkas }}</div>
                                        </div>

                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <div class="kardus-info-tile">
                                                    <div class="kardus-meta-label">Tanggal Surat</div>
                                                    <div class="small fw-semibold text-navy"><i class="bi bi-calendar3 text-info me-1"></i>{{ state.drawer.surat.tanggal_full }}</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="kardus-info-tile">
                                                    <div class="kardus-meta-label">Sifat &amp; Lembar</div>
                                                    <div class="small fw-semibold text-navy">{{ state.drawer.surat.sifat_surat }} &bull; {{ state.drawer.surat.jumlah_hal }} lbr</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="kardus-info-tile">
                                                    <div class="kardus-meta-label">Pengirim / Pencipta</div>
                                                    <div class="small fw-semibold text-navy text-truncate" :title="state.drawer.surat.pegawai">{{ state.drawer.surat.pegawai }}</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="kardus-info-tile">
                                                    <div class="kardus-meta-label">Wilayah Kerja</div>
                                                    <div class="small fw-semibold text-navy text-truncate" :title="state.drawer.surat.wilker">
                                                        <i class="bi bi-geo-alt-fill me-1" style="color: #f97316;"></i>{{ state.drawer.surat.wilker }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="kardus-info-tile">
                                                    <div class="kardus-meta-label">Klasifikasi Arsip</div>
                                                    <div class="small fw-semibold text-navy">{{ state.drawer.surat.klasifikasi }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div v-if="state.drawer.surat.has_file" class="p-3 rounded-3 border mb-2" style="background: #f5f3ff; border-color: #ddd6fe !important;">
                                            <div class="d-flex align-items-center justify-content-between gap-2">
                                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                    <i class="bi bi-file-earmark-check-fill text-primary fs-5 flex-shrink-0"></i>
                                                    <div class="overflow-hidden">
                                                        <div class="small fw-bold text-navy">Lampiran Digital Tersedia</div>
                                                        <div class="text-truncate" style="font-size: 0.72rem; color: var(--text-muted);">
                                                            {{ state.drawer.surat.file_name }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <a :href="state.drawer.surat.lampiran_url" target="_blank" class="btn btn-sm bg-white border fw-semibold flex-shrink-0" style="font-size: 0.74rem; border-radius: 8px; color: #7c3aed;">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="kardus-drawer-footer">
                                        <a :href="state.drawer.surat.edit_url" class="btn btn-light border flex-fill py-2 small fw-semibold" style="border-radius: 10px;">
                                            <i class="bi bi-pencil-square me-1 text-warning"></i>Ubah Surat
                                        </a>
                                        <a :href="state.drawer.surat.show_url" class="btn btn-navy flex-fill py-2 small fw-semibold" style="border-radius: 10px;">
                                            <i class="bi bi-arrow-up-right-square me-1"></i>Detail Lengkap
                                        </a>
                                    </div>
                                </aside>
                            </div>
                        </transition>
                    </div>
                `,
            }).mount(globalMount);
        }

        // 2. Mount Vue 3 Topbar Quick Search (Ctrl+K + Keyboard Navigation)
        const searchMount = document.getElementById('vueQuickSearch');
        if (searchMount) {
            const searchUrl = searchMount.dataset.searchUrl;
            const indexUrl = searchMount.dataset.indexUrl;
            const initialQuery = searchMount.dataset.initialQuery || '';

            createApp({
                setup() {
                    const query = ref(initialQuery);
                    const results = ref([]);
                    const open = ref(false);
                    const loading = ref(false);
                    const activeIdx = ref(-1);
                    const inputRef = ref(null);
                    const wrapRef = ref(null);
                    let timer = null;

                    const fetchResults = (q) => {
                        loading.value = true;
                        fetch(searchUrl + '?q=' + encodeURIComponent(q), {
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        })
                            .then((r) => r.json())
                            .then((data) => {
                                results.value = data.surats || [];
                                activeIdx.value = results.value.length > 0 ? 0 : -1;
                                open.value = true;
                            })
                            .catch(() => {
                                results.value = [];
                                open.value = false;
                            })
                            .finally(() => {
                                loading.value = false;
                            });
                    };

                    const onInput = () => {
                        const q = query.value.trim();
                        clearTimeout(timer);
                        if (q.length < 2) {
                            results.value = [];
                            open.value = false;
                            loading.value = false;
                            return;
                        }
                        timer = setTimeout(() => fetchResults(q), 200);
                    };

                    const clearQuery = () => {
                        query.value = '';
                        results.value = [];
                        open.value = false;
                        nextTick(() => inputRef.value && inputRef.value.focus());
                    };

                    const onKeydown = (e) => {
                        if (!open.value) return;
                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            if (results.value.length) {
                                activeIdx.value = (activeIdx.value + 1) % results.value.length;
                            }
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            if (results.value.length) {
                                activeIdx.value = (activeIdx.value - 1 + results.value.length) % results.value.length;
                            }
                        } else if (e.key === 'Enter' && activeIdx.value >= 0 && results.value[activeIdx.value]) {
                            e.preventDefault();
                            window.location.href = results.value[activeIdx.value].url;
                        } else if (e.key === 'Escape') {
                            open.value = false;
                        }
                    };

                    const onGlobalKeydown = (e) => {
                        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                            e.preventDefault();
                            if (inputRef.value) {
                                inputRef.value.focus();
                                inputRef.value.select();
                            }
                        }
                    };

                    const onOutsideClick = (e) => {
                        if (wrapRef.value && !wrapRef.value.contains(e.target)) {
                            open.value = false;
                        }
                    };

                    onMounted(() => {
                        window.addEventListener('keydown', onGlobalKeydown);
                        document.addEventListener('click', onOutsideClick);
                    });

                    onBeforeUnmount(() => {
                        window.removeEventListener('keydown', onGlobalKeydown);
                        document.removeEventListener('click', onOutsideClick);
                    });

                    return {
                        indexUrl,
                        query,
                        results,
                        open,
                        loading,
                        activeIdx,
                        inputRef,
                        wrapRef,
                        onInput,
                        clearQuery,
                        onKeydown,
                    };
                },
                template: `
                    <form :action="indexUrl" method="GET" class="quick-search-wrap d-none d-md-block" autocomplete="off" ref="wrapRef">
                        <i class="bi bi-search quick-search-icon"></i>
                        <input
                            ref="inputRef"
                            type="text"
                            name="search"
                            id="globalQuickSearch"
                            v-model="query"
                            @input="onInput"
                            @focus="query.trim().length >= 2 && (open = true)"
                            @keydown="onKeydown"
                            class="quick-search-input"
                            style="padding-right: 68px;"
                            placeholder="Cari nomor surat, perihal, atau pengirim..."
                        >
                        <div class="kardus-search-suffix">
                            <span v-if="loading" class="spinner-border spinner-border-sm text-success" style="width: 14px; height: 14px; border-width: 2px;"></span>
                            <button v-else-if="query" type="button" class="kardus-search-clear" @click="clearQuery" title="Bersihkan">
                                <i class="bi bi-x"></i>
                            </button>
                            <kbd v-else class="kardus-kbd">Ctrl K</kbd>
                        </div>

                        <transition name="k-pop">
                            <div v-if="open" class="quick-search-results show">
                                <div v-if="results.length === 0 && !loading" class="p-3 text-center small text-muted">
                                    <i class="bi bi-search d-block mb-1 opacity-50 fs-5"></i>
                                    Tidak ditemukan surat yang cocok.
                                </div>
                                <template v-else>
                                    <a
                                        v-for="(s, idx) in results"
                                        :key="s.id || idx"
                                        :href="s.url"
                                        class="quick-search-item"
                                        :class="{ 'is-active': idx === activeIdx }"
                                        @mouseenter="activeIdx = idx"
                                    >
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <span class="fw-bold text-navy" style="font-size: 0.75rem;">{{ s.nomor_surat || (s.kode + '/#' + s.no_berkas) }}</span>
                                            <span class="badge" :class="s.jenis === 'Masuk' ? 'badge-masuk' : 'badge-keluar'" style="font-size: 0.62rem; padding: 2px 7px;">{{ s.jenis }}</span>
                                        </div>
                                        <div class="small text-navy fw-medium text-truncate mt-1">{{ s.indeks }}</div>
                                        <div style="font-size: 0.7rem; color: var(--text-muted);">{{ s.pegawai }} &bull; {{ s.tanggal }}</div>
                                    </a>
                                    <div class="px-3 py-2 border-top d-flex justify-content-between align-items-center" style="background: #f8fafd; font-size: 0.7rem; color: var(--text-muted);">
                                        <span><kbd class="kardus-kbd-sm">&uarr;&darr;</kbd> Pilih &bull; <kbd class="kardus-kbd-sm">Enter</kbd> Buka</span>
                                        <a :href="indexUrl + '?search=' + encodeURIComponent(query)" class="fw-semibold text-emerald text-decoration-none">Lihat semua &rarr;</a>
                                    </div>
                                </template>
                            </div>
                        </transition>
                    </form>
                `,
            }).mount(searchMount);
        }

        // 3. Mount Vue 3 Drag-and-Drop Lampiran Uploader (on Surat Create/Edit Form)
        const uploaderMount = document.getElementById('vueLampiranUploader');
        if (uploaderMount) {
            const fileInputId = uploaderMount.dataset.inputId || 'lampiranFileInput';
            createApp({
                setup() {
                    const dragging = ref(false);
                    const fileName = ref('');
                    const fileSizeText = ref('');
                    const fileType = ref('');
                    const previewUrl = ref('');
                    const errorMsg = ref('');

                    const formatBytes = (bytes) => {
                        if (bytes < 1024) return bytes + ' B';
                        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                    };

                    const handleFile = (file) => {
                        errorMsg.value = '';
                        if (previewUrl.value) {
                            URL.revokeObjectURL(previewUrl.value);
                            previewUrl.value = '';
                        }
                        if (!file) {
                            fileName.value = '';
                            fileSizeText.value = '';
                            fileType.value = '';
                            return;
                        }
                        const allowed = ['application/pdf', 'image/jpeg', 'image/png'];
                        const extOk = /\.(pdf|jpe?g|png)$/i.test(file.name);
                        if (!allowed.includes(file.type) && !extOk) {
                            errorMsg.value = 'Format file harus PDF, JPG, atau PNG.';
                            clearFile();
                            return;
                        }
                        if (file.size > 5 * 1024 * 1024) {
                            errorMsg.value = 'Ukuran file melebihi batas maksimal 5 MB.';
                            clearFile();
                            return;
                        }
                        fileName.value = file.name;
                        fileSizeText.value = formatBytes(file.size);
                        fileType.value = file.type === 'application/pdf' || /\.pdf$/i.test(file.name) ? 'pdf' : 'image';
                        if (fileType.value === 'image') {
                            previewUrl.value = URL.createObjectURL(file);
                        }
                    };

                    const triggerBrowse = () => {
                        const input = document.getElementById(fileInputId);
                        if (input) input.click();
                    };

                    const onDrop = (e) => {
                        dragging.value = false;
                        const files = e.dataTransfer?.files;
                        if (!files || !files.length) return;
                        const input = document.getElementById(fileInputId);
                        if (input && typeof DataTransfer !== 'undefined') {
                            const dt = new DataTransfer();
                            dt.items.add(files[0]);
                            input.files = dt.files;
                        }
                        handleFile(files[0]);
                    };

                    const clearFile = () => {
                        const input = document.getElementById(fileInputId);
                        if (input) input.value = '';
                        if (previewUrl.value) {
                            URL.revokeObjectURL(previewUrl.value);
                            previewUrl.value = '';
                        }
                        fileName.value = '';
                        fileSizeText.value = '';
                        fileType.value = '';
                    };

                    onMounted(() => {
                        const input = document.getElementById(fileInputId);
                        if (input) {
                            input.addEventListener('change', (e) => {
                                handleFile(e.target.files?.[0] || null);
                            });
                        }
                    });

                    return {
                        dragging,
                        fileName,
                        fileSizeText,
                        fileType,
                        previewUrl,
                        errorMsg,
                        triggerBrowse,
                        onDrop,
                        clearFile,
                    };
                },
                template: `
                    <div>
                        <div
                            class="kardus-dropzone"
                            :class="{ 'is-dragging': dragging, 'has-file': !!fileName }"
                            @click="!fileName && triggerBrowse()"
                            @dragover.prevent="dragging = true"
                            @dragleave.prevent="dragging = false"
                            @drop.prevent="onDrop"
                        >
                            <template v-if="!fileName">
                                <div class="kardus-dropzone-icon">
                                    <i class="bi bi-cloud-arrow-up-fill"></i>
                                </div>
                                <div class="small fw-semibold text-navy">Tarik &amp; lepas file lampiran ke sini, atau <span class="text-emerald text-decoration-underline">pilih file</span></div>
                                <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 2px;">Mendukung format PDF, JPG, atau PNG &bull; Maksimal 5 MB</div>
                            </template>

                            <template v-else>
                                <div class="d-flex align-items-center justify-content-between gap-3 w-100 text-start">
                                    <div class="d-flex align-items-center gap-3 overflow-hidden">
                                        <img v-if="fileType === 'image' && previewUrl" :src="previewUrl" alt="Preview" style="width: 48px; height: 48px; object-fit: cover; border-radius: 9px; border: 1px solid #d1fae5; flex-shrink: 0;">
                                        <div v-else class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; border-radius: 10px; background: #fee2e2; color: #dc2626; font-size: 1.35rem;">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </div>
                                        <div class="overflow-hidden">
                                            <div class="small fw-bold text-navy text-truncate">{{ fileName }}</div>
                                            <div class="d-flex align-items-center gap-2 mt-0.5">
                                                <span class="badge badge-masuk" style="font-size: 0.65rem;">Siap Diunggah</span>
                                                <span style="font-size: 0.72rem; color: var(--text-muted);">{{ fileSizeText }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                        <button type="button" class="btn btn-sm btn-light border px-2.5 py-1" style="font-size: 0.74rem; border-radius: 8px;" @click.stop="triggerBrowse">Ganti</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.74rem; border-radius: 8px;" @click.stop="clearFile" title="Batalkan file">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div v-if="errorMsg" class="small text-danger mt-1 d-flex align-items-center gap-1" style="font-size: 0.76rem;">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span>{{ errorMsg }}</span>
                        </div>
                    </div>
                `,
            }).mount(uploaderMount);
        }

        // 4. Mount Vue 3 Live Nomor Surat Preview (on Create Form)
        const nomorPreviewEl = document.getElementById('vueNomorPreview');
        if (nomorPreviewEl && nomorPreviewEl.dataset.isCreate === '1') {
            const klasSelect = document.getElementById('kode_klasifikasi_id');
            const tglInput = document.querySelector('input[name="tanggal_surat"]');
            const formatTemplate = nomorPreviewEl.dataset.formatTemplate || '{kode}/C.X.16/{no}/{tahun}';
            const romanMonths = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

            createApp({
                setup() {
                    const selectedKode = ref('');
                    const selectedYear = ref(String(new Date().getFullYear()));
                    const selectedMonth = ref(new Date().getMonth() + 1);

                    const syncValues = () => {
                        if (klasSelect) {
                            const opt = klasSelect.options[klasSelect.selectedIndex];
                            if (opt && opt.value) {
                                const match = opt.text.match(/\[([^\]]+)\]/);
                                selectedKode.value = match ? match[1].trim() : '';
                            } else {
                                selectedKode.value = '';
                            }
                        }
                        if (tglInput && tglInput.value) {
                            const parts = tglInput.value.split('-');
                            if (parts.length >= 2) {
                                selectedYear.value = parts[0] || String(new Date().getFullYear());
                                selectedMonth.value = parseInt(parts[1], 10) || (new Date().getMonth() + 1);
                            }
                        }
                    };

                    const previewText = computed(() => {
                        const kode = selectedKode.value || 'Kode Klasifikasi';
                        const monthNum = selectedMonth.value;
                        return formatTemplate
                            .replaceAll('{kode}', kode)
                            .replaceAll('{no3}', '[Auto]')
                            .replaceAll('{no}', '[Auto]')
                            .replaceAll('{tahun}', selectedYear.value)
                            .replaceAll('{bulan_romawi}', romanMonths[monthNum] || 'I')
                            .replaceAll('{bulan}', String(monthNum).padStart(2, '0'));
                    });

                    const isReady = computed(() => !!selectedKode.value);

                    onMounted(() => {
                        syncValues();
                        if (klasSelect) klasSelect.addEventListener('change', syncValues);
                        if (tglInput) tglInput.addEventListener('change', syncValues);
                    });

                    return { previewText, isReady };
                },
                template: `
                    <div class="kardus-live-nomor" :class="{ 'is-ready': isReady }">
                        <span class="kardus-live-dot"></span>
                        <span class="text-truncate fw-semibold">{{ previewText }}</span>
                    </div>
                `,
            }).mount(nomorPreviewEl);
        }

        // 5. Smooth Animated KPI Counters on Dashboard (progressive enhancement)
        document.querySelectorAll('[data-vue-counter]').forEach((el) => {
            const target = parseInt(el.dataset.vueCounter, 10);
            if (isNaN(target) || target <= 0) return;
            const duration = 650;
            const start = performance.now();
            const fmt = new Intl.NumberFormat('en-US');
            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = fmt.format(Math.round(target * eased));
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });

        // 6. Clean Delegated Event Handlers for data-kardus-* triggers (safe for quotes/newlines)
        document.addEventListener('click', (e) => {
            const copyEl = e.target.closest('[data-kardus-copy]');
            if (copyEl) {
                e.preventDefault();
                copyText(copyEl.dataset.kardusCopy, copyEl.dataset.kardusCopyLabel || 'Nomor surat');
                return;
            }

            const previewEl = e.target.closest('[data-kardus-preview]');
            if (previewEl) {
                e.preventDefault();
                try {
                    const payload = JSON.parse(previewEl.dataset.kardusPreview);
                    window.KardusUI.openPreviewDrawer(payload);
                } catch (err) {
                    if (previewEl.dataset.fallbackUrl) {
                        window.location.href = previewEl.dataset.fallbackUrl;
                    }
                }
                return;
            }

            const deleteEl = e.target.closest('[data-kardus-delete]');
            if (deleteEl) {
                e.preventDefault();
                try {
                    const payload = JSON.parse(deleteEl.dataset.kardusDelete);
                    window.KardusUI.confirmDelete(payload);
                } catch (err) {
                    // ignore
                }
            }
        });
    });
})();
