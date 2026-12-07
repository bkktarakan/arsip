<style>
    .kop-surat-full {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        border-bottom: 2.5px solid #0f172a;
        padding-bottom: 12px;
        margin-bottom: 16px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .kop-surat-left {
        flex-shrink: 0;
        display: flex;
        align-items: center;
    }

    .kop-surat-logo {
        height: 68px;
        width: auto;
        display: block;
    }

    .kop-surat-right {
        text-align: left;
        line-height: 1.25;
        min-width: 310px;
    }

    .kop-kemenkes {
        color: #00a896;
        font-size: 16.5px;
        font-weight: 800;
        letter-spacing: -0.01em;
        margin: 0;
    }

    .kop-ditjen {
        color: #4b5563;
        font-size: 12.5px;
        font-weight: 700;
        margin: 2px 0 0;
        line-height: 1.2;
    }

    .kop-balai {
        color: #6b7280;
        font-size: 12px;
        font-weight: 500;
        margin: 4px 0 6px;
    }

    .kop-meta {
        display: flex;
        flex-direction: column;
        gap: 2.5px;
        font-size: 9.5px;
        color: #4b5563;
    }

    .kop-meta-row {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        line-height: 1.3;
    }

    .kop-meta-icon {
        width: 11px;
        height: 11px;
        flex-shrink: 0;
        margin-top: 1px;
        color: #111827;
    }
</style>

<div class="kop-surat-full">
    <div class="kop-surat-left">
        <img src="{{ asset('images/logo-kemenkes-bkk.png') }}" alt="Kemenkes BKK Tarakan" class="kop-surat-logo">
    </div>
    <div class="kop-surat-right">
        <div class="kop-kemenkes">Kementerian Kesehatan</div>
        <div class="kop-ditjen">Direktorat Jenderal<br>Penanggulangan Penyakit</div>
        <div class="kop-balai">Balai Kekarantinaan Kesehatan Kelas I Tarakan</div>
        <div class="kop-meta">
            <div class="kop-meta-row">
                <svg class="kop-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Jalan Mulawarman No. 103<br>Tarakan Barat 77111</span>
            </div>
            <div class="kop-meta-row">
                <svg class="kop-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>(0551) 25120</span>
            </div>
            <div class="kop-meta-row">
                <svg class="kop-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>https://bkktarakan.id</span>
            </div>
        </div>
    </div>
</div>
