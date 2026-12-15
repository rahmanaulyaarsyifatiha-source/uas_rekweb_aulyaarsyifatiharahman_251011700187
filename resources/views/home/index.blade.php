@extends('layouts.public')

@section('title', 'Kebun Aulya — Katalog Tanaman Kebun')

@section('content')
    <section id="beranda" class="hero-kebun">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="hero-pill mb-3">
                        <i class="bi bi-stars"></i> Katalog Tanaman Kebun Terawat
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        Mengenal Setiap Tanaman di Kebun Aulya Secara Lebih Dekat
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        Pantau informasi jenis tanaman, usia tanam, lokasi penanaman, hingga panduan perawatan harian secara praktis dan rapi.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#koleksi" class="btn btn-terracotta px-4 py-2">
                            <i class="bi bi-grid-3x3-gap me-1"></i> Jelajahi Koleksi
                        </a>
                        @auth
                            <a href="{{ route('tanaman.index') }}" class="btn btn-outline-light px-4 py-2">
                                <i class="bi bi-sliders me-1"></i> Kelola Data
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light px-4 py-2">
                                <i class="bi bi-person-lock me-1"></i> Masuk Pengelola
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="hero-stat-card">
                                <div class="small text-white-50 mb-1">Total Tanaman</div>
                                <div class="display-6 fw-bold mb-0">{{ $totalTanaman }}</div>
                                <small class="text-success-emphasis" style="color: #a7f3d0 !important;">Terdata aktif</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat-card">
                                <div class="small text-white-50 mb-1">Ragam Jenis</div>
                                <div class="display-6 fw-bold mb-0">{{ $totalJenisAktif }}</div>
                                <small style="color: #fed7aa;">Kategori kebun</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="hero-stat-card d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-semibold">Data Transparan &amp; Terstruktur</div>
                                    <small class="text-white-50">Sayuran, buah, bunga, tanaman obat, dan tanaman hias.</small>
                                </div>
                                <i class="bi bi-patch-check-fill fs-2 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="koleksi" class="py-5">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-6">
                    <span class="text-uppercase fw-bold small" style="color: var(--terracotta); letter-spacing: 0.08em;">Koleksi Kebun</span>
                    <h2 class="h2 fw-bold mb-1">Daftar Tanaman Kebun</h2>
                    <p class="text-secondary mb-0">Filter berdasarkan jenis atau cari nama tanaman untuk melihat detail perawatannya.</p>
                </div>
                <div class="col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="text" id="searchPlant" class="form-control" placeholder="Cari nama tanaman atau lokasi penanaman...">
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4" id="filterContainer">
                <button type="button" class="filter-pill active" data-jenis="all">
                    Semua ({{ $totalTanaman }})
                </button>
                @foreach ($jenisList as $jenis)
                    <button type="button" class="filter-pill" data-jenis="{{ $jenis }}">
                        {{ $jenis }} ({{ $countsPerJenis->get($jenis, 0) }})
                    </button>
                @endforeach
            </div>

            <div class="row g-4" id="plantGrid">
                @forelse ($tanaman as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3 plant-item"
                         data-jenis="{{ $item->jenis }}"
                         data-search="{{ strtolower($item->nama_tanaman . ' ' . $item->jenis . ' ' . $item->lokasi_penanaman) }}">
                        <article class="plant-card">
                            <div class="plant-card-img-wrap">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}" class="plant-card-img">
                                <span class="plant-kode-badge">{{ $item->kode }}</span>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge-jenis">{{ $item->jenis }}</span>
                                    <span class="small text-secondary fw-semibold">
                                        <i class="bi bi-clock me-1"></i>{{ $item->umur }} hari
                                    </span>
                                </div>
                                <h3 class="h5 fw-bold mb-2">{{ $item->nama_tanaman }}</h3>
                                <p class="small text-secondary mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $item->lokasi_penanaman }}
                                </p>
                                <p class="small text-muted mb-3 flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($item->jenis_perawatan, 72) }}
                                </p>
                                <a href="{{ route('koleksi.show', $item) }}" class="btn btn-outline-success btn-sm w-100 fw-semibold">
                                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-white rounded-4 border">
                            <i class="bi bi-tree fs-1 text-secondary d-block mb-2"></i>
                            <h3 class="h5 fw-bold">Belum Ada Data Tanaman</h3>
                            <p class="text-secondary mb-0">Data tanaman akan tampil di sini setelah ditambahkan melalui panel pengelola.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div id="emptyFilterState" class="text-center py-5 bg-white rounded-4 border mt-4 d-none">
                <i class="bi bi-search fs-1 text-secondary d-block mb-2"></i>
                <h3 class="h5 fw-bold">Tanaman Tidak Ditemukan</h3>
                <p class="text-secondary mb-0">Coba ubah kata kunci pencarian atau pilih filter jenis tanaman lainnya.</p>
            </div>
        </div>
    </section>

    <section id="tentang" class="about-section py-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="text-uppercase fw-bold small" style="color: var(--terracotta); letter-spacing: 0.08em;">Tentang Sistem</span>
                    <h2 class="h3 fw-bold mb-3">Pengelolaan Data Tanaman Kebun Aulya</h2>
                    <p class="text-secondary mb-3">
                        Aplikasi web <strong>Kebun Aulya</strong> dibangun menggunakan Laravel untuk memudahkan pencatatan tanaman kebun secara terpusat—mulai dari kode tanaman, foto kondisi terkini, kategori jenis, umur tanam, titik lokasi, sampai metode perawatannya.
                    </p>
                    <p class="text-secondary mb-0">
                        Pengunjung dapat menelusuri katalog tanaman secara bebas, sementara pengelola kebun dapat masuk ke dashboard untuk menambah, mengubah, menghapus, dan mencetak laporan PDF.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 border bg-light h-100">
                                <i class="bi bi-camera-fill fs-4 text-success mb-2 d-block"></i>
                                <h3 class="h6 fw-bold">Dokumentasi Visual</h3>
                                <p class="small text-secondary mb-0">Setiap tanaman dilengkapi foto asli agar mudah dikenali di area kebun.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 border bg-light h-100">
                                <i class="bi bi-clipboard2-pulse-fill fs-4 text-success mb-2 d-block"></i>
                                <h3 class="h6 fw-bold">Panduan Perawatan</h3>
                                <p class="small text-secondary mb-0">Catatan penyiraman, pemupukan, dan pemeliharaan tercatat jelas.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 border bg-light h-100">
                                <i class="bi bi-shield-lock-fill fs-4 text-success mb-2 d-block"></i>
                                <h3 class="h6 fw-bold">Akses Terproteksi</h3>
                                <p class="small text-secondary mb-0">Pengelolaan CRUD dan export laporan PDF dilindungi autentikasi login.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 border bg-light h-100">
                                <i class="bi bi-file-earmark-pdf-fill fs-4 text-danger mb-2 d-block"></i>
                                <h3 class="h6 fw-bold">Laporan Siap Cetak</h3>
                                <p class="small text-secondary mb-0">Unduh rekap data tanaman kebun dalam format PDF lanskap yang rapi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const pills = document.querySelectorAll('.filter-pill');
            const searchInput = document.getElementById('searchPlant');
            const cards = document.querySelectorAll('.plant-item');
            const emptyState = document.getElementById('emptyFilterState');
            let activeJenis = 'all';

            function applyFilter() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const cardJenis = card.dataset.jenis || '';
                    const cardSearch = card.dataset.search || '';
                    const matchJenis = activeJenis === 'all' || cardJenis === activeJenis;
                    const matchSearch = keyword === '' || cardSearch.includes(keyword);

                    if (matchJenis && matchSearch) {
                        card.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        card.classList.add('d-none');
                    }
                });

                if (emptyState && cards.length > 0) {
                    emptyState.classList.toggle('d-none', visibleCount > 0);
                }
            }

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    pills.forEach(function (btn) {
                        btn.classList.remove('active');
                    });
                    pill.classList.add('active');
                    activeJenis = pill.dataset.jenis || 'all';
                    applyFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }
        })();
    </script>
@endpush
