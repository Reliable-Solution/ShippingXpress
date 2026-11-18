<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        margin: 0;
        padding: 0;
        background: #fff;
        font-family: Arial, sans-serif;
    }
    @page {
        size: 100mm 100mm;
        margin: 0 !important;
    }
    @media print {
        .no-print {
            display: none !important;
        }
        .label-container {
            page-break-after: always;
            page-break-inside: avoid;
        }
        .label-container:last-child {
            page-break-after: auto;
        }
    }
    .label-container {
        width: 380px; /* Approx 4x4 inches slightly smaller for margins */
        height: 380px;
        margin: 0 auto;
        padding: 5px;
        box-sizing: border-box;
        border: 1px solid #000;
        overflow: hidden;
    }
    .label-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 9px;
    }
    .label-table th, .label-table td {
        border: 1px solid #000;
        padding: 3px;
        vertical-align: top;
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #000;
        padding-bottom: 3px;
        margin-bottom: 3px;
    }
    .vendor-name {
        font-size: 14px;
        font-weight: bold;
    }
    .courier-info {
        text-align: right;
        font-size: 9px;
    }
    .barcode-section {
        display: flex;
        border-bottom: 1px solid #000;
    }
    .barcode-container {
        flex: 1;
        text-align: center;
        padding: 5px 0;
        border-right: 1px solid #000;
    }
    .barcode-img {
        max-width: 98%;
        height: 55px;
    }
    .payment-box {
        width: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        text-transform: uppercase;
    }
    .details-row {
        display: flex;
        border-bottom: 1px solid #000;
    }
    .details-left {
        flex: 1;
        border-right: 1px solid #000;
        padding: 3px;
    }
    .details-right {
        width: 110px;
        padding: 3px;
    }
    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }
    .product-table th, .product-table td {
        border: 1px solid #000;
        padding: 2px;
        font-size: 8px;
        text-align: left;
    }
    .footer-section {
        margin-top: 4px;
        padding: 3px;
        font-size: 8px;
    }
    p {
        margin: 0 !important;
        line-height: 1.1;
    }
    b {
        font-weight: bold;
    }
