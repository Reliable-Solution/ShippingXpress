<!DOCTYPE html>
<html>
<head>
    <title>Remittance Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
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
    </style>
</head>
<body>
    <div class="header">
        <h2 class="text-center">COD REMITTANCE REPORT</h2>
        <table>
            <tr>
                <td class="no-border"><b>Remittance ID:</b> {{ $remittanceData['remittance_id'] }}</td>
                <td class="no-border"><b>Vendor Firm Name:</b> {{ $remittanceData['vendor_firm_name'] }}</td>
                <td class="no-border"><b>Remittance Date:</b> {{ $remittanceData['remittance_date'] }}</td>
                <td class="no-border"><b>Total Consignments:</b> {{ $remittanceData['total_consignments'] }}</td>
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

        <table>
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
                <td class="no-border" colspan="2"></td>
            </tr>
        </table>
    </div>

</body>
</html> 