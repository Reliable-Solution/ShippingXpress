@extends('layouts/commonMaster' )

@php
/* Display elements */
$contentNavbar = true;
$containerNav = ($containerNav ?? 'container-xxl');
$isNavbar = ($isNavbar ?? true);
$isMenu = ($isMenu ?? true);
$isFlex = ($isFlex ?? false);
$isFooter = ($isFooter ?? true);
$customizerHidden = ($customizerHidden ?? '');
$pricingModal = ($pricingModal ?? false);

/* HTML Classes */
$navbarDetached = 'navbar-detached';

/* Content classes */
$container = ($container ?? 'container-xxl');

@endphp

@section('layoutContent')
<div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">
  <div class="layout-container">

    @if($isMenu && Auth::user()->type ==0 || Auth::user()->type ==2)
    @include('layouts/sections/menu/verticalMenu')
    @elseif($isMenu && Auth::user()->type ==1)
    @include('layouts/sections/menu/verticalMenuVendor')
    @endif


    <!-- Layout page -->
    <div class="layout-page">
      <!-- BEGIN: Navbar-->
      @if ($isNavbar)
      @include('layouts/sections/navbar/navbar')
      @endif
      <!-- END: Navbar-->


      <!-- Content wrapper -->
      <div class="content-wrapper">

        <!-- Content -->
        @if ($isFlex)
        <div class="{{$container}} d-flex align-items-stretch flex-grow-1 p-0">
          @else
          <div class="{{$container}} flex-grow-1 container-p-y">
            @endif

            @yield('content')

            <!-- pricingModal -->
            @if ($pricingModal)
            @include('_partials/_modals/modal-pricing')
            @endif
            <!--/ pricingModal -->

          </div>
          <!-- / Content -->

          <!-- Footer -->
          @if ($isFooter)
          @include('layouts/sections/footer/footer')
          @endif
          <!-- / Footer -->
          <div class="content-backdrop fade"></div>
        </div>
        <!--/ Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    @if ($isMenu)
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    @endif
    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
  </div>
  <!-- / Layout wrapper -->

  @include('layouts/sections/column_config_modal')

  {{-- @if(session()->has('vendor_session'))
  <form method="POST" action="{{ route('admin.switchBackToAdmin') }}">
    @csrf
    <button class="dropdown-item" type="submit">
      <i class="bx bx-user me-2"></i>
      <span class="align-middle">Switch Back to Admin</span>
    </button>
  </form>
  @endif --}}
  <form method="POST" action="{{ route('logout') }}" class="d-none d-sm-block">
    @csrf
    <button class="dropdown-item d-none" type="submit">
      <i class="bx bx-power-off me-2"></i>
      <span class="align-middle">Log Out</span>
    </button>
  </form>
  @endsection