</style>
</head>
<body>
    <div class="label-wrapper">
        @for ($i = 0; $i < count($courierDetailsNew); $i++)
            @php
                $order = $courierDetailsNew[$i];
                $shipping = isset($courierShippingData[$order->id]) ? $courierShippingData[$order->id] : null;
                $settings = isset($order->label_settings) ? json_decode($order->label_settings, true) : [];
                
                $orderProducts = isset($courierProductData[$order->id]) ? $courierProductData[$order->id] : [];
                $productMasters = isset($courierProductMastersData[$order->id]) ? collect($courierProductMastersData[$order->id]) : collect();
                
                $totalProductNetPrice = 0;
                foreach($orderProducts as $p) {
                    $itemDiscount = (float) ($p->discount_amount ?? 0);
                    $itemGrossPrice = (float) $p->amount * (int) $p->qty;
                    $itemNetPrice = max(0, $itemGrossPrice - $itemDiscount);
                    $totalProductNetPrice += $itemNetPrice;
                }

                $taxToAdd = ((int)($order->TaxIncluded ?? 0) === 1) ? 0 : (float)($order->tax_amount ?? 0);

                $grandTotal = $totalProductNetPrice 
                    - (float)($order->discount ?? 0)
                    - (float)($order->Amt_off ?? 0)
                    + $taxToAdd
                    + (float)($order->cod_charges ?? 0)
                    + (float)($order->shopify_shipping_charges ?? 0)
                    + (float)($order->woocommerce_shipping_charges ?? 0)
                    + (float)($order->fee_amount ?? 0)
                    + (float)($order->shipping_charges ?? 0);

                $totalAmount = max(0, $grandTotal);

                $hideLogo = isset($settings['Hide_logo']) && $settings['Hide_logo'] == 1;
                $hideAmount = isset($settings['Hide_amount']) && $settings['Hide_amount'] == 1;
                $hideDimensions = isset($settings['Hide_dimensions']) && $settings['Hide_dimensions'] == 1;
                $hideProductDetails = isset($settings['Hide_product_details']) && $settings['Hide_product_details'] == 1;
                $hideSku = isset($settings['Hide_sku']) && $settings['Hide_sku'] == 1;
                $hideQty = isset($settings['Hide_quantity']) && $settings['Hide_quantity'] == 1;
                $hideDiscount = isset($settings['Hide_discount']) && $settings['Hide_discount'] == 1;
                $hideWarehouseAddress = isset($settings['Hide_warehouse_address']) && $settings['Hide_warehouse_address'] == 1;
                $hideWarehouseMobile = isset($settings['Hide_warehouse_mobile_number']) && $settings['Hide_warehouse_mobile_number'] == 1;
                $hideCustomerContact = isset($settings['Hide_end_customer_contact_number']) && $settings['Hide_end_customer_contact_number'] == 1;
                $hideGst = isset($settings['Hide_GST']) && $settings['Hide_GST'] == 1;
            @endphp

            <div class="label-container">
                <!-- Header -->
                <div class="details-row" style="border:1px solid #000;">
                    <div class="details-left" style="font-size: 30px; width: 78.1%;" >{{ $order->vendor_company ?? 'SHYAM ENTERPRISES' }}</div>
                    <div class="details-right" style="width: 21.9%;">
                @if(!$hideLogo && isset($order->courier_logo))
                    @switch($order->courier_company)
                        @case('xpressbees')
                            <img src="{{ asset('img/' . $order->courier_logo) }}" style="max-height: 13px; width: auto;" alt="Logo">
                            @break

                        @case('ekart')
                            <img src="{{ asset('img/' . $order->courier_logo) }}" style="max-height: 60px; width: auto;" alt="Logo">
                            @break

                        @case('dtdc')
                            <img src="{{ asset('img/' . $order->courier_logo) }}" style="max-height: 25px; width: auto;" alt="Logo">
                            @break

                        @case('delhivery')
                            <img src="{{ asset('img/' . $order->courier_logo) }}" style="max-height: 40px; width: auto;" alt="Logo">
                            @break

                        @default
                            <img src="{{ asset('img/' . $order->courier_logo) }}" style="max-height: 50px; width: auto;" alt="Logo">
                    @endswitch

                    <div style="font-size: 8px; padding-left: 6px">{{ $order->transport_mode ?? 'Surface' }}</div>
                @endif                    
                </div>
                </div>

                <div style="border: 1px solid #000;">
                    <!-- AWB Barcode & Payment -->
                    <div class="barcode-section">
                        <div class="barcode-container">
                            @if(isset($order->awb_number))
                                <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($order->awb_number, 'C128', 1.4, 55) }}" class="barcode-img" style="max-height: 58px; width: auto; max-width: 96%;">
                                <div style="font-size: 13px; font-weight: bold; letter-spacing: 1.5px; margin-top: 2px;">{{ $order->awb_number }}</div>
                            @endif
                        </div>
                        <div class="payment-box">
                            {{ strtoupper($order->payment_method ?? 'PREPAID') }}
                        </div>
                    </div>

                    <!-- Details Row -->
                    <div class="details-row">
                        <div class="details-left" style="font-size: 10px; padding: 5px; width: 60%;">
                            <p><b>Deliver To :</b> {{ $shipping->first_name ?? '' }} {{ $shipping->last_name ?? '' }}</p>
                            @if(!$hideCustomerContact)
                                <p><b>Contact :</b> {{ $shipping->phone ?? '' }}</p>
                            @endif
                            <p style="margin-top: 2px;"><b>Address :</b> {{ $shipping->address_1 ?? '' }}{{ isset($shipping->address_2) ? ' ' . $shipping->address_2 : '' }} {{ $shipping->city ?? '' }} {{ $shipping->state ?? '' }} {{ $shipping->pin_code ?? '' }}, {{ $shipping->country ?? 'India' }}</p>
                            <p><b>Pin :</b> {{ $shipping->pin_code ?? '' }}</p>
                        </div>
                        <div class="details-right" style="font-size: 10px; padding: 5px; width: 40%;">
                            <p><b>Order Id :</b> {{ $order->order_id ?: 0 }}</p>
                            <p><b>Date :</b> {{ date('Y-m-d') }}</p>
                            @if(!$hideAmount)
                                @php
                                    $displayAmount = (strtoupper($order->payment_method ?? '') === 'COD' && (float)($order->cod_amt ?? 0) > 0)
                                        ? (float)$order->cod_amt
                                        : $totalAmount;
                                @endphp
                                <p><b>{{ strtoupper($order->payment_method ?? '') === 'COD' ? 'Collectable Amount' : 'Invoice Value' }} :</b> Rs. {{ number_format($displayAmount, 2) }}</p>
                            @endif
                            <p><b>Weight :</b> {{ number_format($order->weight / 1000, 2) }} kg</p>
                        </div>
                    </div>

                    <!-- Product Table -->
                    @if(!$hideProductDetails)
                        <table class="product-table">
                            <thead>
                                <tr>
                                    <th style="font-size: 7px;">Product Name</th>
                                    @if(!$hideSku)
                                        <th style="font-size: 7px;">Sku</th>
                                    @endif
                                    @if(!$hideQty)
                                        <th style="font-size: 7px;">Qty</th>
                                    @endif
                                    <th style="font-size: 7px;">Price</th>
                                    @if(!$hideDiscount)
                                        <th style="font-size: 7px;">Discount</th>
                                    @endif
                                    <th style="font-size: 7px;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderProducts as $product)
                                    @php
                                        $prodDiscount = (float) ($product->discount_amount ?? 0);
                                        $itemGrossPrice = (float) $product->amount * (int) $product->qty;
                                        $itemNetPrice = max(0, $itemGrossPrice - $prodDiscount);
                                    @endphp
                                    <tr>
                                        <td style="font-size: 7px;">{{ $product->name }}</td>
                                        @if(!$hideSku)
                                            <td style="font-size: 7px;">{{ $product->sku ?: 'N/A' }}</td>
                                        @endif
                                        @if(!$hideQty)
                                            <td style="font-size: 7px;">{{ $product->qty }}</td>
                                        @endif
                                        <td style="font-size: 7px;">{{ number_format($product->amount, 2) }}</td>
                                        @if(!$hideDiscount)
                                            <td style="font-size: 7px;">{{ number_format($prodDiscount, 2) }}</td>
                                        @endif
                                        <td style="font-size: 7px;">{{ number_format($itemNetPrice, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div style="text-align: right; border-top: 1px solid #000; padding: 2px; font-weight: bold; font-size: 8px;">
                            Total : Rs. {{ number_format($totalProductNetPrice, 2) }}
                        </div>
                    @endif

                    <!-- Footer Return Address -->
                    <div class="footer-section" style="border-top: 1px solid #000;">
                        <p><b>If not delivered, Return to:</b></p>
                        @if(!$hideWarehouseAddress)
                            <p>Contact Name: {{ $order->vendor_name ?? $order->warehouse_name }}</p>
                            <p>Phone: {{ $order->warehouse_phone ?? '8690690690' }}</p>
                            @if(!$hideGst && isset($order->vendor_gst_no) && $order->vendor_gst_no != '')
                                <p>GST: {{ $order->vendor_gst_no }}</p>
                            @endif
                        @endif
                    </div>
                    @if(isset($order->label_note) && $order->label_note != '')
                    <div class="footer-section">
                        <div style="width: 100%; color: #000000ff; font-size: 10px;">
                            {{ $order->label_note }}
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        @endfor
    </div>

    <div class="no-print p-4 text-center">
        <button class="btn btn-primary px-5 py-2 shadow" onclick="window.print();">
            <i class="bx bx-printer me-2"></i> Print 4x4 Label
        </button>
    </div>
</body>
</html>
