@extends('layouts.admin')

@section('title', 'Edit Data Tanaman')
@section('page-title', 'Edit Data Tanaman')

@section('content')
    <div class="card-clean p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Ubah Data: {{ $tanaman->nama_tanaman }}</h2>
                <p class="text-secondary small mb-0">Kode Tanaman: <strong>{{ $tanaman->kode }}</strong></p>
            </div>
        </div>

        @include('tanaman._form', [
            'action' => route('tanaman.update', $tanaman),
            'tanaman' => $tanaman,
            'submitLabel' => 'Perbarui Data',
        ])
    </div>
@endsection
