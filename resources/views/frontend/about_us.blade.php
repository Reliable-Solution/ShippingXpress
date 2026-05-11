@extends('layouts.front_end')

@section('title', 'About Us | Shipping Xpress')

@section('content')
<!-- Hero Section -->
<section class="about-hero" style="padding: 160px 0 100px; background: linear-gradient(135deg, #fefefe 0%, #f7f6f2 100%); position: relative; overflow: hidden;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-2 order-lg-1">
                <span class="about-section-badge">About Shipping Xpress</span>
                <h1 class="about-hero-title">Delivering Success Through <span>Smarter</span> Logistics</h1>
                <p class="about-hero-p">With more than a decade of experience, we worry about the details so you don't have to. When you work with us, you can be sure that your logistics meet every standard of excellence.</p>
                <div class="hero-btn-wrapper">
                    <a href="{{ route('create') }}" class="btn-about-red">Get Started</a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0 order-1 order-lg-2">
                <div class="about-hero-img-wrapper">
                    <img src="{{ asset('img/logo-white.png') }}" alt="About Us">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section style="padding: 25px 0; background: #fff;">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 style="font-size: 3rem; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 800; color: #141413; margin-bottom: 24px;">Our Vision</h2>
                <p style="font-size: 1.25rem; color: #4b5563; line-height: 1.4;">At ShippingXpress, our vision is to redefine the shipping and logistics experience through reliability, innovation, and customer satisfaction. We aim to become a global leader in seamless delivery solutions — ensuring every package reaches its destination safely, on time, and with complete transparency. By integrating smart technology and sustainable practices, we’re shaping the future of modern logistics.</p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section style="padding: 100px 0; background: #f7f6f2;">
    <div class="container">
        <div class="text-center mb-5">
            <span style="color: #ec1842; text-transform: uppercase; font-weight: 700; letter-spacing: 2px; font-size: 14px; margin-bottom: 12px; display: block;">Our DNA</span>
            <h2 style="font-size: 3rem; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 800; color: #141413;">Our Core Values</h2>
        </div>
        <div class="row g-4 core-values-slider">
            <div class="col-md-4">
                <div class="core-value-card">
                    <div class="core-value-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Reliability</h3>
                    <p>We prioritize delivering your packages safely and on time, ensuring that our customers can always trust us for their shipping needs.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="core-value-card">
                    <div class="core-value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Customer-Centric</h3>
                    <p>Our customers are at the heart of everything we do. We listen, understand, and adapt to provide solutions tailored to your requirements.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="core-value-card">
                    <div class="core-value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Innovation</h3>
                    <p>We embrace modern technology and innovative logistics solutions to make shipping faster, smarter, and more efficient.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="core-value-card">
                    <div class="core-value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Integrity</h3>
                    <p>We operate with honesty, transparency, and accountability in every delivery we make.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="core-value-card">
                    <div class="core-value-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3>Teamwork</h3>
                    <p>Our dedicated professionals work together to achieve seamless coordination and success.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="core-value-card">
                    <div class="core-value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>We’re committed to reducing our carbon footprint and building a greener logistics future.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courier Partners Strip -->
