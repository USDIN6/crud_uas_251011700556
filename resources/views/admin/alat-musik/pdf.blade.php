<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Produk Resmi — Auralis Acoustics</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 18px;
            background-color: #ffffff;
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid #5B21B6;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .kop h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            color: #5B21B6;
            letter-spacing: 0.5px;
        }
        .kop p {
            margin: 2px 0;
            font-size: 10px;
            color: #4B5563;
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
            border: 1px solid #E5E7EB;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #EDE9FE;
            color: #5B21B6;
            font-weight: bold;
            font-size: 10px;
        }
        tr:nth-child(even) td {
            background-color: #F9FAFB;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .thumb {
            width: 48px;
            height: 32px;
            object-fit: cover;
            border: 1px solid #E5E7EB;
        }
        .footer {
            margin-top: 14px;
            font-size: 10px;
            color: #374151;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Auralis Acoustics &mdash; Product Catalog &amp; Inventory</h1>
        <p>Spatial Cinema Soundbars &middot; Studio Reference Monitors &middot; Lossless Personal Audio</p>
        <p>Jakarta Flagship Acoustic Lounge &middot; hello@auralisaudio.com</p>
    </div>

    <div class="meta">
        Tanggal Terbit: {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="28">No</th>
                <th class="text-center" width="58">SKU</th>
                <th class="text-center" width="56">Preview</th>
                <th>Model</th>
                <th>Kategori</th>
                <th>Brand</th>
                <th class="text-right">Harga (IDR)</th>
                <th>Grade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                @php
                    $imagePath = $item->gambar ? public_path('storage/' . $item->gambar) : null;
                    $isRaster = $imagePath && file_exists($imagePath) && ! str_ends_with(strtolower($imagePath), '.svg');
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">AU-{{ str_pad((string) $item->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="text-center">
                        @if ($isRaster)
                            <img src="{{ $imagePath }}" alt="{{ $item->nama_alat }}" class="thumb">
                        @else
                            &mdash;
                        @endif
                    </td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->merk }}</td>
                    <td class="text-right">{{ $item->formattedHarga() }}</td>
                    <td>{{ $item->commercialGradeLabel() }}</td>
                    <td>{{ $item->commercialStatusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada data produk audio.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Model: <strong>{{ $data->count() }}</strong> &middot; Total Nilai Inventaris: <strong>Rp {{ number_format($data->sum('harga'), 0, ',', '.') }}</strong>
    </div>
</body>
</html>
