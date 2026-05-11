<header class="site-header srMenu fixed-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="menuWrapper">
                    <div class="logo">
                        <a href="/">
                            <img width="150" src="{{ asset('img/212.png') }}" class="attachment-full size-full" style="width: 150px; height: 250px;" alt="Logo" decoding="async" />
                        </a>                        
                    </div>
                    <div class="mainMenu desktop-only-nav">
                        <nav id="site-navigation" class="main-navigation" style="text-align: center;">
                            <div class="menu-main-menu-container">
                                <ul id="main_menu" class="menu">
                                    <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                        <a href="/">
                                            <div><span>Home</span></div>
                                        </a>
                                    </li>
                                    <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                        <a href="{{ route('about-us') }}">
                                            <div><span>About Us</span></div>
                                        </a>
                                    </li>
                                    <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                        <a href="{{ route('contact-us') }}">
                                            <div><span>Contact Us</span></div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                    <div class="header-right-actions mobile-only-toggle">
                        <button class="hamburger-toggle" id="sidebarToggle" aria-label="Toggle Menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>

                    <div class="appLogins desktop-only-actions">
                        <ul>
                            @if(Session::get('phone_no'))
                            <li>
                                <a class="loginCta" href="{{ route('userlogout') }}">Logout</a>
                            </li>
                            @else
                            <li style="margin-right: 11px;">
                                <a class="login-link link-click" href="{{ config('app.url') }}/login">Login</a>
                            </li>
                            <li class="register-btn-parent">
                                <a class="register-btn link-click" href="{{ config('app.url') }}/register"> Client Register</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar Menu -->
<div class="sidebar-menu" id="sidebarMenu">
    <div class="sidebar-content">
        <ul class="sidebar-nav">
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="{{ route('about-us') }}" class="{{ request()->routeIs('about-us') ? 'active' : '' }}"><i class="fas fa-info-circle"></i> About Us</a></li>
            <li><a href="{{ route('contact-us') }}" class="{{ request()->routeIs('contact-us') ? 'active' : '' }}"><i class="fas fa-envelope"></i> Contact Us</a></li>
        </ul>
        <div class="sidebar-footer">
            @if(Session::get('phone_no'))
                <a href="{{ route('userlogout') }}" class="btn-sidebar-login">Logout</a>
            @else
                <a href="{{ config('app.url') }}/login" class="btn-sidebar-login">Login</a>
                <a href="{{ config('app.url') }}/register" class="btn-sidebar-register">Register</a>
            @endif
        </div>
    </div>
</div>

<style>
    .header-right-actions.mobile-only-toggle {
        display: none !important;
    }

    .appLogins.desktop-only-actions {
        display: block !important;
    }
    
    .hamburger-toggle {
        background: transparent;
        border: none;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 10px;
        z-index: 1001;
        transition: all 0.3s ease;
    }
    
    .hamburger-toggle span {
        display: block;
        width: 28px;
        height: 2px;
        background-color: #141413;
        border-radius: 2px;
        transition: all 0.3s ease;
    }
    
    .hamburger-toggle:hover span {
        background-color: #ec1842;
    }

    .hamburger-toggle.active span:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
    }
    .hamburger-toggle.active span:nth-child(2) {
        opacity: 0;
    }
    .hamburger-toggle.active span:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
    }

    /* Sidebar Styles */
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 2000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s ease;
    }
    
    .sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    .sidebar-menu {
        position: fixed;
        top: 0;
        right: -400px;
        width: 350px;
        height: 100%;
        background: #fff;
        z-index: 2001;
        box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.77, 0, 0.175, 1);
        display: flex;
        flex-direction: column;
        padding-top: 100px;
        visibility: hidden; /* Hidden by default */
    }
    
    .sidebar-menu.active {
        right: 0;
        visibility: visible;
    }
    

    
    .sidebar-content {
        flex: 1;
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
    }
    
    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0 0 40px 0;
    }
    
    .sidebar-nav li {
        margin-bottom: 15px;
    }
    
    .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 1.25rem;
        font-weight: 700;
        color: #141413;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav a i {
        width: 24px;
        text-align: center;
        font-size: 1.1rem;
        color: #9a9a94;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav a:hover, .sidebar-nav a.active {
        background: rgba(236, 24, 66, 0.05);
        color: #ec1842;
    }
    
    .sidebar-nav a:hover i, .sidebar-nav a.active i {
        color: #ec1842;
    }
    
    .sidebar-footer {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .btn-sidebar-login {
        background: #f7f6f2;
        color: #141413;
        text-align: center;
        padding: 16px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-sidebar-login:hover {
        background: #eeeeee;
    }
    
    .btn-sidebar-register {
        background: #ec1842;
        color: white;
        text-align: center;
        padding: 16px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 20px rgba(236, 24, 66, 0.15);
        transition: all 0.3s ease;
    }
    
    .btn-sidebar-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(236, 24, 66, 0.2);
        color: white;
    }

    @media (max-width: 991px) {
        .desktop-only-nav, .appLogins.desktop-only-actions, .appLogins.desktop-only-actions *, .register-btn, .register-btn-parent {
            display: none !important;
        }
        .header-right-actions.mobile-only-toggle {
            display: flex !important;
            visibility: visible !important;
            opacity: 1 !important;
            z-index: 9999 !important;
            position: relative;
            margin-right: 10px;
        }
        /* Ensure menuWrapper allows space for the hamburger */
        .menuWrapper {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            position: relative;
            z-index: 9998 !important;
            width: 100% !important;
            padding: 10px 15px !important;
        }
        /* Explicitly show the hamburger on home page top */
        .site-header .header-right-actions.mobile-only-toggle {
            display: flex !important;
            visibility: visible !important;
        }
        /* Hide any conflicting theme controllers */
        .MobileNavController, .mobile-nav-toggle {
            display: none !important;
        }
    }
    
    /* Ensure the header itself is on top and has a height */
    .site-header {
        z-index: 9997 !important;
        min-height: 60px;
    }

    @media (max-width: 576px) {
        .sidebar-menu {
            width: 100%;
            right: -100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');
        const menu = document.getElementById('sidebarMenu');

        function toggleSidebar() {
            const isActive = menu.classList.toggle('active');
            toggle.classList.toggle('active');
            overlay.classList.toggle('active');
            
            if (isActive) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        toggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    });
</script>
