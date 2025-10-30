@php
$containerNav = $containerNav ?? 'container-fluid';
$navbarDetached = ($navbarDetached ?? '');

@endphp

<!-- Navbar -->
@if(isset($navbarDetached) && $navbarDetached == 'navbar-detached')
<nav class="layout-navbar p-2 no-print {{$containerNav}} navbar navbar-expand-xl {{$navbarDetached}} align-items-center bg-navbar-theme" id="layout-navbar">
  @endif
  @if(isset($navbarDetached) && $navbarDetached == '')
  <nav class="layout-navbar no-print navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="{{$containerNav}}">
      @endif

      <!--  Brand demo (display only for navbar-full and hide on below xl) -->
      @if(isset($navbarFull))
      <div class="navbar-brand no-print app-brand demo d-none d-xl-flex py-0 me-4">
        <a href="{{url('/')}}" class="app-brand-link gap-2">
          <span class="app-brand-logo demo">
            @include('_partials.macros',["width"=>25,"withbg"=>'#696cff'])
          </span>
          <span class="app-brand-text demo menu-text fw-bolder">{{config('variables.name')}}</span>
        </a>
      </div>
      @endif

      <!-- ! Not required for layout-without-menu -->
      @if(!isset($navbarHideToggle))
      <div class="layout-menu-toggle navbar-nav no-print align-items-xl-center me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ?' d-xl-none ' : '' }}">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
          <i class="bx bx-menu bx-sm"></i>
        </a>
      </div>
      @endif

      <div class="navbar-nav-right no-print d-flex align-items-center" id="navbar-collapse">
        <!-- Search -->
        <form action="" method="GET" id="navbar-dropdown-form">
          <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">
              <select class="form-select border-0 shadow-none ps-0 ps-sm-2 fs-13" id="navbar-dropdown">
                <option value="{{ auth()->user()->type == 0 ? route('admin.shipments') : route('admin.vendorShipmentShow') }}">Search</option>
                <option value="{{ auth()->user()->type == 0 ? route('admin.shipments') : route('admin.vendorShipmentShow') }}">Shipment</option>
                <option value="{{ route('admin.track_order') }}">Tracking</option>
              </select>
              <input type="text" class="form-control border-0 shadow-none d-flex align-items-center" placeholder="Search here..." aria-label="Search..." name="awbno">
              <button type="submit" class="btn btn-icon btn-primary me-3"><i class="bx bx-search fs-4 lh-0"></i></button>
            </div>
          </div>
        </form>

        <script>
          document.getElementById('navbar-dropdown-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const selectedRoute = document.getElementById('navbar-dropdown').value;
            this.action = selectedRoute;
            this.submit();
          });
        </script>
        <!-- /Search -->
        <ul class="navbar-nav flex-row align-items-center ms-auto">
          <!-- User -->
          <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <div class="avatar avatar-online">
                @if(auth()->user()->profile_photo_path)
                  <img src="{{ asset(auth()->user()->profile_photo_path) }}" alt class="w-px-40 h-auto rounded-circle">
                @else
                  <img src="{{ auth()->user()->profile_photo_url }}" alt class="w-px-40 h-auto rounded-circle">
                @endif
              </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="javascript:void(0);">
                  <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                      <div class="avatar avatar-online">
                        @if(auth()->user()->profile_photo_path)
                          <img src="{{ asset(auth()->user()->profile_photo_path) }}" alt class="w-px-40 h-auto rounded-circle">
                        @else
                          <img src="{{ auth()->user()->profile_photo_url }}" alt class="w-px-40 h-auto rounded-circle">
                        @endif
                      </div>
                    </div>
                    <div class="flex-grow-1">
                      <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                        <small class="text-muted">
                        {{ auth()->user()->type == 0 ? "Admin" : (auth()->user()->type == 1 ? "Vendor" : "") }}
                        </small>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <div class="dropdown-divider"></div>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('admin.profileUpdate') }}">
                  <i class='bx bx-user me-2'></i>
                  <span class="align-middle">My Profile</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);">
                  <i class='bx bx-cog me-2'></i>
                  <span class="align-middle">Settings</span>
                </a>
              </li>
              @if(session()->has('admin_user_id'))
              <li>
                <div class="dropdown-divider"></div>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('admin.switchBackToAdmin') }}">
                  <i class='bx bx-user me-2'></i>
                  <span class="align-middle">Switch Back to Admin</span>
                </a>
              </li>
              @endif
              <li>
                <a class="dropdown-item" href="javascript:void(0);">
                  <span class="d-flex align-items-center align-middle">
                    <i class="flex-shrink-0 bx bx-credit-card me-2 pe-1"></i>
                    <span class="flex-grow-1 align-middle">Billing</span>
                    <span class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20">4</span>
                  </span>
                </a>
              </li>
              <li>
                <div class="dropdown-divider"></div>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('adminLogout') }}">
                  <i class='bx bx-power-off me-2'></i>
                  <span class="align-middle">Log Out</span>
                </a>
                {{-- <form method="POST" action="{{ route('logout') }}" class="ms-4">
                @csrf
                  <button class="dropdown-item" type="submit">
                    <i class='bx bx-power-off me-2'></i>
                    <span class="align-middle">Log Out</span>
                  </button>
                </form> --}}
              </li>
            </ul>
          </li>
          <!--/ User -->
        </ul>
      </div>

      @if(!isset($navbarDetached))
    </div>
    @endif
  </nav>
  <!-- / Navbar -->