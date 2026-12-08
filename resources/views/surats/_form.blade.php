<div class="card border-0 card-accent-green">
    <div class="card-body p-3 p-md-4 p-lg-5">

        <!-- 1. Identitas & Klasifikasi Surat -->
        <div class="mb-4">
            <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <span class="form-step-badge step-blue">1</span>
                <span>Identitas &amp; Klasifikasi Surat</span>
            </h6>
            <div class="row g-3">
                @php
                    $selectedJenis = old('jenis_surat', $surat->jenis_surat ?? request('jenis_surat', 'Masuk'));
                @endphp
                <div class="col-12">
                    <label class="form-label small fw-medium mb-2">Jenis Naskah <span class="text-danger">*</span></label>
                    <div class="jenis-toggle-grid" style="max-width: 480px;">
                        <div>
                            <input type="radio" name="jenis_surat" id="jenisMasuk" value="Masuk" class="jenis-radio-input" {{ $selectedJenis === 'Masuk' ? 'checked' : '' }} required>
                            <label for="jenisMasuk" class="jenis-toggle-card is-masuk mb-0">
                                <span class="jenis-toggle-icon" style="background: #dcfce7; color: #16a34a;">
                                    <i class="bi bi-inbox-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold text-navy small lh-sm">Naskah Masuk</div>
                                    <div style="font-size: 0.68rem; color: var(--text-muted);">Surat diterima</div>
                                </div>
                                <i class="bi bi-check-circle-fill jenis-toggle-check"></i>
                            </label>
                        </div>
                        <div>
                            <input type="radio" name="jenis_surat" id="jenisKeluar" value="Keluar" class="jenis-radio-input" {{ $selectedJenis === 'Keluar' ? 'checked' : '' }} required>
                            <label for="jenisKeluar" class="jenis-toggle-card is-keluar mb-0">
                                <span class="jenis-toggle-icon" style="background: #dbeafe; color: #2563eb;">
                                    <i class="bi bi-send-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold text-navy small lh-sm">Naskah Keluar</div>
                                    <div style="font-size: 0.68rem; color: var(--text-muted);">Surat diterbitkan</div>
                                </div>
                                <i class="bi bi-check-circle-fill jenis-toggle-check"></i>
                            </label>
                        </div>
                    </div>
                </div>
                @php
                    $isKeluar = $selectedJenis === 'Keluar';
                    $tanggalDiterimaValue = old(
                        'tanggal_surat_diterima',
                        isset($surat) && $surat->tanggal_surat_diterima
                            ? $surat->tanggal_surat_diterima->format('Y-m-d')
                            : ($isKeluar ? '' : date('Y-m-d'))
                    );
                @endphp
                <div id="tanggalSuratCol" class="{{ $isKeluar ? 'col-sm-6 col-md-6' : 'col-sm-6 col-md-4' }}">
                    <label class="form-label small fw-medium">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', isset($surat) && $surat->tanggal_surat ? $surat->tanggal_surat->format('Y-m-d') : date('Y-m-d')) }}" required>
                </div>
                <div id="tanggalDiterimaCol" class="col-sm-6 col-md-4 {{ $isKeluar ? 'd-none' : '' }}">
                    <label class="form-label small fw-medium">Tanggal Diterima</label>
                    <input type="date" id="tanggalSuratDiterimaInput" name="tanggal_surat_diterima" class="form-control" value="{{ $tanggalDiterimaValue }}" data-default-date="{{ date('Y-m-d') }}" {{ $isKeluar ? 'disabled' : '' }}>
                </div>
                <div id="sifatSuratCol" class="{{ $isKeluar ? 'col-sm-6 col-md-6' : 'col-sm-12 col-md-4' }}">
                    <label class="form-label small fw-medium">Sifat Surat <span class="text-danger">*</span></label>
                    <select name="sifat_surat" class="form-select" required>
                        @foreach(['Biasa', 'Terbatas', 'Rahasia', 'Sangat Rahasia'] as $ss)
                            <option value="{{ $ss }}" {{ old('sifat_surat', $surat->sifat_surat ?? 'Biasa') == $ss ? 'selected' : '' }}>{{ $ss }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Wilayah Kerja <span class="text-danger">*</span></label>
                    <select name="wilayah_kerja_id" id="wilayah_kerja_id" class="form-select select-wilker" required data-placeholder="-- Pilih Wilayah Kerja --">
                        <option value="">-- Pilih Wilayah Kerja --</option>
                        @foreach($wilayahKerjas as $wk)
                            <option value="{{ $wk->id }}" 
                                    data-data='{"value": {{ $wk->id }}, "text": "{{ addslashes($wk->nama) }}", "kode": "{{ $wk->kode ?? '' }}"}'
                                    {{ old('wilayah_kerja_id', $surat->wilayah_kerja_id ?? '') == $wk->id ? 'selected' : '' }}>
                                {{ $wk->nama }} {{ $wk->kode ? '(' . $wk->kode . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Pencipta / Pengirim Surat</label>
                    @if(!auth()->check() || auth()->user()->canViewAllSurats())
                        <select name="pegawai_id" id="pegawai_id" class="form-select select-pegawai" data-placeholder="-- Tidak Ditentukan / Eksternal --">
                            <option value="">-- Tidak Ditentukan / Eksternal --</option>
                            @php
                                $selectedPegawaiId = old('pegawai_id', $surat->pegawai_id ?? (auth()->user()?->pegawai_id ?? ''));
                            @endphp
                            @foreach($pegawais as $pegawai)
                                <option value="{{ $pegawai->id }}" 
                                        data-data='{"value": {{ $pegawai->id }}, "text": "{{ addslashes($pegawai->nama) }}", "nip": "{{ $pegawai->nip ?? '' }}", "jabatan": "{{ addslashes($pegawai->jabatan ?? '') }}"}'
                                        {{ $selectedPegawaiId == $pegawai->id ? 'selected' : '' }}>
                                    {{ $pegawai->nama }} {{ $pegawai->jabatan ? '— ' . $pegawai->jabatan : '' }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        @php
                            $currentPegawai = auth()->user()->pegawai;
                            $displayPegawai = $currentPegawai
                                ? $currentPegawai->nama . ($currentPegawai->jabatan ? ' — ' . $currentPegawai->jabatan : '')
                                : auth()->user()->name;
                        @endphp
                        <input type="hidden" name="pegawai_id" value="{{ auth()->user()->pegawai_id }}">
                        <input type="text" class="form-control bg-light fw-medium text-slate-800" value="{{ $displayPegawai }}" readonly style="cursor: not-allowed;">
                        <small class="text-muted" style="font-size: 0.7rem;">Otomatis sesuai petugas yang login</small>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Kode Klasifikasi Arsip <span class="text-danger">*</span></label>
                    <select name="kode_klasifikasi_id" id="kode_klasifikasi_id" class="form-select select-klasifikasi" required data-placeholder="-- Pilih Kode Klasifikasi --">
                        <option value="">-- Pilih Kode Klasifikasi --</option>
                        @foreach($kodeKlasifikasis as $kk)
                            <option value="{{ $kk->id }}" 
                                    data-data='{"value": {{ $kk->id }}, "text": "{{ addslashes($kk->kode . ' - ' . $kk->deskripsi) }}", "kode": "{{ $kk->kode }}", "deskripsi": "{{ addslashes($kk->deskripsi) }}"}'
                                    {{ old('kode_klasifikasi_id', $surat->kode_klasifikasi_id ?? '') == $kk->id ? 'selected' : '' }}>
                                [{{ $kk->kode }}] {{ $kk->deskripsi }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Rincian & Isi Berkas -->
        <div class="mb-4 pt-2">
            <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <span class="form-step-badge step-green">2</span>
                <span>Rincian &amp; Isi Berkas</span>
            </h6>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label small fw-medium">Indeks Berkas / Perihal Pokok <span class="text-danger">*</span></label>
                    <textarea name="indeks_berkas" class="form-control" rows="2" placeholder="Tuliskan perihal atau pokok surat..." required>{{ old('indeks_berkas', $surat->indeks_berkas ?? '') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-medium">Isi Ringkas Surat</label>
                    <textarea name="isi_ringkas" class="form-control" rows="2" placeholder="Ringkasan isi surat bila ada...">{{ old('isi_ringkas', $surat->isi_ringkas ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Tingkat Perkembangan <span class="text-danger">*</span></label>
                    <select name="tingkat_perkembangan" class="form-select" required>
                        @foreach(['Asli', 'Copy', 'Salinan'] as $tp)
                            <option value="{{ $tp }}" {{ old('tingkat_perkembangan', $surat->tingkat_perkembangan ?? 'Asli') == $tp ? 'selected' : '' }}>{{ $tp }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Jumlah Lembar <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah_hal" class="form-control" value="{{ old('jumlah_hal', $surat->jumlah_hal ?? 1) }}" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Nomor Surat Otomatis</label>
                    @if(isset($surat))
                        <input type="text" class="form-control bg-light text-muted" style="font-family: var(--code-font); font-size: 0.82rem;" value="{{ $surat->nomor_surat }}" readonly>
                    @else
                        @php
                            $activeNomorFormat = \App\Models\AppSetting::getNomorSuratFormat();
                            $fallbackPreview = \App\Models\AppSetting::formatNomorSurat('Kode Klasifikasi', '[Auto]', date('Y-m-d'), $activeNomorFormat);
                        @endphp
                        <div id="vueNomorPreview" data-is-create="1" data-format-template="{{ $activeNomorFormat }}">
                            <input type="text" class="form-control bg-light text-muted" style="font-family: var(--code-font); font-size: 0.82rem;" value="{{ $fallbackPreview }}" readonly>
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label small fw-medium">Lampiran Digital Surat <span class="text-muted fw-normal">(PDF / JPG / PNG, maks. 5 MB)</span></label>
                    <input type="file" name="lampiran" id="lampiranFileInput" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
                    <div id="vueLampiranUploader" data-input-id="lampiranFileInput">
                        <label for="lampiranFileInput" class="kardus-dropzone d-block mb-0">
                            <div class="kardus-dropzone-icon"><i class="bi bi-cloud-arrow-up-fill"></i></div>
                            <div class="small fw-semibold text-navy">Pilih file lampiran (PDF / JPG / PNG, maks. 5 MB)</div>
                        </label>
                    </div>
                    @if(isset($surat) && $surat->file_path)
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 p-2 px-3 rounded-3 border" style="background: #f8fafd; border-color: var(--card-border) !important;">
                            <div class="small text-navy d-flex align-items-center gap-2">
                                <i class="bi bi-paperclip text-emerald"></i>
                                <span>File tersimpan: <strong>{{ $surat->file_original_name ?: basename($surat->file_path) }}</strong></span>
                                <a href="{{ route('surats.lampiran', $surat) }}" target="_blank" class="badge badge-keluar text-decoration-none">Lihat</a>
                            </div>
                            <div class="form-check mb-0 small">
                                <input class="form-check-input" type="checkbox" name="hapus_lampiran" value="1" id="hapusLampiranCheck">
                                <label class="form-check-label text-danger" for="hapusLampiranCheck">Hapus lampiran</label>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Lokasi Penyimpanan Fisik (Hanya tampil untuk Admin atau Petugas Arsip) -->
        @if(!auth()->check() || auth()->user()->canManageLokasiFisik())
        <div class="pt-2">
            <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <span class="form-step-badge step-purple">3</span>
                <span>Lokasi Penyimpanan Arsip Fisik</span>
            </h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Filing Cabinet / Lemari</label>
                    <input type="text" name="no_filing_cabinet" class="form-control" placeholder="Contoh: Lemari A1" value="{{ old('no_filing_cabinet', $surat->no_filing_cabinet ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Nomor Laci / Rak</label>
                    <input type="text" name="no_laci" class="form-control" placeholder="Contoh: Laci 01" value="{{ old('no_laci', $surat->no_laci ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-medium">Nomor Folder / Map</label>
                    <input type="text" name="no_folder" class="form-control" placeholder="Contoh: Folder 01" value="{{ old('no_folder', $surat->no_folder ?? '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-medium">Catatan Tambahan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan bila ada...">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenisRadios = document.querySelectorAll('input[name="jenis_surat"]');
        const tglSuratCol = document.getElementById('tanggalSuratCol');
        const tglDiterimaCol = document.getElementById('tanggalDiterimaCol');
        const tglDiterimaInput = document.getElementById('tanggalSuratDiterimaInput');
        const sifatCol = document.getElementById('sifatSuratCol');

        if (!jenisRadios.length || !tglDiterimaCol || !tglDiterimaInput) return;

        function syncTanggalDiterimaField() {
            const checked = document.querySelector('input[name="jenis_surat"]:checked');
            const isKeluar = checked && checked.value === 'Keluar';

            if (isKeluar) {
                tglDiterimaCol.classList.add('d-none');
                tglDiterimaInput.disabled = true;
                if (tglSuratCol) tglSuratCol.className = 'col-sm-6 col-md-6';
                if (sifatCol) sifatCol.className = 'col-sm-6 col-md-6';
            } else {
                tglDiterimaCol.classList.remove('d-none');
                tglDiterimaInput.disabled = false;
                if (!tglDiterimaInput.value && tglDiterimaInput.dataset.defaultDate) {
                    tglDiterimaInput.value = tglDiterimaInput.dataset.defaultDate;
                }
                if (tglSuratCol) tglSuratCol.className = 'col-sm-6 col-md-4';
                if (sifatCol) sifatCol.className = 'col-sm-12 col-md-4';
            }
        }

        jenisRadios.forEach(function (radio) {
            radio.addEventListener('change', syncTanggalDiterimaField);
        });

        syncTanggalDiterimaField();
    });
</script>
@endpush
