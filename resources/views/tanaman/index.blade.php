@extends('layouts.admin')

@section('title', 'Data Tanaman Kebun')
@section('page-title', 'Data Tanaman Kebun')

@section('content')
    <div class="card-clean p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar Tanaman</h2>
                <p class="text-secondary small mb-0">Kelola seluruh data tanaman kebun beserta foto dan perawatannya.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('tanaman.pdf') }}" class="btn btn-terracotta">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('tanaman.create') }}" class="btn btn-forest">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelTanaman" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Tanaman</th>
                        <th>Jenis</th>
                        <th>Umur</th>
                        <th>Lokasi Penanaman</th>
                        <th>Jenis Perawatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tanaman as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="fw-semibold text-secondary small">{{ $item->kode }}</span></td>
                            <td>
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tanaman }}" class="table-thumb">
                            </td>
                            <td class="fw-semibold">{{ $item->nama_tanaman }}</td>
                            <td><span class="badge-jenis">{{ $item->jenis }}</span></td>
                            <td>{{ $item->umur }} hari</td>
                            <td>{{ $item->lokasi_penanaman }}</td>
                            <td class="small">{{ $item->jenis_perawatan }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('tanaman.edit', $item) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('tanaman.destroy', $item) }}" method="POST" class="form-delete m-0" data-nama="{{ $item->nama_tanaman }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#tabelTanaman').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json'
                },
                columnDefs: [
                    { orderable: false, searchable: false, targets: [2, 8] }
                ],
                pageLength: 10,
                responsive: true
            });
        });
    </script>
@endpush
