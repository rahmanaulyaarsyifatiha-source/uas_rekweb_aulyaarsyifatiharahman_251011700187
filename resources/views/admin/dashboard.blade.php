@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Kebun')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-secondary small fw-semibold mb-1">Total Tanaman Terdata</div>
                    <div class="display-6 fw-bold mb-0" style="color: var(--forest);">{{ $totalTanaman }}</div>
                    <small class="text-muted">Koleksi aktif Kebun Aulya</small>
                </div>
                <div class="stat-icon" style="background-color: #e8f5ee; color: var(--forest);">
                    <i class="bi bi-tree-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-secondary small fw-semibold mb-1">Kategori Jenis Tanaman</div>
                    <div class="display-6 fw-bold mb-0" style="color: var(--terracotta);">{{ $countsPerJenis->count() }}</div>
                    <small class="text-muted">Dari {{ count($jenisList) }} jenis tersedia</small>
                </div>
                <div class="stat-icon" style="background-color: #fdf0e8; color: var(--terracotta);">
                    <i class="bi bi-tags-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-md-12 col-xl-4">
            <div class="stat-card d-flex align-items-center justify-content-between h-100">
                <div>
                    <div class="text-secondary small fw-semibold mb-1">Aksi Cepat</div>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="{{ route('tanaman.create') }}" class="btn btn-forest btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Tanaman
                        </a>
                        <a href="{{ route('tanaman.pdf') }}" class="btn btn-terracotta btn-sm">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                        </a>
                    </div>
                </div>
                <div class="stat-icon" style="background-color: #eef4ff; color: #2b59c3;">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-clean p-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-bar-chart-line me-2 text-success"></i>Sebaran per Jenis</h2>
                <ul class="list-group list-group-flush">
                    @foreach ($jenisList as $jenis)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span>{{ $jenis }}</span>
                            <span class="badge-jenis">{{ $countsPerJenis->get($jenis, 0) }} tanaman</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-clean p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history me-2 text-success"></i>5 Tanaman Terbaru</h2>
                    <a href="{{ route('tanaman.index') }}" class="btn btn-outline-success btn-sm">
                        Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tanaman</th>
                                <th>Jenis</th>
                                <th>Umur</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($terbaru as $item)
                                <tr>
                                    <td><span class="fw-semibold text-secondary small">{{ $item->kode }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}" class="table-thumb">
                                            <span class="fw-semibold">{{ $item->nama_tanaman }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge-jenis">{{ $item->jenis }}</span></td>
                                    <td>{{ $item->umur }} hari</td>
                                    <td>{{ $item->lokasi_penanaman }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Belum ada data tanaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
