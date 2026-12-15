<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Tanaman Kebun</title>
    <style>
        @page {
            margin: 12mm 12mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1f2933;
            margin: 0;
        }
        .header {
            border-bottom: 2px solid #1f4d3a;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .header-title {
            font-size: 17px;
            font-weight: bold;
            color: #1f4d3a;
            margin: 0 0 3px 0;
        }
        .header-sub {
            font-size: 10.5px;
            color: #4b5563;
            margin: 0;
        }
        .meta {
            margin-bottom: 10px;
            font-size: 10px;
            color: #374151;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
            vertical-align: middle;
        }
        th {
            background-color: #1f4d3a;
            color: #ffffff;
            text-align: left;
            font-size: 10px;
        }
        tr:nth-child(even) td {
            background-color: #f7f5ef;
        }
        .thumb {
            width: 50px;
            height: 38px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #d1d5db;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #d1d5db;
            font-size: 9.5px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title">Laporan Data Tanaman Kebun — Kebun Aulya</div>
        <p class="header-sub">Aplikasi Pengelolaan Data Tanaman Kebun (UAS Rekayasa Web UNPAM)</p>
    </div>

    <div class="meta">
        <strong>Dicetak:</strong> {{ now()->locale('id')->translatedFormat('d F Y H:i') }} WIB
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Total Data:</strong> {{ $data->count() }} tanaman
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">No</th>
                <th style="width: 72px;">ID</th>
                <th style="width: 70px;" class="text-center">Gambar</th>
                <th style="width: 130px;">Nama Tanaman</th>
                <th style="width: 95px;">Jenis</th>
                <th style="width: 65px;">Umur</th>
                <th style="width: 125px;">Lokasi Penanaman</th>
                <th>Jenis Perawatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $index => $item)
                @php
                    $imagePath = public_path('uploads/tanaman/' . $item->gambar);
                    $imageSrc = null;
                    if ($item->gambar && file_exists($imagePath)) {
                        $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
                        $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
                        $imageSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imagePath));
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->kode }}</strong></td>
                    <td class="text-center">
                        @if ($imageSrc)
                            <img src="{{ $imageSrc }}" alt="{{ $item->nama_tanaman }}" class="thumb">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td><strong>{{ $item->nama_tanaman }}</strong></td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->umur }} hari</td>
                    <td>{{ $item->lokasi_penanaman }}</td>
                    <td>{{ $item->jenis_perawatan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data tanaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <span>&copy; 2026 Aulya Arsyifatiha Rahman &middot; 251011700187 &middot; Rekayasa Web UNPAM</span>
    </div>
</body>
</html>
