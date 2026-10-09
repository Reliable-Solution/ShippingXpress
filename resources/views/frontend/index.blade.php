@extends('layouts.front_end')

@section('title', 'Shipping Xpress Network | India\'s Premium Logistics Gateway')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #ec1842;
        --primary-dark: #b8102e;
        --primary-glow: rgba(236, 24, 66, 0.15);
        --charcoal: #141413;
        --off-white: #f7f6f2;
        --white: #ffffff;
        --mid-grey: #9a9a94;
    }

    /* Override body if needed */
    body {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        background-color: var(--off-white);
        color: var(--charcoal);
    }

    h1, h2, h3, h4 {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .red-link { color: var(--primary); text-decoration: none; font-weight: 600; }
    .red-link:hover { color: var(--primary-dark); }

    /* Standard responsive container across landing page */
    .container {
        width: 100% !important;
        max-width: 1240px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
    }

    @media (max-width: 768px) {
        .container {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    }

    /* Hero Section */
    .premium-hero {
        padding: 120px 0 60px;
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #fefefe 0%, #f7f6f2 100%);
        position: relative;
        overflow: hidden;
    }

    /* Subtle top shade for header readability */
    .premium-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 120px;
        background: linear-gradient(to bottom, rgba(0,0,0,0.06) 0%, transparent 100%);
        z-index: 0;
        pointer-events: none;
    }

    .hero-glow {
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        z-index: 0;
    }

    .hero-content { position: relative; z-index: 1; }

    .hero-badge {
        display: inline-block;
        padding: 6px 16px;
        background: var(--primary-glow);
        color: var(--primary);
        border-radius: 100px;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 20px;
        border: 1px solid rgba(236, 24, 66, 0.2);
    }

    .hero-h1 {
        font-size: clamp(2.2rem, 3.5vw, 3.5rem);
        line-height: 1.15;
        margin-bottom: 20px;
        color: var(--charcoal);
        letter-spacing: -0.02em;
    }

    .hero-h1 span { color: var(--primary); }

    .hero-p {
        font-size: 1.1rem;
        color: var(--mid-grey);
        max-width: 520px;
        margin-bottom: 30px;
        font-weight: 400;
        line-height: 1.6;
    }

    .main-cta-group { 
        display: flex; 
        gap: 16px; 
        flex-wrap: wrap;
    }

    .btn-red {
        background: var(--primary);
        color: white !important;
        padding: 13px 30px;
        border-radius: 100px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.3s;
        box-shadow: 0 10px 20px var(--primary-glow);
        text-decoration: none;
    }

    .btn-red:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 15px 30px var(--primary-glow);
    }

    .btn-outline-dark {
        padding: 13px 30px;
        border: 2px solid rgba(0,0,0,0.1);
        border-radius: 100px;
        font-weight: 700;
        font-size: 15px;
        color: var(--charcoal);
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-outline-dark:hover {
        border-color: var(--charcoal);
        background: var(--charcoal);
        color: white !important;
    }

    /* Courier Strip */
    .courier-strip {
        background: white;
        padding: 40px 0;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .courier-intro {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 50px;
    }

    .courier-intro h2 {
        font-size: 2.2rem;
        color: var(--charcoal);
        margin-bottom: 16px;
    }

    .courier-intro h2 span { color: var(--primary); }

    .courier-intro p {
        font-size: 1.15rem;
        color: var(--mid-grey);
        line-height: 1.6;
    }

    .courier-logos {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 36px 32px;
        align-items: center;
        justify-items: center;
        max-width: 1100px;
        margin: 0 auto;
    }

    .courier-logo-item {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 65px;
        width: 100%;
        padding: 4px 12px;
    }

    .courier-logo-item img {
        max-width: 100%;
        object-fit: contain;
        transition: all 0.3s ease;
        opacity: 0.92;
    }

    .courier-logo-item img.logo-shopify {
        height: 38px;
        max-width: 140px;
    }

    .courier-logo-item img.logo-wordpress {
        height: 46px;
        max-width: 140px;
    }

    .courier-logo-item img.logo-ekart {
        height: 34px;
        max-width: 130px;
    }

    .courier-logo-item img.logo-delhivery {
        height: 28px;
        max-width: 145px;
    }

    .courier-logo-item img.logo-dtdc {
        height: 30px;
        max-width: 140px;
    }

    .courier-logo-item img.logo-xpressbees {
        height: 30px;
        max-width: 155px;
    }

    .courier-logo-item img.logo-amazon {
        height: 36px;
        max-width: 135px;
    }

    .courier-logo-item img.logo-shadowfax {
        height: 34px;
        max-width: 145px;
    }

    .courier-logo-item:hover img {
        transform: scale(1.06);
        opacity: 1;
    }

    /* Mobile Logo Carousel */
    @media (max-width: 768px) {
        .courier-logos {
            position: relative;
            height: 150px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0 !important;
        }
        .courier-logo-item {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: opacity 0.8s ease-in-out, transform 0.8s ease-in-out;
            visibility: hidden;
        }
        .courier-logo-item.active-logo {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, -50%) scale(1);
        }
        .courier-strip {
            background: white;
            padding: 40px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Benefits Slider */
        .benefits-slider-container {
            position: relative;
            overflow: hidden;
            margin: 0 -15px;
            padding: 0 15px;
        }
        .benefit-grid {
            display: flex !important;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            gap: 0 !important;
        }
        .benefit-card {
            flex: 0 0 100%;
            margin: 0;
            padding: 40px 30px !important;
        }
    }

    /* How It Works (3 Steps) Section */
    .steps-section {
        padding: 70px 0 50px;
        background: #fafbfc;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        scroll-margin-top: 90px;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        position: relative;
        margin-top: 40px;
    }

    .step-card {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.07);
        border-radius: 20px;
        padding: 36px 28px;
        position: relative;
        transition: all 0.35s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        display: flex;
        flex-direction: column;
    }

    .step-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
        border-color: rgba(227, 24, 55, 0.2);
    }

    .step-badge {
        position: absolute;
        top: -16px;
        left: 28px;
        background: var(--primary);
        color: white;
        font-weight: 800;
        font-size: 14px;
        letter-spacing: 0.5px;
        padding: 5px 14px;
        border-radius: 50px;
        box-shadow: 0 4px 12px var(--primary-glow);
    }

    .step-icon-wrap {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: rgba(227, 24, 55, 0.08);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 22px;
        transition: all 0.3s ease;
    }

    .step-card:hover .step-icon-wrap {
        background: var(--primary);
        color: white;
    }

    .step-card h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--charcoal);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .step-card p {
        font-size: 0.96rem;
        color: var(--mid-grey);
        line-height: 1.6;
        margin-bottom: 0;
    }

    .razorpay-inline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 12px;
        color: #0c2340;
        font-weight: 600;
        vertical-align: middle;
    }

    .razorpay-inline img {
        height: 15px;
        width: auto;
        object-fit: contain;
    }

    @media (max-width: 991px) {
        .steps-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }
    }

    /* Benefits Section */
    .benefits-section { padding: 50px 0; }

    .section-label {
        color: var(--primary);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: 14px;
        margin-bottom: 12px;
        display: block;
    }

    .section-title { font-size: 3rem; margin-bottom: 30px; }

    .benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .benefit-card {
        background: white;
        padding: 50px 40px;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.4s;
    }

    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(0,0,0,0.05);
    }

    .benefit-icon {
        width: 64px;
        height: 64px;
        background: var(--primary-glow);
        color: var(--primary);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 30px;
    }

    .benefit-card h3 { font-size: 22px; margin-bottom: 16px; }
    .benefit-card p { color: var(--mid-grey); line-height: 1.7; font-size: 15px; }

    /* Dark Feature Section */
    .features-dark { 
        background: var(--charcoal);
        color: white;
        padding: 20px 0;
        border-radius: 60px;
        margin: 0 20px;
    }

    .feature-item { margin-bottom: 40px; }
    .feature-num { color: var(--primary); font-size: 18px; font-weight: 700; margin-bottom: 8px; display: block; }
    .feature-item h4 { font-size: 24px; margin-bottom: 12px; }
    .feature-item p { color: rgba(255,255,255,0.6); }

    @media (max-width: 576px) {
        .features-dark {
            padding: 60px 20px;
            margin: 0 10px;
            border-radius: 40px;
        }
        .feature-item h4 {
            font-size: 18px;
        }
        .feature-item p {
            font-size: 13px;
        }
        .features-dark h2 {
            font-size: 2rem !important;
        }

    }

    /* CTA Section */
    .cta-final {
        padding: 60px 0;
        background: #fff;
    }

    .cta-box {
        background: var(--primary);
        padding: 80px 40px;
        border-radius: 40px;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 40px 80px rgba(0,0,0,0.15);
    }

    .cta-box h2 { 
        font-size: 3.5rem; 
        margin-bottom: 24px; 
        color: white; 
    }
    
    .cta-box p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.7);
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-cta-white {
        background: white;
        color: var(--charcoal);
        padding: 15px 40px;
        border-radius: 100px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-cta-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255,255,255,0.1);
        color: var(--primary);
    }

    .btn-cta-outline {
        border: 2px solid rgba(255,255,255,0.2);
        color: white;
        padding: 15px 40px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-cta-outline:hover {
        background: rgba(255,255,255,0.1);
        border-color: white;
        color: white;
    }

    @media (max-width: 768px) {
        .cta-box h2 { font-size: 2.2rem; }
        .cta-box { padding: 60px 20px; }
        .cta-box .d-flex {
            gap: 15px !important;
        }
        .btn-cta-white, .btn-cta-outline {
            width: 100% !important;
            margin-bottom: 10px !important;
            border-radius: 50px;

        }


    }
    .cta-box p { font-size: 1.25rem; opacity: 0.9; margin-bottom: 40px; }
    
    .btn-cta-light {
        background: var(--white);
        color: var(--primary) !important;
        padding: 16px 40px;
        border-radius: 100px;
        font-weight: 800;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-cta-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        color: var(--primary-dark) !important;
        background: #f8f9fa;
    }
    
    .btn-cta-outline {
        background: var(--white);
        color: var(--charcoal) !important;
        padding: 14px 40px; /* slightly less padding to account for border */
        border-radius: 100px;
        font-weight: 800;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 2px solid rgba(255,255,255,0.4);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-cta-outline:hover {
        background: rgba(255,255,255,0.1);
        border-color: var(--white);
        transform: translateY(-3px);
    }

    .courier-logo-item img {
        width: 150px;
        height: 150px;
        object-fit: contain;
    }

    /* Tracking Form CSS */
    .track-form-card {
      background: #fff;
      border-radius: 28px;
      box-shadow: 0 8px 32px rgba(80, 80, 160, 0.10);
      padding: 36px 32px 28px 32px;
      margin-top: 24px;
      margin-bottom: 24px;
      max-width: 440px;
      margin-left: auto;
      margin-right: auto;
      border: none;
    }
    .track-form-card .trackby-label {
      font-weight: 700;
      font-size: 1.15rem;
      color: #222;
      margin-bottom: 12px;
      display: block;
    }
    .track-form-card .trackby-options {
      display: flex;
      gap: 18px;
      align-items: center;
      margin-bottom: 18px;
    }
    .track-form-card .form-check-label {
      font-weight: 500;
      color: #444;
      margin-left: 4px;
      font-size: 1rem;
    }
    .track-form-card .form-check-input:checked {
      background-color: var(--primary);
      border-color: var(--primary);
    }
    .track-form-card .form-control {
      border-radius: 8px;
      font-size: 1.08rem;
      padding: 0.7rem 1rem;
      border: 1.5px solid #e0e0e0;
      background: #fafbfc;
      margin-bottom: 0.5rem;
      width: 100%;
    }
    .track-form-card .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.15rem rgba(236, 24, 66, .10);
      background: #fff;
      outline: none;
    }
    .track-form-card .error {
      color: #d32f2f;
      font-size: 0.98rem;
      margin-bottom: 0.5rem;
      margin-top: -0.2rem;
    }
    .track-form-card .btn-track {
      background: var(--primary);
      border: none;
      color: #fff;
      font-weight: 600;
      font-size: 1.15rem;
      border-radius: 8px;
      padding: 0.7rem 0;
      width: 100%;
      margin-top: 0.2rem;
      margin-bottom: 1.2rem;
      transition: background 0.2s;
    }
    .track-form-card .btn-track:hover {
      background: var(--primary-dark);
      color: #fff;
    }
    .track-form-card .divider {
      border: none;
      border-top: 1.5px solid #ececec;
      margin: 1.5rem 0 1.2rem 0;
    }
    .track-form-card .bottomContentWrapper h3 {
      font-size: 1.13rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 0.3rem;
    }
    .track-form-card .bottomContentWrapper p {
      color: #666;
      font-size: 1rem;
      margin-bottom: 0;
    }
    .main-container {
      display: flex;
      gap: 32px;
      padding: 40px 24px;
      max-width: 1400px;
      margin: auto;
    }
    .order-info-card, .tracking-history-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
      padding: 28px 24px;
      z-index: 99;
    }
    .order-info-card { width: 370px; min-width: 300px; display: flex; flex-direction: column; gap: 12px; height: fit-content; }
    .order-info-card h3, .tracking-history-card h3 { margin-top: 0; font-size: 20px; color: #222; font-weight: 600; margin-bottom: 18px; }
    .info-row { font-size: 16px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; }
    .info-row span { color: #444; min-width: 140px; display: inline-block; }
    .info-row b { color: #222; background: #ffe6c1; padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 15px; }
    .shipping-solution { margin-top: 32px; padding: 12px 0 0 0; border-top: 1px solid #f0f0f0; text-align: left; }
    .shipping-solution img { height: 28px; vertical-align: middle; }
    .tracking-history-card { flex: 1; min-width: 350px; padding-bottom: 40px; }
    .timeline { margin-top: 10px; border-left: 3px solid #e0e6ed; padding-left: 32px; position: relative; }
    .timeline-event { display: flex; align-items: flex-start; margin-bottom: 38px; position: relative; min-height: 48px; }
    .timeline-icon { position: absolute; left: -49px; top: 0; background: #2196f3; color: #fff; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 2px 6px rgba(33, 150, 243, 0.12); }
    .timeline-content { flex: 1; min-width: 0; }
    .event-title { font-weight: 600; font-size: 16px; color: #222; margin-bottom: 2px; }
    .event-location { color: #2196f3; font-size: 14px; margin-bottom: 2px; }
    .event-desc { color: #666; font-size: 14px; margin-bottom: 2px; }
    .event-time { min-width: 140px; text-align: right; color: #888; font-size: 13px; margin-left: 16px; white-space: nowrap; }
    .custom-message { padding: 12px 18px; border-radius: 8px; font-size: 16px; font-weight: 500; display: flex; align-items: center; margin-bottom: 15px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.05); }
    .custom-message.success { background-color: #e6f9ec; color: #2e7d32; border-left: 5px solid #2e7d32; }
    .custom-message .icon { margin-right: 10px; font-size: 18px; }
    .custom-message.error { background-color: #fdecea; color: #d32f2f; border-left: 5px solid #d32f2f; }
    @media (max-width: 900px) {
      .main-container { flex-direction: column; gap: 24px; padding: 16px; }
      .order-info-card { width: 100%; min-width: 0; }
      .tracking-history-card { min-width: 0; }
    }
    @media (max-width: 768px) {
      .timeline-event { display: block; }
      .event-time { text-align: start !important; margin-left: 0 !important; }
    }
    @media (max-width: 600px) {
      .track-form-card { padding: 18px 6vw; max-width: 98vw; }
    }

    @media (max-width: 768px) {
        .hero-h1 { font-size: 3rem; }
        .benefit-grid { grid-template-columns: 1fr; }
        .main-cta-group { flex-direction: column; align-items: center; gap: 12px; }
        .cta-box { padding: 40px 20px; }
        .cta-box h2 { font-size: 2.5rem; }
        
        .premium-hero {
            padding: 100px 0 60px;
        }
        
        .hero-content .col-lg-6.order-2 {
            margin-top: 40px !important; /* Smaller margin for mobile text */
        }
    }

    /* Hero Image Wrapper */
    .hero-image-wrapper {
        position: relative;
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        max-height: 420px;
        border: 5px solid rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: linear-gradient(135deg, #ffffff 0%, #f7f6f2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-image-wrapper img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        transition: transform 0.6s ease;
    }

    .hero-image-wrapper:hover {
        transform: translateY(-10px) scale(1.02);
    }

    .hero-image-wrapper:hover img {
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="premium-hero">
    <div class="hero-glow"></div>
    <div class="container hero-content">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-duration="1000">
                <div class="hero-text-block my-auto">
                    <span class="hero-badge">📦 Next-Gen Logistics Gateway</span>
                    <h1 class="hero-h1">Empowering India's eCommerce <span>Network</span></h1>
                    <p class="hero-p">Simplify your end-to-end logistics with our AI-powered multi-courier platform. Trusted by thousands of growing brands.</p>
                    <div class="main-cta-group">
                        <a href="{{ config('app.url') }}/register" class="btn-red">Join the Network</a>
                        <a href="#benefits" class="btn-outline-dark">Explore Benefits</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0 text-center order-1 order-lg-2 d-flex align-items-center justify-content-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="hero-image-wrapper">
                    <img src="{{ asset('frontend/img/landing_page.png') }}" alt="ShippingXpress Dashboard">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tracking Section -->
<section class="tracking-section" style="padding: 40px 0; background: #fff; border-bottom: 1px solid rgba(0,0,0,0.05);" id="track-shipment">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <span class="section-label">Real-Time Tracking</span>
                <h2 class="mb-4" style="font-size: 3.5rem; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; line-height: 1.1; color: var(--charcoal);">Track your <br> <span style="color: var(--primary);">orders easily</span></h2>
                <p style="font-size: 1.15rem; color: var(--mid-grey); line-height: 1.6; margin-bottom: 20px;">Just enter your AWB tracking number &amp; it’s done. Stay updated with the real-time status of your shipments directly from our platform.</p>
                <img src="{{ asset('frontend/img/tracking.png') }}" class="img-fluid mt-4" style="max-width: 80%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05);" alt="Track Shipment">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="track-form-card m-0" style="max-width: 100%; margin: 0;">
                  <form id="idForm" action="" method="POST" autocomplete="off">
                    @csrf
                    <label class="trackby-label">Track By:</label>
                    <div class="trackby-options mb-2">
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="track_by" id="track_by_awb" value="awb" checked autocomplete="off">
                        <label class="form-check-label" for="track_by_awb">AWB Number</label>
                      </div>
                    </div>
                    <input type="text" class="form-control" id="awb_number" name="awb_number" placeholder="Enter AWB number" value="{{ isset($_GET['awbno'])?$_GET['awbno']:'' }}" required>
                    <button type="submit" class="btn btn-track btn-disable mt-3">Track now</button>
                  </form>
                </div>
            </div>
        </div>
    </div>
    <div class="main-container tracking-data-append" style="padding-top: 0; padding-bottom: 0;">
    </div>
</section>

<!-- Courier Partners Strip -->
<section class="courier-strip">
    <div class="container">
        <div class="courier-intro" data-aos="fade-up">
            <h2>One Integration. <span>Endless Possibilities.</span></h2>
            <p>Access India's largest and most reliable courier network from a single dashboard. We bring together top-tier carriers to ensure your products reach customers faster and safer than ever before.</p>
        </div>
        <div class="courier-logos" data-aos="fade-up" data-aos-delay="200">
            <!-- Row 1: 4 Logos (Positions 1 to 4) -->
            <div class="courier-logo-item">
                <img src="{{ asset('img/ekart-clean.png') }}" alt="Ekart" class="logo-ekart" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/delhivery-clean.png') }}" alt="Delhivery" class="logo-delhivery" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/dtdc-clean.png') }}" alt="DTDC" class="logo-dtdc" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/xpressbees-clean.png') }}" alt="Xpressbees" class="logo-xpressbees" />
            </div>

            <!-- Row 2: 4 Logos (Positions 5 to 8) -->
            <div class="courier-logo-item">
                <img src="{{ asset('img/amazon-logo.svg') }}" alt="Amazon Shipping" class="logo-amazon" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/shadowfax-clean.png') }}" alt="Shadowfax" class="logo-shadowfax" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/shopify.svg') }}" alt="Shopify" class="logo-shopify" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/wordpress.svg') }}" alt="WordPress" class="logo-wordpress" />
            </div>
        </div>
    </div>
</section>

<!-- Simple 3-Step Process Section -->
<section class="steps-section" id="steps">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-label">How It Works</span>
            <h2 class="section-title">Start Shipping in <span>3 Easy Steps</span></h2>
            <p class="text-muted" style="max-width: 600px; margin: 0 auto;">Get your ecommerce operations up and running smoothly in minutes.</p>
        </div>

        <div class="steps-grid">
            <!-- Step 1 -->
            <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                <span class="step-badge">Step 1</span>
                <div class="step-icon-wrap">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3>Register Account</h3>
                <p>Sign up in under 60 seconds. Set up your store profile and connect your sales channels seamlessly.</p>
            </div>

            <!-- Step 2 -->
            <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                <span class="step-badge">Step 2</span>
                <div class="step-icon-wrap">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3>
                    Wallet Balance Recharge
                    <span class="razorpay-inline">
                        via <img src="{{ asset('img/razorpay.svg') }}" alt="Razorpay" />
                    </span>
                </h3>
                <p>Instantly recharge your prepaid shipping wallet with secure online payments powered by Razorpay or utilize COD remittance.</p>
            </div>

            <!-- Step 3 -->
            <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                <span class="step-badge">Step 3</span>
                <div class="step-icon-wrap">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Ship The Product</h3>
                <p>Compare carrier rates, print shipping labels in bulk, and schedule doorstep pickups across India.</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Shipping Xpress Section -->
<section class="benefits-section" id="benefits">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">Why Register?</span>
            <h2 class="section-title">Built for Everyone in the <span>Supply Chain</span></h2>
        </div>

        <div class="benefits-slider-container">
            <div class="benefit-grid" id="benefitGrid">
                <!-- For Vendors/Sellers -->
                <div class="benefit-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="benefit-icon"><i class="fas fa-store"></i></div>
                    <h3>For Sellers & Vendors</h3>
                    <p>Scale your brand with 19,000+ pin codes at your fingertips. Compare 4 top couriers in one view, reduce RTO with AI NDR, and manage recharges via COD utilization.</p>
                    <div class="mt-4"><a href="{{ config('app.url') }}/register" class="red-link">Get Started →</a></div>
                </div>

                <!-- For Enterprise Clients -->
                <div class="benefit-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="benefit-icon"><i class="fas fa-building"></i></div>
                    <h3>For Enterprise Clients</h3>
                    <p>Unlock robust shipping APIs, bulk order processing, and custom reporting. Our white-label tracking pages and dedicated support teams are built for high volumes.</p>
                    <div class="mt-4"><a href="{{ config('app.url') }}/register" class="red-link">Partner with Us →</a></div>
                </div>

                <!-- For Business Growth -->
                <div class="benefit-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>For Strategic Growth</h3>
                    <p>Experience up to 20% conversion increase with our one-click checkout and 12% shipping cost reduction via smart routing. Data-backed intelligence at every step.</p>
                    <div class="mt-4"><a href="{{ config('app.url') }}/register" class="red-link">Grow Faster →</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Architecture & Features -->
<section class="features-dark">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 text-center text-lg-start" data-aos="fade-right">
                <span class="section-label" style="color: var(--primary);">Advanced Architecture</span>
                <h2 class="mb-4 text-white" style="font-size: 2.5rem;">Intelligence That Moves Your <span>Business</span></h2>
                <p class="mb-5" style="color: rgba(255,255,255,0.6);">Shipping Xpress Network is more than just shipping; it's an AI-driven ecosystem designed for the modern merchant.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6 col-md-6 feature-item" data-aos="fade-up" data-aos-delay="100">
                        <span class="feature-num">01</span>
                        <h4>Sense AI</h4>
                        <p>Reduces RTO rates and improves delivery accuracy using verified address autofill and automated IVR confirmation.</p>
                    </div>
                    <div class="col-6 col-md-6 feature-item" data-aos="fade-up" data-aos-delay="200">
                        <span class="feature-num">02</span>
                        <h4>Trends Engine</h4>
                        <p>Real-time market intelligence and consumer behavior data to help you stay ahead of logistics trends.</p>
                    </div>
                    <div class="col-6 col-md-6 feature-item" data-aos="fade-up" data-aos-delay="300">
                        <span class="feature-num">03</span>
                        <h4>Engage 360</h4>
                        <p>A WhatsApp-centric marketing platform for automated customer communication and post-purchase engagement.</p>
                    </div>
                    <div class="col-6 col-md-6 feature-item" data-aos="fade-up" data-aos-delay="400">
                        <span class="feature-num">04</span>
                        <h4>Unified Wallet</h4>
                        <p>Seamlessly utilize your COD balance for recharges or withdraw via Razorpay. Fluid cash flow for your brand.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="cta-final">
    <div class="container">
        <div class="cta-box" data-aos="zoom-in">
            <h2>Ready to Scale Your <span>Logistics?</span></h2>
            <p>Join the Shipping Xpress Network today and experience the difference of AI-powered shipping at scale.</p>
            <div class="d-flex justify-content-center flex-column flex-sm-row gap-3">
                <a href="{{ config('app.url') }}/register" class="btn-cta-white">
                    Register Now
                </a>
                <a href="{{ config('app.url') }}/login" class="btn-cta-outline">
                    Sign In
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('jscripts')
<script>
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Mobile Logo Carousel Logic
    function initLogoCarousel() {
        if (window.innerWidth <= 768) {
            const logos = document.querySelectorAll('.courier-logo-item');
            if (logos.length === 0) return;

            let currentIndex = 0;
            
            // Set first logo active
            logos[currentIndex].classList.add('active-logo');

            setInterval(() => {
                logos[currentIndex].classList.remove('active-logo');
                currentIndex = (currentIndex + 1) % logos.length;
                logos[currentIndex].classList.add('active-logo');
            }, 3000); // Change every 3 seconds
        }
    }

    document.addEventListener('DOMContentLoaded', initLogoCarousel);

    // Benefits Slider Logic (Auto-slide only)
    function initBenefitsSlider() {
        if (window.innerWidth <= 768) {
            const grid = document.getElementById('benefitGrid');
            const cards = grid ? grid.querySelectorAll('.benefit-card') : [];
            
            if (!grid || cards.length === 0) return;

            let currentIndex = 0;

            function updateSlider() {
                grid.style.transform = `translateX(-${currentIndex * 100}%)`;
            }

            setInterval(() => {
                currentIndex = (currentIndex + 1) % cards.length;
                updateSlider();
            }, 4000); // Slide every 4 seconds
        }
    }

    document.addEventListener('DOMContentLoaded', initBenefitsSlider);

    // Auto-scroll to target section with header offset
    function scrollToHash() {
        const hash = window.location.hash;
        if (hash) {
            const target = document.querySelector(hash);
            if (target) {
                const header = document.querySelector('header.site-header');
                const headerHeight = header ? header.offsetHeight : 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;
                
                window.scrollTo({
                    top: Math.max(0, targetPosition),
                    behavior: 'smooth'
                });
            }
        }
    }

    window.addEventListener('load', function() {
        setTimeout(scrollToHash, 200);
    });
    window.addEventListener('hashchange', scrollToHash);
</script>
<script>
  // Tracking form submit
  $("#idForm").submit(function(e) {
    e.preventDefault();
    $('.btn-disable').prop('disabled', true);
    var form = $(this);
    $.ajax({
        type: "POST",
        url: "{{ route('public.track_order_ajax') }}",
        data: form.serialize(),
        success: function(result)
        {
          $('.btn-disable').prop('disabled', false);
          if (result.message) {
              if(result.status){
                var successElement = $('<div class="custom-message success"><span class="icon">✔</span> Tracking Detail Found Successfully</div>');
                $('#awb_number').after(successElement);

                setTimeout(function() {
                  successElement.remove();
                  $('.tracking-data-append').attr('tabindex', -1).focus();
                }, 2500);
              }else{
                var successElement = $('<div class="custom-message error"><span class="icon">✖</span> Tracking Number Not Found or Invalid</div>');
                $('#awb_number').after(successElement);

                setTimeout(function() {
                  successElement.remove();
                }, 2500);
              }
            }
          $('.tracking-data-append').empty();
          if (result.status && result.data && result.data.trackingDetail) {
              $('.tracking-data-append').append(result.data.trackingDetail);
          }
        },
        error: function(result) 
        {
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || result.message || 'Tracking details not found');
        }
    });
  });
  $(document).ready(function(){
      var awbNo = $('#awb_number').val();
      if(awbNo !="")
      {
        $('.btn-track').click();
      }
  });
</script>
@endpush
