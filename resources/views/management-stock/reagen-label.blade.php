<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Label Reagen - {{ $data->batch }}</title>
    <style>
        @page {
            margin: 10mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000;
        }

        /* Container utama 1 Label */
        .label-wrapper {
            width: 100%;
            /* Atau atur ukuran spesifik jika pakai stiker label, misal: width: 100mm; */
            border: 1.5px solid #000;
            margin-bottom: 12px;
            page-break-inside: avoid; /* Mencegah label terpotong antar halaman */
            box-sizing: border-box;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        /* Kolom Kiri: QR Code */
        .qr-cell {
            width: 28%;
            border-right: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            padding: 4px; /* Dikurangi dari 8px agar ruang dalam lebih luas */
        }

        .qr-cell svg,
        .qr-cell img {
            width: 112px !important; /* Diperbesar dari 75px agar memenuhi tinggi kotak */
            height: 112px !important;
            display: block;
            margin: 0 auto;
        }

        /* Kolom Kanan: Informasi */
        .info-cell {
            width: 72%;
            vertical-align: top;
            padding: 6px 10px;
        }

        /* Tabel Header (Logo + Nama Lab) */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1px solid #000;
            margin-bottom: 6px;
        }

        .header-table td {
            padding-bottom: 4px;
            vertical-align: middle;
        }

        .logo {
            height: 22px;
            width: auto;
            display: block;
        }

        .lab-name {
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            text-align: left;
            padding-left: 8px;
        }

        /* Tabel Detail Informasi */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .detail-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .detail-label {
            width: 82px;
            font-weight: bold;
        }

        .detail-colon {
            width: 10px;
            text-align: center;
        }

        .detail-value {
            word-wrap: break-word;
        }

        /* Footer */
        .footer {
            font-size: 7.5px;
            text-align: right;
            margin-top: 6px;
            border-top: 1px dotted #000;
            padding-top: 3px;
            color: #333;
        }
    </style>
</head>
<body>

@for($i = 0; $i < $quantity; $i++)
<div class="label-wrapper">
    <table class="main-table">
        <tr>
            <!-- Kolom Kiri: QR Code -->
            <!-- Kolom Kiri: QR Code -->
            <td class="qr-cell">
                <img src="{{ $qrPath }}" alt="QR Code">
            </td>

            <!-- Kolom Kanan: Informasi Reagen -->
            <td class="info-cell">
                <table class="header-table">
                    <tr>
                        <td style="width: 55px;">
                            <img src="{{ public_path('images/logo_b7.png') }}" class="logo" alt="Logo">
                        </td>
                        <td class="lab-name">
                            LABORATORIUM QC-ANDEV
                        </td>
                    </tr>
                </table>

                <table class="detail-table">
                    <tr>
                        <td class="detail-label">Nama Reagen</td>
                        <td class="detail-colon">:</td>
                        <td class="detail-value">{{ $data->reagen->nameReagen ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Batch No</td>
                        <td class="detail-colon">:</td>
                        <td class="detail-value">{{ $data->batch }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Expired Date</td>
                        <td class="detail-colon">:</td>
                        <td class="detail-value">{{ \Carbon\Carbon::parse($data->expiredDate)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="detail-label">Tanggal Buka</td>
                        <td class="detail-colon">:</td>
                        <td class="detail-value">___________________________</td>
                    </tr>
                </table>

                <div class="footer">
                    Distribution List - Lampiran 1:WI-QO-QC-1018.02
                </div>
            </td>
        </tr>
    </table>
</div>
@endfor

</body>
</html>