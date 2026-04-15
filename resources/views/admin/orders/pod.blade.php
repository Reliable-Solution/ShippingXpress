<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>POD - {{ $order->awb_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: right;
            font-size: 11px;
            color: #777;
            margin-bottom: 20px;
        }
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .details-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .details-grid td {
            width: 50%;
            vertical-align: top;
            padding-bottom: 20px;
        }
        .label {
            font-weight: bold;
            font-size: 13px;
            color: #1a1a1a;
            display: block;
            margin-bottom: 4px;
        }
        .value {
            font-size: 13px;
            color: #555;
            display: block;
        }
        .proof-box {
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 20px;
            margin-top: 10px;
        }
        .proof-text {
            font-size: 13px;
            color: #555;
            font-style: italic;
        }
        .disclaimer {
            font-size: 10px;
            color: #888;
            margin-top: 40px;
            line-height: 1.4;
        }
        .footer-copy {
            font-size: 10px;
            color: #888;
            margin-top: 10px;
        }
        .delivery-icon {
            color: #696cff;
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="header" style="display: flex; justify-content: space-between; font-size: 11px; color: #777; margin-bottom: 20px;">
    <span>{{ now()->format('d/m/y, h:i A') }}</span>
    <span>ShippingXpress - Delivered</span>
</div>
    <div class="card">
        <div class="section-title">
            Delivery Details
        </div>
        
        <table class="details-grid">
            <tr>
                <td>
                    <span class="label">Order ID</span>
                    <span class="value">{{ $order->vendor_order_no ?: $order->order_id }}</span>
                </td>
                <td>
                    <span class="label">AWB Number</span>
                    <span class="value">{{ $order->awb_number }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Time of Delivery</span>
                    <span class="value">{{ $delivery_time }}</span>
                </td>
                <td>
                    <span class="label">Status</span>
                    <span class="value">{{ $order->courier_status == 13 ? 'Returned to Consignee' : 'Delivered to consignee' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Consignee Details</span>
                    <span class="value">
                        {{ $order->shippingDetail->first_name ?? '' }} {{ $order->shippingDetail->last_name ?? '' }}<br>
                        {{ $order->shippingDetail->address_1 ?? '' }}<br>
                        {{ $order->shippingDetail->city ?? '' }}, {{ $order->shippingDetail->state ?? '' }} - {{ $order->shippingDetail->pin_code ?? '' }}<br>
                        {{ $order->shippingDetail->phone ?? '' }}
                    </span>
                </td>
                <td>
                    <span class="label">Collected By</span>
                    <span class="value">{{ $receiver_name }}</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="card">
        <div class="section-title">
            Proof Receipt
        </div>
        
        <div class="proof-box">
            <!-- <span class="label">Signature</span> -->
            <p class="proof-text">
                Proof of Receipt is by OTP.
            </p>
        </div>
    </div>

    <div class="disclaimer">
        <strong>Disclaimer:</strong> This document is proprietary and for internal use only. No part of this document may be disclosed in any manner to a third party without the prior written consent of {{ $courier_name }} or the respective Logistics Partner.
    </div>
    <div class="footer-copy">
        Copyright @ 2026, ShippingXpress. All rights reserved.
    </div>
</body>
</html>
