<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Label Reagen - {{ $data->batch }}</title>
    <style>
        @page {
            margin: {{ $setting->margin_top }}mm {{ $setting->margin_right }}mm {{ $setting->margin_bottom }}mm {{ $setting->margin_left }}mm;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: {{ $setting->font_size }}pt;
            color: #000;
        }

        .label-box {
            width: 100%;
            min-height: {{ $setting->paper_height - $setting->margin_top - $setting->margin_bottom }}mm;
            padding: {{ $setting->margin_top }}mm;
            box-sizing: border-box;
            @if($setting->show_border)
            border: 1px solid #000;
            @endif
            margin-bottom: {{ $setting->gap_vertical }}mm;
            page-break-inside: avoid;
            display: flex;
            align-items: stretch;
        }

        .qr-section {
            width: {{ $setting->qr_size + 20 }}px;
            min-width: {{ $setting->qr_size + 20 }}px;
            text-align: center;
            @if($setting->show_border)
            border-right: 1px solid #000;
            @endif
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-section img {
            width: {{ $setting->qr_size }}px;
            height: {{ $setting->qr_size }}px;
        }

        .info-section {
            flex: 1;
            padding: 5px 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .logo {
            width: 40px;
            margin-right: 10px;
        }

        .lab-name {
            font-weight: bold;
            font-size: {{ $setting->font_size + 2 }}pt;
            text-transform: uppercase;
        }

        .detail-row {
            margin: 3px 0;
            display: flex;
            align-items: baseline;
            font-size: {{ $setting->font_size }}pt;
        }

        .detail-label {
            width: 90px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .detail-separator {
            margin: 0 4px;
        }

        .detail-value {
            flex: 1;
        }

        .footer {
            font-size: {{ $setting->font_size - 2 }}pt;
            text-align: right;
            margin-top: auto;
            border-top: 1px dotted #000;
            padding-top: 3px;
            color: #333;
        }
    </style>
</head>
<body>

    @for($i = 0; $i < $quantity; $i++)
    <div class="label-box">
        @if($setting->show_qr)
        <div class="qr-section">
            <img src="{{ $qrCodeBase64 }}" alt="QR Code" />
        </div>
        @endif

        <div class="info-section">
            @if($setting->show_logo)
            <div class="header">
                <img src="{{ public_path('images/logo_b7.png') }}" class="logo" alt="Logo">
                <div class="lab-name">LABORATORIUM QC-ANDEV</div>
            </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">Nama Reagen</span>
                <span class="detail-separator">:</span>
                <span class="detail-value">{{ $data->reagen->nameReagen ?? '-' }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Batch No</span>
                <span class="detail-separator">:</span>
                <span class="detail-value">{{ $data->batch }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Expired Date</span>
                <span class="detail-separator">:</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($data->expiredDate)->format('d F Y') }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Buka</span>
                <span class="detail-separator">:</span>
                <span class="detail-value">___________________________</span>
            </div>

            <div class="footer">
                Distribution List - Lampiran 1:WI-QO-QC-1018.02
            </div>
        </div>
    </div>
    @endfor

</body>
</html>