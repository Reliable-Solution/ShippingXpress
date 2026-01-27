@extends('layouts.front_end')

@section('title', config('app.name'))

@section('content')
    <div class="stickyfirstSection lightbg">
        <section class="section mainBanner">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="bannerSlider">
                            <div class="singleBannerSlider">
                                <div class="row">
                                    <div class="col-12 col-md-7">
                                        <div class="contentWrapper">
                                            <h1 class="color-141413 mb-24">
                                            Shipping Xpress Network, <br /> Your Partner for eCommerce Empowerment
                                            </h1>
                                            <p class="mb-24 text-wrap-nowrap-mob">
                                                From shipping to scaling, we grow your eCommerce brand end-to-end.
                                            </p>
                                            {{-- <a href="javascript:void(0);" target="_blank" class="blueBtn">Sign Up for Free
                                              <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                              <path
                                                  d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                                  fill="white"
                                              />
                                                </svg>
                                            </a> --}}
                                        </div>
                                    </div>
                                </div>

                                <div class="imageWrapper">
                                    {{-- <picture>
                                        <source media="(min-width: 768px)" srcset="frontend/img/image_6_new.webp" id="bannerCurvedImage" />
                                        <img src="frontend/img/mweb-1.webp" alt="img" data-no-lazy="1" />
                                    </picture> --}}
                                    <img src="" />
                                </div>
                            </div>

                            <div class="singleBannerSlider">
                                <div class="row">
                                    <div class="col-12 col-md-7">
                                        <div class="contentWrapper">
                                            <h1 class="color-141413 mb-24">
                                                                                    Redefining Domestic Shipping-Seamless in <br />
                                        Every Way
                                                                                </h1>
                                            <p class="mb-24 text-wrap-nowrap-mob">
                                                Go big with growth, we'll handle nationwide shipping—anywhere, anytime.
                                            </p>
                                            <a href="javascript:void(0);" target="_blank" class="blueBtn">
                                        Sign Up for Free
                                        <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                                fill="white"
                                            />
                                        </svg>
                                    </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="imageWrapper">
                                    <picture>
                                        <source media="(min-width: 768px)" srcset="frontend/img/banner_3_scaled_new.webp" id="bannerCurvedImage" />
                                        <img src="frontend/img/mweb-2.webp" alt="img" data-no-lazy="1" />
                                    </picture>
                                </div>
                            </div>

                            <div class="singleBannerSlider">
                                <div class="row">
                                    <div class="col-12 col-md-7">
                                        <div class="contentWrapper">
                                            <h1 class="color-141413 mb-24">
                                                                                    Cross Border <br />
                                        Commerce-Fulfill Your Global Aspirations
                                                                                </h1>
                                            <p class="mb-24 text-wrap-nowrap-mob">
                                                ShipX, CargoX, LaunchX, our services suite to enable your go-global goals.
                                            </p>
                                            <a href="javascript:void(0);" target="_blank" class="blueBtn">
                                        Sign Up for Free
                                        <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                                fill="white"
                                            />
                                        </svg>
                                    </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="imageWrapper">
                                    <picture>
                                        <source media="(min-width: 768px)" srcset="frontend/img/banner_3_new.webp" id="bannerCurvedImage" />
                                        <img src="frontend/img/mweb-3-1.webp" alt="img" data-no-lazy="1" />
                                    </picture>
                                </div>
                            </div>

                            <div class="singleBannerSlider">
                                <div class="row">
                                    <div class="col-12 col-md-7">
                                        <div class="contentWrapper">
                                            <h1 class="color-141413 mb-24 brShow">
                                                                                    AI Powered <br />
                                        Solutions for Marketing Growth
                                                                                </h1>
                                            <p class="mb-24 text-wrap-nowrap-mob">
                                                Checkout, Promise, & Engage 360 - tech enablement for immersive shopping.
                                            </p>
                                            <a href="javascript:void(0);" target="_blank" class="blueBtn">
                                        Sign Up for Free
                                        <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                                fill="white"
                                            />
                                        </svg>
                                    </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="imageWrapper">
                                    <picture>
                                        <source media="(min-width: 768px)" srcset="frontend/img/banner_4_new.webp" id="bannerCurvedImage" />
                                        <img src="frontend/img/mweb-3.webp" alt="img" data-no-lazy="1" />
                                    </picture>
                                </div>
                            </div>

                            <div class="singleBannerSlider">
                                <div class="row">
                                    <div class="col-12 col-md-7">
                                        <div class="contentWrapper">
                                            <h1 class="color-141413 mb-24">
                                                                                    Financial Services, Supporting Your Ambitions <br />
                                        at Every Step
                                                                                </h1>
                                            <p class="mb-24 text-wrap-nowrap-mob">
                                                Build your business' financial strength with Capital.
                                            </p>
                                            <a href="javascript:void(0);" target="_blank" class="blueBtn">
                                        Sign Up for Free
                                        <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                                fill="white"
                                            />
                                        </svg>
                                    </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="imageWrapper">
                                    <picture>
                                        <source media="(min-width: 768px)" srcset="frontend/img/banner_5_new.webp" id="bannerCurvedImage" />
                                        <img src="frontend/img/mweb-5.webp" alt="img" data-no-lazy="1" />
                                    </picture>
                                </div>
                            </div>
                        </div>

                        <div class="sliderArrow">
                            <a href="javascript:void(0);" class="leftArrow">
                                <svg>
                                    <use xlink:href="sprite.svg#icon-arrow-left"></use>
                                </svg>
                            </a>
                            <div class="slick-dots-container"></div>

                            <a href="javascript:void(0);" class="rightArrow">
                                <svg>
                                    <use xlink:href="sprite.svg#icon-arrow-right"></use>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero__bg">
            <canvas></canvas>
        </div>
    </section>

    <section class="section darkBg devloperSection aiSection">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper">
                        <h2 class="textWhite" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                      <span class="color-E3FF65"> AI </span> Powered  <br />
                    Innovations

                </h2>
                    </div>
                </div>
                <div class="col-12">
                    <div class="twoCardWrapper mt-40 mt-m-24">
                        <div class="singleCard" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="mb-16">
                            Sense
                        </h3>
                                <p>
                                    Our advanced AI-driven API refines field operations, reduces Return to Origin (RTO) rates, and improves delivery accuracy with verified addresses and autofill checkout. With precise, automated data integration, we enhance customer experience, reduce cart
                                    abandonment, and streamline the shopping process.
                                    <a class="linkA" href="javascript:void(0);">Know more <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                            </a>
                                </p>
                            </div>
                            <div class="imageWrapper">
                                <picture>
                                    <source media="(min-width: 768px)" srcset="frontend/img/ai-1.webp" id="bannerCurvedImage" />
                                    <img src="frontend/img/Sense.webp" alt="img" data-no-lazy="1" />
                                </picture>
                            </div>
                        </div>

                        <div class="singleCard" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="mb-16">
                            Trends
                        </h3>
                                <p>
                                    Successful eCommerce businesses need in-depth insights into market intelligence, industry trends, and consumer behaviour to stay ahead of the curve. Our AI-powered platform, TRENDS, offers market data tailored to your specific filtering criteria. Harness
                                    its power to drive business growth and outperform the competition.
                                    <a class="linkA" href="javascript:void(0);">Know more <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                            </a>
                                </p>
                            </div>
                            <div class="imageWrapper">
                                <picture>
                                    <source media="(min-width: 768px)" srcset="frontend/img/ai-2.webp" id="bannerCurvedImage" />
                                    <img src="frontend/img/ai-mob-1.webp" alt="img" data-no-lazy="1" />
                                </picture>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section lightbg demoSection" id="productDemos">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper textCenter mobleft">
                        <h2 class="color-141413" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                                            Experience Shipping Xpress Network Products <br />
                    Through Live Demos
                                        </h2>
                    </div>
                    <div class="mainTabWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <div class="singleTabWrapper">
                            <div class="contentWrapper">
                                <p class="fs-16 fs-m-14 lh-24 m0">Engage 360</p>
                            </div>
                        </div>
                        <div class="singleTabWrapper fillColor">
                            <div class="contentWrapper">
                                <p class="fs-16 fs-m-14 lh-24 m0">Shipping</p>
                            </div>
                        </div>
                        <div class="singleTabWrapper">
                            <div class="contentWrapper">
                                <p class="fs-16 fs-m-14 lh-24 m0">Checkout</p>
                            </div>
                        </div>
                    </div>
                    <div class="sliderCardWrapperBigCard mt-60">
                        <div class="singleBigCardWrapper">
                            <div class="contentWrapper">
                                <h3 class="color-141413 TWKLausanne fs-32 fs-m-28 lh-40 mb-16">Engage 360</h3>
                                <p class="color-5A5A5A mb-32">
                                    Strengthen your marketing impact with our AI-powered, WhatsApp-focused tool: an automated, data-driven, and fully customizable solution that enhances customer communications for improved engagement and higher sales. Watch the demo to see it in action.
                                </p>
                                <a href="javascript:void(0);" target="_blank" class="blueBtn">
                            Live Demo
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                            </div>
                            <div class="imageWrapper greenBg hideMob">
                                <img width="3856" height="3198" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%203856%203198'%3E%3C/svg%3E" data-lazy-src="frontend/img/desktop_new.webp" />
                                <noscript><img width="3856" height="3198" src="frontend/img/desktop_new.webp" /></noscript>
                            </div>
                            <div class="imageWrapper hideDesk">
                                <img width="1560" height="1712" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201560%201712'%3E%3C/svg%3E" data-lazy-src="frontend/img/Engage-popup-2.webp" />
                                <noscript><img width="1560" height="1712" src="frontend/img/Engage-popup-2.webp" /></noscript>
                            </div>
                        </div>
                        <div class="singleBigCardWrapper">
                            <div class="contentWrapper">
                                <h3 class="color-141413 TWKLausanne fs-32 fs-m-28 lh-40 mb-16">Shipping</h3>
                                <p class="color-5A5A5A mb-32">
                                    Explore our detailed demo to see how our comprehensive shipping services and solutions can streamline and elevate your logistics operations. We serve 19,000+ unique pin codes nationwide and reach over 220 countries and territories globally, helping you
                                    scale exponentially.
                                </p>
                                <a href="javascript:void(0);" class="blueBtn">
                            Live Demo
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                            </div>
                            <div class="imageWrapper orangeBg hideMob">
                                <img width="2052" height="1792" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%202052%201792'%3E%3C/svg%3E" data-lazy-src="frontend/img/demo_img_v_3_new.webp" />
                                <noscript><img width="2052" height="1792" src="frontend/img/demo_img_v_3_new.webp" /></noscript>
                            </div>
                            <div class="imageWrapper hideDesk">
                                <img width="780" height="856" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20780%20856'%3E%3C/svg%3E" data-lazy-src="frontend/img/demo-6.webp" />
                                <noscript><img width="780" height="856" src="frontend/img/demo-6.webp" /></noscript>
                            </div>
                        </div>
                        <div class="singleBigCardWrapper">
                            <div class="contentWrapper">
                                <h3 class="color-141413 TWKLausanne fs-32 fs-m-28 lh-40 mb-16">Checkout</h3>
                                <p class="color-5A5A5A mb-32">
                                    Elevate your customers' shopping experience with our one-click, smooth checkout solution. Designed to reduce checkout time to under 40 seconds, it significantly reduces cart abandonment rate and elevates the online shopping experience. Watch the demo
                                    to know better.
                                </p>
                                <a href="javascript:void(0);" target="_blank" class="blueBtn">
                            Live Demo
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                            </div>
                            <div class="imageWrapper purpelBg hideMob">
                                <img width="2052" height="1792" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%202052%201792'%3E%3C/svg%3E" data-lazy-src="frontend/img/demo_img_v_1_new.webp" />
                                <noscript><img width="2052" height="1792" src="frontend/img/demo_img_v_1_new.webp" /></noscript>
                            </div>
                            <div class="imageWrapper hideDesk">
                                <img width="780" height="856" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20780%20856'%3E%3C/svg%3E" data-lazy-src="frontend/img/demo-4.webp" />
                                <noscript><img width="780" height="856" src="frontend/img/demo-4.webp" /></noscript>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section darkBg devloperSection">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper">
                        <h2 class="textWhite" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Engineered for <br />
                    <span class="color-E3FF65"> Developers</span>
                </h2>
                        <p class="m0 color-C9C6C6" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">Our advanced integrations consolidate business operations, making them smoother and more efficient.</p>
                    </div>
                    <div class="threeGridCardWithIcon">
                        <div class="singleCarWithIcon" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-E3FF65"><img width="30" height="36" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2030%2036'%3E%3C/svg%3E" data-lazy-src="frontend/img/devIcon.svg" /><noscript><img width="30" height="36" src="frontend/img/devIcon.svg" /></noscript> Integrations</h3>
                                <p class="m0 color-C9C6C6">
                                    Discover a wide range of SDKs, plugins,
                                    <br /> and server integration options
                                </p>
                                <a href="javascript:void(0);" target="_blank" class="whiteLinkBtn">
                            Access documentation
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                            </div>
                        </div>
                        <div class="singleCarWithIcon" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-E3FF65"><img width="30" height="36" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2030%2036'%3E%3C/svg%3E" data-lazy-src="frontend/img/devIcon.svg" /><noscript><img width="30" height="36" src="frontend/img/devIcon.svg" /></noscript> API reference</h3>
                                <p class="m0 color-C9C6C6">
                                    In-depth resources to help you create
                                    <br /> seamless and powerful solutions
                                </p>
                                <a href="javascript:void(0);" target="_blank" class="whiteLinkBtn">
                            Access documentation
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                            </div>
                        </div>
                        <div class="singleCarWithIcon" data-aos="fade-up" data-aos-duration="1200" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-E3FF65"><img width="30" height="36" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2030%2036'%3E%3C/svg%3E" data-lazy-src="frontend/img/devIcon.svg" /><noscript><img width="30" height="36" src="frontend/img/devIcon.svg" /></noscript> Webhooks</h3>
                                <p class="m0 color-C9C6C6">
                                    Stay updated with real-time alerts for
                                    <br /> all activities and events
                                </p>
                                <a href="javascript:void(0);" target="_blank" class="whiteLinkBtn">
                            Access documentation
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.51939 0.182509C9.45539 0.239868 9.40459 0.308109 9.36992 0.383297C9.33525 0.458485 9.3174 0.539131 9.3174 0.620583C9.3174 0.702035 9.33525 0.782681 9.36992 0.857868C9.40459 0.933056 9.45539 1.0013 9.51939 1.05866L12.6607 3.89688H0.682883C0.501771 3.89688 0.328078 3.96188 0.200012 4.0776C0.0719466 4.19331 0 4.35024 0 4.51388C0 4.67752 0.0719466 4.83446 0.200012 4.95017C0.328078 5.06588 0.501771 5.13089 0.682883 5.13089H12.647L9.51939 7.9506C9.39221 8.06621 9.32082 8.22259 9.32082 8.38559C9.32082 8.5486 9.39221 8.70498 9.51939 8.82058C9.64734 8.9355 9.82042 9 10.0008 9C10.1812 9 10.3543 8.9355 10.4823 8.82058L14.8254 4.89643C14.8839 4.84575 14.9304 4.78492 14.9621 4.71759C14.9939 4.65026 15.0103 4.57782 15.0103 4.50463C15.0103 4.43143 14.9939 4.359 14.9621 4.29167C14.9304 4.22434 14.8839 4.16351 14.8254 4.11283L10.4891 0.182509C10.4256 0.124678 10.3501 0.0787766 10.2669 0.0474521C10.1836 0.0161276 10.0944 0 10.0042 0C9.91409 0 9.82484 0.0161276 9.74162 0.0474521C9.65841 0.0787766 9.58288 0.124678 9.51939 0.182509Z"
                                    fill="white"
                                />
                            </svg>
                        </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-40 pb-40 greenBg pt-m-24 pb-m-24">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="logoContainer">
                        <ul class="logoWrapperInBox3">
                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> GenAI</div>
                            </li>

                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> NODE JS</div>
                            </li>

                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> PHP</div>
                            </li>

                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> Tools</div>
                            </li>

                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> React</div>
                            </li>

                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> Laravel</div>
                            </li>

                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> Angular</div>
                            </li>
                            <li>
                                <div class="techWrapper ManropeMed"><img width="15" height="15" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2015%2015'%3E%3C/svg%3E" data-lazy-src="frontend/img/starIcon.svg"
                                    />
                                    <noscript><img width="15" height="15" src="frontend/img/starIcon.svg" /></noscript> Plugins</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section lightbg numSection">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="alignItemsCenter contentWrapper flex greyBg justifyContentSpaceBetween">
                        <h2 class="color-141413" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Our Core
                      Strengths
                </h2>

                        <div class="desktopShow sliderArrow">
                            <a href="javascript:void(0);" class="leftArrow">
                                <svg>
                                    <use xlink:href="sprite.svg#icon-arrow-left"></use>
                                </svg>
                            </a>

                            <a href="javascript:void(0);" class="rightArrow">
                                <svg>
                                    <use xlink:href="sprite.svg#icon-arrow-right"></use>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="numSliderWrapper mt-40 mt-m-24">
                        <div class="singleSlider contentWrapper">
                            <h3 class="fs-32 TWKLausanne color-141413">
                        <strong>1.5 Lakh </strong> Businesses/ <br />
                        Sellers Annually
                    </h3>
                            <img width="1248" height="1048" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201248%201048'%3E%3C/svg%3E" data-lazy-src="frontend/img/values_diff_1_new.webp" />
                            <noscript><img width="1248" height="1048" src="frontend/img/values_diff_1_new.webp" /></noscript>
                        </div>

                        <div class="singleSlider contentWrapper">
                            <h3 class="fs-32 TWKLausanne color-141413">
                        <strong>19,000+ </strong> Unique <br />
                        Pin codes Nationwide
                    </h3>
                            <img width="712" height="610" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20712%20610'%3E%3C/svg%3E" data-lazy-src="frontend/img/Group-268305-1.png" />
                            <noscript><img width="712" height="610" src="frontend/img/Group-268305-1.png" /></noscript>
                        </div>

                        <div class="singleSlider contentWrapper">
                            <h3 class="fs-32 TWKLausanne color-141413">
                        <strong>220+ </strong> Countries <br />
                        and Territories Globally
                    </h3>
                            <img width="1296" height="1052" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201296%201052'%3E%3C/svg%3E" data-lazy-src="frontend/img/220-CountiresGlobe.png" />
                            <noscript><img width="1296" height="1052" src="frontend/img/220-CountiresGlobe.png" /></noscript>
                        </div>

                        <div class="singleSlider contentWrapper">
                            <h3 class="fs-32 TWKLausanne color-141413">
                        <strong>25+ </strong> Courier <br />
                        Partners
                    </h3>
                            <img width="1534" height="1204" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201534%201204'%3E%3C/svg%3E" data-lazy-src="frontend/img/courierImg.webp" />
                            <noscript><img width="1534" height="1204" src="frontend/img/courierImg.webp" /></noscript>
                        </div>

                        <div class="singleSlider contentWrapper">
                            <h3 class="fs-32 TWKLausanne color-141413">
                        <strong>220+ </strong> Digital <br />
                        Channel Integrations
                    </h3>
                            <img width="1537" height="1315" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201537%201315'%3E%3C/svg%3E" data-lazy-src="frontend/img/Integration_1_new.webp" />
                            <noscript><img width="1537" height="1315" src="frontend/img/Integration_1_new.webp" /></noscript>
                        </div>

                        <div class="singleSlider contentWrapper">
                            <h3 class="fs-32 TWKLausanne color-141413">
                        <strong>10 Lakh+</strong> Transactions <br />
                        Enabled Daily
                    </h3>
                            <img width="1272" height="1048" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201272%201048'%3E%3C/svg%3E" data-lazy-src="frontend/img/values-diff-3.png" />
                            <noscript><img width="1272" height="1048" src="frontend/img/values-diff-3.png" /></noscript>
                        </div>
                    </div>

                    <div class="sliderArrow">
                        <a href="javascript:void(0);" class="leftArrow">
                            <svg>
                                <use xlink:href="sprite.svg#icon-arrow-left"></use>
                            </svg>
                        </a>
                        <div class="slick-dots-container"></div>

                        <a href="javascript:void(0);" class="rightArrow">
                            <svg>
                                <use xlink:href="sprite.svg#icon-arrow-right"></use>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section gridSection lightbg pt-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper">
                        <h2 class="color-141413" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Which Businesses Can Benefit <br />
                    from Shipping Xpress Network?
                </h2>
                        <p class="m0 color-141413 hidden_mobile" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">If your business resonates with any of the below, the answer is a definite 'YES'!</p>
                    </div>

                    <div class="gridMainWrapper">
                        <div class="singleGridCard orangeGradientBg" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-141413 mb-16">SMB Online retailers</h3>
                                <p class="m0 color-50504C">D2C brands, traders & drop shippers selling through their own website</p>
                                <div class="productUse">
                                    <p class="m0 fs-16 lh-20 color-141413 ManropeMed">Products used frequently</p>
                                    <div class="prodBtnWrapper">
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Shipping <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> ShipX <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Checkout <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>

                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Engage360 <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                    </div>
                                </div>
                                <div class="statsWrapper">
                                    <div class="singleStatsWrapper">
                                        <p>Conversion increase of upto</p>
                                        <h4 class="color-141413 ManropeMed">20%</h4>
                                    </div>
                                    <div class="singleStatsWrapper">
                                        <p>Shipping cost reduction by</p>
                                        <h4 class="color-141413 ManropeMed">10-12%</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="imageWrapper">
                                <picture>
                                    <source media="(min-width: 768px)" srcset="frontend/img/cards_4_new.webp" id="bannerCurvedImage" />
                                    <img src="frontend/img/mob-card-2.webp" alt="img" data-no-lazy="1" />
                                </picture>
                            </div>
                        </div>
                        <div class="singleGridCard greenGradientBg" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-141413 mb-16">Social sellers</h3>
                                <p class="m0 color-50504C">Entrepreneurs selling on Instagram, WhatsApp, Facebook etc.</p>
                                <div class="productUse">
                                    <p class="m0 fs-16 lh-20 color-141413 ManropeMed">Products used frequently</p>
                                    <div class="prodBtnWrapper">
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Shipping <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Quick <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Engage360 <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                    </div>
                                </div>
                                <div class="statsWrapper">
                                    <div class="singleStatsWrapper">
                                        <p>Shipping cost reduction by</p>
                                        <h4 class="color-141413 ManropeMed">10-12%</h4>
                                    </div>
                                    <div class="singleStatsWrapper">
                                        <p>Uplift end to end buyer</p>
                                        <h4 class="color-141413 ManropeMed text-wrap-nowrap-mob">experience</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="imageWrapper">
                                <picture>
                                    <source media="(min-width: 768px)" srcset="frontend/img/cards_3_new.webp" id="bannerCurvedImage" />
                                    <img src="frontend/img/mob-card-1.webp" alt="img" data-no-lazy="1" />
                                </picture>
                            </div>
                        </div>

                        <div class="singleGridCard darkGreenGradientBg" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-141413 mb-16">Offline stores</h3>
                                <p class="m0 color-50504C">Retailers, brand stores</p>
                                <div class="productUse">
                                    <p class="m0 fs-16 lh-20 color-141413 ManropeMed">Products used frequently</p>
                                    <div class="prodBtnWrapper">
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Shipping <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Quick <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> ShipX <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Capital <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                    </div>
                                </div>
                                <div class="statsWrapper">
                                    <div class="singleStatsWrapper">
                                        <p>Supply chain cost reduction by</p>
                                        <h4 class="color-141413 ManropeMed">10-15%</h4>
                                    </div>
                                    <div class="singleStatsWrapper">
                                        <p>Omnichannel buyer</p>
                                        <h4 class="color-141413 ManropeMed text-wrap-nowrap-mob">experience</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="imageWrapper">
                                <picture>
                                    <source media="(min-width: 768px)" srcset="frontend/img/offlineStores.webp" id="bannerCurvedImage" />
                                    <img src="frontend/img/offlineStore.webp" alt="img" data-no-lazy="1" />
                                </picture>
                            </div>
                        </div>

                        <div class="singleGridCard purpelGradientBg" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <div class="contentWrapper">
                                <h3 class="color-141413 mb-16">Large online & offline businesses</h3>
                                <p class="m0 color-50504C">Brands & sellers having multiple sales channels - website, stores etc.</p>
                                <div class="productUse">
                                    <p class="m0 fs-16 lh-20 color-141413 ManropeMed">Products used frequently</p>
                                    <div class="prodBtnWrapper">
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Shipping <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Quick <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Checkout <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                        <a class="prodBtn ManropeMed" href="javascript:void(0);"> <img width="16" height="17" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2016%2017'%3E%3C/svg%3E" data-lazy-src="frontend/img/h1-1.svg"
                                            />
                                            <noscript><img width="16" height="17" src="frontend/img/h1-1.svg" /></noscript> Capital <img width="18" height="12" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2018%2012'%3E%3C/svg%3E"
                                            data-lazy-src="frontend/img/purpelArrow.svg" />
                                            <noscript><img width="18" height="12" src="frontend/img/purpelArrow.svg" /></noscript>
                                        </a>
                                    </div>
                                </div>
                                <div class="statsWrapper">
                                    <div class="singleStatsWrapper width100" style="border-right: none;">
                                        <p class="text-wrap-nowrap-mob">Business optimisation cost saving upto</p>
                                        <h4 class="color-141413 ManropeMed">10%</h4>
                                    </div>
                                    <div class="singleStatsWrapper">
                                        <!--                                     <p>Cost reduction by</p>
                                <h4 class="color-141413 ManropeMed">10-12%</h4> -->
                                    </div>
                                </div>
                            </div>

                            <div class="imageWrapper">
                                <picture>
                                    <source media="(min-width: 768px)" srcset="frontend/img/cards_2_new.webp" id="bannerCurvedImage" />
                                    <img src="frontend/img/mob-card-3.webp" alt="img" data-no-lazy="1" />
                                </picture>
                            </div>
                        </div>
                    </div>

                    <div class="sliderArrow">
                        <a href="javascript:void(0);" class="leftArrow">
                            <svg>
                                <use xlink:href="sprite.svg#icon-arrow-left"></use>
                            </svg>
                        </a>
                        <div class="slick-dots-container"></div>

                        <a href="javascript:void(0);" class="rightArrow">
                            <svg>
                                <use xlink:href="sprite.svg#icon-arrow-right"></use>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section lightbg seamlessSection pt-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper greyBg">
                        <h2 class="color-141413" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Anywhere, Anytime – With Your <br />
                    Choice of Courier Partners
                </h2>
                    </div>
                    <div class="logoContainer colorBoxes">
                        <ul class="logoWrapperInBox2">
                            <li><img width="1380" height="558" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201380%20558'%3E%3C/svg%3E" data-lazy-src="frontend/img/c1.png"
                                />
                                <noscript><img width="1380" height="558" src="frontend/img/c1.png" /></noscript>
                            </li>
                            <li><img width="1380" height="558" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201380%20558'%3E%3C/svg%3E" data-lazy-src="frontend/img/c2.png"
                                />
                                <noscript><img width="1380" height="558" src="frontend/img/c2.png" /></noscript>
                            </li>
                            <li><img width="920" height="372" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20920%20372'%3E%3C/svg%3E" data-lazy-src="frontend/img/Courier-partner-Section.webp"
                                />
                                <noscript><img width="920" height="372" src="frontend/img/Courier-partner-Section.webp" /></noscript>
                            </li>
                        </ul>
                    </div>
                    <div class="logoContainer colorBoxes reverseDirection">
                        <ul class="logoWrapperInBox2">
                            <li><img width="1380" height="558" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201380%20558'%3E%3C/svg%3E" data-lazy-src="frontend/img/aramex.webp"
                                />
                                <noscript><img width="1380" height="558" src="frontend/img/aramex.webp" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" data-lazy-src="frontend/img/Group-9.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/Group-9.png" /></noscript>
                            </li>
                            <li><img width="1380" height="558" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201380%20558'%3E%3C/svg%3E" data-lazy-src="frontend/img/c9.png"
                                />
                                <noscript><img width="1380" height="558" src="frontend/img/c9.png" /></noscript>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="Section tabTestimonial lightBg pt0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper">
                        <h2 class="color-141413" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Voices of Our Sellers
                </h2>
                    </div>
                    <div class="testimonialWithNav" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <div class="sliderNav">
                            <div class="sliderNavItem">
                                <img width="111" height="44" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20111%2044'%3E%3C/svg%3E" style="max-width: 70px !important; margin-bottom: -2px;" data-lazy-src="frontend/img/Blur-black.png"
                                />
                                <noscript><img width="111" height="44" src="frontend/img/Blur-black.png" style="max-width: 70px !important; margin-bottom: -2px;" /></noscript>
                            </div>
                            <div class="sliderNavItem">
                                <img width="111" height="44" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20111%2044'%3E%3C/svg%3E" style="max-width: 70px !important; margin-bottom: -2px;" data-lazy-src="frontend/img/Blur-black.png"
                                />
                                <noscript><img width="111" height="44" src="frontend/img/Blur-black.png" style="max-width: 70px !important; margin-bottom: -2px;" /></noscript>
                            </div>
                        </div>
                        <div class="testimonialSliderwrapper sliderFor">
                            <div class="testimonialSlider">
                                <div class="contentWrapper">
                                    <p class="testiDescription">
                                        I started my makeup business out of pure passion, and Globalship Network has really helped me grow it. As someone just starting out, I needed a shipping partner I could trust—and Globalship Network made things super easy. Their quick and smooth deliveries meant my customers
                                        got their orders on time, and that's helped me keep them happy and coming back for more.
                                    </p>
                                    <h3>Riya Pant - Founder</h3>
                                    <h4>Blur India</h4>
                                </div>
                                <div class="videoWrap">
                                    <a href="https://www.youtube.com/watch?v=QnXqPhsA12g" target="_blank">
                                        <img width="1258" height="718" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201258%20718'%3E%3C/svg%3E" data-lazy-src="frontend/img/our_sellers.webp" />
                                        <noscript><img width="1258" height="718" src="frontend/img/our_sellers.webp" /></noscript>
                                    </a>
                                </div>
                            </div>
                            <div class="testimonialSlider">
                                <div class="contentWrapper">
                                    <p class="testiDescription">
                                        Being from a tier-2 city like Kanpur, it was really tough for us to deliver orders on time across India. But with Globalship Network help, we were able to store our products in multiple warehouses across the country. This made our delivery much faster and smoother.
                                    </p>
                                    <h3>Santosh Kakkirala - Manager, Operations</h3>
                                    <h4>Phool</h4>
                                </div>
                                <div class="videoWrap">
                                    <a href="https://www.youtube.com/watch?v=mYKY_CJglE8" target="_blank"> <img width="1258" height="715" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201258%20715'%3E%3C/svg%3E" data-lazy-src="frontend/img/our_sellers.webp"
                                        />
                                        <noscript><img width="1258" height="715" src="frontend/img/our_sellers.webp" /></noscript>
                                    </a>
                                </div>
                            </div>
                            <div class="testimonialSlider">
                                <div class="contentWrapper">
                                    <p class="testiDescription">
                                        I've been using Globalship Network to ship my orders to the USA and UK, and it's been a smooth experience. The platform is super easy to use—I can create shipping labels, track packages and handle orders without any hassle. Plus, it connects well with major
                                        eCommerce platforms, which really saves me time.
                                    </p>
                                    <h3>Abhay - Founder</h3>
                                    <h4>The Platnum</h4>
                                </div>
                                <div class="videoWrap">
                                    <a href="https://www.youtube.com/watch?v=I1oS3LIxSk0" target="_blank">
                                        <img width="1258" height="718" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201258%20718'%3E%3C/svg%3E" data-lazy-src="frontend/img/I1oS3LIxSk0-HD-1.webp" />
                                        <noscript><img width="1258" height="718" src="frontend/img/I1oS3LIxSk0-HD-1.webp" /></noscript>
                                    </a>
                                </div>
                            </div>
                            <div class="testimonialSlider">
                                <div class="contentWrapper">
                                    <p class="testiDescription">
                                        We used to sell this oil by travelling from village to village—setting up stalls in the lanes, in front of temples, and during local fairs and festivals. Some people told us about Globalship Network. They explained that Globalship Network is a platform that helps you
                                        manage orders from home. "Just make the oil," they said, "we'll help you with shipping, and your payments will go directly to your account." At first, I couldn't understand how all of this would work. My friend
                                        Vivek taught me how to manage everything through Globalship Network. Since we started using it, we've never faced a loss—not even from COD orders or returns.

                                    </p>
                                    <h3>Prithvi Raj</h3>
                                    <h4>Adivasi Community</h4>
                                </div>
                                <div class="videoWrap">
                                    <a href="https://www.youtube.com/watch?v=c5kjeRX2iSs" target="_blank">
                                        <img width="1258" height="720" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201258%20720'%3E%3C/svg%3E" data-lazy-src="frontend/img/c5kjeRX2iSs-HD-1.webp" />
                                        <noscript><img width="1258" height="720" src="frontend/img/c5kjeRX2iSs-HD-1.webp" /></noscript>
                                    </a>
                                </div>
                            </div>
                            <div class="testimonialSlider">
                                <div class="contentWrapper">
                                    <p class="testiDescription">
                                        After COVID, everything changed—and Globalship Network made growth easier. I could store products in their fulfilment centres and manage everything remotely. Before Globalship Network, courier rates were confusing and many areas weren't even serviceable. But Globalship Network
                                        simplified it all—clear pricing with GST, 15–20 courier partners in one dashboard, and smooth tech that just works.
                                    </p>
                                    <h3>Adil Qadri - Founder</h3>
                                    <h4>Adil Qadri Perfumes</h4>
                                </div>
                                <div class="videoWrap">
                                    <a href="https://www.youtube.com/watch?v=qTtsewec5R0" target="_blank">
                                        <img width="1258" height="720" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201258%20720'%3E%3C/svg%3E" data-lazy-src="frontend/img/qTtsewec5R0-HD-1.webp" />
                                        <noscript><img width="1258" height="720" src="frontend/img/qTtsewec5R0-HD-1.webp" /></noscript>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section alignRowCenter leftRightContentSection">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper">
                        <h2 class="color-141413" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                                            Our Services <br />
                    & Solutions Portfolio
                                        </h2>
                    </div>
                </div>
            </div>
            <div class="row mt-m-16">
                <div class="col-12 col-md-6">
                    <div class="contentWrapper pr-80 pr-m-0">
                        <h3 class="color-141413 mb-24" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Domestic Shipping
                </h3>
                        <p data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            Serving 19,000+ unique pin codes nationwide, our domestic shipping services offer sellers an automated platform with specialised offerings like a courier recommendation engine, seamless channel integration, bulk order creation,
                            <a
                            class="display-inline" href="javascript:void(0);">shipping rate calculator</a>, smart NDR redressal, branded tracking page, and inventory control.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6 imageOrder">
                    <div class="imageWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <img width="1348" height="934" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201348%20934'%3E%3C/svg%3E" data-lazy-src="frontend/img/our_services.webp" />
                        <noscript><img width="1348" height="934" src="frontend/img/our_services.webp" /></noscript>
                    </div>
                </div>
            </div>
            <div class="row mt-56 mt-m-56">
                <div class="col-12 col-md-6 imageOrder">
                    <div class="imageWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <img width="1236" height="800" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201236%20800'%3E%3C/svg%3E" data-lazy-src="frontend/img/s2.webp" />
                        <noscript><img width="1236" height="800" src="frontend/img/s2.webp" /></noscript>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="contentWrapper pr-80 pr-m-0">
                        <h3 class="color-141413 mb-24" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Fulfillment
                </h3>
                        <p data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            Tired of delivery delays and expensive warehousing across cities? Globalship Network Fulfillment offers a one-stack solution with its 36+ strategically placed, last-mile-enabled warehouses (covering shipping and packaging services as well) that enable 20% lower
                            shipping costs, 60% RTO reduction, 99.9% accurate operations and almost zero weight discrepancy issues.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mt-56 mt-m-56">
                <div class="col-12 col-md-6">
                    <div class="contentWrapper pr-80 pr-m-0">
                        <h3 class="color-141413 mb-24" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Quick
                </h3>
                        <p data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            Quick delivers locally faster than you can imagine, starting at ₹10/km and 0 demand surge fee. It's a cost-effective and reliable means for businesses and individuals to send parcels locally to single or multiple destinations.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6 imageOrder">
                    {{-- <div class="imageWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <img width="1446" height="996" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201446%20996'%3E%3C/svg%3E" data-lazy-src="frontend/img/graphici_new.webp" />
                        <noscript><img width="1446" height="996" src="frontend/img/graphici_new.webp" /></noscript>
                    </div> --}}
                </div>
            </div>
            <div class="row mt-56 mt-m-56">
                <div class="col-12 col-md-6 imageOrder">
                    <div class="imageWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <img width="1485" height="1116" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201485%201116'%3E%3C/svg%3E" data-lazy-src="frontend/img/cross_border_trade.webp" />
                        <noscript><img width="1485" height="1116" src="frontend/img/cross_border_trade.webp" /></noscript>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="contentWrapper pr-80 pr-m-0">
                        <h3 class="color-141413 mb-24" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Cross Border Trade
                </h3>
                        <p data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            With our cross-border trade solutions—ShipX, CargoX, and LaunchX—we empower brands to establish robust global export networks, covering 220+ countries and territories worldwide. Leverage our expertise in
                            <a class="display-inline" href="javascript:void(0);">international shipping</a> and achieve exponential business growth.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mt-56 mt-m-56">
                <div class="col-12 col-md-6">
                    <div class="contentWrapper pr-80 pr-m-0">
                        <h3 class="color-141413 mb-24" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Checkout
                </h3>
                        <p data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            Our AI-powered tool, Checkout, is a one-click, effortless solution that reduces the Checkout conversion time to less than 40 seconds. This leads to 60% increased conversions, 30% RTO reductions, 25% lesser cart abandonment, and an overall delightful shopping
                            experience for consumers.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-6 imageOrder">
                    <div class="imageWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <img width="2848" height="2080" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%202848%202080'%3E%3C/svg%3E" data-lazy-src="frontend/img/4.webp" />
                        <noscript><img width="2848" height="2080" src="frontend/img/4.webp" /></noscript>
                    </div>
                </div>
            </div>
            <div class="row mt-56 mt-m-56">
                <div class="col-12 col-md-6 imageOrder">
                    <div class="imageWrapper" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                        <img width="2471" height="1728" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%202471%201728'%3E%3C/svg%3E" data-lazy-src="frontend/img/360-1.webp" />
                        <noscript><img width="2471" height="1728" src="frontend/img/360-1.webp" /></noscript>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="contentWrapper pr-80 pr-m-0">
                        <h3 class="color-141413 mb-24" data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                    Engage 360
                </h3>
                        <p data-aos="fade-up" data-aos-duration="800" data-aos-anchor-placement="top-bottom">
                            Engage 360 is our AI-enabled, WhatsApp-centric, marketing platform that helps your business connect better with its customers with the help of automated, personalised and data-backed effective communication.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- <section class="logoSlider3 seamlessSection section" style="overflow: hidden; background: #f4f4f6;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contentWrapper">
                        <h2 class="color-141413">
                    Globalship Network Making Headlines
                </h2>
                    </div>

                    <div class="logoContainer colorBoxes mt-xl" style="background: none;">
                        <ul class="logoWrapperInBox2">
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                            <li><img width="460" height="186" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20460%20186'%3E%3C/svg%3E" alt="logo" data-lazy-src="frontend/img/news-logo-1.png"
                                />
                                <noscript><img width="460" height="186" src="frontend/img/news-logo-1.png" alt="logo" /></noscript>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
@endsection
