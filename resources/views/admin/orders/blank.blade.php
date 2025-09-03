<!DOCTYPE html>
<html>
<head>
    <title>Downloading...</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
            font-family: Arial, sans-serif;
        }
        .loader {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }
        .data-info {
            font-size: 16px;
            color: #666;
            text-align: center;
            max-width: 600px;
            margin-bottom: 20px;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
            margin-bottom: 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="spinner"></div>
    <div class="loader">Preparing your download...</div>
    
    @if(isset($data) && count($data) > 0)
        <div class="data-info">
            <p><strong>Total Records:</strong> {{ count($data) }}</p>
            <p><strong>Date Range:</strong> {{ $data->first()->created_at->format('M d, Y') }} - {{ $data->last()->created_at->format('M d, Y') }}</p>
            <p><strong>Export Type:</strong> Shipment Summary Report</p>
        </div>
    @else
        <div class="data-info">
            <p><strong>Total Records:</strong> 0</p>
            <p><strong>Date Range:</strong> Current Month</p>
            <p><strong>Export Type:</strong> Shipment Summary Report (No Data)</p>
        </div>
    @endif

    <script>
        window.onload = function() {
            const downloadLink = document.createElement('a');
            downloadLink.href = "{{ route('admin.orders.downloadShipmentSummary') }}";
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            setTimeout(function() {
                window.location.href = "{{ $returnUrl }}";
            }, 2000);
        };
    </script>
</body>
</html>