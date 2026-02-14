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

      <!-- Module Name -->
      @if(isset($moduleName))
      <div class="navbar-nav align-items-center me-3">
        <div class="module-badge">
          <span class="badge bg-gradient-primary px-3 py-3 fs-6 fw-bold text-white shadow-sm">
            <i class="bx bx-cube me-2"></i>{{ $moduleName }}
          </span>
        </div>
      </div>
      @endif

      <!-- Centered Search -->
      <div class="navbar-nav flex-grow-1 justify-content-center" id="navbar-search">
        <form action="" method="GET" id="navbar-dropdown-form" class="search-form">
          <div class="search-container d-flex align-items-center bg-white rounded-pill shadow-sm px-3 py-2">
            <select class="form-select border-0 shadow-none bg-transparent me-2" id="navbar-dropdown" style="width: auto; min-width: 120px;">
              <option value="{{ auth()->user()->type == 0 ? route('admin.shipments') : route('admin.vendorShipmentShow') }}">Search</option>
              <option value="{{ auth()->user()->type == 0 ? route('admin.shipments') : route('admin.vendorShipmentShow') }}">Shipment</option>
              <option value="{{ route('admin.track_order') }}">Tracking</option>
            </select>
            <div class="search-divider"></div>
            <input type="text" class="form-control border-0 shadow-none bg-transparent flex-grow-1 mx-2" placeholder="Search here..." aria-label="Search..." name="awbno" style="min-width: 200px;">
            <button type="submit" class="btn btn-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
              <i class="bx bx-search fs-5"></i>
            </button>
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
      </div>
      <!-- /Centered Search -->

      <div class="navbar-nav-right no-print d-flex align-items-center" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center ms-auto">
          <!-- Quick Actions -->
          <li class="nav-item dropdown me-3">
            <button class="btn btn-gradient-primary dropdown-toggle quick-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bx bx-bolt me-2"></i>
              <span class="d-none d-md-inline">Quick Actions</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end quick-actions-menu">
              <li>
                <a class="dropdown-item quick-action-item" href="{{ route('admin.orders.create') }}">
                  <div class="d-flex align-items-center">
                    <div class="quick-action-icon bg-success">
                      <i class="bx bx-plus"></i>
                    </div>
                    <div class="ms-3">
                      <div class="fw-semibold">Add Order</div>
                      <small class="text-muted">Create new shipment</small>
                    </div>
                  </div>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item quick-action-item" href="{{ route('admin.rate_calculator') }}">
                  <div class="d-flex align-items-center">
                    <div class="quick-action-icon bg-info">
                      <i class="bx bx-calculator"></i>
                    </div>
                    <div class="ms-3">
                      <div class="fw-semibold">Rate Calculator</div>
                      <small class="text-muted">Calculate shipping rates</small>
                    </div>
                  </div>
                </a>
              </li>
              @if(auth()->user()->type == 1)
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item quick-action-item" href="{{ route('admin.tickets.index') }}">
                  <div class="d-flex align-items-center">
                    <div class="quick-action-icon bg-primary">
                      <i class="bx bx-support"></i>
                    </div>
                    <div class="ms-3">
                      <div class="fw-semibold">Tickets</div>
                      <small class="text-muted">Manage support tickets</small>
                    </div>
                  </div>
                </a>
              </li>
              @endif
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item quick-action-item" href="{{ route('admin.track_order') }}">
                  <div class="d-flex align-items-center">
                    <div class="quick-action-icon bg-warning">
                      <i class="bx bx-search-alt"></i>
                    </div>
                    <div class="ms-3">
                      <div class="fw-semibold">Track Shipment</div>
                      <small class="text-muted">Track order status</small>
                    </div>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <!-- /Quick Actions -->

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
