@php
$containerNav = $containerNav ?? 'container-fluid';
$navbarDetached = ($navbarDetached ?? '');
@endphp

<style>
  /* Custom Navbar Redesign Styles */
  #layout-navbar {
    background-color: #000 !important;
    padding: 1rem 0.75rem !important; /* Even smaller mobile padding */
    color: #fff !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 0 0 1.5rem 1.5rem !important;
    margin: 0 0.25rem !important; /* Even smaller mobile margin */
    width: calc(100% - 0.5rem) !important;
  }

  @media (min-width: 1200px) {
    #layout-navbar {
      padding: 2.00rem 4.0rem !important;
      margin: 0 1.2rem !important;
      width: calc(100% - 2.4rem) !important;
    }
  }

  .module-badge-text {
    color: #fff !important;
    font-size: 0.75rem !important; /* Smaller on tiny screens */
    font-weight: 700 !important;
    letter-spacing: 0.5px;
    text-transform: capitalize;
    display: inline-block; /* Show on mobile now */
    max-width: 80px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  @media (min-width: 400px) {
    .module-badge-text {
      font-size: 0.9rem !important;
      max-width: none;
    }
  }

  @media (min-width: 768px) {
    .module-badge-text {
      font-size: 1.25rem !important;
    }
  }

  .nav-pill-white {
    background-color: #fff !important;
    color: #000 !important;
    border-radius: 50rem !important;
    padding: 0.2rem 0.4rem !important; /* Smaller mobile padding */
    display: flex;
    align-items: center;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: all 0.2s ease-in-out;
  }

  @media (min-width: 768px) {
    .nav-pill-white {
      padding: 0.4rem 0.75rem !important;
    }
  }

  .nav-pill-white:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  }

  .search-pill {
    min-width: 350px;
    border: none;
    height: 42px;
  }

  .search-pill input {
    background: transparent !important;
    border: none !important;
    color: #000 !important;
    font-weight: 500;
  }

  .search-pill input::placeholder {
    color: #6c757d !important;
  }

  .search-pill select {
    background: transparent !important;
    border: none !important;
    color: #000 !important;
    font-weight: 600;
    width: auto !important;
    cursor: pointer;
    padding-right: 1.5rem;
  }

  .quick-action-pill {
    height: 34px !important;
    border: none !important;
    font-weight: 600 !important;
    padding: 0 0.75rem !important;
    font-size: 0.75rem !important;
  }

  @media (min-width: 768px) {
    .quick-action-pill {
      height: 42px !important;
      padding: 0 1.5rem !important;
      font-size: 1rem !important;
    }
  }

  .wallet-pill {
    height: 34px !important;
    padding: 0.2rem 0.6rem 0.2rem 0.2rem !important;
  }

  @media (min-width: 768px) {
    .wallet-pill {
      height: 42px !important;
      padding: 0.35rem 1rem 0.35rem 0.35rem !important;
    }
  }

  .wallet-icon-box {
    background-color: #e91e63 !important;
    color: #fff !important;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 5px;
  }

  @media (min-width: 768px) {
    .wallet-icon-box {
      width: 28px;
      height: 28px;
      margin-right: 6px;
    }
  }

  .wallet-amount {
    font-weight: 700;
    font-size: 0.75rem;
    color: #000 !important;
  }

  @media (min-width: 768px) {
    .wallet-amount {
      font-size: 0.9rem;
    }
  }

  .user-name-text {
    color: #fff !important;
    font-weight: 600;
    margin-right: 8px;
    font-size: 0.8rem;
  }

  @media (min-width: 768px) {
    .user-name-text {
      margin-right: 10px;
      font-size: 0.95rem;
    }
  }

  .avatar img {
    border: 2px solid rgba(255, 255, 255, 0.2);
    width: 36px !important;
    height: 38px !important;
  }

  @media (min-width: 768px) {
    .avatar img {
      width: 42px !important;
      height: 42px !important;
    }
  }

  .search-divider-v {
    width: 1px;
    height: 20px;
    background-color: #e0e0e0;
    margin: 0 10px;
  }

  /* Reset some theme defaults */
  .bg-system { background-color: #f3e5f5; color: #9c27b0; }

  /* Notification Dropdown Enhancements */
  .notification-dropdown {
    width: 350px;
    max-width: 95vw;
    right: -10px !important;
    border-radius: 1rem !important;
  }
  
  @media (max-width: 400px) {
    .notification-dropdown {
      width: 300px;
    }
  }

  .notification-item {
    transition: all 0.2s;
    border-bottom: 1px solid #f3f4f6;
    padding: 1rem;
    display: block;
    text-decoration: none;
    color: #374151;
  }
  
  .notification-item:hover {
    background-color: #f9fafb;
    color: #111827;
  }
  
  .notification-item.unread {
    background-color: #fdf2f8; /* Very light pink/red for unread */
    border-left: 3px solid #e91e63;
  }
  
  .notification-icon-box {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-right: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }
  .bg-wallet { background-color: #e3f2fd; color: #2196f3; }
  .bg-order { background-color: #e8f5e9; color: #4caf50; }
  .bg-ticket { background-color: #fff3e0; color: #ff9800; }
  .bg-system { background-color: #f3e5f5; color: #9c27b0; }

  @media (max-width: 575.98px) {
    .navbar-nav .nav-item {
      margin-right: 0.15rem !important; /* Even smaller gap */
    }
    .quick-action-pill i, 
    #notificationBell i {
      font-size: 1rem !important; /* Slightly smaller icons to fit */
    }
    .wallet-icon-box i {
      font-size: 0.75rem !important;
    }
  }

  @media (max-width: 450px) {
    .navbar-nav .nav-item {
      margin-right: 0.4rem !important;
    }
  }

  @media (min-width: 768px) {
    .navbar-nav .nav-item {
      margin-right: 1.25rem !important;
    }
  }

  @media (max-width: 400px) {
    .quick-action-pill {
      width: 36px !important;
      height: 36px !important;
      padding: 0 !important;
      border-radius: 50% !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }
    .quick-action-pill i.bx-chevron-down, 
    .quick-action-pill span {
      display: none !important;
    }
    .mobile-icon-only {
      display: inline-block !important;
    }
  }

  .mobile-icon-only {
    display: none;
  }

  @media (max-width: 360px) {
    .wallet-pill {
      display: none !important; /* Hide wallet on extremely small screens */
    }
    #layout-navbar {
      padding: 0.75rem 0.5rem !important;
    }
  }
</style>

<!-- Navbar -->
<nav class="layout-navbar no-print navbar navbar-expand-xl align-items-center" id="layout-navbar">
  <div class="{{$containerNav}} d-flex align-items-center justify-content-between">
    
    <!-- Left Section: Toggle & Title -->
    <div class="d-flex align-items-center">
      @if(!isset($navbarHideToggle))
      <div class="layout-menu-toggle navbar-nav no-print align-items-xl-center me-3 {{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ?' d-xl-none ' : '' }}">
        <a class="nav-item nav-link px-0" href="javascript:void(0)">
          <i class="bx bx-menu bx-sm"></i>
        </a>
      </div>
      @endif

      @if(isset($moduleName))
      <div class="navbar-nav align-items-center">
        <span class="module-badge-text">{{ $moduleName }}</span>
      </div>
      @endif
    </div>

    <!-- Right Section: Search, Quick Actions, Wallet, User -->
    <div class="navbar-nav-right no-print d-flex align-items-center" id="navbar-collapse">
      <ul class="navbar-nav flex-row align-items-center ms-auto">
        
        <!-- Search Pill -->
        <li class="nav-item me-3 d-none d-lg-block">
          <form action="" method="GET" id="navbar-dropdown-form">
            <div class="nav-pill-white search-pill">
              <select class="form-select shadow-none" id="navbar-dropdown">
                <option value="{{ auth()->user()->type == 0 ? route('admin.shipments') : route('admin.vendorShipmentShow') }}">Search</option>
                <option value="{{ auth()->user()->type == 0 ? route('admin.shipments') : route('admin.vendorShipmentShow') }}">Shipment</option>
                <option value="{{ route('admin.track_order') }}">Tracking</option>
              </select>
              <div class="search-divider-v"></div>
              <input type="text" class="form-control shadow-none" placeholder="Search Order By AWB & Order Id" aria-label="Search..." name="awbno">
              <button type="submit" class="btn btn-link p-0 text-danger ms-2">
                <i class="bx bx-search fs-4"></i>
              </button>
            </div>
          </form>
        </li>

        <!-- Quick Actions Pill -->
        <li class="nav-item dropdown me-md-3">
          <button class="nav-pill-white quick-action-pill dropdown-toggle hide-arrow" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bx bx-plus mobile-icon-only fs-4"></i>
            <span class="d-none d-sm-inline">Quick Actions</span>
            <i class="bx bx-chevron-down ms-sm-2"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
            <li>
              <a class="dropdown-item py-2" href="{{ route('admin.orders.create', ['category' => 'B2C']) }}">
                <div class="d-flex align-items-center">
                  <i class="bx bx-plus-circle text-success me-2 fs-4"></i>
                  <div><div class="fw-semibold">Add B2C Order</div><small class="text-muted">Create new B2C shipment</small></div>
                </div>
              </a>
            </li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('admin.orders.create', ['category' => 'B2B']) }}">
                <div class="d-flex align-items-center">
                  <i class="bx bx-package text-info me-2 fs-4"></i>
                  <div><div class="fw-semibold">Add B2B Order</div><small class="text-muted">Create new B2B shipment</small></div>
                </div>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('admin.rate_calculator') }}">
                <div class="d-flex align-items-center">
                  <i class="bx bx-calculator text-info me-2 fs-4"></i>
                  <div><div class="fw-semibold">Rate Calculator</div><small class="text-muted">Shipping estimates</small></div>
                </div>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('admin.track_order') }}">
                <div class="d-flex align-items-center">
                  <i class="bx bx-map-pin text-warning me-2 fs-4"></i>
                  <div><div class="fw-semibold">Track Shipment</div><small class="text-muted">Check order status</small></div>
                </div>
              </a>
            </li>
            @if(auth()->user()->type == 1)
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item py-2" href="{{ route('admin.tickets.index') }}">
                <div class="d-flex align-items-center">
                  <i class="bx bx-support text-primary me-2 fs-4"></i>
                  <div><div class="fw-semibold">Support Tickets</div><small class="text-muted">Manage queries</small></div>
                </div>
              </a>
            </li>
            @endif
          </ul>
        </li>

        <!-- Wallet Balance Pill (Vendors only) -->
        @if(auth()->user()->type == 1)
        <li class="nav-item wallet-pill-item me-md-3">
          <a href="{{ route('admin.vendorPaymentRequests') }}" class="nav-pill-white wallet-pill text-decoration-none" title="Recharge Wallet & View Balance">
            <div class="wallet-icon-box">
              <i class="bx bx-wallet" style="font-size: 1rem;"></i>
            </div>
            <span class="wallet-amount">₹{{ number_format(auth()->user()->wallet_balance ?? 0, 0) }}</span>
          </a>
        </li>
        @endif

        <!-- Notifications Pill -->
        <li class="nav-item dropdown me-md-3">
          <button class="nav-pill-white quick-action-pill dropdown-toggle hide-arrow position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationBell">
            <i class="bx bx-bell fs-4"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" id="notificationBadge" style="margin-top: 5px; margin-left: -5px;">
              0
            </span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-0 overflow-hidden notification-dropdown">
            <li class="dropdown-header bg-white py-3 border-bottom">
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">Notifications</h6>
                <a href="javascript:void(0)" class="text-primary small" id="markAllReadBtn">Mark all as read</a>
              </div>
            </li>
            <li class="notification-list overflow-auto" style="max-height: 70vh;" id="notificationList">
              <div class="p-4 text-center text-muted">
                <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                <span class="ms-2">Loading...</span>
              </div>
            </li>
            <li class="dropdown-footer border-top bg-light">
              <a class="dropdown-item text-center py-2 text-primary fw-semibold" href="{{ route('admin.notifications.index') }}">
                View All Notifications
              </a>
            </li>
          </ul>
        </li>

        <!-- User Profile Section -->
        <li class="nav-item navbar-dropdown dropdown-user dropdown">
          <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
            <span class="user-name-text d-none d-md-inline">{{ auth()->user()->name }}</span>
            <div class="avatar">
              @if(auth()->user()->profile_photo_path)
                <img src="{{ asset(auth()->user()->profile_photo_path) }}" alt class="rounded-circle">
              @else
                <img src="{{ auth()->user()->profile_photo_url }}" alt class="rounded-circle">
              @endif
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
            <li>
              <a class="dropdown-item py-2" href="javascript:void(0);">
                <div class="d-flex align-items-center">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar">
                      <img src="{{ auth()->user()->profile_photo_path ? asset(auth()->user()->profile_photo_path) : auth()->user()->profile_photo_url }}" alt class="w-px-40 h-auto rounded-circle">
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                    <small class="text-muted">{{ auth()->user()->type == 0 ? "Admin" : (auth()->user()->type == 1 ? "Vendor" : "Staff") }}</small>
                  </div>
                </div>
              </a>
            </li>
            <li><div class="dropdown-divider"></div></li>
            <li><a class="dropdown-item" href="{{ route('admin.profileUpdate') }}"><i class='bx bx-user me-2'></i> My Profile</a></li>
            <!-- <li><a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-cog me-2'></i> Settings</a></li> -->
            @if(session()->has('admin_user_id'))
            <li><div class="dropdown-divider"></div></li>
            <li><a class="dropdown-item" href="{{ route('admin.switchBackToAdmin') }}"><i class='bx bx-user me-2'></i> Switch to Admin</a></li>
            @endif
            <li><div class="dropdown-divider"></div></li>
            <li><a class="dropdown-item text-danger" href="{{ route('adminLogout') }}"><i class='bx bx-power-off me-2'></i> Log Out</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script>
  document.getElementById('navbar-dropdown-form')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const selectedRoute = document.getElementById('navbar-dropdown').value;
    this.action = selectedRoute;
    this.submit();
  });

  // Notification Logic
  function fetchNotifications() {
    fetch("{{ route('admin.notifications.latest') }}")
      .then(response => response.json())
      .then(data => {
        updateNotificationUI(data);
      });
  }

  function updateNotificationUI(data) {
    const badge = document.getElementById('notificationBadge');
    const list = document.getElementById('notificationList');
    
    // Update Badge
    if (data.unread_count > 0) {
      badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
      badge.classList.remove('d-none');
    } else {
      badge.classList.add('d-none');
    }

    // Update List
    if (data.notifications.length === 0) {
      list.innerHTML = `
        <div class="p-4 text-center text-muted">
          <i class="bx bx-bell-off fs-1 mb-2 d-block"></i>
          No new notifications
        </div>`;
      return;
    }

    list.innerHTML = data.notifications.map(n => {
      let iconClass = 'bg-system';
      let icon = 'bx-bell';
      if (n.type === 'wallet') { iconClass = 'bg-wallet'; icon = 'bx-wallet'; }
      else if (n.type === 'order') { iconClass = 'bg-order'; icon = 'bx-package'; }
      else if (n.type === 'ticket') { iconClass = 'bg-ticket'; icon = 'bx-support'; }

      return `
        <a href="${n.link || 'javascript:void(0)'}" class="notification-item ${n.is_read ? '' : 'unread'}" onclick="markAsRead(${n.id}, event)">
          <div class="d-flex align-items-start">
            <div class="notification-icon-box ${iconClass}">
              <i class="bx ${icon} fs-4"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-bold small text-dark">${n.title}</span>
                <small class="text-muted" style="font-size: 10px;">${timeSince(new Date(n.created_at))}</small>
              </div>
              <p class="mb-0 text-muted small" style="line-height: 1.4;">${n.message || ''}</p>
            </div>
          </div>
        </a>`;
    }).join('');
  }

  function markAsRead(id, event) {
    if (event) {
        // If it's a link, we might want to navigate after marking as read
        // For now, let's just mark it.
    }
    fetch(`{{ url('admin/notifications') }}/${id}/mark-as-read`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json'
      }
    }).then(() => fetchNotifications());
  }

  document.getElementById('markAllReadBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    fetch("{{ route('admin.notifications.markAllAsRead') }}", {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json'
      }
    }).then(() => fetchNotifications());
  });

  function timeSince(date) {
    const seconds = Math.floor((new Date() - date) / 1000);
    let interval = seconds / 31536000;
    if (interval > 1) return Math.floor(interval) + "y ago";
    interval = seconds / 2592000;
    if (interval > 1) return Math.floor(interval) + "mo ago";
    interval = seconds / 86400;
    if (interval > 1) return Math.floor(interval) + "d ago";
    interval = seconds / 3600;
    if (interval > 1) return Math.floor(interval) + "h ago";
    interval = seconds / 60;
    if (interval > 1) return Math.floor(interval) + "m ago";
    return "just now";
  }

  // Fetch initial notifications and every 1 minute
  fetchNotifications();
  setInterval(fetchNotifications, 60000);

  // Re-fetch when dropdown is opened to be fresh
  document.getElementById('notificationBell')?.addEventListener('click', fetchNotifications);
</script>
<!-- / Navbar -->
