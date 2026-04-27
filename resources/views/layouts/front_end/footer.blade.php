<style>
    .site-footer-premium {
        background-color: #000000;
        color: #ffffff;
        padding: 80px 0 40px;
        font-family: 'Inter', sans-serif;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1.2fr 1.5fr;
        gap: 40px;
    }

    .footer-col h3.footer-title {
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
        text-transform: none;
    }

    .footer-divider {
        width: 40px;
        height: 10px;
        background-image: url("{{ asset('img/footer-divider.png') }}");
        background-size: contain;
        background-repeat: no-repeat;
        background-position: left;
        margin-bottom: 25px;
    }

    .footer-logo {
        height: 60px;
        width: auto;
        margin-bottom: 25px;
    }

    .footer-about {
        color: #cccccc;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .footer-socials {
        display: flex;
        gap: 12px;
    }

    .social-icon {
        width: 36px;
        height: 36px;
        background-color: #ec1842;
        color: #ffffff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: transform 0.3s ease;
    }

    .social-icon:hover {
        transform: translateY(-3px);
        background-color: #d1123a;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 15px;
    }

    .footer-links li a {
        color: #cccccc;
        text-decoration: none;
        font-size: 15px;
        transition: color 0.3s ease;
    }

    .footer-links li a:hover {
        color: #ec1842;
    }

    .footer-contact {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .contact-item {
        display: flex;
        gap: 15px;
        align-items: flex-start;
    }

    .contact-icon {
        width: 40px;
        height: 40px;
        background-color: #ec1842;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        flex-shrink: 0;
        font-size: 16px;
    }

    .contact-item p {
        margin: 0;
        color: #cccccc;
        font-size: 14px;
        line-height: 1.5;
    }

    .footer-bottom {
        margin-top: 60px;
        padding-top: 25px;
        border-top: 1px solid rgba(255,255,255,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .copyright {
        color: #888888;
        font-size: 13px;
    }

    @media (max-width: 992px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .footer-grid {
            grid-template-columns: 1fr;
        }
        .footer-bottom {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
</style>

<footer class="site-footer-premium">
    <div class="container">
        <div class="footer-grid">
            <!-- Section 1: Logo & About -->
            <div class="footer-col">
                <img src="{{ asset('img/21.png') }}" alt="Shipping Xpress" class="footer-logo">
                <p class="footer-about">Shippingxpress is dedicated to providing reliable and efficient shipping and logistics solutions. Our mission is to deliver your packages safely and on time, every time.</p>
                <div class="footer-socials">
                    <a href="" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Section 2: Useful Link -->
            <div class="footer-col">
                <h3 class="footer-title">Useful Link</h3>
                <div class="footer-divider"></div>
                <ul class="footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="{{ route('about-us') }}">About Us</a></li>
                    <li><a href="{{ route('contact-us') }}">Contact Us</a></li>
                </ul>
            </div>

            <!-- Section 3: Our policies -->
            <div class="footer-col">
                <h3 class="footer-title">Our policies</h3>
                <div class="footer-divider"></div>
                <ul class="footer-links">
                    <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms-conditions') }}">Terms and Conditions</a></li>
                    <li><a href="{{ route('cancellation-refund') }}">Cancellation and Refund</a></li>
                    <li><a href="{{ route('shipping-delivery') }}">Shipping and Delivery</a></li>
                </ul>
            </div>

            <!-- Section 4: Contact info -->
            <div class="footer-col">
                <h3 class="footer-title">Contact info</h3>
                <div class="footer-divider"></div>
                <div class="footer-contact">
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <p>THIRD FLOOR, 4824 A PAIKI 3RD FLOOR OFFICE 310, BELGIUM TOWER, RING ROAD, BEGUMPURA, Surat, Surat, Gujarat, 395003</p>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                        <p>+91 9316809586</p>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <p>inquiry@shippingxpress.in</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright">
                &copy; {{ date('Y') }} Shipping Xpress. All rights reserved.
            </div>
            <div class="footer-links-bottom">
                <!-- Additional links if needed -->
            </div>
        </div>
    </div>
</footer>
