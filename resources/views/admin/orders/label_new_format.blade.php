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
        size: 100mm 150mm;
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
        width: 400px; /* Approx 100mm */
        height: 600px; /* Approx 150mm */
        margin: 0 auto;
        padding: 5px;
        box-sizing: border-box;
        border: 1px solid #000;
        overflow: hidden;
    }
    .label-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
    }
    .label-table th, .label-table td {
        border: 1px solid #000;
        padding: 4px;
        vertical-align: top;
    }
    .section-title {
        font-weight: bold;
        text-transform: uppercase;
        font-size: 9px;
        margin-bottom: 2px;
    }
    .barcode-container {
        text-align: center;
        padding: 5px 0;
    }
    .barcode-img {
        max-width: 95%;
        height: 55px;
    }
    .awb-barcode-img {
        max-width: 98%;
        height: 70px;
    }
    .barcode-text {
        font-size: 15px;
        font-weight: bold;
        letter-spacing: 2px;
        margin-top: 3px;
    }
    .payment-box {
        text-align: center;
        font-weight: bold;
    }
    .payment-box .amount {
        font-size: 12px;
        margin-top: 5px;
    }
    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 2px;
    }
    .product-table th, .product-table td {
        border: 1px solid #000;
        padding: 2px 4px;
        font-size: 9px;
    }
    .footer {
        font-size: 8px;
        margin-top: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .courier-logo {
        max-height: 25px;
        width: auto;
    }
    p {
        margin: 0 !important;
        line-height: 1.2;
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
                <table class="label-table">
                    <!-- AWB Barcode Top -->
                    <tr>
                        <td colspan="2" class="barcode-container" style="border-bottom: 2px solid #000; padding: 6px 0;">
                            @if(isset($order->awb_number))
                                <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($order->awb_number, 'C128', 1.5, 75) }}" class="awb-barcode-img">
                                <div class="barcode-text">{{ $order->awb_number }}</div>
                            @endif
                        </td>
                    </tr>

                    <!-- To Section and Payment Box -->
                    <tr>
                        <td style="width: 70%;">
                            <div class="section-title">Shipping Address</div>
                            <p><b>{{ $shipping->first_name ?? '' }} {{ $shipping->last_name ?? '' }}</b></p>
                            <p>{{ $shipping->address_1 ?? '' }}{{ isset($shipping->address_2) ? ', ' . $shipping->address_2 : '' }}</p>
                            <p>{{ $shipping->city ?? '' }}, {{ $shipping->state ?? '' }} - {{ $shipping->pin_code ?? '' }}, {{ $shipping->country ?? 'India' }}</p>
                            @if(!$hideCustomerContact)
                                <p><b>Contact: {{ $shipping->phone ?? '' }}</b></p>
                            @endif
                        </td>
                        <td style="width: 30%;" class="payment-box">
                            <div style="font-size: 11px;">
                                {{ strtoupper($order->payment_method ?? 'PREPAID') }}
                            </div>
                            <div style="font-size: 9px;">({{ strtoupper($order->transport_mode ?? 'SURFACE') }})</div>
                            @if(!$hideAmount)
                                @php
                                    $displayAmount = (strtoupper($order->payment_method ?? '') === 'COD' && (float)($order->cod_amt ?? 0) > 0)
                                        ? (float)$order->cod_amt
                                        : $totalAmount;
                                @endphp
                                <div class="amount">INR <b>{{ number_format($displayAmount, 2) }}</b></div>
                            @endif
                        </td>
                    </tr>

                    <!-- From Section and Order Detail Section -->
                    <tr>
                        <td style="width: 70%;">
                            <div class="section-title">Address:</div>
                            @if(!$hideWarehouseAddress)
                                <p><b>Contact Name: {{ $order->vendor_name ?? $order->warehouse_name }}</b></p>
                                <p>{{ $order->warehouse_address ?? 'ShippingXpress' }}</p>
                                <p>{{ $order->warehouse_city ?? '' }}, {{ $order->warehouse_state ?? '' }} - {{ $order->warehouse_pin_code ?? '' }}</p>
                            @endif
                            @if(!$hideWarehouseMobile)
                                <p>Phone: {{ $order->warehouse_phone ?? '8690690690' }}</p>
                            @endif
                            @if(!$hideGst && isset($order->vendor_gst_no) && $order->vendor_gst_no != '')
                                <p>GST: {{ $order->vendor_gst_no }}</p>
                            @endif
                        </td>
                        <td style="width: 30%;">
                            <p><b>Order No:</b> {{ $order->vendor_order_no ?: $order->order_id }}</p>
                            <p><b>Weight:</b> {{ number_format($order->weight / 1000, 1) }} kg</p>
                            @if(!$hideDimensions)
                                <p><b>Dim:</b> {{ $order->length }}x{{ $order->breadth }}x{{ $order->height }}</p>
                            @endif
                        </td>
                    </tr>

                    <!-- Product Table -->
                    @if(!$hideProductDetails)
                    <tr>
                        <td colspan="2" style="padding: 0;">
                            <table class="product-table">
                                <thead style="background: #f0f0f0;">
                                    <tr>
                                        <th style="width: {{ $hideDiscount ? '55%' : '45%' }};">Product</th>
                                        <th style="width: 15%; text-align: right;">Price</th>
                                        @if(!$hideDiscount)
                                             <th style="width: 15%; text-align: right;">Discount</th>
                                        @endif
                                        <th style="width: {{ $hideDiscount ? '30%' : '25%' }}; text-align: right;">Total</th>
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
                                            <td>
                                                {{ $product->name }}
                                                @if(!$hideQty) - (Qty: {{ $product->qty }}) @endif
                                                @if(!$hideSku) - (Sku: {{ $product->sku ?: 'N/A' }}) @endif
                                            </td>
                                            <td style="text-align: right;">{{ number_format($product->amount, 2) }}</td>
                                            @if(!$hideDiscount)
                                                <td style="text-align: right;">{{ number_format($prodDiscount, 2) }}</td>
                                            @endif
                                            <td style="text-align: right;">{{ number_format($itemNetPrice, 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="{{ $hideDiscount ? '2' : '3' }}" style="text-align: right; font-weight: bold;">Total</td>
                                        <td style="text-align: right; font-weight: bold;">{{ number_format($totalProductNetPrice, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <!-- Barcodes Sections -->
                    <tr>
                        <td colspan="2" class="barcode-container">
                            <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($order->order_id ?: 0, 'C128', 1, 40) }}" class="barcode-img">
                            <div style="font-size: 10px;">{{ $order->order_id ?: 0 }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="barcode-container">
                            @if(isset($order->awb_number))
                                <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($order->awb_number, 'C128', 1, 40) }}" class="barcode-img">
                                <div style="font-size: 10px;">{{ $order->awb_number }}</div>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td colspan="2" style="border: none; padding-top: 5px;">
                            <div class="footer">
                                <div style="width: 60%; color: #555;">
                                    Please reach out to the brand's support team with a proper unboxing video in case of any complaints / issues.
                                </div>
                                <div style="width: 40%; text-align: right;">
                                    @if(!$hideLogo && isset($order->courier_logo))
                                        @switch(strtolower($order->courier_company))
                                            @case('xpressbees')
                                                <img src="{{ asset('img/' . $order->courier_logo) }}" class="courier-logo" style="max-height: 30px; width: auto;" alt="{{ $order->courier_company }}">
                                                @break

                                            @case('ekart')
                                                <img src="{{ asset('img/' . $order->courier_logo) }}" class="courier-logo" style="max-height: 100px; width: auto;" alt="{{ $order->courier_company }}">
                                                @break

                                            @case('dtdc')
                                                <img src="{{ asset('img/' . $order->courier_logo) }}" class="courier-logo" style="max-height: 60px; width: auto;" alt="{{ $order->courier_company }}">
                                                @break

                                            @case('delhivery')
                                                <img src="{{ asset('img/' . $order->courier_logo) }}" class="courier-logo" style="max-height: 100px; width: auto;" alt="{{ $order->courier_company }}">
                                                @break

                                            @default
                                                <img src="{{ asset('img/' . $order->courier_logo) }}" class="courier-logo" style="max-height: 50px; width: auto;" alt="{{ $order->courier_company }}">
                                        @endswitch
                                    @endif                               
                                </div>
                            </div>
                        </td> 
                    </tr>
                    @if(isset($order->label_note) && $order->label_note != '')
                    <tr>
                        <td colspan="2" style="border: none; padding-top: 5px;">
                            <div class="footer">
                                <div style="width: 60%; color: #000000ff;">
                                    {{ $order->label_note }}
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endif
                </table>
            </div>
        @endfor
    </div>

    <div class="no-print p-4 text-center">
        <button class="btn btn-primary px-5 py-2 shadow" onclick="window.print();">
            <i class="bx bx-printer me-2"></i> Print Label
        </button>
    </div>

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Optional: Auto-print on load if needed
            // window.print();
        });
    </script>
</body>
</html>
