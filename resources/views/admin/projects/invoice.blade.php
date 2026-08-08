<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice {{ $invoiceNumber }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #1a1a1a;
            line-height: 1.5;
            padding: 30px 40px;
        }

        /* ── HEADER ─────────────────────────────────── */
        .header-table {
            width: 100%;
            margin-bottom: 18px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a1a1a;
            letter-spacing: 1px;
        }

        .company-name span {
            color: #27ae60;
        }

        .company-tagline {
            font-size: 11px;
            letter-spacing: 5px;
            color: #555;
            margin-top: 2px;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            text-align: right;
            color: #1a1a1a;
            letter-spacing: 2px;
        }

        /* ── DIVIDER ─────────────────────────────────── */
        .divider {
            border-top: 2px solid #1a1a1a;
            margin: 8px 0 12px 0;
        }

        .company-address {
            font-size: 11px;
            color: #27ae60;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        /* ── INFO BLOCK ──────────────────────────────── */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-label {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .customer-name {
            font-size: 13px;
            font-weight: bold;
        }

        .info-right td {
            font-size: 11.5px;
            padding: 1px 0;
        }

        .info-right .label {
            width: 70px;
            font-weight: normal;
        }

        .info-right .colon {
            width: 12px;
            text-align: center;
        }

        /* ── PROJECT TITLE ───────────────────────────── */
        .project-title {
            margin-bottom: 14px;
        }

        .project-title p {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.7;
        }

        /* ── TABLE ───────────────────────────────────── */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
            margin-bottom: 28px;
        }

        .invoice-table thead tr th {
            background-color: #f5c200;
            color: #1a1a1a;
            font-weight: bold;
            text-align: center;
            padding: 6px 8px;
            border: 1px solid #d4a800;
        }

        .invoice-table tbody tr td {
            padding: 5px 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .invoice-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }

        /* Status label warna */
        .status-selesai    { color: #27ae60; font-weight: bold; }
        .status-proses     { color: #e67e22; font-weight: bold; }
        .status-persiapan  { color: #2980b9; font-weight: bold; }
        .status-ditunda    { color: #c0392b; font-weight: bold; }
        .status-free       { color: #666; font-style: italic; }

        /* Row highlight kuning */
        .row-total {
            background-color: #f5c200 !important;
            font-weight: bold;
        }

        .row-total-sisa {
            background-color: #f5c200 !important;
            font-weight: bold;
        }

        /* Row pembayaran */
        .row-payment td {
            border-color: #ddd;
        }

        /* ── FOOTER ──────────────────────────────────── */
        .footer-table {
            width: 100%;
            margin-top: 10px;
        }

        .footer-bank {
            text-align: right;
            font-size: 11.5px;
            line-height: 1.8;
        }

        .footer-bank strong {
            font-size: 13px;
        }
    </style>
</head>
<body>

    {{-- ═══ HEADER ═══ --}}
    <table class="header-table">
        <tr>
            <td style="width:60%; vertical-align: top;">
                <div class="company-name"><span>N</span>AKA | Home Decor</div>
                <div class="company-tagline">I n t e r i o r &nbsp; &amp; &nbsp; D e s i g n</div>
            </td>
            <td style="width:40%; vertical-align: top;">
                <div class="invoice-title">INVOICE</div>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="company-address">
        Gg. Semar Dk. Blendung Ds. Purworejo<br>
        Kec. Sragi Kab. Pekalongan &nbsp; WA 0857 5523 2873
    </div>

    {{-- ═══ INFO BLOCK ═══ --}}
    <table class="info-table">
        <tr>
            <td style="width:55%; vertical-align: top;">
                <div class="info-label">Ditujukan kepada :</div>
                <div class="customer-name">{{ $project->customer->name }}</div>
                @if($project->address)
                <div style="font-size:11px; margin-top:3px;">Alamat &nbsp;: {{ $project->address }}</div>
                @endif
                @if($project->customer->phone)
                <div style="font-size:11px;">Telp. &nbsp;&nbsp;&nbsp; : {{ $project->customer->phone }}</div>
                @endif
            </td>
            <td style="width:45%; vertical-align: top;">
                <table class="info-right">
                    <tr>
                        <td class="label">Pengiri</td>
                        <td class="colon">:</td>
                        <td><strong>NAKA | Home Decor</strong></td>
                    </tr>
                    <tr>
                        <td class="label">No.</td>
                        <td class="colon">:</td>
                        <td>{{ $invoiceNumber }}</td>
                    </tr>
                    <tr>
                        <td class="label">tanggal</td>
                        <td class="colon">:</td>
                        <td>{{ $invoiceDate }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- ═══ PROJECT TITLE ═══ --}}
    <div class="project-title">
        <p>RENCANA ANGGARAN BIAYA</p>
        <p>{{ strtoupper($project->name) }}</p>
        @if($project->address)
        <p>{{ strtoupper($project->address) }}</p>
        @endif
    </div>

    {{-- ═══ INVOICE TABLE ═══ --}}
    <table class="invoice-table">
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:30%; text-align:left;">Uraian</th>
                <th style="width:10%;">Qty</th>
                <th style="width:17%; text-align:left;">Keterangan</th>
                <th style="width:18%; text-align:right;">Harga Satuan</th>
                <th style="width:20%; text-align:right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>

            {{-- ── Item pekerjaan ── --}}
            @foreach ($project->items as $i => $item)
            @php
                $isFree = (float)$item->unit_price == 0 || (float)$item->amount == 0;
                $statusLabel = match($item->status ?? '') {
                    'selesai'   => 'Selesai',
                    'proses'    => 'Proses pengerjaan',
                    'persiapan' => 'Persiapan pengerjaan',
                    'ditunda'   => 'Ditunda',
                    default     => ucfirst($item->status ?? '-'),
                };
                $statusClass = match($item->status ?? '') {
                    'selesai'   => 'status-selesai',
                    'proses'    => 'status-proses',
                    'persiapan' => 'status-persiapan',
                    'ditunda'   => 'status-ditunda',
                    default     => '',
                };
            @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-center">
                    {{ rtrim(rtrim(number_format((float)$item->quantity, 2, ',', '.'), '0'), ',') }}
                    {{ $item->unit }}
                </td>
                <td class="{{ $statusClass }}">{{ $statusLabel }}</td>
                <td class="text-right">
                    @if($isFree)
                        <span class="status-free">free</span>
                    @else
                        Rp.&nbsp;{{ number_format((float)$item->unit_price, 0, ',', '.') }}
                    @endif
                </td>
                <td class="text-right">
                    @if($isFree)
                        <span class="status-free">free</span>
                    @else
                        Rp.&nbsp;{{ number_format((float)$item->amount, 0, ',', '.') }}
                    @endif
                </td>
            </tr>
            @endforeach

            {{-- ── Row Jumlah Total RAB ── --}}
            <tr class="row-total">
                <td colspan="5" style="font-weight:bold;">Jumlah</td>
                <td class="text-right">Rp.&nbsp;{{ number_format((float)$project->total_amount, 0, ',', '.') }}</td>
            </tr>

            {{-- ── Baris pembayaran / DP ── --}}
            @foreach ($project->payments as $payment)
            @php
                $methodLabel = match($payment->method) {
                    'transfer' => 'Via Transfer',
                    'cash'     => 'Cash',
                    default    => ucfirst($payment->method),
                };
                $dpLabel = $payment->label ?? ('DP ' . $loop->iteration);
            @endphp
            <tr class="row-payment">
                <td colspan="3" style="font-weight:bold;">{{ $dpLabel }} {{ $methodLabel }}</td>
                <td colspan="2" class="text-right" style="color:#555;">
                    {{ $payment->payment_date ? $payment->payment_date->locale('id')->translatedFormat('d F Y') : '-' }}
                </td>
                <td class="text-right">Rp.&nbsp;{{ number_format((float)$payment->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            {{-- ── Row Jumlah Total Sisa ── --}}
            @php $sisa = $project->remainingBalance(); @endphp
            <tr class="row-total-sisa">
                <td colspan="5" style="font-weight:bold;">Jumlah Total Sisa</td>
                <td class="text-right">Rp.&nbsp;{{ number_format($sisa, 0, ',', '.') }}</td>
            </tr>

        </tbody>
    </table>

    {{-- ═══ FOOTER ═══ --}}
    <table class="footer-table">
        <tr>
            <td style="width:55%;"></td>
            <td style="width:45%;">
                <div class="footer-bank">
                    Pembayaran dapat ditransfer<br>
                    Ke Rekening :<br>
                    <strong>BRI 368901045914536</strong><br>
                    <strong>a.n. Dunawar</strong>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
