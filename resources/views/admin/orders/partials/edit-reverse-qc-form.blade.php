

<form action="{{ route('admin.orders.update', $courier->id) }}\" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="couriersDataId" value="{{ $courier->id }}">
    <input type="hidden" name="couriersShippingDataId" value="{{ $courier->shippingDetail->id ?? '' }}">
    <input type="hidden" name="couriersBillingDataId" value="{{ $courier->billingDetail->id ?? '' }}">
    <input type="hidden" name="Productid" value="{{ $courier->products->first()->id ?? '' }}">
    <input type="hidden" name="qcQuestionId" value="{{ $courier->qcQuestion->id ?? '' }}">
    <input type="hidden" name="courier_type" value="{{ $courier->courier_type }}">
    <input type="hidden" name="courier_category" value="{{ $courier->courier_category }}">
    <input type="hidden" name="qccheck" value="{{ $courier->qccheck ?? '1' }}">
    <input type="hidden" name="shipping_charges" value="{{ $courier->shipping_charges ?? 0 }}">
    <input type="hidden" name="cod_charges" value="{{ $courier->cod_charges ?? 0 }}">
    <input type="hidden" name="tax_amount" value="{{ $courier->tax_amount ?? 0 }}">
    <input type="hidden" name="discount" value="{{ $courier->discount ?? 0 }}">
    <input type="hidden" name="volumetric_weight" id="volumetric_weight" value="{{ $courier->volumetric_weight }}">
    <input type="hidden" name="vol_weight" id="vol_weight" value="{{ $courier->vol_weight }}">

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Customer Details') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Order ID') }}</label>
                            <input type="text" class="form-control" name="order_id" value="{{ $courier->order_id }}" readonly>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Order Type') }}</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="reverse" {{ $courier->payment_method == 'reverse' ? 'selected' : '' }}>{{ __('Reverse') }}</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Client Name') }}</label>
                            @if(Auth::user()->type == 0)
                                <select name="vendor_id" id="vendor_id" class="form-control js-example-basic-single">
                                    <option value="">Select</option>
                                    @if(isset($vendorData))
                                        @foreach($vendorData as $vendor)
                                            <option value="{{ $vendor->id }}" {{ $courier->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                                <input type="hidden" name="vendor_id" value="{{ Auth::user()->id }}">
                            @endif
                        </div>
                        <!-- <div class="form-group col-sm-6">
                            <label>{{ __('Seller Name') }}</label>
                            <input type="text" name="seller_name" class="form-control" value="{{ $courier->seller_name }}">
                        </div> -->
                        <div class="form-group col-sm-6">
                            <label>{{ __('First Name') }}</label>
                            <input type="text" name="shipping_name" class="form-control" value="{{ $courier->shippingDetail->first_name ?? '' }}" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Last name') }}</label>
                            <input type="text" name="shipping_lname" class="form-control" value="{{ $courier->shippingDetail->last_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Company Name') }}</label>
                            <input type="text" name="shipping_company_name" class="form-control" value="{{ $courier->shippingDetail->company_name ?? '' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address') }}</label>
                            <textarea class="form-control" name="shipping_address_1" required>{{ $courier->shippingDetail->address_1 ?? '' }}</textarea>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Address 2') }}</label>
                            <textarea class="form-control" name="shipping_address_2">{{ $courier->shippingDetail->address_2 ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>{{ __('Pin Code') }}</label>
                            <input type="number" name="shipping_pincode" class="form-control shipping-billing-pincode" value="{{ $courier->shippingDetail->pin_code ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('City') }}</label>
                            <input type="text" name="shipping_city" class="form-control city" value="{{ $courier->shippingDetail->city ?? '' }}" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('State') }}</label>
                            <input type="text" name="shipping_state" class="form-control state" value="{{ $courier->shippingDetail->state ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>{{ __('Phone') }}</label>
                            <input type="text" name="shipping_phone" class="form-control" value="{{ $courier->shippingDetail->phone ?? '' }}" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>{{ __('Alternative Phone') }}</label>
                            <input type="text" name="shipping_Alternative_phoneno" class="form-control" value="{{ $courier->shippingDetail->Alternative_phoneno ?? '' }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-0">{{ __('Product Details') }}</h5>
                            <div class="table-responsive">
                                <table class="table invoice-detail-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Product') }}</th>
                                            <th>{{ __('Amount') . '(' . env('CURRENCY', 'Rs.') . ')' }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" name="product_name" class="form-control" value="{{ $courier->firstProduct->name ?? '' }}" required>
                                            </td>
                                            <td>
                                                <input type="text" name="product_price" class="form-control" value="{{ $courier->firstProduct->amount ?? '' }}" required>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">{{ __('Weight') }}*</label>
                                <input type="number" name="weight" id="weight" class="form-control" value="{{ $courier->weight / 1000 }}" step="0.01" required>
                                <p class="text-muted mb-0">{{ __('eg: 5, 7 (in Kilo Grams(KG))') }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Dimensions') }}*</label>
                                <div class="input-group">
                                    <input type="number" name="length" id="length" class="form-control calculate_vol_weight" value="{{ $courier->length }}" placeholder="CM" required>
                                    <input type="number" name="breadth" id="breadth" class="form-control calculate_vol_weight" value="{{ $courier->breadth }}" placeholder="CM" required>
                                    <input type="number" name="height" id="height" class="form-control calculate_vol_weight" value="{{ $courier->height }}" placeholder="CM" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Volumetric Weight') }}</label>
                                <div class="input-group">
                                    <input type="text" id="vol_weight_display" class="form-control" value="{{ $courier->vol_weight }}" readonly>
                                    <span class="input-group-text">{{ __('Grams') }}</span>
                                </div>
                                <div id="errmsgbox" class="text-warning mt-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0"><strong>QC Check Information</strong></h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="card m-b-30">
                                <div class="card-header">
                                    <h5 class="m-b-0"><strong>QC Questions</strong></h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-sm-12">
                                            <label>Product Category</label>
                                            <select name="order_category_id" class="form-control">
                                                <option value="">Select</option>
                                                @if(isset($product_categories))
                                                    @foreach($product_categories as $category)
                                                        <option value="{{ $category->id }}" {{ ($courier->qcQuestion->product_category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-sm-4">
                                            <div class="m-b-10">
                                                <p class="font-secondary" style="font-weight: bold;">Used Product</p>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="YES" id="customRadioInline1" name="product_usage" class="custom-control-input" {{ ($courier->qcQuestion->used_product ?? '') == 'YES' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline1">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="NO" id="customRadioInline2" name="product_usage" class="custom-control-input" {{ ($courier->qcQuestion->used_product ?? 'NO') == 'NO' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline2">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-4">
                                            <div class="m-b-10">
                                                <p class="font-secondary" style="font-weight: bold;">Damaged Product</p>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="YES" id="customRadioInline3" name="product_damage" class="custom-control-input" {{ ($courier->qcQuestion->damaged_product ?? '') == 'YES' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline3">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="NO" id="customRadioInline4" name="product_damage" class="custom-control-input" {{ ($courier->qcQuestion->damaged_product ?? 'NO') == 'NO' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline4">No</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-sm-4">
                                            <div class="m-b-10">
                                                <p class="font-secondary" style="font-weight: bold;">Match Brand Name</p>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="YES" id="customRadioInline5" name="brandname" class="custom-control-input" {{ ($courier->qcQuestion->match_brand_name ?? '') == 'YES' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline5">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="NO" id="customRadioInline6" name="brandname" class="custom-control-input" {{ ($courier->qcQuestion->match_brand_name ?? 'NO') == 'NO' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline6">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-4">
                                            <div class="m-b-10">
                                                <p class="font-secondary" style="font-weight: bold;">Match Product Size</p>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="YES" id="customRadioInline7" name="productsize" class="custom-control-input" {{ ($courier->qcQuestion->match_product_size ?? '') == 'YES' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline7">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="NO" id="customRadioInline8" name="productsize" class="custom-control-input" {{ ($courier->qcQuestion->match_product_size ?? 'NO') == 'NO' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline8">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-4">
                                            <div class="m-b-10">
                                                <p class="font-secondary" style="font-weight: bold;">Match Product Color</p>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="YES" id="customRadioInline9" name="productcolor" class="custom-control-input" {{ ($courier->qcQuestion->match_product_color ?? '') == 'YES' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline9">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" value="NO" id="customRadioInline10" name="productcolor" class="custom-control-input" {{ ($courier->qcQuestion->match_product_color ?? 'NO') == 'NO' ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="customRadioInline10">No</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card m-b-30">
                                <div class="card-header">
                                    <h5 class="m-b-0"><strong>Product Reference Images</strong></h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            @for($i = 1; $i <= 4; $i++)
                                                <div class="input-group mb-3">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="product_img_{{ $i }}" id="img{{ $i }}upload">
                                                        <label class="custom-file-label">Image {{ $i }}</label>
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="avatar avatar-xl">
                                                    <img class="avatar-img rounded" src="{{ isset($courier->qcQuestion->image1) && $courier->qcQuestion->image1 ? asset($courier->qcQuestion->image1) : asset('assets/img/layouts/no-img.png') }}" id="img1_preview">
                                                </div>
                                                <div class="avatar avatar-xl">
                                                    <img class="avatar-img rounded" src="{{ isset($courier->qcQuestion->image2) && $courier->qcQuestion->image2 ? asset($courier->qcQuestion->image2) : asset('assets/img/layouts/no-img.png') }}" id="img2_preview">
                                                </div>
                                            </div>
                                            <div style="margin-top: 20px;">
                                                <div class="avatar avatar-xl">
                                                    <img class="avatar-img rounded" src="{{ isset($courier->qcQuestion->image3) && $courier->qcQuestion->image3 ? asset($courier->qcQuestion->image3) : asset('assets/img/layouts/no-img.png') }}" id="img3_preview">
                                                </div>
                                                <div class="avatar avatar-xl">
                                                    <img class="avatar-img rounded" src="{{ isset($courier->qcQuestion->image4) && $courier->qcQuestion->image4 ? asset($courier->qcQuestion->image4) : asset('assets/img/layouts/no-img.png') }}" id="img4_preview">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="mb-4">
                <div class="card-body">
                    <center>
                        <button type="submit" class="btn btn-primary">{{ __('Update Order') }}</button>&nbsp;
                        <a href="{{ route('admin.orders.show', $courier->id) }}" class="btn btn-danger">{{ __('Cancel') }}</a>
                    </center>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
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

$('.calculate_vol_weight').on("keyup, change", function() {
    var l = $("#length").val();
    var b = $("#breadth").val();
    var h = $("#height").val();
    var sum = l * b * h;
    var totalsum = sum / 5000;
    var weight = (totalsum * 1000);
    $('#volumetric_weight').val(Math.round(weight));
    $('#vol_weight').val(totalsum > 1 ? totalsum.toFixed(2) : Math.round(weight));
    $('#vol_weight_display').val(totalsum > 1 ? totalsum.toFixed(2) : Math.round(weight));
});

@for($i = 1; $i <= 4; $i++)
img{{ $i }}upload.onchange = evt => {
    const [file] = img{{ $i }}upload.files;
    if (file) {
        img{{ $i }}_preview.src = URL.createObjectURL(file);
    }
}
@endfor
</script>
