@extends('layouts.front_end')

@section('title', 'About Us | Shipping Xpress')

@section('content')
<!-- Hero Section -->
<section class="about-hero" style="padding: 160px 0 100px; background: linear-gradient(135deg, #fefefe 0%, #f7f6f2 100%); position: relative; overflow: hidden;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span style="color: #ec1842; text-transform: uppercase; font-weight: 700; letter-spacing: 2px; font-size: 14px; margin-bottom: 12px; display: block;">About Shipping Xpress</span>
                <h1 style="font-size: 4rem; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #141413; line-height: 1.1; margin-bottom: 24px;">Delivering Success Through <span style="color: #ec1842;">Smarter</span> Logistics</h1>
                <p style="font-size: 1.2rem; color: #9a9a94; margin-bottom: 40px; font-weight: 300; line-height: 1.8;">With more than a decade of experience, we worry about the details so you don't have to. When you work with us, you can be sure that your logistics meet every standard of excellence.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('create') }}" class="btn" style="background: #ec1842; color: white; padding: 16px 36px; border-radius: 100px; font-weight: 700; text-decoration: none; box-shadow: 0 10px 20px rgba(236, 24, 66, 0.15);">Get Started</a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div style="position: relative; display: inline-block;">
                    <!-- Placeholder image or just some abstract design since user said only 4 images from public/img -->
                    <div style="width: 500px; height: 400px; background: #ec1842; border-radius: 30px; opacity: 0.1; position: absolute; top: 20px; right: -20px; z-index: 0;"></div>
                    <div style="width: 500px; height: 400px; background: #141413; border-radius: 30px; position: relative; z-index: 1; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('img/logo-white.png') }}" alt="Logo" style="width: 250px; opacity: 0.8;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section style="padding: 100px 0; background: #fff;">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 style="font-size: 3rem; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #141413; margin-bottom: 24px;">Our Vision</h2>
                <p style="font-size: 1.25rem; color: #4b5563; line-height: 1.8;">At ShippingXpress, our vision is to redefine the shipping and logistics experience through reliability, innovation, and customer satisfaction. We aim to become a global leader in seamless delivery solutions — ensuring every package reaches its destination safely, on time, and with complete transparency. By integrating smart technology and sustainable practices, we’re shaping the future of modern logistics.</p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section style="padding: 100px 0; background: #f7f6f2;">
    <div class="container">
        <div class="text-center mb-5">
            <span style="color: #ec1842; text-transform: uppercase; font-weight: 700; letter-spacing: 2px; font-size: 14px; margin-bottom: 12px; display: block;">Our DNA</span>
            <h2 style="font-size: 3rem; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #141413;">Our Core Values</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4" style="margin-top: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 40px; border-radius: 24px; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: rgba(236, 24, 66, 0.1); color: #ec1842; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 20px;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Reliability</h3>
                    <p style="color: #6b7280; line-height: 1.6;">We prioritize delivering your packages safely and on time, ensuring that our customers can always trust us for their shipping needs.</p>
                </div>
            </div>

            <div class="col-md-4" style="margin-top: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 40px; border-radius: 24px; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: rgba(236, 24, 66, 0.1); color: #ec1842; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 20px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Customer-Centric</h3>
                    <p style="color: #6b7280; line-height: 1.6;">Our customers are at the heart of everything we do. We listen, understand, and adapt to provide solutions tailored to your requirements.</p>
                </div>
            </div>
            <div class="col-md-4" style="margin-top: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 40px; border-radius: 24px; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: rgba(236, 24, 66, 0.1); color: #ec1842; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 20px;">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Innovation</h3>
                    <p style="color: #6b7280; line-height: 1.6;">We embrace modern technology and innovative logistics solutions to make shipping faster, smarter, and more efficient.</p>
                </div>
            </div>
            <div class="col-md-4" style="margin-top: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 40px; border-radius: 24px; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: rgba(236, 24, 66, 0.1); color: #ec1842; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 20px;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Integrity</h3>
                    <p style="color: #6b7280; line-height: 1.6;">We operate with honesty, transparency, and accountability in every delivery we make.</p>
                </div>
            </div>
            <div class="col-md-4" style="margin-top: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 40px; border-radius: 24px; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: rgba(236, 24, 66, 0.1); color: #ec1842; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 20px;">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Teamwork</h3>
                    <p style="color: #6b7280; line-height: 1.6;">Our dedicated professionals work together to achieve seamless coordination and success.</p>
                </div>
            </div>
            <div class="col-md-4" style="margin-top: 20px; margin-bottom: 20px;">
                <div style="background: #fff; padding: 40px; border-radius: 24px; height: 100%; border: 1px solid rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: rgba(236, 24, 66, 0.1); color: #ec1842; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 20px;">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Sustainability</h3>
                    <p style="color: #6b7280; line-height: 1.6;">We’re committed to reducing our carbon footprint and building a greener logistics future.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courier Partners Strip -->
