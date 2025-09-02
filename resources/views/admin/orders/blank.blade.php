<!DOCTYPE html>
<html>
<head>
    <title>Downloading...</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0; /* Optional: Light gray background */
        }
        .loader {
            font-size: 24px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="loader">Preparing your download...</div>
    <script>
        // Trigger the download
        const downloadLink = document.createElement('a');
        downloadLink.href = "{{ route('admin.orders.downloadShipmentSummary') }}";
        downloadLink.click();

        // Redirect back after 3 seconds
        setTimeout(function() {
            window.location.href = "{{ $returnUrl }}";
        }, 2000); // 3-second delay
    </script>
</body>
</html>