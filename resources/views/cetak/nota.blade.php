<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota {{ $pesanan->kode_unik }}</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
            color: #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page {
            width: 210mm;
            min-height: auto;
        }
        .strip {
            position: relative;
            min-height: 99mm;
            padding: 3mm 5mm 2mm;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .watermark {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('gambar/logo/logo-makmur.png') }}');
            background-repeat: repeat;
            background-size: 28mm auto;
            background-position: center;
            opacity: 0.06;
            pointer-events: none;
            z-index: 0;
        }
        .strip-inner { position: relative; z-index: 1; height: 100%; display: flex; flex-direction: column; }

        /* Header */
        .header {
            display: grid;
            grid-template-columns: 32mm 1fr 52mm;
            gap: 2mm;
            align-items: start;
            margin-bottom: 1.5mm;
        }
        .logo img { width: 30mm; height: auto; display: block; }
        .kontak {
            text-align: center;
            font-size: 7.5px;
            line-height: 1.45;
            padding-top: 1mm;
        }
        .info-box {
            background: #e8e8e8;
            border: 1px solid #ccc;
            padding: 1.5mm 2mm;
            font-size: 7.5px;
            line-height: 1.5;
        }
        .info-box .barcode {
            height: 5mm;
            background: #111;
            margin-bottom: 1mm;
        }
        .info-box strong { font-weight: bold; }

        /* Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            flex: 1;
            font-size: 7px;
        }
        .items-table th {
            background: #111;
            color: #fff;
            font-weight: bold;
            text-align: center;
            padding: 1mm 0.8mm;
            border: 1px solid #111;
            white-space: nowrap;
        }
        .items-table td {
            border: 1px solid #bbb;
            padding: 0.8mm 1mm;
            vertical-align: middle;
            height: 5.5mm;
        }
        .items-table tbody tr:nth-child(even) td { background: #efefef; }
        .items-table tbody tr:nth-child(odd) td { background: #fff; }
        .items-table .col-item { text-align: left; font-weight: bold; }
        .items-table .col-num { text-align: right; white-space: nowrap; }
        .items-table .col-center { text-align: center; }

        /* Footer */
        .footer {
            display: grid;
            grid-template-columns: 1fr 38mm 42mm;
            gap: 2mm;
            align-items: end;
            margin-top: 1.5mm;
        }
        .perhatian {
            background: #e60000;
            color: #fff;
            padding: 1.5mm 2mm;
            font-size: 7px;
            line-height: 1.45;
            font-weight: bold;
        }
        .ttd {
            text-align: center;
            font-size: 7.5px;
        }
        .ttd .nama {
            font-family: 'Brush Script MT', 'Segoe Script', cursive;
            font-size: 14px;
            color: #e60000;
            margin: 1mm 0 0.5mm;
        }
        .ttd .garis {
            border-top: 2px solid #111;
            margin-top: 1mm;
            padding-top: 0.5mm;
        }
        .ringkasan {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }
        .ringkasan td {
            border: 1px solid #111;
            padding: 1.2mm 2mm;
            text-align: right;
            font-weight: bold;
        }
        .ringkasan td.label {
            text-align: left;
            width: 38%;
        }
        .ringkasan tr.hitam td { background: #111; color: #fff; }
        .ringkasan tr.putih td { background: #fff; color: #000; }

        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

<div class="no-print" style="padding: 16px; text-align: center; background: #f3f4f6;">
    <button onclick="window.print()" style="padding: 10px 24px; cursor: pointer; font-size: 14px;">
        Cetak Nota
    </button>
</div>

@php
    $totalBayar = $pesanan->totalDibayar();
    $sisa = $pesanan->sisaPembayaran();
    $tanggalNota = $pesanan->created_at->format('d/m/Y H:i');
    $minRows = 6;
    $itemCount = $pesanan->detailPesanans->count();
    $emptyRows = max(0, $minRows - $itemCount);
@endphp

<div class="page">
    <div class="strip">
        <div class="watermark"></div>
        <div class="strip-inner">

            <div class="header">
                    <div class="logo">
                        <img src="{{ asset('gambar/logo/logo-makmur.png') }}" alt="Makmur Digital Printing">
                    </div>
                    <div class="kontak">
                        Jl. Raya A. Yani 456 - Pandaan<br>
                        0858 5348 4840<br>
                        makmur.dp@gmail.com
                    </div>
                    <div class="info-box">
                        <div class="barcode"></div>
                        <div><strong>Pandaan, {{ $tanggalNota }}</strong></div>
                        <div><strong>Nomor Nota :</strong> {{ $pesanan->kode_unik }}</div>
                        <div><strong>Yth :</strong> {{ strtoupper($pesanan->nama_customer) }}</div>
                        <div><strong>No. WA :</strong> {{ $pesanan->nomor_hp }}</div>
                    </div>
                </div>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width:22%">ITEM</th>
                            <th style="width:11%">HARGA ITEM</th>
                            <th style="width:7%">P (CM)</th>
                            <th style="width:7%">L (CM)</th>
                            <th style="width:8%">CHARGE</th>
                            <th style="width:14%">FINISHING</th>
                            <th style="width:11%">HARGA</th>
                            <th style="width:6%">QTY</th>
                            <th style="width:14%">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->detailPesanans as $item)
                            @php
                                $qty = max(1, (int) $item->qty);
                                $lineTotal = (int) $item->harga;
                                $hargaKolom = $qty > 1 ? (int) round($lineTotal / $qty) : $lineTotal;
                            @endphp
                            <tr>
                                <td class="col-item">{{ $item->namaItemNota() }}</td>
                                <td class="col-num">{{ \App\Models\DetailPesanan::formatRupiahNota($item->hargaItemNota()) }}</td>
                                <td class="col-center">{{ $item->ukuranPanjangCm() ?? '' }}</td>
                                <td class="col-center">{{ $item->ukuranLebarCm() ?? '' }}</td>
                                <td class="col-center"></td>
                                <td class="col-item" style="font-weight:normal;font-size:6.5px;">{{ $item->finishingNota() }}</td>
                                <td class="col-num">{{ \App\Models\DetailPesanan::formatRupiahNota($hargaKolom) }}</td>
                                <td class="col-center">{{ $item->qty }}</td>
                                <td class="col-num">{{ \App\Models\DetailPesanan::formatRupiahNota($lineTotal) }}</td>
                            </tr>
                        @endforeach
                        @for($i = 0; $i < $emptyRows; $i++)
                            <tr>
                                <td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>

                <div class="footer">
                    <div class="perhatian">
                        PERHATIAN !<br>
                        - Nota harap ditunjukan saat pengambilan<br>
                        - Cek barang dahulu sebelum meninggalkan toko
                    </div>
                    <div class="ttd">
                        Hormat Kami,
                        <div class="nama">{{ $namaTtd ?? 'Makmur' }}</div>
                        <div class="garis">&nbsp;</div>
                    </div>
                    <table class="ringkasan">
                        <tr class="hitam">
                            <td class="label">Total</td>
                            <td>{{ \App\Models\DetailPesanan::formatRupiahNota((int) $pesanan->total_harga) }}</td>
                        </tr>
                        <tr class="putih">
                            <td class="label">bayar</td>
                            <td>{{ $totalBayar > 0 ? \App\Models\DetailPesanan::formatRupiahNota($totalBayar) : '' }}</td>
                        </tr>
                        <tr class="hitam">
                            <td class="label">Sisa</td>
                            <td>{{ \App\Models\DetailPesanan::formatRupiahNota($sisa) }}</td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
</div>

</body>
</html>