<section style="background: white; padding: 80px 0; border-bottom: 1px solid rgba(0,0,0,0.05);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 2.2rem; color: #141413;">Our Trusted <span style="color: #ec1842;">Courier Partners</span></h2>
        </div>
        <div style="display: flex; justify-content: center; align-items: center; gap: 60px; flex-wrap: wrap; opacity: 0.7;">
            <div class="courier-logo-item">
                <img src="{{ asset('img/ekart-logo-png_seeklogo-664179.png') }}" alt="Ekart" style="height: 150px; transition: all 0.4s;" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/delhivery-logo-png_seeklogo-356432.png') }}" alt="Delhivery" style="height: 150px; transition: all 0.4s;" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/file-5fd13c93-273e-47f7-9e9d-2c24c1c6f3d8.jpg') }}" alt="DTDC" style="height: 50px; transition: all 0.4s;" />
            </div>
            <div class="courier-logo-item">
                <img src="{{ asset('img/Logo.png') }}" alt="Xpressbees" style="height: 50px; transition: all 0.4s;" />
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section style="padding: 100px 0; background: #f7f6f2;">
    <div class="container">
        <div class="text-center mb-5">
            <span style="color: #ec1842; text-transform: uppercase; font-weight: 700; letter-spacing: 2px; font-size: 24px; margin-bottom: 12px; display: block;">FAQ</span>
            <h2 style="font-size: 3rem; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #141413;">Common Questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion custom-accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                How can I track my shipment?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Enter your tracking ID on our website or mobile app to see real-time delivery status.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Do you provide same-day delivery?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, same-day and next-day delivery options are available in select cities.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What items can I ship?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                From small parcels to large cargo — documents, gifts, products, and more (except restricted goods).
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Can businesses integrate with Shipping Express?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely. We offer API integration for eCommerce and ERP systems for seamless shipping automation.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section style="padding: 80px 0; background: #141413; color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 24px;">Still have any questions?</h2>
        <p style="font-size: 1.2rem; opacity: 0.7; margin-bottom: 40px;">Our support team is here to help you 24/7.</p>
        <a href="#" style="background: #ec1842; color: white; padding: 16px 40px; border-radius: 100px; font-weight: 700; text-decoration: none; display: inline-block;">Contact Us</a>
    </div>
</section>
@endsection

@push('styles')
<style>
    .custom-accordion .accordion-item {
        background-color: #fff;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 16px !important;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .custom-accordion .accordion-item:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    .custom-accordion .accordion-button {
        background-color: #fff;
        color: #141413;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 24px;
        box-shadow: none !important;
        border: none !important;
        outline: none !important;
    }
    .custom-accordion .accordion-button:not(.collapsed) {
        color: #ec1842;
        background-color: #fff;
        box-shadow: none !important;
    }
    .custom-accordion .accordion-body {
        padding: 0 24px 24px;
        color: #6b7280;
        line-height: 1.7;
    }
    .courier-logo-item:hover img {
        transform: scale(1.1);
        opacity: 1;
    }
</style>
@endpush
