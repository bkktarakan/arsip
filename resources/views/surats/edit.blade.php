@extends('layouts.app')

@section('title', 'Edit Agenda Surat ' . $surat->nomor_surat)
@section('page_title', 'Edit Agenda Surat')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-navy">Edit Agenda Surat <span style="font-family: var(--code-font);">{{ $surat->nomor_surat }}</span></h4>
            <p class="text-muted small mb-0">Perbarui rincian informasi berkas dan lokasi penyimpanan</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('surats.show', $surat) }}" class="btn btn-light btn-sm border">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="{{ route('surats.index') }}" class="btn btn-light btn-sm border">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('surats.update', $surat) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('surats._form')

        <div class="d-flex justify-content-end gap-2 pt-3 pb-5">
            <a href="{{ route('surats.show', $surat) }}" class="btn btn-light px-4">
                Batal
            </a>
            <button type="submit" class="btn btn-navy px-4">
                <i class="bi bi-check-lg"></i> Perbarui Naskah
            </button>
        </div>
    </form>

</div>
@endsection
