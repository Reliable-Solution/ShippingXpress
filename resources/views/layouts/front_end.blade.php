<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="facebook-domain-verification" content="nfe3fsa6eq9ybfhh9l23pqc31hq1l8" />
    <meta name="theme-color" content="#735ae5">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        img:is([sizes="auto" i], [sizes^="auto," i]) { contain-intrinsic-size: 3000px 1500px }
        body {
            padding-top: 0 !important;
            margin: 0 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .container {
            width: 100% !important;
            max-width: 1240px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        @media (max-width: 768px) {
            .container {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }
    </style>
    <title>@yield('title', 'My Website')</title>
    <link rel="preload" data-rocket-preload as="image" href="frontend/img/bg-colors-scaled-1.webp" fetchpriority="high">
    <meta name="description" content="Simplify your end-to-end eCommerce operations with our all-in-one platform. Trusted by 3 Lakh+ brands for seamless growth." />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ ($generalSettings && $generalSettings->company_name) ? $generalSettings->company_name : 'Globalship Network' }}: Your All-in-One eCommerce Growth Partner" />
    <meta property="og:description" content="Simplify your end-to-end eCommerce operations with our all-in-one platform. Trusted by 3 Lakh+ brands for seamless growth." />
    <meta property="og:site_name" content="{{ ($generalSettings && $generalSettings->company_name) ? $generalSettings->company_name : 'Globalship Network' }}" />
    <meta property="article:modified_time" content="2025-02-18T12:32:07+00:00" />
    <meta property="og:image" content="img/OG-Image-for-Shiprocket.png" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:type" content="image/png" />
    <meta name="twitter:card" content="summary_large_image" />

    <meta name="google-site-verification" content="mE01gQ3XMVTK1diAgaAQ5oFcfu82updCUHmA1NFZB3E" />
    <!-- / Yoast SEO plugin. -->
    <style id='classic-theme-styles-inline-css'>
        /*! This file is auto-generated */
        .wp-block-button__link{color:#fff;background-color:#32373c;border-radius:9999px;box-shadow:none;text-decoration:none;padding:calc(.667em + 2px) calc(1.333em + 2px);font-size:1.125em}.wp-block-file__button{background:#32373c;color:#fff;text-decoration:none}
    </style>
    <link data-minify="1" rel="stylesheet" id="email-subscribers-css" href="{{ asset('frontend/css/email-subscribers-public.css') }}?ver=1752666721" media="all" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?ver=1752666721" media="all" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style1.css') }}?ver=1752666721" media="all" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style2.css') }}?ver=1752666721" media="all" />
    <link rel="stylesheet" href="{{ asset('frontend/css/vendor.min.css') }}?ver=1.0.10" media="all" />
    <link rel="stylesheet" href="{{ asset('frontend/css/styles.min.css') }}?ver=1752666721" media="all" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="icon" href="{{ ($generalSettings && $generalSettings->favicon_logo) ? asset('img/' . $generalSettings->favicon_logo) : asset('img/logo-white.png') }}" />
    <link rel="apple-touch-icon" href="{{ ($generalSettings && $generalSettings->favicon_logo) ? asset('img/' . $generalSettings->favicon_logo) : asset('img/logo-white.png') }}" />
    <meta name="msapplication-TileImage" content="{{ ($generalSettings && $generalSettings->favicon_logo) ? asset('img/' . $generalSettings->favicon_logo) : asset('img/logo-white.png') }}" />
    <noscript>
        <style id="rocket-lazyload-nojs-css">
            .rll-youtube-player, [data-lazy-src]{display:none !important;}
        </style>
    </noscript>
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/utmcode.js') }}?ver=1752666721"></script>
    <meta name="generator" content="WP Rocket 3.18.3" data-wpr-features="wpr_minify_js wpr_lazyload_images wpr_oci wpr_image_dimensions wpr_minify_css wpr_cdn wpr_desktop" />
    <style>
        header.site-header {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            z-index: 999999 !important;
            padding: 15px 0 !important;
            height: auto !important;
            display: block !important;
            transition: all 0.3s ease-in-out !important;
            background: transparent !important;
            border: none !important;
        }

        header.site-header.scrolled {
            background: #ffffff !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            padding: 0.5px 0 !important;
            box-shadow: 0 4px 30px rgba(0,0,0,0.05) !important;
            border: none !important;
            outline: none !important;
        }

        /* Scrolled State for the wrapper */
        /* header.site-header.scrolled {
            padding: 12px 0 !important;
        } */


        header.site-header .menuWrapper {
            background: transparent !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border-radius: 0 !important;
            height: auto !important;
            box-shadow: none !important;
            margin: 0 auto !important;
            padding: 0 20px !important;
            max-width: 1240px !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 20px !important;
            transition: all 0.4s ease !important;
            border: none !important;
        }

        header.site-header .logo {
            flex: 1 !important;
            display: flex !important;
            align-items: center !important;
        }

        header.site-header .mainMenu {
            flex: 0 0 auto !important;
            display: flex !important;
            justify-content: center !important;
        }

        header.site-header .appLogins {
            flex: 1 !important;
            display: flex !important;
            justify-content: flex-end !important;
        }

        header.site-header .appLogins ul {
            display: flex !important;
            align-items: center !important;
            margin-bottom: 0 !important;
            padding-left: 0 !important;
            list-style: none !important;
        }

        /* Navigation Links - Darker for visibility on white pill */
        header.site-header #main_menu li a {
            color: #2d3436 !important;
            font-weight: 700 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 16px !important;
            text-transform: none !important;
            padding: 8px 16px !important;
            transition: color 0.3s ease !important;
            opacity: 1 !important;
            transition: all 0.3s ease !important;
        }

        /* Mobile Navbar Adjustments */
        @media (max-width: 768px) {
            header.site-header {
                padding: 10px 0 !important;
            }
            header.site-header .menuWrapper {
                padding: 0 10px !important;
                gap: 8px !important;
            }
            header.site-header .logo img {
                height: 35px !important;
                width: auto !important;
            }
            header.site-header .mainMenu {
                display: none !important;
            }
            header.site-header .appLogins {
                flex: 0 0 auto !important;
            }
            header.site-header .appLogins ul {
                gap: 5px !important;
            }
            header.site-header .appLogins .login-link {
                padding: 6px 10px !important;
                font-size: 11px !important;
                background: white !important;
                color: #ec1842 !important;
                border: 1px solid #ec1842 !important;
                border-radius: 8px !important;
                text-decoration: none !important;
                font-weight: 700 !important;
                white-space: nowrap !important;
            }
            header.site-header .appLogins .register-btn {
                padding: 6px 12px !important;
                font-size: 11px !important;
                border-radius: 8px !important;
                white-space: nowrap !important;
            }
            header.site-header {
                padding: 10px 0 !important;
                position: fixed !important;
                top: 0 !important;
                z-index: 999999 !important;
            }
            
            header.site-header.scrolled {
                background: #ffffff !important;
                backdrop-filter: blur(15px) !important;
                -webkit-backdrop-filter: blur(15px) !important;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
            }

        }

        header.site-header #main_menu li a:hover {
            color: #ec1842 !important;
        }

        /* Login Link (Dark Text) */
        header.site-header .appLogins ul li a.login-link {
            color: #2d3436 !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            text-decoration: none !important;
            margin-right: 20px !important;
            transition: color 0.3s ease !important;
        }

        header.site-header .appLogins ul li a.login-link:hover {
            color: #ec1842 !important;
        }

        /* Register Button (Red Pill) */
        header.site-header .appLogins .register-btn {
            background-color: #ec1842 !important;
            color: #ffffff !important;
            padding: 12px 28px !important;
            border-radius: 8px !important;
            font-weight: 700 !important;
            font-size: 12px !important;
            text-transform: none !important;
            text-decoration: none !important;
            display: inline-block !important;
            transition: all 0.3s ease !important;
            border: none !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            box-shadow: 0 4px 15px rgba(236, 24, 66, 0.4) !important;
        }

        header.site-header .appLogins .register-btn:hover {
            background-color: #d1123a !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(236, 24, 66, 0.5) !important;
        }

        /* Logo Sizing */
        header.site-header .logo img {
            height: 55px !important;
            width: auto !important;
            display: block !important;
        }

        /* Text selection highlight */
        ::selection {
            background: #2678CC !important;
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }
        ::-moz-selection {
            background: #2678CC !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body data-rsssl=1 class="home wp-singular page-template page-template-templates page-template-SrHome page-template-templatesSrHome-php page page-id-10113 wp-custom-logo wp-theme-shiprocket">
    <div id="page" class="site">
        @php
            $logoName = config('variables.logo');;
        @endphp
        @include('layouts.front_end.header')
        @stack('styles')

        <div class="content">
            @yield('content')
        </div>

        <link data-minify="1" rel="stylesheet" href="{{ asset('frontend/css/home.css') }}?ver=1752666723" media="all" />
        <link data-minify="1" rel="stylesheet" href="{{ asset('frontend/css/lenis.css') }}?ver=1752666723" />
        <link data-minify="1" rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}?ver=1752666723" />

        <script src="{{ asset('frontend/js/lenis.min.js') }}"></script>
        @if(!request()->is('track-order-url*'))
        <script data-minify="1" src="{{ asset('frontend/js/homeSliders.js') }}?ver=1752666723"></script>
        @endif
        <script src="{{ asset('frontend/js/ScrollTrigger.min.js') }}"></script>
        <script data-minify="1" src="{{ asset('frontend/js/aos.js') }}?ver=1752666723"></script>
        <script>
            AOS.init({
                once: true,
            });
        </script>
        @include('layouts.front_end.footer')
        @stack('jscripts')
    </div>

    <!-- <script data-cfasync="false" src="{{ asset('frontend/js/email-decode.min.js') }}"></script> -->
    <script>
        if (window.matchMedia("(max-width: 767px)").matches) {
                const firstMenuItem = document.querySelector("#main_menu li:first-child");
                const productMenu = document.querySelector(".prodMenuMod #productMenu");
                if (firstMenuItem && productMenu) {
                    firstMenuItem.className = "";
                    productMenu.appendChild(firstMenuItem);
                }

                document.querySelector("a#prodMenu li#menu-item-7 > a").addEventListener("click", function () {
                    document.querySelector("a#prodMenu li#menu-item-7").classList.toggle("active");
                    document.body.classList.toggle("no-scroll");
                    document.body.classList.remove("menuOpen");
                    document.querySelector(".site-header").classList.remove("activeMobileMenu");
                    document.querySelector("header.site-header .menuWrapper a.MobileNavController").classList.remove("open");
                    document.querySelector(".site-header").classList.remove("firstMenuSlide");
                });

                document.querySelector(".site-header:not(.subMenu) .MobileNavController").addEventListener("click", function (e) {
                    e.preventDefault();
                    document.querySelector("a#prodMenu li#menu-item-7").classList.remove("active");
                    document.body.classList.remove("no-scroll");
                });
            }
    </script>
    <script>
        document.querySelectorAll('.toc li a').forEach(function(li) {
            li.innerHTML = li.innerHTML.split('&nbsp;').join(' ').replace(/\s+/g, ' ');
        });
        jQuery('#srtocToggleLabel').click(function(e) {
            e.preventDefault();
            jQuery('.srtoc ol.toc').slideToggle('fast', function() {
                if (jQuery('#srtocToggleLabel').text() == 'show') {
                    jQuery('#srtocToggleLabel').text('hide');
                } else {
                    jQuery('#srtocToggleLabel').text('show');
                }
            });
        });
    </script>
    <script data-minify="1" src="{{ asset('frontend/js/navigation.js') }}?ver=1752666721" id="shiprocket-custom-theme-navigation-js"></script>
    <script src="{{ asset('frontend/js/vendor.min.js') }}?ver=1.0.10" id="shiprocket-custom-theme-vendor-min-js"></script>
    <script id="shiprocket-custom-theme-scripts-min-js-extra">
        var php_vars = {"home":"#"};
    </script>
    <script src="{{ asset('frontend/js/scripts.min.js') }}?ver=1.0.10" id="shiprocket-custom-theme-scripts-min-js"></script>
    <script>
        window.lazyLoadOptions=[{elements_selector:"img[data-lazy-src],.rocket-lazyload",data_src:"lazy-src",data_srcset:"lazy-srcset",data_sizes:"lazy-sizes",class_loading:"lazyloading",class_loaded:"lazyloaded",threshold:300,callback_loaded:function(element){if(element.tagName==="IFRAME"&&element.dataset.rocketLazyload=="fitvidscompatible"){if(element.classList.contains("lazyloaded")){if(typeof window.jQuery!="undefined"){if(jQuery.fn.fitVids){jQuery(element).parent().fitVids()}}}}}},{elements_selector:".rocket-lazyload",data_src:"lazy-src",data_srcset:"lazy-srcset",data_sizes:"lazy-sizes",class_loading:"lazyloading",class_loaded:"lazyloaded",threshold:300,}];window.addEventListener('LazyLoad::Initialized',function(e){var lazyLoadInstance=e.detail.instance;if(window.MutationObserver){var observer=new MutationObserver(function(mutations){var image_count=0;var iframe_count=0;var rocketlazy_count=0;mutations.forEach(function(mutation){for(var i=0;i<mutation.addedNodes.length;i++){if(typeof mutation.addedNodes[i].getElementsByTagName!=='function'){continue}
        if(typeof mutation.addedNodes[i].getElementsByClassName!=='function'){continue}
        images=mutation.addedNodes[i].getElementsByTagName('img');is_image=mutation.addedNodes[i].tagName=="IMG";iframes=mutation.addedNodes[i].getElementsByTagName('iframe');is_iframe=mutation.addedNodes[i].tagName=="IFRAME";rocket_lazy=mutation.addedNodes[i].getElementsByClassName('rocket-lazyload');image_count+=images.length;iframe_count+=iframes.length;rocketlazy_count+=rocket_lazy.length;if(is_image){image_count+=1}
        if(is_iframe){iframe_count+=1}}});if(image_count>0||iframe_count>0||rocketlazy_count>0){lazyLoadInstance.update()}});var b=document.getElementsByTagName("body")[0];var config={childList:!0,subtree:!0};observer.observe(b,config)}},!1)
    </script>
    <script data-no-minify="1" async src="{{ asset('frontend/js/lazyload.min.js') }}"></script>
    {{-- <script data-minify="1" id="uc_shiprocket" src="{{ asset('frontend/js/uc.js') }}?ver=1752666721"></script> --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const header = document.querySelector('header.site-header');
            if (header) {
                const baseClasses = 'site-header srMenu fixed-header';
                
                const lockClasses = () => {
                    const isScrolled = window.scrollY > 1;
                    const targetClasses = isScrolled ? baseClasses + ' scrolled' : baseClasses;
                    if (header.className !== targetClasses) {
                        header.className = targetClasses;
                    }
                };

                // Watch for ANY changes to the class attribute (by theme JS, etc.)
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        if (mutation.attributeName === 'class') {
                            lockClasses();
                        }
                    });
                });

                observer.observe(header, { attributes: true });
                
                // Initial lock
                lockClasses();
                
                // Also reinforce on scroll
                window.addEventListener('scroll', lockClasses);
            }
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        if (typeof toastr !== 'undefined') {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3500"
            };
        }
    </script>
</body>
</html>
