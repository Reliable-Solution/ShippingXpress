@extends('layouts/contentNavbarLayout')

@section('title', __('Edit Order'))

@section('page-style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header border-bottom mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="mb-0">
                            <i class="fas fa-edit"></i> {{ __('Edit Order') }} #{{ $courier->order_id }}
                        </h4>
                    </div>
                    <!-- <div class="col-md-6 text-end">
                        <a href="{{ route('admin.orders.show', $courier->id) }}" class="btn btn-secondary">
                            <i class="fas fa-eye"></i> {{ __('View') }}
                        </a>
                        <button type="button" class="btn btn-danger" onclick="deleteOrder({{ $courier->id }})">
                            <i class="fas fa-trash"></i> {{ __('Delete') }}
                        </button>
                    </div> -->
                </div>
            </div>

            @if($courier->qccheck == 1 || $courier->courier_type == 'QCReverse')
                @include('admin.orders.partials.edit-reverse-qc-form')
            @else
                @include('admin.orders.partials.edit-regular-form')
            @endif
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function deleteOrder(orderId) {
    Swal.fire({
        title: 'Delete Order',
        text: 'Are you sure you want to delete this order? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (!result.isConfirmed) return;

        // First, get order details to check courier_company and awb_number
        $.ajax({
            type: "GET",
            url: "{{ route('admin.orders.show', ':id') }}".replace(':id', orderId),
            dataType: "json",
            beforeSend: function() {
                $('.loader-main').show();
            },
            success: function(orderData) {
                $('.loader-main').hide();
                
                // Check if order has courier company and awb number
                var courierCompany = orderData.courier_company;
                var awbNumber = orderData.awb_number;
                
                // If courier company exists and awb number exists, try to cancel in courier portal
                if (courierCompany && awbNumber && (courierCompany === 'xpressbee' || courierCompany === 'delhivery')) {
                    // Show confirmation for cancel attempt
                    Swal.fire({
                        title: 'Cancel Shipment',
                        text: 'This order has a shipment with ' + courierCompany + '. Do you want to cancel it in the courier portal and then delete?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, cancel in portal',
                        cancelButtonText: 'No, just delete'
                    }).then((cancelChoice) => {
                        if (cancelChoice.isConfirmed) {
                            // Call cancel API first
                            $.ajax({
                                type: "GET",
                                url: "{{ route('admin.cancel_order') }}",
                                data: {
                                    id: orderId,
                                },
                                dataType: "json",
                                beforeSend: function() {
                                    $('.loader-main').show();
                                },
                                success: function(cancelResult) {
                                    $('.loader-main').hide();
                                    submitDeleteForm(orderId);
                                },
                                error: function(cancelResult) {
                                    $('.loader-main').hide();
                                    submitDeleteForm(orderId);
                                }
                            });
                        } else {
                            submitDeleteForm(orderId);
                        }
                    });
                } else {
                    submitDeleteForm(orderId);
                }
            },
            error: function() {
                $('.loader-main').hide();
                submitDeleteForm(orderId);
            }
        });
    });
}

// Separate function to submit the delete form
function submitDeleteForm(orderId) {
    const form = document.getElementById('deleteForm');
    form.action = "{{ route('admin.orders.destroy', ':id') }}".replace(':id', orderId);
    form.submit();
}

$(document).ready(function() {
    console.log('Edit page loaded');
    $('.js-example-basic-single').select2();
    
    $('#vendor_id').on('change', function() {
        var vendorId = $(this).val();
        console.log('Vendor changed:', vendorId);
        var $warehouseSelect = $('#warehouse_id');
        $warehouseSelect.empty().append('<option value="">{{ __("Select Warehouse") }}</option>');
        
        if (vendorId) {
            console.log('Fetching warehouses for vendor:', vendorId);
            $.ajax({
                type: 'GET',
                url: "{{ route('admin.getWarehousesByVendor') }}",
                data: { 'user_id': vendorId, '_token': "{{ csrf_token() }}" },
                success: function(warehouses) {
                    console.log('Warehouses received:', warehouses);
                    if (warehouses.length > 0) {
                        warehouses.forEach(function(warehouse) {
                            var displayText = warehouse.warehouse_name + ', ' + warehouse.address + ', ' + warehouse.city + ', ' + warehouse.state;
                            var selected = warehouse.id == {{ $courier->warehouse_id ?? 0 }} ? 'selected' : '';
                            $warehouseSelect.append('<option value="' + warehouse.id + '" ' + selected + '>' + displayText + '</option>');
                        });
                        console.log('Warehouses populated');
                    } else {
                        console.log('No warehouses found');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching warehouses:', error);
                    console.error('Response:', xhr.responseText);
                }
            });
        }
    });
    
    @if($courier->vendor_id)
        console.log('Triggering vendor change for existing vendor:', {{ $courier->vendor_id }});
        $('#vendor_id').trigger('change');
    @endif
    
    function fetchCityState(pincode, isShipping) {
        if (pincode && pincode.length === 6) {
            $.ajax({
                type: 'POST',
                url: "{{ route('get_city_state', ':pincode') }}".replace(':pincode', pincode),
                data: { 'pincode': pincode, '_token': "{{ csrf_token() }}" },
                success: function(data) {
                    if (data && typeof data === 'object') {
                        if (isShipping) {
                            if (data.city) $("#shipping_city, input[name='shipping_city']").val(data.city);
                            if (data.state) $("#shipping_state, input[name='shipping_state']").val(data.state);
                            if ($("#toshipping_checkbox").is(":checked") || $("#toshipping_checkbox").prop("checked")) {
                                if (data.city) $("#billing_shipping_getcity, input[name='billing_city']").val(data.city);
                                if (data.state) $("#billing_shipping_getstate, input[name='billing_state']").val(data.state);
                            }
                        } else {
                            if (data.city) $("#billing_shipping_getcity, input[name='billing_city']").val(data.city);
                            if (data.state) $("#billing_shipping_getstate, input[name='billing_state']").val(data.state);
                        }
                    }
                }
            });
        }
    }

    function isSameAddressChecked() {
        return $("#toshipping_checkbox").is(":checked") || $("#toshipping_checkbox").prop("checked");
    }

    function syncShippingToBilling() {
        if (isSameAddressChecked()) {
            $("#billing_shipping_name").val($("#shipping_name").val());
            $("#billing_shipping_lname").val($("#shipping_lname").val());
            $("#billing_shipping_company_name").val($("#shipping_company_name").val());
            $("#billing_shipping_address_1").val($("#shipping_address_1").val());
            $("#billing_shipping_address_2").val($("#shipping_address_2").val());
            $("#billing_shipping_pincode").val($("#shipping_pincode").val());
            $("#billing_shipping_getcity").val($("#shipping_city").val());
            $("#billing_shipping_getstate").val($("#shipping_state").val());
            $("#billing_shipping_phone").val($("#shipping_phone").val());
            $("#billing_shipping_Alternative_phoneno").val($("#shipping_Alternative_phoneno").val());
        }
    }

    // 1-to-1 Instant Live Mirroring on every keystroke (without leaving input)
    $(document).on('input keyup paste change', '#shipping_name', function() {
        if (isSameAddressChecked()) $("#billing_shipping_name").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_lname', function() {
        if (isSameAddressChecked()) $("#billing_shipping_lname").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_company_name', function() {
        if (isSameAddressChecked()) $("#billing_shipping_company_name").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_address_1', function() {
        if (isSameAddressChecked()) $("#billing_shipping_address_1").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_address_2', function() {
        if (isSameAddressChecked()) $("#billing_shipping_address_2").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_pincode', function() {
        var val = $(this).val();
        if (isSameAddressChecked()) $("#billing_shipping_pincode").val(val);
        fetchCityState(val, true);
    });
    $(document).on('input keyup paste change', '#shipping_city', function() {
        if (isSameAddressChecked()) $("#billing_shipping_getcity").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_state', function() {
        if (isSameAddressChecked()) $("#billing_shipping_getstate").val($(this).val());
    });
    $(document).on('input keyup paste change', '#shipping_phone', function() {
        var phone = $(this).val();
        if (isSameAddressChecked()) $("#billing_shipping_phone").val(phone);
    });

    // Mobile number lookup on edit page
    $(document).on('change', '#shipping_phone', function() {
        var phone = $(this).val();
        if (phone && /^\d{10}$/.test(phone)) {
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.getShipmentDetailByMobileNo') }}",
                data: { 'mobile_no': phone, '_token': "{{ csrf_token() }}" },
                beforeSend: function() { $('.loader-main').show(); },
                success: function(response) {
                    $('.loader-main').hide();
                    if (response.success && response.data && response.data.billing_detail) {
                        var billing = response.data.billing_detail;
                        $('#shipping_name').val(billing.first_name || '');
                        $('#shipping_lname').val(billing.last_name || '');
                        $('#shipping_company_name').val(billing.company_name || '');
                        $('#shipping_address_1').val(billing.address_1 || '');
                        $('#shipping_address_2').val(billing.address_2 || '');
                        $('#shipping_pincode').val(billing.pin_code || '');
                        $('#shipping_city').val(billing.city || '');
                        $('#shipping_state').val(billing.state || '');
                        $('#shipping_Alternative_phoneno').val(billing.Alternative_phoneNo || billing.Alternative_phoneno || '');

                        syncShippingToBilling();
                    }
                },
                error: function() { $('.loader-main').hide(); }
            });
        }
    });

    $(document).on('input keyup paste change', '#shipping_Alternative_phoneno', function() {
        if (isSameAddressChecked()) $("#billing_shipping_Alternative_phoneno").val($(this).val());
    });

    // Billing Pincode specific live listener
    $(document).on('input keyup paste change', '#billing_shipping_pincode', function() {
        var val = $(this).val();
        fetchCityState(val, false);
    });

    // Checkbox toggle listener
    $("#toshipping_checkbox").on("change click", function() {
        syncShippingToBilling();
    });
    
    $('.calculate_vol_weight').on("keyup, change", function() {
        var l = $("input[name='length']").val();
        var b = $("input[name='breadth']").val();
        var h = $("input[name='height']").val();
        var sum = l * b * h;
        var totalsum = sum / 5000;
        var weight = (totalsum * 1000);
        $('#volumetric_weight').val(Math.round(weight));
        $('#vol_weight').val(totalsum > 1 ? totalsum.toFixed(2) : Math.round(weight));
    });

    // Handle COD Amount based on Payment Method
    function handlePaymentMethodChange() {
        var paymentMethod = $('#payment_method_select').val();
        var $codAmt = $('#cod_amt');
        var $codLabel = $('#cod_amt_label');

        if (paymentMethod === 'Prepaid') {
            $codAmt.val('0');
            $codAmt.prop('required', false);
            $codAmt.prop('readonly', true);
            $codLabel.html("{{ __('COD Amount') }}");
        } else if (paymentMethod === 'COD') {
            if ($codAmt.val() == '0') {
                $codAmt.val('');
            }
            $codAmt.prop('required', true);
            $codAmt.prop('readonly', false);
            if ($codLabel.find('.text-danger').length === 0) {
                $codLabel.append(' <span class="text-danger">*</span>');
            }
        }
    }

    // Product SKU lookup handler in Edit page
    $(document).on('change', '.product-sku-input', function() {
        var $skuInput = $(this);
        var sku = $skuInput.val().trim();
        var $row = $skuInput.closest('tr');
        var $errorSmall = $skuInput.siblings('.sku-error');
        var vendorId = $('#vendor_id').val();

        if (sku != '') {
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.getProductDetailBySku') }}",
                data: {
                    'sku': sku,
                    'vendor_id': vendorId,
                    '_token': "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    $('.loader-main').show();
                },
                success: function(response) {
                    $('.loader-main').hide();
                    if (response.success && response.data && response.data.product) {
                        var product = response.data.product;
                        $errorSmall.hide().text('');
                        $skuInput.css('border-color', '#71dd37');

                        // Fill product row details
                        $row.find('input[name*="[product_name]"]').val(product.product_name || '');
                        $row.find('input[name*="[product_price]"]').val(product.product_price || '');

                        // Fill dimensions and weight if available
                        if (product.length) $("input[name='length']").val(product.length);
                        if (product.width) $("input[name='breadth']").val(product.width);
                        if (product.height) $("input[name='height']").val(product.height);
                        if (product.productweight) $("input[name='weight']").val(product.productweight);

                        // Recalculate volumetric weight
                        $('.calculate_vol_weight').trigger('change');
                    } else {
                        $errorSmall.show().text('No SKU found');
                        $skuInput.css('border-color', '#ff3e1d');
                    }
                },
                error: function() {
                    $('.loader-main').hide();
                    $errorSmall.show().text('No SKU found');
                    $skuInput.css('border-color', '#ff3e1d');
                }
            });
        } else {
            $errorSmall.hide().text('');
            $skuInput.css('border-color', '');
        }
    });

    $(document).on('input', '.product-sku-input', function() {
        var $skuInput = $(this);
        var $errorSmall = $skuInput.siblings('.sku-error');
        $errorSmall.hide().text('');
        $skuInput.css('border-color', '');
    });
});
</script>
@endsection
