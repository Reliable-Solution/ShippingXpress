<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Credit Notes Bulk Export</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 11px;
            line-height: 1.3;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2D6A4F;
            padding-bottom: 20px;
        }
        
        .logo {
            max-height: 60px;
            margin-bottom: 10px;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #2D6A4F;
            margin: 10px 0;
        }
        
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin: 15px 0;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .summary-table th {
            background-color: #2D6A4F;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
        }
        
        .summary-table td {
            padding: 6px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }
        
        .summary-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .awb-list {
            max-width: 200px;
            word-wrap: break-word;
            font-size: 9px;
        }
        
        .total-row {
            background-color: #e8f5e8 !important;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        @if(isset($logoDataUri))
            <img src="{{ $logoDataUri }}" alt="ShippingXpress Logo" class="logo">
        @endif
        <div class="company-name">ShippingXpress</div>
        <div class="report-title">CREDIT NOTES EXPORT REPORT</div>
        <div style="font-size: 12px; color: #666;">
            Generated on {{ now()->format('d-m-Y H:i:s') }}
        </div>
    </div>

    <table class="summary-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Vendor Name</th>
                <th>Company</th>
                <th>State</th>
                <th>AWB Numbers</th>
                <th class="text-right">Amount</th>
                <th class="text-right">CGST</th>
                <th class="text-right">SGST</th>
                <th class="text-right">IGST</th>
                <th class="text-right">Net Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalAmount = 0;
                $totalCgst = 0;
                $totalSgst = 0;
                $totalIgst = 0;
                $totalNetAmount = 0;
            @endphp
            
            @foreach($creditNotes as $creditNote)
                @php
                    $totalAmount += $creditNote->amount;
                    $totalCgst += $creditNote->cgst;
                    $totalSgst += $creditNote->sgst;
                    $totalIgst += $creditNote->igst;
                    $totalNetAmount += $creditNote->net_amount;
                @endphp
                <tr>
                    <td>#CN-{{ str_pad($creditNote->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $creditNote->user->name ?? 'N/A' }}</td>
                    <td>{{ $creditNote->user->company ?? 'N/A' }}</td>
                    <td>{{ $creditNote->user->state ?? 'N/A' }}</td>
                    <td class="awb-list">{{ str_replace(',', ', ', $creditNote->awb_number) }}</td>
                    <td class="text-right">₹{{ number_format($creditNote->amount, 2) }}</td>
                    <td class="text-right">₹{{ number_format($creditNote->cgst, 2) }}</td>
                    <td class="text-right">₹{{ number_format($creditNote->sgst, 2) }}</td>
                    <td class="text-right">₹{{ number_format($creditNote->igst, 2) }}</td>
                    <td class="text-right">₹{{ number_format($creditNote->net_amount, 2) }}</td>
                    <td>{{ $creditNote->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
            
            <tr class="total-row">
                <td colspan="5"><strong>TOTAL ({{ $creditNotes->count() }} Credit Notes)</strong></td>
                <td class="text-right"><strong>₹{{ number_format($totalAmount, 2) }}</strong></td>
                <td class="text-right"><strong>₹{{ number_format($totalCgst, 2) }}</strong></td>
                <td class="text-right"><strong>₹{{ number_format($totalSgst, 2) }}</strong></td>
                <td class="text-right"><strong>₹{{ number_format($totalIgst, 2) }}</strong></td>
                <td class="text-right"><strong>₹{{ number_format($totalNetAmount, 2) }}</strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated credit notes export report.</p>
        <p>Total Records: {{ $creditNotes->count() }} | Total Net Amount: ₹{{ number_format($totalNetAmount, 2) }}</p>
    </div>
</body>
</html>