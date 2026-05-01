@extends('layouts/blankLayout')

@section('title', 'Login')

@section('page-style')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #ec1842;
        --primary-dark: #b8102e;
        --secondary: #141413;
        --glass-bg: rgba(255, 255, 255, 0.6);
        --glass-border: rgba(255, 255, 255, 0.4);
    }

    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
        overflow: hidden; /* No scrollbars ever */
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #fefefe 0%, #f7f6f2 100%);
    }

    .bg-blob {
        position: fixed;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(236, 24, 66, 0.08) 0%, transparent 70%);
        z-index: 0;
        pointer-events: none;
    }

    .blob-1 { top: -200px; right: -200px; }
    .blob-2 { bottom: -200px; left: -100px; }

    .login-container {
        position: fixed;
        inset: 0; /* top/right/bottom/left: 0 */
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
        padding: 16px;
        box-sizing: border-box;
    }

    .login-card {
        width: 100%;
        max-width: 475px;
        background: var(--glass-bg);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid var(--glass-border);
        border-radius: 32px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        box-sizing: border-box;

        /* This is the key — card padding shrinks with viewport height */
        padding: clamp(16px, 3.5vh, 48px) clamp(20px, 4vw, 48px);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .brand-logo {
        text-align: center;
        /* Margin shrinks on short screens */
        margin-bottom: clamp(8px, 2vh, 28px);
    }

    .brand-logo img {
        /* Logo height scales with viewport height, not just viewport width */
        height: clamp(60px, 10vh, 150px);
        width: auto;
    }

    .login-header {
        text-align: center;
        margin-bottom: clamp(12px, 2.5vh, 32px);
    }

    .login-header h1 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: clamp(18px, 2.5vh, 28px);
        color: var(--secondary);
        margin: 0 0 6px;
        letter-spacing: -0.5px;
    }

    .login-header p {
        color: #718096;
        font-size: clamp(12px, 1.6vh, 15px);
        line-height: 1.4;
        margin: 0;
    }

    .form-group {
        margin-bottom: clamp(10px, 2vh, 24px);
    }

    .form-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #4a5568;
        display: block;
        margin-bottom: 8px;
    }

    .input-control {
        width: 100%;
        background: rgba(255, 255, 255, 0.8);
        border: 1.5px solid rgba(226, 232, 240, 0.8);
        border-radius: 12px;
        /* Input height shrinks on short screens */
        padding: clamp(9px, 1.5vh, 14px) 18px;
        font-size: clamp(13px, 1.8vh, 15px);
        transition: all 0.3s;
        color: var(--secondary);
        box-sizing: border-box;
    }

    .input-control:focus {
        outline: none;
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(236, 24, 66, 0.1);
    }

    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #a0aec0;
        transition: color 0.3s;
    }

    .password-toggle:hover { color: var(--primary); }

    .forgot-link {
        font-size: 12px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        float: right;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: clamp(12px, 1.6vh, 14px);
        color: #4a5568;
        cursor: pointer;
        user-select: none;
    }

    .remember-me input {
        width: 16px;
        height: 16px;
        accent-color: var(--primary);
        cursor: pointer;
        flex-shrink: 0;
    }

    .btn-submit {
        width: 100%;
        background: var(--primary);
        color: white;
        border: none;
        /* Button height shrinks on short screens */
        padding: clamp(10px, 1.8vh, 16px);
        border-radius: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: clamp(13px, 1.8vh, 16px);
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 8px 20px rgba(236, 24, 66, 0.2);
        margin-top: 4px;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(236, 24, 66, 0.3);
    }

    .btn-submit:active { transform: translateY(0); }

    .footer-links {
        margin-top: clamp(10px, 2vh, 32px);
        text-align: center;
        font-size: clamp(12px, 1.6vh, 14px);
        color: #718096;
    }

    .footer-links a {
        color: var(--primary);
        font-weight: 700;
        text-decoration: none;
        margin-left: 4px;
    }

    .footer-links a:hover { text-decoration: underline; }

    /* Hide subtitle text on very short screens to save space */
    @media (max-height: 620px) {
        .login-header p { display: none; }
    }
</style>
@endsection

@section('content')
<div class="login-container">
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>

    <div class="login-card">
        <div class="brand-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('img/212.png') }}" alt="Shipping Xpress">
            </a>
        </div>

        <div class="login-header">
            <h1>Welcome Back! 👋</h1>
            <p>Access your next-gen logistics dashboard and simplify your operations.</p>
        </div>

        <form id="formAuthentication" action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" class="input-control" id="email" name="email"
                    placeholder="name@company.com" autofocus
                    value="{{ old('email') }}" required autocomplete="username">
                @error('email')
                    <p style="color: var(--primary); font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <div style="overflow: hidden; margin-bottom: 8px;">
                    <label class="form-label" style="float: left;" for="password">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot?</a>
                    @endif
                </div>
                <div class="password-wrapper">
                    <input type="password" id="password" class="input-control" name="password"
                        placeholder="••••••••" required autocomplete="current-password">
                    <span class="password-toggle" id="togglePassword">
                        <i class="far fa-eye-slash"></i>
                    </span>
                </div>
                @error('password')
                    <p style="color: var(--primary); font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- <div class="form-group">
                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    Remember me
                </label>
            </div> -->

            <button class="btn-submit" type="submit">Sign In to Dashboard</button>
        </form>

        @if (Route::has('register'))
            <div class="footer-links">
                <span>New on our platform?</span>
                <a href="{{ route('register') }}">Create an account</a>
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function (e) {
        const password = document.getElementById('password');
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
</script>
@endsection