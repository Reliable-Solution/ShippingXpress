<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 8mm; }
        body { 
            font-family: 'Arial', 'Helvetica', sans-serif; 
            font-size: 11px; 
            color: #333; 
            line-height: 1.5; 
            margin: 0;
            padding: 0;
        }
        .page-break { page-break-after: always; }
        .page-break:last-child { page-break-after: never; }
        
        .header { 
            width: 100%; 
            border-bottom: 2px solid #000; 
            padding-bottom: 8px; 
            margin-bottom: 15px; 
        }
        .logo-container { float: left; width: 150px; height: 120px; border: 2px solid #666; position: relative; }
        .logo-placeholder { 
            width: 100%; 
            height: 100%; 
            background: #fff;
            position: relative;
        }
        .logo-placeholder:after, .logo-placeholder:before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border: 1px solid #666;
        }
        .logo-placeholder:after {
            background: linear-gradient(to top right, transparent 49.5%, #666 49.5%, #666 50.5%, transparent 50.5%);
        }
        .logo-placeholder:before {
            background: linear-gradient(to top left, transparent 49.5%, #666 49.5%, #666 50.5%, transparent 50.5%);
        }
        /* If logo exists use this instead */
        .actual-logo { width: 140px; }

        .header-info { float: right; text-align: right; font-size: 12px; margin-top: 10px; }
        .header-info strong { color: #000; }
        .clear { clear: both; }

        .manifest-title { 
            font-size: 20px; 
            font-weight: bold; 
            text-align: center; 
            text-transform: uppercase; 
            margin-top: 5px; 
            margin-bottom: 2px;
            color: #1a1a1a;
        }
        .manifest-date { text-align: center; font-size: 11px; margin-bottom: 10px; color: #333; }
        
        .shipment-count { text-align: right; font-weight: bold; margin-bottom: 5px; font-size: 11px; }

        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th { 
            background: #ededed; 
            border: 1px solid #ccc; 
            padding: 8px 5px; 
            font-weight: bold; 
            text-align: left; 
            font-size: 10px;
        }
        td { 
            border: 1px solid #ccc; 
            padding: 8px 5px; 
            vertical-align: middle; 
            font-size: 10px;
        }
        
        .center-text { text-align: center; }
        .barcode-container { text-align: center; }
        .barcode-img { margin-bottom: 2px; display: inline-block; }
        .barcode-label { font-size: 9px; font-weight: normal; margin-top: 2px; }

        .footer-box { 
            margin-top: 25px; 
            border: 1px solid #333; 
            padding: 15px; 
            position: relative;
        }
        .footer-header { 
            text-align: center; 
            font-weight: bold; 
            font-size: 12px; 
            margin-top: -5px;
            margin-bottom: 12px; 
        }
        .footer-header span {
            border-bottom: 1px dotted #999;
            padding-bottom: 2px;
        }
        
        .footer-table { width: 100%; border: none; margin-top: 0; }
        .footer-table td { border: none; padding: 0; vertical-align: top; width: 48%; }
        
        .dotted-line-container { 
            margin-bottom: 15px; 
            position: relative;
            height: 20px;
        }
        .dotted-label { 
            position: absolute; 
            left: 0; 
            top: 0; 
            background: #fff; 
            padding-right: 5px; 
            z-index: 1; 
        }
        .dotted-line { 
            position: absolute; 
            left: 0; 
            right: 0; 
            bottom: 4px; 
            border-bottom: 1px dotted #999; 
        }

        .address-footer { 
            text-align: center; 
            color: #666; 
            margin-top: 30px; 
            font-size: 9px; 
        }
    </style>
</head>
<body>
    @foreach($groupedOrders as $groupKey => $orders)
    <div class="page-break">
        @php
            $firstOrder = $orders->first();
            $sellerRepo = $firstOrder->vendor;
            $sellerName = $sellerRepo->company ?? ($sellerRepo->name ?? 'loop by rehan');
            $courierName = ucfirst($firstOrder->courier_company ?? 'Courier');
        @endphp
        
        <div class="header">
            <div style="float: left;">
                @php
                    $logoFile = ($generalSettings && $generalSettings->company_logo) ? 'img/' . $generalSettings->company_logo : 'img/logo-dark.png';
                    $logoPath = public_path($logoFile);
                    if (!file_exists($logoPath)) {
                        $logoPath = public_path('img/logo-dark.png');
                    }
                @endphp
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" class="actual-logo">
                @else
                    <div class="logo-container">
                        <div class="logo-placeholder"></div>
                    </div>
                @endif
            </div>
            <div class="header-info">
                <!-- <strong>Seller:</strong> {{ $sellerName }}<br> -->
                <strong>Seller:</strong> {{ $generalSettings->company_name ?? 'Shipping Xpress' }}<br>
                <strong>Courier:</strong> {{ $courierName }}
            </div>
            <div class="clear"></div>
        </div>

        <div class="manifest-title">{{ strtoupper($generalSettings->company_name ?? 'Shipping Xpress') }} MANIFEST</div>
        <div class="manifest-date">{{ $manifestDate }}</div>
        
        <div class="shipment-count">
            Total shipments to dispatch: {{ count($orders) }}
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;" class="center-text">Sr. No.</th>
                    <th style="width: 90px;">Order No.</th>
                    <th style="width: 100px;">Shopify Order No.</th>
                    <th style="width: 110px;">AWB No.</th>
                    <th>Contents</th>
                    <th style="width: 70px;" class="center-text">Payment Mode</th>
                    <th style="width: 160px;" class="center-text">Barcode</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $index => $order)
                <tr>
                    <td class="center-text">{{ $index + 1 }}</td>
                    <td>{{ $order->order_id }}</td>
                    <td>{{ $order->shopify_id ? '#'.$order->shopify_id : '-' }}</td>
                    <td>{{ $order->awb_number }}</td>
                    <td>
                        @if($order->products)
                            @foreach($order->products as $product)
                            {{ strtoupper($product->name) }} ({{ $product->qty }}){{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td class="center-text">{{ strtoupper($order->payment_method) }}</td>
                    <td class="barcode-container">
                        @if($order->awb_number)
                        <div class="barcode-img">
                            {!! DNS1D::getBarcodeHTML($order->awb_number, "C128", 1.4, 45) !!}
                        </div>
                        <div class="barcode-label">{{ $order->awb_number }}</div>
                        @else
                        -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer-box">
            <div class="footer-header">
                To be Filled By <strong>{{ $courierName }}</strong> Logistics Executive
            </div>
            
            <table class="footer-table">
                <tr>
                    <td>
                        <div class="dotted-line-container">
                            <span class="dotted-label">Pick up time:</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">FE Name:</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">FE Signature:</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">FE Phone:</span>
                            <div class="dotted-line"></div>
                        </div>
                    </td>
                    <td style="width: 4%;"></td>
                    <td>
                        <div class="dotted-line-container">
                            <span class="dotted-label">Total Items Picked:</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">Seller Name:</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">Seller Signature:</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">No of COD: {{ $orders->where('payment_method', 'COD')->count() }}</span>
                            <div class="dotted-line"></div>
                        </div>
                        <div class="dotted-line-container">
                            <span class="dotted-label">No of Prepaid: {{ $orders->where('payment_method', 'Prepaid')->count() }}</span>
                            <div class="dotted-line"></div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="address-footer">
            5th floor abhinandan royale, Opp Rajhans Olampia Surat Gujarat 395007, India<br>
            This is a system generated document
        </div>
    </div>
    @endforeach
</body>
</html>
