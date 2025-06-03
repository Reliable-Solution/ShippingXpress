<!DOCTYPE html>
<html>
<head>
    <title>Remittance Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
        }
        @font-face {
            font-family: 'DejaVu Sans';
            src: url('{{ storage_path('fonts/DejaVuSans.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'DejaVu Sans';
            src: url('{{ storage_path('fonts/DejaVuSans-Bold.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9pt;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .header,
        .footer {
            width: 100%;
        }
        .header {
            margin-bottom: 20px;
        }
        .text-center {
            text-align: center;
        }
        .no-border {
            border: none;
        }
        .header-table td {
            padding: 5px 0;
        }
        .header-table .logo-cell {
            width: 200px;
        }
        .header-table img {
            max-width: 150px;
            height: auto;
        }
        .header-table .company-details p {
            margin: 0 0 5px 0; padding: 0;
            line-height: 1.4;
            font-size: 10pt;
        }
        .section-title {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 15px;
            background-color: #f2f2f2;
            padding: 8px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        .consignment-table th {
            background-color: #dcdcdc;
        }
        .details-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .details-table td {
            padding: 5px;
            vertical-align: top;
        }
        .details-table .col1 { width: 25%; }
        .details-table .col2 { width: 25%; }
        .details-table .col3 { width: 25%; }
        .details-table .col4 { width: 25%; }

        .company-address {
            font-size: 9pt;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <table class="header-table no-border" style="width: 100%; margin-bottom: 10px;">
        <tr>
            <td class="no-border logo-cell" valign="top">
                <img src="{{ $logoDataUri }}" alt="Company Logo">
            </td>
            <td class="no-border company-details" valign="top">
                <p><b>Company:</b> globalship</p>
                <p><b>Mobile:</b> 1111111111</p>
                <p><b>Email:</b> sjr@gmail.com</p>
                <p class="company-address"><b>Address:</b> [Your Company Address Here]</p>
            </td>
        </tr>
    </table>

    <div class="header">
        <h2 class="section-title">COD REMITTANCE REPORT</h2>
        <table class="details-table no-border">
            <tr>
                <td class="no-border col1"><b>Remittance ID:</b> {{ $remittanceData['remittance_id'] }}</td>
                <td class="no-border col2"><b>Vendor Firm Name:</b> {{ $remittanceData['vendor_firm_name'] }}</td>
                <td class="no-border col3"><b>Remittance Date:</b> {{ $remittanceData['remittance_date'] }}</td>
                <td class="no-border col4"><b>Total Consignments:</b> {{ $remittanceData['total_consignments'] }}</td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 10px;">
        <h3>Returned/Rejected Consignments</h3>
        <table>
            <thead>
                <tr>
                    <th>Booking Date</th>
                    {{-- <th>Rejected Date</th> --}}
                    <th>Consignment No.</th>
                    <th>Receiver</th>
                    <th>Pincode</th>
                    <th>Shipping Mode</th>
                    <th>Weight (gm)</th>
                    <th>COD Charge</th>
                    <th>Courier Charge</th>
                    <th>Return Charge</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($remittanceData['returned_rejected_consignments'] as $consignment)
                    <tr>
                        <td>{{ $consignment['booking_date'] }}</td>
                        {{-- <td>{{ $consignment['rejected_date'] }}</td> --}}
                        <td>{{ $consignment['consignment_no'] }}</td>
                        <td>{{ $consignment['receiver'] }}</td>
                        <td>{{ $consignment['pincode'] }}</td>
                        <td>{{ $consignment['shipping_mode'] }}</td>
                        <td>{{ $consignment['weight'] }}</td>
                        <td>{{ $consignment['cod_charge'] }}</td>
                        <td>{{ $consignment['courier_charge'] }}</td>
                        <td>{{ $consignment['return_charge'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Delivered Consignments</h3>
        <table>
            <thead>
                <tr>
                    <th>Booking Date</th>
                    {{-- <th>Delivered Date</th> --}}
                    <th>Consignment No.</th>
                    <th>Receiver</th>
                    <th>Pincode</th>
                    <th>Shipping Mode</th>
                    <th>Weight (gm)</th>
                    <th>COD Charge</th>
                    <th>Courier Charge</th>
                    <th>Refundal Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($remittanceData['delivered_consignments'] as $consignment)
                    <tr>
                        <td>{!! nl2br(e($consignment['booking_date'])) !!}</td>
                        {{-- <td>{!! nl2br(e($consignment['delivered_date'])) !!}</td> --}}
                        <td>{!! nl2br(e($consignment['consignment_no'])) !!}</td>
                        <td>{!! nl2br(e($consignment['receiver'])) !!}</td>
                        <td>{{ $consignment['pincode'] }}</td>
                        <td>{{ $consignment['shipping_mode'] }}</td>
                        <td>{{ $consignment['weight'] }}</td>
                        <td>{{ $consignment['cod_charge'] }}</td>
                        <td>{{ $consignment['courier_charge'] }}</td>
                        <td>{{ $consignment['refundal_amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <table class="no-border" style="width: 100%;">
                <tr>
                    <td class="no-border"><b>RTO Consignment Charge:</b> &#8377;{{ $remittanceData['rto_consignment_charge'] }}</td>
                    <td class="no-border"><b>Total Return/Rejected Consignments:</b> {{ $remittanceData['total_return_rejected_consignments'] }}</td>
                    <td class="no-border"><b>Return Extra Charge:</b> &#8377;{{ $remittanceData['return_extra_charge'] }}</td>
                </tr>
                <tr>
                    <td class="no-border"><b>Delivered Consignment Charge:</b> &#8377;{{ $remittanceData['delivered_consignment_charge'] }}</td>
                    <td class="no-border"><b>Total Delivered Consignments:</b> {{ $remittanceData['total_delivered_consignments'] }}</td>
                    <td class="no-border"><b>Total COD Amount:</b> &#8377;{{ $remittanceData['total_cod_amount'] }}</td>
                </tr>
                <tr>
                    <td class="no-border"><b>Final Remittance Amount:</b> &#8377;{{ $remittanceData['final_remittance_amount'] }}</td>
                    <td class="no-border"></td>
                    <td class="no-border"></td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html> 