<header class="site-header srMenu fixed-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="menuWrapper">
                    <div class="logoMenuWrapper gap-1rem flex alignItemsCenter">
                        <div class="logo">
                            <a href="/">
                                <img width="150" src="{{ asset('img/212.png') }}" class="attachment-full size-full" style="width: 150px; height: 150px;" alt="Logo" decoding="async" />
                            </a>                        
                        </div>
                        <div class="mainMenu">
                            <nav id="site-navigation" class="main-navigation">
                                <div class="menu-main-menu-container">
                                    <ul id="main_menu" class="menu">
                                        <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                            <a href="/">
                                                <div><span>Home</span></div>
                                            </a>
                                        </li>
                                        <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                            <a href="javascript:void(0);">
                                                <div><span>Our Services</span></div>
                                            </a>
                                        </li>
                                        <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                            <a href="javascript:void(0);">
                                                <div><span>Find Us</span></div>
                                            </a>
                                        </li>
                                        <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                            <a href="{{ route('trackOrder') }}">
                                                <div><span>Track Order</span></div>
                                            </a>
                                        </li>
                                        {{-- @if(Session::get('phone_no'))
                                        <li id="menu-item-45862" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-45862">
                                            <a href="{{ route('userorder') }}">
                                                <div><span>My Order</span></div>
                                            </a>
                                        </li>
                                        @endif --}}
                                        <li id="menu-item-30259" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30259">
                                            <a href="#">
                                                <div><span>Contact Us</span></div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                    <div class="appLogins">
                        <ul>
                            @if(Session::get('phone_no'))
                            <li>
                                <a class="loginCta" href="{{ route('userlogout') }}">Logout</a>
                            </li>
                            @else
                            <!-- <li>
                                <a class="login-link" href="{{ route('userlogin') }}">Log In</a>
                            </li> -->
                            <li style="margin-right: 11px;">
                                <a class="login-link link-click" href="{{ config('app.url') }}/login">Login</a>
                            </li>
                            <li>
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
