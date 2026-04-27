@extends('layouts.front_end')

@section('title', 'Shipping Xpress Network | India\'s Premium Logistics Gateway')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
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
        font-family: 'Inter', sans-serif;
        background-color: var(--off-white);
        color: var(--charcoal);
    }

    h1, h2, h3, h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .red-link { color: var(--primary); text-decoration: none; font-weight: 600; }
    .red-link:hover { color: var(--primary-dark); }

    /* Hero Section */
    .premium-hero {
        padding: 160px 0 100px;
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
        height: 250px;
        background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, transparent 100%);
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
        letter-spacing: 1px;
        margin-bottom: 24px;
        border: 1px solid rgba(236, 24, 66, 0.2);
    }

    .hero-h1 {
        font-size: 4.5rem;
        line-height: 1.1;
        margin-bottom: 24px;
        color: var(--charcoal);
    }

    .hero-h1 span { color: var(--primary); }

    .hero-p {
        font-size: 1.25rem;
        color: var(--mid-grey);
        max-width: 550px;
        margin-bottom: 40px;
        font-weight: 300;
    }

    .main-cta-group { display: flex; gap: 16px; }

    .btn-red {
        background: var(--primary);
        color: white !important;
        padding: 16px 36px;
        border-radius: 100px;
        font-weight: 700;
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
        padding: 16px 36px;
        border: 2px solid rgba(0,0,0,0.1);
        border-radius: 100px;
        font-weight: 700;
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
        padding: 80px 0;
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
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 60px;
        flex-wrap: wrap;
        opacity: 0.7;
        transition: opacity 0.3s;
    }

    .courier-logos:hover { opacity: 1; }

    .courier-logo-item img {
        height: 40px;
        transition: all 0.4s;
        opacity: 0.9;
    }

    .courier-logo-item:hover img {
        transform: scale(1.1);
        opacity: 1;
    }

    /* Benefits Section */
    .benefits-section { padding: 100px 0; }

    .section-label {
        color: var(--primary);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: 14px;
        margin-bottom: 12px;
        display: block;
    }

    .section-title { font-size: 3rem; margin-bottom: 60px; }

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
        padding: 100px 0;
        border-radius: 60px;
        margin: 0 20px;
    }

    .feature-item { margin-bottom: 40px; }
    .feature-num { color: var(--primary); font-size: 18px; font-weight: 700; margin-bottom: 8px; display: block; }
    .feature-item h4 { font-size: 24px; margin-bottom: 12px; }
    .feature-item p { color: rgba(255,255,255,0.6); }

    /* CTA Section */
    .cta-final {
        padding: 100px 0;
        text-align: center;
    }

    .cta-box {
        background: var(--primary);
        padding: 80px;
        border-radius: 50px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .cta-box h2 { font-size: 3.5rem; margin-bottom: 24px; }
    .cta-box p { font-size: 1.25rem; opacity: 0.9; margin-bottom: 40px; }
    .courier-logo-item img {
        width: 150px;
        height: 150px;
        object-fit: contain;
    }

    @media (max-width: 768px) {
        .hero-h1 { font-size: 3rem; }
        .benefit-grid { grid-template-columns: 1fr; }
        .main-cta-group { flex-direction: column; }
        .cta-box { padding: 40px 20px; }
        .cta-box h2 { font-size: 2.5rem; }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="premium-hero">
    <div class="hero-glow"></div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000">
                <span class="hero-badge">📦 Next-Gen Logistics Gateway</span>
                <h1 class="hero-h1">Empowering India's eCommerce <span>Network</span></h1>
                <p class="hero-p">Simplify your end-to-end logistics with our AI-powered multi-courier platform. Trusted by thousands of growing brands.</p>
                <div class="main-cta-group">
                    <a href="{{ config('app.url') }}/register" class="btn-red">Join the Network</a>
                    <a href="#benefits" class="btn-outline-dark">Explore Benefits</a>
                </div>
            </div>
            <!-- <div class="col-lg-6 mt-5 mt-lg-0 text-center" data-aos="zoom-in" data-aos-delay="200">
                <img src="{{ asset('frontend/img/hero_premium.png') }}" alt="ShippingXpress Dashboard" class="img-fluid" style="filter: drop-shadow(0 20px 50px var(--primary-glow));">
            </div> -->
        </div>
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
            <div class="courier-logo-item">
                <img src="{{ asset('img/ekart-logo-png_seeklogo-664179.png') }}" alt="Ekart" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/delhivery-logo-png_seeklogo-356432.png') }}" alt="Delhivery" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/file-5fd13c93-273e-47f7-9e9d-2c24c1c6f3d8.jpg') }}" alt="DTDC" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/Logo.png') }}" alt="Xpressbees" />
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

        <div class="benefit-grid">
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
</section>

<!-- Project Architecture & Features -->
<section class="features-dark">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-label" style="color: var(--primary);">Advanced Architecture</span>
                <h2 class="mb-4 text-white" style="font-size: 2.5rem;">Intelligence That Moves Your <span>Business</span></h2>
                <p class="mb-5" style="color: rgba(255,255,255,0.6);">Shipping Xpress Network is more than just shipping; it's an AI-driven ecosystem designed for the modern merchant.</p>
            </div>
            <div class="col-lg-7">
                <div class="row">
                    <div class="col-md-6 feature-item" data-aos="fade-up" data-aos-delay="100">
                        <span class="feature-num">01</span>
                        <h4>Sense AI</h4>
                        <p>Reduces RTO rates and improves delivery accuracy using verified address autofill and automated IVR confirmation.</p>
                    </div>
                    <div class="col-md-6 feature-item" data-aos="fade-up" data-aos-delay="200">
                        <span class="feature-num">02</span>
                        <h4>Trends Engine</h4>
                        <p>Real-time market intelligence and consumer behavior data to help you stay ahead of logistics trends.</p>
                    </div>
                    <div class="col-md-6 feature-item" data-aos="fade-up" data-aos-delay="300">
                        <span class="feature-num">03</span>
                        <h4>Engage 360</h4>
                        <p>A WhatsApp-centric marketing platform for automated customer communication and post-purchase engagement.</p>
                    </div>
                    <div class="col-md-6 feature-item" data-aos="fade-up" data-aos-delay="400">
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
            <h2>Ready to Scale Your Logistics?</h2>
            <p>Join the Shipping Xpress Network today and experience the difference.</p>
            <div class="d-flex justify-content-center gap-3">
                <!-- <a href="{{ config('app.url') }}/register" class="btn btn-light rounded-pill px-5 py-3 fw-bold btn-lg" style="background-color: #fdfcfcff;color: #000000; border-radius: 50px; width: 200px;">Register Now</a> -->
                <!-- <a href="{{ config('app.url') }}/login" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold btn-lg">Vendor Login</a> -->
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
</script>
@endpush
