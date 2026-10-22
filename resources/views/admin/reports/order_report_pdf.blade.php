
<!DOCTYPE html>
<html>
<head>
    <title>Order Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: fixed; }
        th, td { border: 1px solid #ccc; padding: 4px; text-align: left; word-wrap: break-word; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .footer { position: fixed; bottom: -30px; left: 0; right: 0; height: 30px; text-align: center; font-size: 8px; color: #777; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .amount { font-weight: bold; }
        .status-badge { padding: 2px 4px; border-radius: 3px; background: #eee; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0; color: #333;">{{ ($generalSettings && $generalSettings->company_name) ? $generalSettings->company_name : 'ShippingXpress' }} - Order Report</h2>
        <p style="margin: 5px 0; font-size: 10px; color: #666;">Generated on: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">Sr No</th>
                <th style="width: 80px;">Order Details</th>
                <th style="width: 90px;">Seller Details</th>
                <th style="width: 90px;">Customer Details</th>
                <th>Full Address</th>
                <th style="width: 70px;">Courier Status</th>
                <th style="width: 60px;">Payment</th>
                <th style="width: 65px;">Created At</th>
            </tr>
        </thead>
        <tbody>
            @php
            $statusLabels = [
                1 => 'Shipment Created',
                2 => 'Cancelled',
                5 => 'In Transit',
                7 => 'Out for Delivery',
                8 => 'Delivered',
                9 => 'RTO',
                10 => 'RTO In Transit',
                13 => 'RTO Delivered',
                14 => 'NDR',
            ];
            @endphp
            @foreach($orders as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <b>ID:</b> {{ $row->order_id }}<br>
                    <b>AWB:</b> {{ $row->awb_number ?? 'N/A' }}<br>
                    <b>Courier:</b> {{ $row->courier_company }}
                </td>
                <td>
                    <b>{{ $row->vendor->name ?? 'N/A' }}</b><br>
                    {{ $row->vendor->mobile_no ?? 'N/A' }}<br>
                    {{ $row->vendor->email ?? 'N/A' }}
                </td>
                <td>
                    <b>{{ ($row->shippingDetail->first_name ?? '') . ' ' . ($row->shippingDetail->last_name ?? '') }}</b><br>
                    {{ $row->shippingDetail->phone ?? 'N/A' }}
                </td>
                <td>
                    {{ $row->shippingDetail->address_1 ?? 'N/A' }}<br>
                    {{ $row->shippingDetail->city ?? '' }}, {{ $row->shippingDetail->state ?? '' }} - {{ $row->shippingDetail->pin_code ?? '' }}
                </td>
                <td class="text-center">
                    <span class="status-badge">{{ $statusLabels[$row->courier_status] ?? 'Unknown' }}</span>
                </td>
                <td class="text-right">
                    <b>Method:</b> {{ $row->payment_method }}<br>
                    <span class="amount">₹{{ number_format(($row->calculated_grand_total ?? 0), 2) }}</span>
                </td>
                <td class="text-center">{{ $row->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} {{ ($generalSettings && $generalSettings->company_name) ? $generalSettings->company_name : 'ShippingXpress' }}. All rights reserved. | Generated for {{ auth()->user()->name }}
    </div>
</body>
</html>
