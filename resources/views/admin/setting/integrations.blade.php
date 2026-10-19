@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Integrations"
@endphp

@section('title', __('Integrations'))

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom">
        <h5 class="card-title mb-0">{{ __('Integrations') }}</h5>
      </div>
      <div class="card-body mt-4">
        @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
          <!-- Shopify Card -->
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-none border">
              <div class="card-body text-center">
                <div class="mb-3">
                  <img src="https://upload.wikimedia.org/wikipedia/commons/e/e1/Shopify_Logo.png" alt="Shopify" height="40">
                </div>
                <h5>Shopify</h5>
                <p class="card-text text-muted small">Import orders, sync products and customers from your Shopify store.</p>
                
                @if($shopifyIntegration && $shopifyIntegration->is_active)
                  <div class="alert alert-light-success py-2 mb-3">
                    <i class="bx bx-check-circle me-1"></i> Connected: <strong>{{ $shopifyIntegration->shop_url }}</strong>
                  </div>
                  <div class="d-grid gap-2">
                    <a href="{{ route('shopify.sync') }}" class="btn btn-primary">
                      <i class="bx bx-refresh me-1"></i> Sync Orders
                    </a>
                    <form id="shopify-disconnect-form" action="{{ route('shopify.disconnect') }}" method="POST">
                      @csrf
                      <button type="button" class="btn btn-outline-danger btn-sm w-100 btn-disconnect-shopify">Disconnect Store</button>
                    </form>
                  </div>
                @else
                  <form action="{{ route('shopify.connect') }}" method="GET">
                    <div class="mb-3">
                      <div class="input-group input-group-merge">
                        <input type="text" name="shop_url" class="form-control" placeholder="mystore" required>
                        <span class="input-group-text">.myshopify.com</span>
                      </div>
                    </div>
                    <div class="d-grid">
                      <button type="submit" class="btn btn-primary">Connect Store</button>
                    </div>
                  </form>
                @endif
              </div>
            </div>
          </div>

          <!-- WooCommerce Card -->
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-none border">
              <div class="card-body text-center">
                <div class="mb-3">
                  <img src="https://shippingxpress.in/ship/assets/images/wordpress.jpg" alt="WooCommerce" height="65">
                </div>
                <h5>WooCommerce</h5>
                <p class="card-text text-muted small">Import orders and sync products from your WooCommerce/WordPress store.</p>
                
                @if($wordpressIntegration && $wordpressIntegration->is_active)
                  <div class="alert alert-light-success py-2 mb-3">
                    <i class="bx bx-check-circle me-1"></i> Connected: <strong>{{ parse_url($wordpressIntegration->store_url, PHP_URL_HOST) }}</strong>
                  </div>
                  <div class="d-grid gap-2">
                    <a href="{{ route('wordpress.sync') }}" class="btn btn-primary">
                      <i class="bx bx-refresh me-1"></i> Sync Orders
                    </a>
                    <form id="woo-disconnect-form" action="{{ route('wordpress.disconnect') }}" method="POST">
                      @csrf
                      <button type="button" class="btn btn-outline-danger btn-sm w-100 btn-disconnect-woo">Disconnect Store</button>
                    </form>
                  </div>
                @else
                  <form action="{{ route('wordpress.connect') }}" method="POST" class="text-start">
                    @csrf
                    <div class="mb-2">
                      <label class="form-label small">Store URL (with https://)</label>
                      <input type="url" name="store_url" class="form-control form-control-sm" placeholder="https://example.com" required>
                    </div>
                    <div class="mb-2">
                      <label class="form-label small">Consumer Key (ck_...)</label>
                      <input type="text" name="consumer_key" class="form-control form-control-sm" placeholder="ck_..." required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label small">Consumer Secret (cs_...)</label>
                      <input type="text" name="consumer_secret" class="form-control form-control-sm" placeholder="cs_..." required>
                    </div>
                    <div class="d-grid gap-2">
                      <button type="submit" class="btn btn-primary">Connect Store</button>
                      <!-- <a href="{{ asset('downloads/shippingxpress-woocommerce.zip') }}" download class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-download me-1"></i> Download WP Plugin (.zip)
                      </a> -->
                    </div>
                  </form>
                @endif
              </div>
            </div>
          </div>

          <!-- API Developer Card -->
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-none border">
              <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                  <div class="mb-3 mt-2">
                    <i class="bx bx-code-alt text-primary" style="font-size: 3rem;"></i>
                  </div>
                  <h5>API Integration</h5>
                  <p class="card-text text-muted small">Access API keys, view documentation, and integrate custom order creation, cancellation, and tracking flows.</p>
                </div>
                <div class="d-grid mt-3">
                  <a href="{{ route('admin.developer.index') }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bx bx-link-external me-1"></i> Developer Portal
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- WhatsApp Service Card -->
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-none border">
              <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                  <div class="mb-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" height="50">
                  </div>
                  <h5>WhatsApp Service</h5>
                  <p class="card-text text-muted small">Send instant order status updates and automated notifications to your customers via WhatsApp.</p>
                </div>
                <div class="d-grid mt-3">
                  <a href="{{ route('admin.whatsapp.services') }}" class="btn btn-primary">
                    <i class="bx bxl-whatsapp me-1"></i> WhatsApp Services
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
  $('.btn-disconnect-shopify').on('click', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'Disconnect Shopify',
      text: 'Are you sure you want to disconnect Shopify?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, disconnect!'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#shopify-disconnect-form').submit();
      }
    });
  });

  $('.btn-disconnect-woo').on('click', function(e) {
    e.preventDefault();
    Swal.fire({
      title: 'Disconnect WooCommerce',
      text: 'Are you sure you want to disconnect WooCommerce?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, disconnect!'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#woo-disconnect-form').submit();
      }
    });
  });
});
</script>
@endsection
