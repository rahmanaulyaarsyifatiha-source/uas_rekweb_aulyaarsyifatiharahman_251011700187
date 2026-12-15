@extends('layouts.public')

@section('title', $tanaman->nama_tanaman . ' — Kebun Aulya')

@section('content')
    <section class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-success">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('home') }}#koleksi" class="text-decoration-none text-success">Koleksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $tanaman->nama_tanaman }}</li>
                </ol>
            </nav>

            <div class="bg-white rounded-4 border p-4 p-lg-5 shadow-sm mb-5">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <div class="detail-img-wrap">
                            <img src="{{ $tanaman->gambar_url }}" alt="{{ $tanaman->nama_tanaman }}">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge-jenis">{{ $tanaman->jenis }}</span>
                            <span class="badge text-bg-dark">{{ $tanaman->kode }}</span>
                        </div>

                        <h1 class="h2 fw-bold mb-3">{{ $tanaman->nama_tanaman }}</h1>

                        <table class="table table-bordered align-middle mb-4">
                            <tbody>
                                <tr>
                                    <th class="bg-light w-35" style="width: 35%;">ID Tanaman</th>
                                    <td><strong>{{ $tanaman->kode }}</strong> (ID #{{ $tanaman->id_tanaman }})</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Nama Tanaman</th>
                                    <td>{{ $tanaman->nama_tanaman }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Jenis</th>
                                    <td>{{ $tanaman->jenis }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Umur Tanaman</th>
                                    <td>{{ $tanaman->umur }} hari</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Lokasi Penanaman</th>
                                    <td>{{ $tanaman->lokasi_penanaman }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Jenis Perawatan</th>
                                    <td>{{ $tanaman->jenis_perawatan }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('home') }}#koleksi" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Koleksi
                            </a>
                            @auth
                                <a href="{{ route('tanaman.edit', $tanaman) }}" class="btn btn-forest">
                                    <i class="bi bi-pencil-square me-1"></i> Edit di Dashboard
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            @if ($lainnya->isNotEmpty())
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 fw-bold mb-0">Tanaman Lainnya</h2>
                        <a href="{{ route('home') }}#koleksi" class="text-decoration-none fw-semibold text-success small">
                            Lihat semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="row g-4">
                        @foreach ($lainnya as $item)
                            <div class="col-md-4">
                                <article class="plant-card">
                                    <div class="plant-card-img-wrap">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}" class="plant-card-img">
                                        <span class="plant-kode-badge">{{ $item->kode }}</span>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge-jenis">{{ $item->jenis }}</span>
                                            <span class="small text-secondary">{{ $item->umur }} hari</span>
                                        </div>
                                        <h3 class="h6 fw-bold mb-1">{{ $item->nama_tanaman }}</h3>
                                        <p class="small text-secondary mb-3">{{ $item->lokasi_penanaman }}</p>
                                        <a href="{{ route('koleksi.show', $item) }}" class="btn btn-outline-success btn-sm mt-auto">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
