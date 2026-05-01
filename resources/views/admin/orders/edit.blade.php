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
    if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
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
                    var proceedWithDelete = confirm('This order has a shipment with ' + courierCompany + '. Do you want to cancel it in the courier portal and then delete?');
                    
                    if (proceedWithDelete) {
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
                                // Proceed with soft delete regardless of cancel API result
                                submitDeleteForm(orderId);
                            },
                            error: function(cancelResult) {
                                $('.loader-main').hide();
                                // Proceed with soft delete even if cancel API fails
                                submitDeleteForm(orderId);
                            }
                        });
                    } else {
                        // User chose not to cancel, just delete
                        submitDeleteForm(orderId);
                    }
                } else {
                    // No courier company or awb number, directly do soft delete
                    submitDeleteForm(orderId);
                }
            },
            error: function(orderData) {
                $('.loader-main').hide();
                // Even if we can't get order details, try to soft delete
                submitDeleteForm(orderId);
            }
        });
    }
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
    
    $('.shipping-billing-pincode').change(function() {
        var pincode = $(this).val();
        if (pincode && pincode.length === 6) {
            $.ajax({
                type: 'POST',
                url: "{{ route('get_city_state', ':pincode') }}".replace(':pincode', pincode),
                data: { 'pincode': pincode, '_token': "{{ csrf_token() }}" },
                success: function(data) {
                    if (data && typeof data === 'object') {
                        if (data.city) $('.city').val(data.city);
                        if (data.state) $('.state').val(data.state);
                    }
                }
            });
        }
    });
    
    $("#toshipping_checkbox").on("change", function() {
        var checked = $(this).is(":checked");
        if(checked) {
            $("#billing_shipping_name").val($("input[name='shipping_name']").val());
            $("#billing_shipping_lname").val($("input[name='shipping_lname']").val());
            $("#billing_shipping_company_name").val($("input[name='shipping_company_name']").val());
            $("#billing_shipping_address_1").val($("textarea[name='shipping_address_1']").val());
            $("#billing_shipping_address_2").val($("textarea[name='shipping_address_2']").val());
            $("#billing_shipping_pincode").val($("input[name='shipping_pincode']").val());
            $("#billing_shipping_getcity").val($("input[name='shipping_city']").val());
            $("#billing_shipping_getstate").val($("input[name='shipping_state']").val());
            $("#billing_shipping_phone").val($("input[name='shipping_phone']").val());
        }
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

    $('#payment_method_select').on('change', handlePaymentMethodChange);
    handlePaymentMethodChange();
});
</script>
@endsection
