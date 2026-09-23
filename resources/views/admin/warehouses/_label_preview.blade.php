<div class="label-preview-card" style="position: sticky; top: 20px;">
    <div class="card shadow-sm border">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 text-center">Live Label Preview</h6>
        </div>
        <div class="card-body p-3">
            <div id="label-preview-container" class="label-container" style="width: 100%; border: 1px solid #000; padding: 5px; box-sizing: border-box; font-family: Arial, sans-serif; font-size: 10px; background: #fff;">
                <table class="label-table" style="width: 100%; border-collapse: collapse;">
                    <!-- AWB Barcode Top -->
                    <tr id="preview-section-awb">
                        <td colspan="2" class="barcode-container" style="text-align: center; padding: 5px 0; border-bottom: 2px solid #000; border: 1px solid #000;">
                            <div style="font-weight: bold; font-size: 14px; letter-spacing: 2px;">AWB-123456789</div>
                        </td>
                    </tr>

                    <!-- To Section and Payment Box -->
                    <tr>
                        <td style="width: 70%; border: 1px solid #000; padding: 4px; vertical-align: top;">
                            <div class="section-title" style="font-weight: bold; text-transform: uppercase; font-size: 9px; margin-bottom: 2px;">Shipping Address</div>
                            <p style="margin: 0; line-height: 1.2;"><b>John Doe</b></p>
                            <p style="margin: 0; line-height: 1.2;">123 Sample Street, Near Park</p>
                            <p style="margin: 0; line-height: 1.2;">Mumbai, Maharashtra - 400001, India</p>
                            <div id="preview-customer-contact" style="display: block;">
                                <p style="margin: 0; line-height: 1.2;"><b>Contact: 9876543210</b></p>
                            </div>
                        </td>
                        <td style="width: 30%; border: 1px solid #000; padding: 4px; vertical-align: top; text-align: center; font-weight: bold;">
                            <div style="font-size: 11px;">PREPAID</div>
                            <div style="font-size: 9px;">(SURFACE)</div>
                            <div id="preview-amount-box" class="amount" style="font-size: 12px; margin-top: 5px; display: block;">INR <b>1,500.00</b></div>
                        </td>
                    </tr>

                    <!-- From Section and Order Detail Section -->
                    <tr>
                        <td style="width: 70%; border: 1px solid #000; padding: 4px; vertical-align: top;">
                            <div class="section-title" style="font-weight: bold; text-transform: uppercase; font-size: 9px; margin-bottom: 2px;">Address:</div>
                            <div id="preview-warehouse-address" style="display: block;">
                                <p style="margin: 0; line-height: 1.2;"><b>Contact Name: <span id="preview-warehouse-name-val">{{ $warehouse->warehouse_name ?? 'Globalship Network' }}</span></b></p>
                                <p style="margin: 0; line-height: 1.2;"><span id="preview-warehouse-address-val">{{ $warehouse->address ?? 'Sample Warehouse Address, Unit 101' }}</span></p>
                                <p style="margin: 0; line-height: 1.2;"><span id="preview-warehouse-city-val">{{ $warehouse->city ?? 'Surat' }}</span>, <span id="preview-warehouse-state-val">{{ $warehouse->state ?? 'Gujarat' }}</span> - <span id="preview-warehouse-pin-val">{{ $warehouse->zip_code ?? '395001' }}</span></p>
                            </div>
                            <div id="preview-warehouse-mobile" style="display: block;">
                                <p style="margin: 0; line-height: 1.2;">Phone: <span id="preview-warehouse-phone-val">{{ $warehouse->contact_number ?? '8690690690' }}</span></p>
                            </div>
                            <div id="preview-gst-box" style="display: block;">
                                <p style="margin: 0; line-height: 1.2;">GST: <span id="preview-warehouse-gst-val">24ARRPP0411G1ZZ</span></p>
                            </div>
                        </td>
                        <td style="width: 30%; border: 1px solid #000; padding: 4px; vertical-align: top;">
                            <p style="margin: 0; line-height: 1.2;"><b>Order No:</b> GS-1001</p>
                            <div id="preview-weight-box" style="display: block;">
                                <p style="margin: 0; line-height: 1.2;"><b>Weight:</b> 1.5 kg</p>
                                <p style="margin: 0; line-height: 1.2;"><b>Dim:</b> 10x10x10</p>
                            </div>
                        </td>
                    </tr>

                    <!-- Product Table -->
                    <tr id="preview-product-section" style="display: table-row;">
                        <td colspan="2" style="padding: 0; border: 1px solid #000;">
                            <table class="product-table" style="width: 100%; border-collapse: collapse; margin-top: 2px;">
                                <thead style="background: #f0f0f0;">
                                    <tr>
                                        <th style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: left;">Product</th>
                                        <th style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: right;">Price</th>
                                        <th id="preview-discount-th" style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: right;">Discount</th>
                                        <th style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: right;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 2px 4px; font-size: 8px;">
                                            Sample Product 
                                            <span id="preview-qty-span">- (Qty: 1)</span>
                                            <span id="preview-sku-span">- (Sku: SKU001)</span>
                                        </td>
                                        <td style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: right;">1,500.00</td>
                                        <td id="preview-discount-td" style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: right;">100.00</td>
                                        <td style="border: 1px solid #000; padding: 2px 4px; font-size: 8px; text-align: right;">1,400.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td colspan="2" style="border: none; padding-top: 5px;">
                            <div class="footer" style="font-size: 8px; margin-top: 5px; display: flex; justify-content: space-between; align-items: center;">
                                <div style="width: 60%; color: #555;">
                                    Please reach out to the brand's support team with a proper unboxing video in case of any complaints / issues.
                                </div>
                                <div id="preview-logo-box" style="width: 40%; text-align: right; display: block;">
                                    <img src="{{ ($generalSettings && $generalSettings->company_logo) ? asset('img/' . $generalSettings->company_logo) : asset('img/logo-dark.png') }}" class="courier-logo" style="max-height: 30px; width: auto;" alt="Logo" id="preview-logo-img">
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Label Note -->
                    <tr id="preview-note-section" style="display: table-row;">
                        <td colspan="2" style="border: none; padding-top: 5px;">
                            <div class="footer" style="font-size: 8px; margin-top: 5px; display: flex; justify-content: space-between; align-items: center;">
                                <div style="width: 100%; color: #000000ff;" id="preview-note-text">
                                    {{ $warehouse->label_note ?? '' }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="mt-3 text-center">
                <small class="text-muted">Preview scales to fit container width.</small>
            </div>
        </div>
    </div>
</div>

<style>
    .label-preview-card {
        z-index: 10;
    }
    .label-container p {
        margin: 0 !important;
        line-height:1.2;
    }
</style>
