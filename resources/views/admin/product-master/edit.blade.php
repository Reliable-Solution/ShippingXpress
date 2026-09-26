@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Edit product"
@endphp

@section('title', 'Edit Product')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Product: <span class="text-primary">{{ $product->product_name }}</span></h5>
                <a href="{{ route('admin.product-master.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.product-master.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        @if(auth()->user()->type != 1)
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="user_id">Select Vendor <span class="text-danger">*</span></label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" {{ old('user_id', $product->user_id) == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }} ({{ $vendor->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        @endif

                        <!-- Basic Info -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="product_name">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('product_name') is-invalid @enderror" id="product_name" name="product_name" value="{{ old('product_name', $product->product_name) }}" required>
                            @error('product_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="product_sku">Product SKU <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('product_sku') is-invalid @enderror" id="product_sku" name="product_sku" value="{{ old('product_sku', $product->product_sku) }}" required>
                            @error('product_sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Category & Brand -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="product_category">Product Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('product_category') is-invalid @enderror" id="product_category" name="product_category" required>
                                <option value="">Select Category</option>
                                <option value="Electronics" {{ old('product_category', $product->product_category) == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                                <option value="Clothing" {{ old('product_category', $product->product_category) == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                                <option value="Footwear" {{ old('product_category', $product->product_category) == 'Footwear' ? 'selected' : '' }}>Footwear</option>
                                <option value="Home Decor" {{ old('product_category', $product->product_category) == 'Home Decor' ? 'selected' : '' }}>Home Decor</option>
                                <option value="Other" {{ old('product_category', $product->product_category) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('product_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="brand_name">Brand Name</label>
                            <input type="text" class="form-control" id="brand_name" name="brand_name" value="{{ old('brand_name', $product->brand_name) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="product_price">Product Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" class="form-control @error('product_price') is-invalid @enderror" id="product_price" name="product_price" value="{{ old('product_price', $product->product_price) }}" required>
                            </div>
                            @error('product_price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <!-- Attributes -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="product_size">Product Size</label>
                            <input type="text" class="form-control" id="product_size" name="product_size" value="{{ old('product_size', $product->product_size) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="product_color">Product Color</label>
                            <input type="text" class="form-control" id="product_color" name="product_color" value="{{ old('product_color', $product->product_color) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="product_hsn_code">HSN Code</label>
                            <input type="text" class="form-control" id="product_hsn_code" name="product_hsn_code" value="{{ old('product_hsn_code', $product->product_hsn_code) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="tax_slab">Tax Slab (%) <span class="text-danger">*</span></label>
                            <select class="form-select @error('tax_slab') is-invalid @enderror" id="tax_slab" name="tax_slab" required>
                                <option value="0" {{ old('tax_slab', $product->tax_slab) == '0' ? 'selected' : '' }}>0%</option>
                                <option value="5" {{ old('tax_slab', $product->tax_slab) == '5' ? 'selected' : '' }}>5%</option>
                                <option value="12" {{ old('tax_slab', $product->tax_slab) == '12' ? 'selected' : '' }}>12%</option>
                                <option value="18" {{ old('tax_slab', $product->tax_slab) == '18' ? 'selected' : '' }}>18%</option>
                            </select>
                            @error('tax_slab') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label" for="TaxIncluded">Tax Included <span class="text-danger">*</span></label>
                            <select class="form-select @error('TaxIncluded') is-invalid @enderror" id="TaxIncluded" name="TaxIncluded">
                                <option value="1" {{ old('TaxIncluded', $product->TaxIncluded ?? 1) == '1' ? 'selected' : '' }}>Included</option>
                                <option value="0" {{ old('TaxIncluded', $product->TaxIncluded ?? 1) == '0' ? 'selected' : '' }}>Excluded</option>
                            </select>
                            @error('TaxIncluded') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Product Type Logic -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">Product Type <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="virtual_product" id="type_physical" value="0" {{ old('virtual_product', $product->virtual_product) == '0' ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_physical">Physical Product</label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="virtual_product" id="type_virtual" value="1" {{ old('virtual_product', $product->virtual_product) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_virtual">Virtual Product</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">Status <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="status" id="status_active" value="1" {{ old('status', $product->status) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label text-success" for="status_active">Active</label>
                            </div>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0" {{ old('status', $product->status) == '0' ? 'checked' : '' }}>
                                <label class="form-check-label text-danger" for="status_inactive">Inactive</label>
                            </div>
                        </div>

                        <!-- Dimensions & Weight Section (Physical Only) -->
                        <div id="dimensions-section" class="row pe-0 me-0" style="{{ old('virtual_product', $product->virtual_product) == '1' ? 'display: none;' : '' }}">
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="length">Length (cm)</label>
                                <input type="number" step="any" class="form-control" id="length" name="length" value="{{ old('length', $product->length) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="width">Width (cm)</label>
                                <input type="number" step="any" class="form-control" id="width" name="width" value="{{ old('width', $product->width) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="height">Height (cm)</label>
                                <input type="number" step="any" class="form-control" id="height" name="height" value="{{ old('height', $product->height) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="productweight">Weight (KG)</label>
                                <input type="number" step="any" class="form-control" id="productweight" name="productweight" value="{{ old('productweight', $product->productweight) }}">
                            </div>
                        </div>

                        <!-- Description & Image -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="product_description">Product Description</label>
                            <textarea class="form-control" id="product_description" name="product_description" rows="4">{{ old('product_description', $product->product_description) }}</textarea>
                        </div>
                        <div class="col-md-4 mb-3 text-center">
                            <label class="form-label d-block" for="product_image">Product Image</label>
                            @if($product->product_image)
                            <img src="{{ filter_var($product->product_image, FILTER_VALIDATE_URL) ? $product->product_image : asset($product->product_image) }}" alt="current image" class="img-thumbnail mb-2" style="max-height: 100px;">
                            @endif
                            <input type="file" class="form-control @error('product_image') is-invalid @enderror" id="product_image" name="product_image">
                            @error('product_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Update Product</button>
                        <a href="{{ route('admin.product-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const virtualRadios = document.querySelectorAll('input[name="virtual_product"]');
        const dimensionsSection = document.getElementById('dimensions-section');

        function toggleDimensions() {
            if (this.value === '1') { // Virtual Product
                dimensionsSection.style.display = 'none';
            } else { // Physical Product
                dimensionsSection.style.display = 'flex';
            }
        }

        virtualRadios.forEach(radio => {
            radio.addEventListener('change', toggleDimensions);
        });
    });
</script>
@endsection