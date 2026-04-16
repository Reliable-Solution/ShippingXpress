<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Credit Note Invoice</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #222;
            padding: 24px;
            background: #fff;
        }

        /* ── Header ── */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #333;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }
        .header-left  { display: table-cell; vertical-align: middle; width: 60%; }
        .header-right { display: table-cell; vertical-align: middle; width: 40%; text-align: right; }
        .company-name { font-size: 22px; font-weight: bold; color: #333; letter-spacing: 1px; }
        .company-sub  { font-size: 10px; color: #888; margin-top: 2px; }
        .badge-title  {
            display: inline-block;
            background: #333;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
            padding: 6px 18px;
            border-radius: 4px;
            letter-spacing: 1px;
        }
        .cn-id { font-size: 11px; color: #555; margin-top: 6px; }

        /* ── Meta bar ── */
        .meta-bar {
            display: table;
            width: 100%;
            background: #f0f4ff;
            border: 1px solid #d0dcf7;
            border-radius: 4px;
            padding: 8px 14px;
            margin-bottom: 14px;
        }
        .meta-cell { display: table-cell; width: 33.33%; vertical-align: middle; }
        .meta-cell.center { text-align: center; }
        .meta-cell.right  { text-align: right; }
        .meta-label { font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; }
        .meta-value { font-size: 12px; font-weight: bold; color: #333; margin-top: 1px; }

        /* ── Addresses ── */
        .addresses { display: table; width: 100%; margin-bottom: 14px; }
        .addr-box {
            display: table-cell;
            width: 49%;
            vertical-align: top;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px 12px;
        }
        .addr-spacer { display: table-cell; width: 2%; }
        .addr-title {
            font-size: 10px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .addr-name { font-size: 12px; font-weight: bold; color: #222; margin-bottom: 3px; }
        .addr-line { font-size: 10px; color: #555; line-height: 1.6; }

        /* ── Items Table ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .items-table thead tr { background: #333; color: #fff; }
        .items-table th {
            padding: 9px 10px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .items-table th.text-right  { text-align: right; }
        .items-table th.text-center { text-align: center; }

        .items-table tbody tr { border-bottom: 1px solid #eee; }
        .items-table tbody tr:nth-child(even) { background: #f8f9ff; }

        .items-table td {
            padding: 8px 10px;
            font-size: 10px;
            vertical-align: middle;
        }
        .items-table td.text-right  { text-align: right; }
        .items-table td.text-center { text-align: center; }

        .vendor-name { font-weight: bold; font-size: 11px; color: #222; }

        .awb-wrap { line-height: 1.8; }
        .awb-badge {
            display: inline-block;
            background: #e3f0ff;
            color: #333;
            border: 1px solid #b3d1f7;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 9px;
            margin: 1px 2px;
        }

        /* ── Total Section ── */
        .total-wrapper { display: table; width: 100%; margin-top: 4px; }
        .total-spacer  { display: table-cell; width: 60%; }
        .total-box {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }
        .total-row { display: table; width: 100%; border-bottom: 1px solid #eee; }
        .total-row:last-child { border-bottom: none; }
        .total-label {
            display: table-cell;
            width: 55%;
            padding: 7px 12px;
            font-size: 10px;
            color: #555;
            font-weight: bold;
        }
        .total-value {
            display: table-cell;
            width: 45%;
            padding: 7px 12px;
            font-size: 10px;
            text-align: right;
            color: #222;
        }
        .total-row.grand { background: #333; }
        .total-row.grand .total-label,
        .total-row.grand .total-value {
            color: #fff;
            font-size: 12px;
            font-weight: bold;
            padding: 10px 12px;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #999;
        }
        .footer span { color: #333; font-weight: bold; }
    </style>
</head>
<body>

    {{-- ── HEADER ── --}}
    <div class="header">
        <div class="header-left">
            @if(isset($logoDataUri))
                <img src="{{ $logoDataUri }}" alt="Logo" style="max-height:44px; margin-bottom:4px;"><br>
            @endif
            <div class="company-name">ShippingXpress</div>
            <div class="company-sub">4824 A PAIKI 3RD FLOOR, 310 BEGUMPURA RING ROAD, SURAT GUJARAT 395003</div>
            <div class="company-sub">Phone: +91 98765 43210 &nbsp;|&nbsp; GST: 24AFKFS0901F1ZC</div>
        </div>
        <div class="header-right">
            <div class="badge-title">CREDIT NOTE</div>
            <div class="cn-id">
                #CN-{{ str_pad($creditNote->id, 6, '0', STR_PAD_LEFT) }}<br>
                Date: {{ $creditNote->created_at->format('d-m-Y') }} &nbsp;|&nbsp; {{ $creditNote->created_at->format('H:i:s') }}
            </div>
        </div>
    </div>

    {{-- ── META BAR ── --}}
    <div class="meta-bar">
        <div class="meta-cell">
            <div class="meta-label">Credit Note ID</div>
            <div class="meta-value">#CN-{{ str_pad($creditNote->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="meta-cell center">
            <div class="meta-label">Issue Date</div>
            <div class="meta-value">{{ $creditNote->created_at->format('d M Y') }}</div>
        </div>
        <div class="meta-cell right">
            <div class="meta-label">Generated On</div>
            <div class="meta-value">{{ now()->format('d M Y, H:i') }}</div>
        </div>
    </div>

    {{-- ── ADDRESSES ── --}}
    <div class="addresses">
        <div class="addr-box">
            <div class="addr-title">From</div>
            <div class="addr-name">ShippingXpress</div>
            <div class="addr-line">
                4824 A PAIKI 3RD FLOOR, 310 BEGUMPURA RING ROAD<br>
                SURAT, GUJARAT 395003<br>
                Phone: +91 98765 43210<br>
                GST: 24AFKFS0901F1ZC
            </div>
        </div>
        <div class="addr-spacer"></div>
        <div class="addr-box">
            <div class="addr-title">To</div>
            <div class="addr-name">{{ $creditNote->user->name ?? 'N/A' }}</div>
            <div class="addr-line">
                @if($creditNote->user->company){{ $creditNote->user->company }}<br>@endif
                {{ $creditNote->user->address ?? 'Address not available' }}<br>
                {{ $creditNote->user->city ?? '' }}{{ $creditNote->user->city && $creditNote->user->state ? ', ' : '' }}{{ $creditNote->user->state ?? '' }}{{ $creditNote->user->pin_code ? ' - ' . $creditNote->user->pin_code : '' }}<br>
                @if($creditNote->user->phone)Phone: {{ $creditNote->user->phone }}<br>@endif
                @if($creditNote->user->email)Email: {{ $creditNote->user->email }}<br>@endif
                @if($creditNote->user->gst_number)GST: {{ $creditNote->user->gst_number }}@endif
            </div>
        </div>
    </div>

    {{-- ── ITEMS TABLE (single line) ── --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:4%">#</th>
                <th style="width:17%">Vendor Name</th>
                <th style="width:33%">AWB Numbers</th>
                <th class="text-right" style="width:13%">Amount (&#8377;)</th>
                <th class="text-right" style="width:13%">GST (&#8377;)</th>
                <th class="text-right" style="width:14%">Net Amount (&#8377;)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td><span class="vendor-name">{{ $creditNote->user->name ?? 'N/A' }}</span></td>
                <td>
                    <div class="awb-wrap">
                        @foreach(explode(',', $creditNote->awb_number) as $awb)
                            <span class="awb-badge">{{ trim($awb) }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="text-right">&#8377;{{ number_format($creditNote->amount, 2) }}</td>
                <td class="text-right">
                    @if($creditNote->cgst > 0)
                        &#8377;{{ number_format($creditNote->cgst + $creditNote->sgst, 2) }}
                    @elseif($creditNote->igst > 0)
                        &#8377;{{ number_format($creditNote->igst, 2) }}
                    @else
                        &#8377;0.00
                    @endif
                </td>
                <td class="text-right"><strong>&#8377;{{ number_format($creditNote->net_amount, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- ── TOTALS ── --}}
    <div class="total-wrapper">
        <div class="total-spacer"></div>
        <div class="total-box">
            <div class="total-row">
                <div class="total-label">Base Amount</div>
                <div class="total-value">&#8377;{{ number_format($creditNote->amount, 2) }}</div>
            </div>
            @if($creditNote->cgst > 0)
            <div class="total-row">
                <div class="total-label">CGST (9%)</div>
                <div class="total-value">&#8377;{{ number_format($creditNote->cgst, 2) }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">SGST (9%)</div>
                <div class="total-value">&#8377;{{ number_format($creditNote->sgst, 2) }}</div>
            </div>
            @endif
            @if($creditNote->igst > 0)
            <div class="total-row">
                <div class="total-label">IGST (18%)</div>
                <div class="total-value">&#8377;{{ number_format($creditNote->igst, 2) }}</div>
            </div>
            @endif
            <div class="total-row grand">
                <div class="total-label">Total Net Payable</div>
                <div class="total-value">&#8377;{{ number_format($creditNote->net_amount, 2) }}</div>
            </div>
        </div>
    </div>

    {{-- ── FOOTER ── --}}
    <div class="footer">
        <p>This is a computer-generated credit note. No signature required.</p>
        <p>Generated on {{ now()->format('d-m-Y H:i:s') }} &nbsp;|&nbsp; <span>ShippingXpress</span></p>
    </div>

</body>
</html>