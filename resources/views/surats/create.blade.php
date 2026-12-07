@extends('layouts.app')

@section('title', 'Input Agenda Surat - KARDUS')
@section('page_title', 'Input Agenda Surat')

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-navy">Input Agenda Surat</h4>
            <p class="text-muted small mb-0">Formulir pencatatan dan penomoran otomatis naskah masuk &amp; naskah keluar BKK Tarakan</p>
        </div>
        <a href="{{ route('surats.index') }}" class="btn btn-light btn-sm border px-3">
            <i class="bi bi-arrow-left"></i> Batal &amp; Kembali
        </a>
    </div>

    <form action="{{ route('surats.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('surats._form')

        <div class="d-flex justify-content-end gap-2 pt-3 pb-5">
            <a href="{{ route('surats.index') }}" class="btn btn-light px-4">
                Batal
            </a>
            <button type="submit" class="btn btn-navy px-4">
                <i class="bi bi-check-lg"></i> Simpan Agenda Surat
            </button>
        </div>
    </form>

</div>
@endsection
