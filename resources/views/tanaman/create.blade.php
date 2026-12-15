@extends('layouts.admin')

@section('title', 'Tambah Data Tanaman')
@section('page-title', 'Tambah Data Tanaman')

@section('content')
    <div class="card-clean p-4">
        <div class="mb-4">
            <h2 class="h5 fw-bold mb-1">Form Tambah Tanaman Baru</h2>
            <p class="text-secondary small mb-0">Lengkapi seluruh data tanaman kebun pada form berikut.</p>
        </div>

        @include('tanaman._form', [
            'action' => route('tanaman.store'),
            'submitLabel' => 'Simpan Data',
        ])
    </div>
@endsection
