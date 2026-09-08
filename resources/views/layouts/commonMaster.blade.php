<!DOCTYPE html>

<html class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-semi-dark" data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{url('/')}}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') | {{ ($generalSettings && $generalSettings->company_name) ? $generalSettings->company_name : config('app.name') }}</title>
  <meta name="description" content="{{ config('variables.description') ? config('variables.description') : '' }}" />
  <meta name="keywords" content="{{ config('variables.keywords') ? config('variables.keywords') : '' }}">
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Canonical SEO -->
  <link rel="canonical" href="">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ ($generalSettings && $generalSettings->favicon_logo) ? asset('img/' . $generalSettings->favicon_logo) : asset('img/logo-white.png') }}" />

  <!-- Include Styles -->
  @include('layouts/sections/styles')

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<!-- ShippingXpress Logistics Modern Loader Start -->
<div class="loader-main">
  <div class="sx-loader-backdrop"></div>
  <div class="sx-loader-card">
    <div class="sx-loader-icon-wrapper">
      <div class="sx-loader-ring"></div>
      <div class="sx-loader-box">
        <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
          <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
          <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
      </div>
      <div class="sx-truck-badge">
        <i class="bx bxs-truck"></i>
      </div>
    </div>
    <div class="sx-loader-text">
      <h5>Processing Shipment</h5>
      <p>Please wait a moment...</p>
    </div>
    <div class="sx-loader-progress">
      <div class="sx-loader-bar"></div>
    </div>
  </div>
</div>
<!-- ShippingXpress Logistics Modern Loader End -->

<style>
.loader-main {
  display: none;
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  right: 0 !important;
  bottom: 0 !important;
  width: 100vw !important;
  height: 100vh !important;
  transform: none !important;
  z-index: 999999 !important;
  justify-content: center !important;
  align-items: center !important;
}

.loader-main[style*="display: block"],
.loader-main[style*="display:block"],
.loader-main[style*="display: flex"],
.loader-main[style*="display:flex"] {
  display: flex !important;
}

.sx-loader-backdrop {
  position: absolute;
  inset: 0;
  background: rgba(15, 23, 42, 0.45);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  animation: sxFadeIn 0.25s ease-out forwards;
}

.sx-loader-card {
  position: relative;
  background: rgba(255, 255, 255, 0.96);
  border-radius: 20px;
  padding: 28px 36px 24px;
  box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 270px;
  max-width: 320px;
  text-align: center;
  animation: sxScaleUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.sx-loader-icon-wrapper {
  position: relative;
  width: 86px;
  height: 86px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 16px;
}

.sx-loader-ring {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  border: 3px solid rgba(241, 127, 33, 0.15);
  border-top-color: #f17f21;
  border-right-color: #ff3e1d;
  animation: sxSpin 1.1s cubic-bezier(0.5, 0.1, 0.5, 0.9) infinite;
}

.sx-loader-box {
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: linear-gradient(135deg, #fff2e8 0%, #ffe0cc 100%);
  color: #f17f21;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 15px rgba(241, 127, 33, 0.25);
  animation: sxPulseBox 1.6s ease-in-out infinite;
}

.sx-truck-badge {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 28px;
  height: 28px;
  background: linear-gradient(135deg, #696cff, #5054ea);
  color: #ffffff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  border: 2px solid #ffffff;
  box-shadow: 0 2px 8px rgba(105, 108, 255, 0.4);
  animation: sxBadgeBounce 1.6s ease-in-out infinite;
}

.sx-loader-text h5 {
  font-size: 1.05rem;
  font-weight: 700;
  color: #2b3445;
  margin: 0 0 4px 0;
  letter-spacing: -0.2px;
}

.sx-loader-text p {
  font-size: 0.82rem;
  color: #7b889b;
  margin: 0 0 16px 0;
  font-weight: 500;
}

.sx-loader-progress {
  width: 100%;
  height: 4px;
  background: #f0f2f5;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
}

.sx-loader-bar {
  position: absolute;
  top: 0;
  left: -40%;
  width: 40%;
  height: 100%;
  background: linear-gradient(90deg, #f17f21, #ff3e1d);
  border-radius: 10px;
  animation: sxShimmerBar 1.4s ease-in-out infinite;
}

@keyframes sxSpin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

@keyframes sxPulseBox {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.08); }
}

@keyframes sxBadgeBounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-3px); }
}

@keyframes sxShimmerBar {
  0% { left: -40%; width: 40%; }
  50% { left: 30%; width: 60%; }
  100% { left: 100%; width: 40%; }
}

@keyframes sxFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes sxScaleUp {
  from { opacity: 0; transform: scale(0.92); }
  to { opacity: 1; transform: scale(1); }
}
</style>
<body>
  <!-- Layout Content -->
  @yield('layoutContent')
  <!--/ Layout Content -->

  <!-- Include Scripts -->
  @include('layouts/sections/scripts')

</body>

</html>
