@extends('layouts.front_end')

@push('styles')
<style>
    .contact-info-card {
        background: white;
        padding: 50px 40px;
        border-radius: 30px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        transition: transform 0.3s ease;
    }
    .contact-info-card:hover {
        transform: translateY(-5px);
    }
    .contact-icon-wrapper {
        width: 70px;
        height: 70px;
        background: rgba(236, 24, 66, 0.1);
        color: #ec1842;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 28px;
    }
    .contact-info-card h3 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #141413;
        margin-bottom: 15px;
    }
    .contact-info-card p {
        color: #6b7280;
        line-height: 1.6;
        margin-bottom: 25px;
    }
    .contact-link {
        color: #ec1842;
        font-weight: 700;
        text-decoration: none;
        font-size: 1.1rem;
    }

    @media (max-width: 767px) {
        .contact-info-slider .slick-slide {
            padding: 15px;
        }
        .contact-info-card {
            padding: 40px 20px;
        }
    }
</style>
@endpush

@section('title', 'Contact Us | Shipping Xpress')

@section('content')
<!-- Hero Section -->
<section class="contact-hero" style="padding: 130px 0 25px; background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%); position: relative; overflow: hidden; color: #000000;">
    <div class="container text-center">
        <span style="color: #ec1842; text-transform: uppercase; font-weight: 700; letter-spacing: 2px; font-size: 14px; margin-bottom: 12px; display: block;">Get In Touch</span>
        <h1 style="font-size: 4rem; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 800; line-height: 1.1; margin-bottom: 24px;">We're Here to <span style="color: #ec1842;">Help</span></h1>
        <p style="font-size: 1.2rem; opacity: 0.7; max-width: 700px;  font-weight: 300; line-height: 1.8;">Have questions about our services or need assistance with your shipments? Reach out to our dedicated team of logistics experts.</p>
    </div>
</section>

<!-- Contact Info Cards -->
<section style="padding: 25px 0; background: #fff; position: relative; z-index: 10;">
    <div class="container">
        <div class="row g-4 justify-content-center contact-info-slider">
            <!-- Email Card -->
            <div class="col-md-4">
                <div class="contact-info-card">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <p>Drop us an email and you'll receive a reply within 24 hours.</p>
                    <a href="mailto:inquiry@shippingxpress.in" class="contact-link">inquiry@shippingxpress.in</a>
                </div>
            </div>

            <!-- Phone Card -->
            <div class="col-md-4">
                <div class="contact-info-card">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3>Call Us</h3>
                    <p>Available Monday–Friday from 9 am to 5 pm.</p>
                    <a href="tel:+919316809586" class="contact-link">+91 93168 09586</a>
                </div>
            </div>

            <!-- Office Card -->
            <div class="col-md-4">
                <div class="contact-info-card">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Us</h3>
                    <p>Our headquarters are located in the heart of Surat.</p>
                    <p style="color: #141413; font-weight: 600; font-size: 0.95rem;">Belgium Tower, Ring Road, Begumpura, Surat, Gujarat 395003</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Info Section -->
<section style="padding: 40px 0; background: #f7f6f2;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 style="font-size: 2.5rem; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 800; color: #141413; margin-bottom: 24px;">Support Hours</h2>
                <p style="font-size: 1.1rem; color: #6b7280; line-height: 1.8; margin-bottom: 30px;">We believe in providing timely support to our partners and customers. Our customer service representatives are available during the following hours:</p>
                
                <div style="background: white; padding: 30px; border-radius: 20px; margin-bottom: 30px;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 15px; border-bottom: 1px solid rgba(0,0,0,0.05);">
                        <span style="font-weight: 700;">Monday - Friday</span>
                        <span style="color: #ec1842; font-weight: 700;">9:00 AM - 5:00 PM</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid rgba(0,0,0,0.05);">
                        <span style="font-weight: 700;">Saturday</span>
                        <span style="color: #9a9a94;">Closed</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-top: 15px;">
                        <span style="font-weight: 700;">Sunday</span>
                        <span style="color: #9a9a94;">Closed</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 mt-5 mt-lg-0">
                <div style="background: #141413; padding: 50px; border-radius: 40px; color: white;">
                    <h3 style="font-size: 2rem; font-weight: 800; margin-bottom: 20px;">Why Contact Us?</h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 20px; display: flex; gap: 15px;">
                            <i class="fas fa-check-circle" style="color: #ec1842; margin-top: 5px;"></i>
                            <span>Inquiry about bulk shipping rates</span>
                        </li>
                        <li style="margin-bottom: 20px; display: flex; gap: 15px;">
                            <i class="fas fa-check-circle" style="color: #ec1842; margin-top: 5px;"></i>
                            <span>Technical support for API integration</span>
                        </li>
                        <li style="margin-bottom: 20px; display: flex; gap: 15px;">
                            <i class="fas fa-check-circle" style="color: #ec1842; margin-top: 5px;"></i>
                            <span>Tracking assistance for urgent orders</span>
                        </li>
                        <li style="display: flex; gap: 15px;">
                            <i class="fas fa-check-circle" style="color: #ec1842; margin-top: 5px;"></i>
                            <span>Partnering and business opportunities</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@push('jscripts')
<script>
$(document).ready(function(){
    function handleContactSlider() {
        var $slider = $('.contact-info-slider');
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

    handleContactSlider();

    $(window).on('resize', function() {
        handleContactSlider();
    });
});
</script>
@endpush
@endsection
