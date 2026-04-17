<header class="site-header srMenu">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="menuWrapper">
                    <div class="logoMenuWrapper gap-3rem flex alignItemsCenter">
                        <div class="logo">
                            <a href="/">
                                <img width="150" src="{{ ($generalSettings && $generalSettings->company_logo) ? asset('img/' . $generalSettings->company_logo) : asset('img/logo-dark.png') }}" class="attachment-full size-full" alt="Logo" decoding="async" />
                            </a>
                        </div>
                        <div class="mainMenu">
                            <nav id="site-navigation" class="main-navigation">
                                <div class="menu-main-menu-container">
                                    <ul id="main_menu" class="menu">
                                        {{-- <li id="menu-item-7" class="bigMenu newMainLayout menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-7">
                                            <a href="javascript:void(0);">
                                                <div><span>Products</span></div>
                                            </a>
                                            <ul class="sub-menu">
                                                <li id="menu-item-8" class="active menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-8">
                                                    <a href="javascript:void(0);">
                                                        <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h1.svg') }}">
                                                            <noscript><img width="48" height="48" src="{{ asset('frontend/img/h1.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Shipping</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-9" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-9">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h1.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h1.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Domestic Shipping<p class="menuDescription">Shipping to 19,000+ unique pin codes</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-10" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-10">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h4.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h4.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Cargo Shipping<p class="menuDescription">Nationwide B2B & bulk shipping</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-12" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-12">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h6.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h6.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Quick<p class="menuDescription">Speedy local deliveries at low costs</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-11" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-11">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h11.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h11.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Fulfillment<p class="menuDescription">Warehousing, packaging & shipping services</p></span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-13" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-13">
                                                    <a href="javascript:void(0);">
                                                        <div><img width="40" height="40" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2040%2040'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menu-icon-product-9.svg') }}">
                                                            <noscript><img width="40" height="40" src="{{ asset('frontend/img/menu-icon-product-9.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>CROSS-BORDER</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-14" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-14">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="479" height="453" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20479%20453'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/ShipX.svg') }}">
                                                                    <noscript><img width="479" height="453" src="{{ asset('frontend/img/ShipX.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>ShipX<p class="menuDescription">Shipping to 220+ countries & territories</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-15" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-15">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="375" height="380" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20375%20380'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/cargox.svg') }}">
                                                                    <noscript><img width="375" height="380" src="{{ asset('frontend/img/cargox.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>CargoX<p class="menuDescription">Cross-border B2B & bulk shipping</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-35995" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-35995">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="336" height="421" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20336%20421'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/launchx.svg') }}">
                                                                    <noscript><img width="336" height="421" src="{{ asset('frontend/img/launchx.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>LaunchX<p class="menuDescription">End-to-end unified retail enablement solution</p></span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-16" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-16">
                                                    <a href="javascript:void(0);">
                                                        <div><span>GROWTH &#038; MARKETING</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-21" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-21">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h12.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h12.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Checkout<p class="menuDescription">Effortless single-click checkout solution</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-18" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-18">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h10.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h10.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Engage 360<p class="menuDescription">Whatsapp-centric marketing solutions</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-19" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-19">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="482" height="577" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20482%20577'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/promise-02-svg.svg') }}">
                                                                    <noscript><img width="482" height="577" src="{{ asset('frontend/img/promise-02-svg.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Promise<p class="menuDescription">EDD and trust badges for eCommerce</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43805" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43805">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="877" height="1043" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20877%201043'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/SR-Quick-Icon.svg') }}">
                                                                    <noscript><img width="877" height="1043" src="{{ asset('frontend/img/SR-Quick-Icon.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>ONDC<p class="menuDescription">Enhanced digital visibility with ONDC</p></span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-43806" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-43806">
                                                    <a href="javascript:void(0);">
                                                        <div><span>FINANCIAL SERVICES</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-20" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-20">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="48" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2048%2048'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/h3.svg') }}">
                                                                    <noscript><img width="48" height="48" src="{{ asset('frontend/img/h3.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Capital<p class="menuDescription">Financial services support</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-37827" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-37827">
                                                            <a target="_blank" href="javascript:void(0);">
                                                                <div><img width="36" height="21" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2036%2021'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/CREDIT-SCORE-1.svg') }}">
                                                                    <noscript><img width="36" height="21" src="{{ asset('frontend/img/CREDIT-SCORE-1.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Credit Score<p class="menuDescription">Credit score for free</p></span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-22" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-22">
                                                    <a href="javascript:void(0);">
                                                        <div><span>AI ENABLED PRODUCTS</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-40783" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-40783">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="284" height="406" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20284%20406'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/sense-.svg') }}">
                                                                    <noscript><img width="284" height="406" src="{{ asset('frontend/img/sense-.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Sense<p class="menuDescription">Turning Data into Power with APIs</p></span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-40546" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-40546">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="155" height="199" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20155%20199'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/SR-Trends-Icon.svg') }}">
                                                                    <noscript><img width="155" height="199" src="{{ asset('frontend/img/SR-Trends-Icon.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Trends<p class="menuDescription">Consumer Behaviour and eCommerce Analytics</p></span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-43807" class="lastMenuItem menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-43807">
                                                    <a href="javascript:void(0);">
                                                        <div><span>VALUE ADDED SERVICES</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-24" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-24">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Returns Management</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-38113" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-38113">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Delivery Boost</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43838" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43838">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Delight Tracking</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-23" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-23">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Instant COD</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43835" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43835">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Instant Pick Up</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43837" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43837">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Globalship Network Prime</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43839" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43839">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Omuni</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43841" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43841">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Packaging</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43842" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43842">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Co-Pilot</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43836" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43836">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Instant Exchange</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-43840" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-43840">
                                                            <a href="javascript:void(0);">
                                                                <div><span>Express Shipping</span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li id="menu-item-26" class="bigMenu horizontalColumns mega1 menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-26">
                                            <a href="javascript:void(0);">
                                                <div><span>Platform</span></div>
                                            </a>
                                            <ul class="sub-menu">
                                                <li id="menu-item-27" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-27">
                                                    <a href="javascript:void(0);">
                                                        <div><span>Features</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-28" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-28">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-7.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-7.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Cash on Delivery</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-29" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-29">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-6.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-6.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Serviceable Pincodes</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-30" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-30">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-5.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-5.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>API Integration</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-31" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-31">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-4.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-4.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Multiple Pickup Locations</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-32" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-32">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-3.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-3.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Print Shipping Labels</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-33" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-33">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-2.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-2.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Email SMS Notification</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-34" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-34">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIconPlatform-1.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIconPlatform-1.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Amazon Self-Ship</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-35" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-35">
                                                            <a href="javascript:void(0);">
                                                                <div><span>All Features</span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-37" class="referAndEarnMenu menu-item menu-item-type-custom menu-item-object-custom menu-item-37">
                                                    <a href="javascript:void(0);">
                                                        <div><img width="341" height="342" src="{{ asset('frontend/img/sr-menu-2-1-64cb708e73ff5.webp') }}" class="menuIcon" alt="menuIcon"><span>Refer &#038; Earn<p class="menuDescription">Refer sellers to Globalship Network and unlock exciting rewards <button aria-expanded="false">Know more</button></p></span></div>
                                                    </a>
                                                </li>
                                                <li id="menu-item-35802" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-35802">
                                                    <a href="javascript:void(0);">
                                                        <div><span>‎</span></div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li id="menu-item-30260" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-30260">
                                            <a href="javascript:void(0);">
                                                <div><span>Pricing</span></div>
                                            </a>
                                        </li>
                                        <li id="menu-item-39" class="bigMenu horizontalColumns bottomSingleColumn mega1 menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-39">
                                            <a href="javascript:void(0);">
                                                <div><span>Partners</span></div>
                                            </a>
                                            <ul class="sub-menu">
                                                <li id="menu-item-40" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-40">
                                                    <a href="javascript:void(0);">
                                                        <div><span>Our Partners</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-41" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-41">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="25" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2025'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/IconsMenuItem-Partners-2.svg') }}">
                                                                    <noscript><img width="22" height="25" src="{{ asset('frontend/img/IconsMenuItem-Partners-2.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Carrier</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-42" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-42">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="26" height="27" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2026%2027'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/IconsMenuItem-Partners-1.svg') }}">
                                                                    <noscript><img width="26" height="27" src="{{ asset('frontend/img/IconsMenuItem-Partners-1.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Technology</span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-43" class="lastMenuItem partnerProgramMenu menu-item menu-item-type-custom menu-item-object-custom menu-item-43">
                                                    <a href="javascript:void(0);">
                                                        <div><img width="332" height="296" src="{{ asset('frontend/img/sr-menu-3-1-64cb708ccde3e.webp') }}" class="menuIcon" alt="menuIcon"><span>Partner Program<p class="menuDescription">Partner with us and unlock exclusive growth opportunities <button aria-expanded="false">Know more</button></p></span></div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li id="menu-item-45" class="bigMenu horizontalColumns bottomSingleColumn mega2 menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-45">
                                            <a href="javascript:void(0);">
                                                <div><span>Resources</span></div>
                                            </a>
                                            <ul class="sub-menu">
                                                <li id="menu-item-46" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-46">
                                                    <a href="javascript:void(0);">
                                                        <div><span>Product Help</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-47" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-47">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-9.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-9.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Shipping Rate Calculator</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-48" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-48">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-8.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-8.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Volumetric Weight Calculator</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-41659" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-41659">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/2024/06/tools.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/2024/06/tools.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Free eCommerce Tools</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-49" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-49">
                                                            <a target="_blank" href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/Group-33086.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/Group-33086.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Knowledge Base</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-51" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-51">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-6.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-6.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Developers</span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-52" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-52">
                                                    <a href="javascript:void(0);">
                                                        <div><span>Learn</span></div>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li id="menu-item-53" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-53">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-5.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-5.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Blog</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-54" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-54">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-4.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-4.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Ebook</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-55" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-55">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-3.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-3.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Encyclopedia</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-56" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-56">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-2.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-2.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>Videos and Podcast</span></div>
                                                            </a>
                                                        </li>
                                                        <li id="menu-item-50" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-50">
                                                            <a href="javascript:void(0);">
                                                                <div><img width="22" height="22" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2022%2022'%3E%3C/svg%3E" class="menuIcon" alt="menuIcon" data-lazy-src="{{ asset('frontend/img/menuIocnsResouces-7.svg') }}">
                                                                    <noscript><img width="22" height="22" src="{{ asset('frontend/img/menuIocnsResouces-7.svg') }}" class="menuIcon" alt="menuIcon"></noscript><span>FAQ&#8217;s</span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-58" class="lastMenuItem partnerProgramMenu menu-item menu-item-type-custom menu-item-object-custom menu-item-58">
                                                    <a href="javascript:void(0);">
                                                        <div><img width="331" height="351" src="{{ asset('frontend/img/sr-menu-1-1-64cb708d894d5.webp') }}" class="menuIcon" alt="menuIcon"><span>Customer Stories<p class="menuDescription">Discover how Globalship Network enabled sellers to achieve their business goals <button aria-expanded="false">Know more</button></p></span></div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li> --}}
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
                            <li>
                                <a class="loginCta" href="{{ route('userlogin') }}">Log In</a>
                            </li>
                            <li style="margin-right: 11px;">
                                <a class="button-light-blue registerCta link-click" href="{{ config('app.url') }}/login">Vendor Login</a>
                            </li>
                            <li>
                                <a class="button-light-blue registerCta link-click" href="{{ config('app.url') }}/register">Vendor Register</a>
                            </li>
                            @endif
                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </div>
</header>