<section class="courier-strip">
    <div class="container">
        <div class="courier-intro" data-aos="fade-up">
            <h2>Our Trusted <span>Courier Partners</span></h2>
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

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
                <span class="about-section-badge">Support Center</span>
                <h2 class="faq-title">Frequently Asked <span>Questions</span></h2>
                <p class="faq-subtitle">Get quick answers to the most common questions about our shipping services and logistics solutions.</p>
                
                <div class="faq-cta-box mt-5 d-none d-lg-block">
                    <h4>Need more help?</h4>
                    <p>Our support team is available 24/7 to assist you with any inquiries.</p>
                    <a href="#" class="btn-faq-contact">Contact Support</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="accordion custom-accordion" id="faqAccordion">
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                How can I track my shipment?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Enter your tracking ID on our website or mobile app to see real-time delivery status. We provide end-to-end visibility for every shipment.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Do you provide same-day delivery?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, same-day and next-day delivery options are available in select metro cities. Check availability for your location during the booking process.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What items can I ship?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                From small parcels to large cargo — documents, gifts, products, and more. Please refer to our prohibited items list for restricted goods.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="400">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Can businesses integrate with us?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely. We offer robust API integrations for eCommerce platforms, marketplaces, and ERP systems to automate your logistics workflow.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section style="padding: 40px 0; background: #141413; color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 24px;">Still have any questions?</h2>
        <p style="font-size: 1.2rem; opacity: 0.7; margin-bottom: 40px;">Our support team is here to help you 24/7.</p>
        <a href="#" style="background: #ec1842; color: white; padding: 16px 40px; border-radius: 100px; font-weight: 700; text-decoration: none; display: inline-block;">Contact Us</a>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Slider Dot Spacing and Color */
    /* Mobile-only Slider Styles */
    @media (max-width: 767px) {
        .core-values-slider .slick-slide > div {
            width: 100%;
            display: flex;
        }
    }

    /* Courier Strip Styles from Index */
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
        font-size: 3rem;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 800;
        color: #141413;
        margin-bottom: 16px;
    }
    .courier-intro h2 span { color: #ec1842; }
    .courier-intro p {
        font-size: 1.15rem;
        color: #9a9a94;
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
        height: 150px;
        width: 150px;
        object-fit: contain;
        transition: all 0.4s;
        opacity: 0.9;
    }
    .courier-logo-item:hover img {
        transform: scale(1.1);
        opacity: 1;
    }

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
    }

    /* Core Value Card Styles */
    .core-value-card {
        background: #fff;
        padding: 40px;
        border-radius: 24px;
        height: 100%;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
    }
    .core-value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    }
    .core-value-icon {
        width: 50px;
        height: 50px;
        background: rgba(236, 24, 66, 0.1);
        color: #ec1842;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        font-size: 20px;
        flex-shrink: 0;
    }
    .core-value-card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 16px;
        margin-top: 0;
        color: #141413;
    }
    .core-value-card p {
        color: #6b7280;
        line-height: 1.6;
        margin-bottom: 0;
    }

    @media (max-width: 767px) {
        .core-values-slider .slick-slide {
            padding: 10px;
        }
    }

    @media (min-width: 768px) {
        .core-values-slider .col-md-4 {
            margin-top: 20px;
            margin-bottom: 20px;
        }
    }

    /* FAQ Section Styles */
    .faq-section {
        padding: 60px 0;
        background: #fdfdfd;
    }
    .faq-title {
        font-size: 3.5rem;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 800;
        color: #141413;
        margin-bottom: 20px;
        line-height: 1.1;
    }
    .faq-title span { color: #ec1842; }
    .faq-subtitle {
        font-size: 1.15rem;
        color: #9a9a94;
        line-height: 1.6;
        margin-bottom: 30px;
    }
    .faq-cta-box {
        background: #fff;
        padding: 30px;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    .faq-cta-box h4 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 12px;
        color: #141413;
    }
    .faq-cta-box p {
        color: #9a9a94;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }
    .btn-faq-contact {
        display: inline-block;
        color: #ec1842;
        font-weight: 700;
        text-decoration: none;
        border-bottom: 2px solid #ec1842;
        padding-bottom: 4px;
        transition: all 0.3s ease;
    }
    .btn-faq-contact:hover {
        color: #141413;
        border-color: #141413;
    }
    .custom-accordion .accordion-item {
        border: none;
        margin-bottom: 16px;
        border-radius: 16px !important;
        overflow: hidden;
        background: #fff;
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .custom-accordion .accordion-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        border-color: rgba(236, 24, 66, 0.1);
    }
    .custom-accordion .accordion-button {
        padding: 24px 30px;
        font-size: 1.15rem;
        font-weight: 700;
        color: #141413;
        background: #fff;
        border: none;
        box-shadow: none !important;
    }
    .custom-accordion .accordion-button:not(.collapsed) {
        color: #ec1842;
        background: #fff;
    }
    .custom-accordion .accordion-button::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23141413'%3e%3cpath fill-rule='evenodd' d='M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2z'/%3e%3c/svg%3e") !important;
        background-size: 1.25rem;
        width: 1.25rem;
        height: 1.25rem;
        transition: transform 0.4s ease;
    }
    .custom-accordion .accordion-button:not(.collapsed)::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ec1842'%3e%3cpath fill-rule='evenodd' d='M2 8a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11A.5.5 0 0 1 2 8z'/%3e%3c/svg%3e") !important;
        transform: rotate(180deg);
    }
    .custom-accordion .accordion-body {
        padding: 0 30px 30px;
        font-size: 1.05rem;
        color: #6b7280;
        line-height: 1.7;
    }

    @media (max-width: 767px) {
        .core-values-slider .slick-dots {
            bottom: -40px;
        }
        .core-values-slider .slick-dots li button:before {
            font-size: 12px;
            color: #ec1842;
            opacity: 0.2;
        }
        .core-values-slider .slick-dots li.slick-active button:before {
            color: #ec1842;
            opacity: 1;
        }
        .core-values-slider {
            margin-bottom: 50px;
        }
    }

    .about-section-badge {
        color: #ec1842;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: 14px;
        margin-bottom: 12px;
        display: block;
    }
    .about-hero-title {
        font-size: 4rem;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 800;
        color: #141413;
        line-height: 1.1;
        margin-bottom: 24px;
    }
    .about-hero-p {
        font-size: 1.2rem;
        color: #9a9a94;
        margin-bottom: 40px;
        font-weight: 300;
        line-height: 1.8;
    }
    .btn-about-red {
        background: #ec1842;
        color: white;
        padding: 16px 36px;
        border-radius: 100px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 20px rgba(236, 24, 66, 0.15);
        display: inline-block;
        transition: all 0.3s ease;
    }
    .btn-about-red:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(236, 24, 66, 0.2);
        color: white;
    }
    .about-hero-img-wrapper {
        position: relative;
        background: #141413;
        border-radius: 40px;
        width: 100%;
        max-width: 550px;
        margin: 0 auto;
        padding: 80px 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 40px 80px rgba(0,0,0,0.15);
        border: 1px solid rgba(255,255,255,0.05);
    }
    .about-hero-img-wrapper img {
        max-width: 100%;
        height: auto;
        width: 300px;
        opacity: 0.9;
        filter: brightness(1.1);
    }

    .hero-btn-wrapper {
        display: flex;
        justify-content: center;
        width: 100%;
        margin-top: 20px;
    }
    @media (min-width: 992px) {
        .hero-btn-wrapper {
            justify-content: flex-start;
            margin-top: 0;
        }
    }

    @media (max-width: 992px) {
        .about-hero-title { font-size: 3rem; }
    }

    @media (max-width: 768px) {
        .about-hero {
            padding: 80px 0 60px !important;
        }
        .about-hero-title {
            font-size: 2rem;
            text-align: left;
        }
        .about-hero-p {
            text-align: left;
            font-size: 1.1rem;
        }
        .about-section-badge {
            text-align: left;
        }
        .about-hero-img-wrapper {
            padding: 60px 30px;
            border-radius: 30px;
            margin-bottom: 30px;
        }
        .about-hero-img-wrapper img {
            width: 200px;
        }
        section {
            padding: 20px 0 !important;
        }
        .faq-section {
            padding: 30px 0 !important;
        }
        .faq-title {
            font-size: 2.2rem !important;
        }
        .custom-accordion .accordion-button {
            padding: 18px 20px;
            font-size: 1.1rem;
        }
        .custom-accordion .accordion-body {
            padding: 0 20px 20px;
            font-size: 1rem;
        }
        h2 {
            font-size: 2.2rem !important;
        }
    }
</style>
@endpush

@push('jscripts')
<script>
$(document).ready(function(){
    // Use a function to initialize/destroy slick based on window size
    function handleCoreValuesSlider() {
        var $slider = $('.core-values-slider');
        if (window.innerWidth <= 767) {
            if (!$slider.hasClass('slick-initialized')) {
                $slider.slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    dots: true,
                    arrows: false,
                    infinite: true,
                    pauseOnHover: true
                });
            }
        } else {
            if ($slider.hasClass('slick-initialized')) {
                $slider.slick('unslick');
            }
        }
    }

    // Initial check
    handleCoreValuesSlider();

    // Check on resize
    $(window).on('resize', function() {
        handleCoreValuesSlider();
    });

    // Mobile Logo Carousel Logic
    function initLogoCarousel() {
        if (window.innerWidth <= 768) {
            const logos = document.querySelectorAll('.courier-logos .courier-logo-item');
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
    initLogoCarousel();
});
</script>
@endpush
