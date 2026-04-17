<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Tax Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            background: #fff;
        }

        .page-wrapper {
            border: 1px solid #999;
            margin: 20px;
            padding: 24px 28px;
        }

        /* ── Title ── */
        .invoice-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 16px;
            text-decoration: underline;
        }

        /* ── Header: Logo + Invoice Meta ── */
        .header-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .logo-cell {
            width: 50%;
        }

        .logo-box {
            display: inline-block;
        }

        .logo-img {
            height: 50px;
        }

        .meta-cell {
            width: 50%;
            text-align: right;
            font-size: 12px;
            line-height: 1.7;
        }

        .meta-cell strong {
            font-weight: bold;
        }

        /* ── From / To ── */
        .address-table {
            width: 100%;
            margin-bottom: 20px;
            vertical-align: top;
        }

        .address-table td {
            width: 50%;
            vertical-align: top;
            font-size: 11.5px;
            line-height: 1.65;
            padding-right: 10px;
        }

        .address-label {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 4px;
        }

        /* ── Items Table ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background-color: #e0e0e0;
            border: 1px solid #aaa;
            padding: 8px 10px;
            font-weight: bold;
            font-size: 12px;
        }

        .items-table td {
            border: 1px solid #aaa;
            padding: 8px 10px;
            font-size: 12px;
        }

        .items-table .col-desc {
            width: 75%;
        }

        .items-table .col-amount {
            width: 25%;
            text-align: right;
        }

        .items-table .total-row td {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .items-table .total-row .col-amount {
            font-size: 13px;
        }

        /* ── Payment note ── */
        .payment-note {
            font-size: 11.5px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .payment-note p {
            margin-bottom: 6px;
        }

        /* ── Signature ── */
        .signature-block {
            text-align: right;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* ── Footer ── */
        .footer {
            border-top: 1px solid #ccc;
            padding-top: 10px;
            text-align: center;
            font-size: 10.5px;
            color: #555;
            line-height: 1.6;
        }
    </style>
</head>
<body>
<div class="page-wrapper">

    {{-- ── Title ── --}}
    <div class="invoice-title">Tax Invoice</div>

    {{-- ── Header: Logo left, Invoice meta right ── --}}
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @php
                    $logoFile = ($generalSettings && $generalSettings->company_logo) ? 'img/' . $generalSettings->company_logo : 'img/logo-dark.png';
                    $logoPath = public_path($logoFile);
                    if (!file_exists($logoPath)) {
                        $logoPath = public_path('img/logo-dark.png');
                    }
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $logoMime = mime_content_type($logoPath);
                @endphp
                <img src="data:{{ $logoMime }};base64,{{ $logoData }}" class="logo-img" alt="Logo" style="width: 130px; height: 100px;">
            </td>            
            <td class="meta-cell">
                <strong>Invoice #:</strong> {{ $invoice->invoice_number }}<br>
                <strong>Invoice Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}<br>
                <strong>Invoice Period:</strong> {{ $invoice->invoice_period }}
            </td>
        </tr>
    </table>

    {{-- ── From / To ── --}}
    <table class="address-table">
        <tr>
            {{-- FROM (static company address) --}}
            <td>
                <div class="address-label">From:</div>
                SHYAM ENTERPRISES<br>
                4824 A PAIKI 3RD FLOOR OFFICE 310 BEGUMPURA<br>
                RING ROAD SURAT GUJARAT 395003<br>
                <strong>GSTIN:</strong> 24AFKFS0901F1ZC
            </td>

            {{-- TO (vendor dynamic address) --}}
            <td>
                <div class="address-label">To:</div>
                {{ strtoupper($invoice->user->name ?? 'N/A') }}<br>
                {{ $invoice->user->address ?? '' }}<br>
                {{ $invoice->user->city ?? '' }}{{ ($invoice->user->city && $invoice->user->state) ? ', ' : '' }}{{ $invoice->user->state ?? '' }}{{ ($invoice->user->pincode) ? ', ' . $invoice->user->pincode : '' }}<br>
                <strong>Mobile:</strong> {{ $invoice->user->mobile_no ?? 'N/A' }}<br>
                @if($invoice->user->gstin ?? null)
                    <strong>GSTIN:</strong> {{ $invoice->user->gstin }}
                @endif
            </td>
        </tr>
    </table>

    {{-- ── Tax Calculation ── --}}
    @php
        $baseAmount = $invoice->invoice_amount;
        $isGujarat  = strtolower(trim($invoice->user->state ?? '')) === 'gujarat';

        if ($isGujarat) {
            // SGST 9% + CGST 9% on top of base amount
            $igst       = 0;
            $sgst       = round($baseAmount * 9 / 100, 2);
            $cgst       = round($baseAmount * 9 / 100, 2);
            $netPayable = round($baseAmount + $sgst + $cgst, 2);
        } else {
            // IGST 18% on top of base amount
            $igst       = round($baseAmount * 18 / 100, 2);
            $sgst       = 0;
            $cgst       = 0;
            $netPayable = round($baseAmount + $igst, 2);
        }

        $shipping = $baseAmount; // base amount is the shipping charge
    @endphp
    {{-- ── Items Table ── --}}
    <table class="items-table">
        <thead>
            <tr>
                <th class="col-desc">Description</th>
                <th class="col-amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="col-desc">Shipping Charges (HSN Code - 996812)</td>
                <td class="col-amount">&#8377;{{ number_format($shipping, 2) }}</td>
            </tr>

            @if($isGujarat)
                <tr>
                    <td class="col-desc">IGST @ 18%</td>
                    <td class="col-amount">&#8377;0.00</td>
                </tr>
                <tr>
                    <td class="col-desc">SGST @ 9%</td>
                    <td class="col-amount">&#8377;{{ number_format($sgst, 2) }}</td>
                </tr>
                <tr>
                    <td class="col-desc">CGST @ 9%</td>
                    <td class="col-amount">&#8377;{{ number_format($cgst, 2) }}</td>
                </tr>
            @else
                <tr>
                    <td class="col-desc">IGST @ 18%</td>
                    <td class="col-amount">&#8377;{{ number_format($igst, 2) }}</td>
                </tr>
                <tr>
                    <td class="col-desc">SGST @ 9%</td>
                    <td class="col-amount">&#8377;0.00</td>
                </tr>
                <tr>
                    <td class="col-desc">CGST @ 9%</td>
                    <td class="col-amount">&#8377;0.00</td>
                </tr>
            @endif

            <tr class="total-row">
                <td class="col-desc"><strong>Net Payable:</strong></td>
                <td class="col-amount"><strong>&#8377;{{ number_format($netPayable, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- ── Payment Note ── --}}
    <div class="payment-note">
        <p>Kindly remit the net payable amount to the below mentioned account (Ignore if already paid):</p>
        <p><strong>Kindly Login to https://shippingxpress.in using your registered user ID and password and recharge your wallet with net payable amount.</strong></p>
    </div>

    {{-- ── Signature ── --}}
    <div class="signature-block">
        For, SHYAM ENTERPRISES<br><br><br>
        Authorized Signatory
    </div>

    {{-- ── Footer ── --}}
    <div class="footer">
        Regd. Office: 4824 A PAIKI 3RD FLOOR OFFICE 310 BEGUMPURA RING ROAD SURAT GUJARAT 395003<br>
        This is a computer generated invoice no signature is required
    </div>

</div>
</body>
</html>