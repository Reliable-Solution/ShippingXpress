<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Simplify eCommerce Shipping - NimbusPost</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #F7F7F7;
        }

        .page-wrapper {
            min-height: 100vh;
            padding: 20px;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            min-height: calc(100vh - 40px);
            gap: 1px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .info-section {
            flex: 1;
            min-width: 450px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
        }

        .form-section {
            flex: 1;
            min-width: 320px;
            max-width: 550px;
            padding: 40px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin: auto 0;
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #2c3e50;
            letter-spacing: -1px;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            color: #7f8c8d;
            margin-bottom: 40px;
            font-weight: 500;
            max-width: 500px;
        }

        .hero-image-container {
            position: relative;
            margin-top: 30px;
            width: 100%;
            max-width: 600px;
        }

        .hero-image {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .error-msg {
            color: #e74c3c;
            font-size: 12px;
            font-weight: 500;
            margin-top: 4px;
            display: block;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3498db !important;
            background: white !important;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.1) !important;
            outline: none;
        }

        @media (max-width: 1200px) {
            .info-section { min-width: 100%; text-align: center; align-items: center; padding: 20px; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
            .form-section { max-width: 100%; margin-top: 20px; }
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr !important; }
            .info-section { padding: 40px 20px; }
            .form-section { padding: 30px 20px; }
            .hero-title { font-size: 2.2rem; }
        }

        button:active { transform: translateY(1px); }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="main-container">
            <div class="info-section">
                <div style="position: relative; z-index: 1;">
                    <h1 class="hero-title">
                        Simplify eCommerce Shipping,<br>
                        <span style="color: #e74c3c; background: linear-gradient(45deg, #e74c3c, #c0392b); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Grow Faster!</span>
                    </h1>

                    <p class="hero-subtitle">
                        Experience The Next-level Logistics
                    </p>

                    <div class="hero-image-container">
                        <img class="hero-image" src="{{ asset('img/ChatGPT Image Apr 21, 2026, 07_01_19 PM.png') }}" alt="Shipping Logistics">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div style="text-align: center; margin-bottom: 30px;">
                    <h1 style="font-size: 2rem; color: #2c3e50; font-weight: 700;">Register</h1>
                    <p style="color: #7f8c8d;">Join us and start shipping today</p>
                </div>
                <div id="registration_form_section">
                    <form id="registration_form" style="width: 100%;">
                        @csrf
                        <div class="form-grid">
                            <div>
                                <label class="form-label">Company Name<span style="color: #e74c3c;">*</span></label>
                                <input type="text" name="company" required placeholder="Company Name" value="{{ old('company') }}" class="form-input">
                                <span class="error-msg company_error"></span>
                            </div>
                            <div>
                                <label class="form-label">Name<span style="color: #e74c3c;">*</span></label>
                                <input type="text" name="name" required placeholder="Name" value="{{ old('name') }}" class="form-input">
                                <span class="error-msg name_error"></span>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div>
                                <label class="form-label">Email ID<span style="color: #e74c3c;">*</span></label>
                                <input type="email" name="email" required placeholder="Email ID" value="{{ old('email') }}" class="form-input">
                                <span class="error-msg email_error"></span>
                            </div>

                            <div>
                                <label class="form-label">Contact No.<span style="color: #e74c3c;">*</span></label>
                                <input type="tel" name="mobile_no" required placeholder="Contact No." value="{{ old('mobile_no') }}" class="form-input">
                                <span class="error-msg mobile_no_error"></span>
                            </div>
                        </div>

                        <div class="form-grid" style="grid-template-columns: 1fr;">
                            <div>
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                                <span class="error-msg gender_error"></span>
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="2" placeholder="Address" class="form-textarea" style="resize: vertical;">{{ old('address') }}</textarea>
                            <span class="error-msg address_error"></span>
                        </div>

                        <div class="form-grid">
                            <div>
                                <label class="form-label">Zip Code</label>
                                <input type="text" name="zip_code" id="zip_code" placeholder="Zip Code" value="{{ old('zip_code') }}" class="form-input">
                                <span class="error-msg zip_code_error"></span>
                            </div>
                            <div>
                                <label class="form-label">City</label>
                                <input type="text" name="city" id="city" placeholder="City" value="{{ old('city') }}" class="form-input">
                                <span class="error-msg city_error"></span>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div>
                                <label class="form-label">State</label>
                                <input type="text" name="state" id="state" placeholder="State" value="{{ old('state') }}" class="form-input">
                                <span class="error-msg state_error"></span>
                            </div>
                            <div>
                                <label class="form-label">Country</label>
                                <input type="text" name="country" id="country" placeholder="Country" value="{{ old('country', 'India') }}" class="form-input">
                                <span class="error-msg country_error"></span>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div>
                                <label class="form-label">Password<span style="color: #e74c3c;">*</span></label>
                                <div style="position: relative;">
                                    <input type="password" name="password" id="password" required placeholder="Password" class="form-input" style="padding-right: 45px;">
                                    <span class="toggle-password" onclick="togglePasswordVisibility('password')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #7f8c8d;">
                                        <i class="fa fa-eye-slash"></i>
                                    </span>
                                </div>
                                <span class="error-msg password_error"></span>
                            </div>
                            <div>
                                <label class="form-label">Confirm Password<span style="color: #e74c3c;">*</span></label>
                                <div style="position: relative;">
                                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Confirm Password" class="form-input" style="padding-right: 45px;">
                                    <span class="toggle-password" onclick="togglePasswordVisibility('password_confirmation')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #7f8c8d;">
                                        <i class="fa fa-eye-slash"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div style="margin-bottom: 30px;">
                            <label class="form-label">Terms & Conditions<span style="color: #e74c3c;">*</span></label>
                            <div style="display: flex; align-items: center; gap: 10px; background: #f8f9fa; padding: 12px; border-radius: 8px; border: 1px solid #e0e6ed;">
                                <input type="checkbox" name="terms_condition" id="terms_condition" value="1" style="width: 20px; height: 20px; cursor: pointer; accent-color: #3498db;">
                                <span style="font-size: 14px; color: #555;">
                                    I agree to the <a href="#" style="color: #3498db; text-decoration: none; font-weight: 600;">Terms & Conditions</a>
                                </span>
                            </div>
                            <span class="error-msg terms_condition_error" style="display: none; align-items: center; gap: 4px; margin-top: 8px;">
                                <i class="fas fa-exclamation-circle"></i> Please accept the Terms & Conditions to continue.
                            </span>
                        </div>

                        <button type="submit" id="submit_register" style="width: 100%; padding: 16px; background: linear-gradient(45deg, #e74c3c, #c0392b); color: white; border: none; border-radius: 12px; font-size: 18px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 8px 20px rgba(231,76,60,0.3);">
                            Register Now
                        </button>

                        <div style="margin-top: 15px; text-align: center;">
                            <a href="{{ route('login', request()->has('shop') ? ['shop' => request('shop')] : []) }}" style="display: block; width: 100%; padding: 14px; background: #fff; color: #2c3e50; border: 2px solid #e0e6ed; border-radius: 12px; font-size: 16px; font-weight: 700; text-align: center; text-decoration: none; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; box-sizing: border-box;">
                                <i class="fas fa-sign-in-alt" style="margin-right: 8px; color: #3498db;"></i> Already have an account? Log In
                            </a>
                        </div>
                    </form>
                </div>

                <!-- OTP Verification Section (Hidden by default) -->
                <div id="otp_verification_section" style="display: none; width: 100%;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h3 style="color: #2c3e50; margin-bottom: 10px;">Verify Your Mobile Number</h3>
                        <p style="color: #7f8c8d;">An OTP has been sent to <span id="display_mobile" style="font-weight: 700; color: #2c3e50;"></span></p>
                    </div>
                    <form id="otp_form" style="width: 100%;">
                        @csrf
                        <input type="hidden" id="otp_mobile_no" name="mobile_no">
                        <div style="margin-bottom: 25px;">
                            <label class="form-label" style="text-align: center;">Enter 6-digit OTP</label>
                            <div class="otp-wrapper" style="display: flex; gap: 8px; justify-content: center; margin-bottom: 10px;">
                                <input type="text" class="otp-field" maxlength="1" required style="width: 40px; height: 50px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 20px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff;">
                                <input type="text" class="otp-field" maxlength="1" required style="width: 40px; height: 50px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 20px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff;">
                                <input type="text" class="otp-field" maxlength="1" required style="width: 40px; height: 50px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 20px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff;">
                                <input type="text" class="otp-field" maxlength="1" required style="width: 40px; height: 50px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 20px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff;">
                                <input type="text" class="otp-field" maxlength="1" required style="width: 40px; height: 50px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 20px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff;">
                                <input type="text" class="otp-field" maxlength="1" required style="width: 40px; height: 50px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 20px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff;">
                            </div>
                            <input type="hidden" name="otp" id="otp_input">
                            <span class="error-msg otp_error" style="text-align: center;"></span>
                        </div>
                        <button type="submit" id="verify_otp_btn" style="width: 100%; padding: 15px; background: linear-gradient(45deg, #2ecc71, #27ae60); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px;">
                            Verify & Register
                        </button>
                        <div style="text-align: center; margin-top: 20px;">
                            <a href="javascript:void(0)" id="resend_otp_btn" style="color: #3498db; text-decoration: none; font-size: 14px; font-weight: 600;">Didn't receive code? Resend OTP</a>
                            <div id="resend_timer" style="font-size: 12px; color: #7f8c8d; margin-top: 5px; display: none;">Resend available in <span id="timer_sec">30</span>s</div>
                        </div>
                        <div style="text-align: center; margin-top: 15px;">
                            <a href="javascript:void(0)" id="back_to_register" style="color: #7f8c8d; text-decoration: none; font-size: 14px;"><i class="fa fa-arrow-left"></i> Edit Details</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Zip code lookup (trigger on typing 6 digits or leaving field)
            $('#zip_code').on('input blur', function() {
                var zipCode = $(this).val().trim();
                if (zipCode.length === 6) {
                    $.ajax({
                        url: "{{ route('getCityState') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            pincode: zipCode
                        },
                        success: function(response) {
                            if (response.city) $('#city').val(response.city);
                            if (response.state) $('#state').val(response.state);
                        }
                    });
                }
            });

            // Initial Registration Form Submission
            $('#registration_form').on('submit', function(e) {
                e.preventDefault();
                $('.error-msg').text('');
                
                if (!$('#terms_condition').is(':checked')) {
                    $('.terms_condition_error').css('display', 'flex');
                    return;
                }

                var formData = $(this).serialize();
                var $btn = $('#submit_register');
                var originalBtnText = $btn.text();
                
                $btn.prop('disabled', true).text('Processing...');

                $.ajax({
                    url: "{{ route('register') }}",
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        $btn.prop('disabled', false).text(originalBtnText);
                        if (response.status === 'otp_sent') {
                            var mobile = $('input[name="mobile_no"]').val();
                            $('#display_mobile').text(mobile);
                            $('#otp_mobile_no').val(mobile);
                            $('#registration_form_section').fadeOut(300, function() {
                                $('#otp_verification_section').fadeIn(300, function() {
                                    $(document).trigger('otp_section_shown');
                                });
                            });
                            Swal.fire({
                                icon: 'success',
                                title: 'OTP Sent',
                                text: response.msg,
                                timer: 3000
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.msg || 'Something went wrong!'
                            });
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).text(originalBtnText);
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.' + key + '_error').text(value[0]);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to process registration. Please try again.'
                            });
                        }
                    }
                });
            });

            // OTP Verification Submission
            $('#otp_form').on('submit', function(e) {
                e.preventDefault();
                $('.otp_error').text('');
                var registrationData = $('#registration_form').serializeArray();
                var otpData = $(this).serializeArray();
                
                var combinedData = {};
                $.each(registrationData, function(i, field) {
                    combinedData[field.name] = field.value;
                });
                $.each(otpData, function(i, field) {
                    combinedData[field.name] = field.value;
                });

                var $btn = $('#verify_otp_btn');
                var originalBtnText = $btn.text();
                $btn.prop('disabled', true).text('Verifying...');

                $.ajax({
                    url: "{{ route('verify.otp') }}",
                    type: "POST",
                    data: combinedData,
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.msg,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(function() {
                                window.location.href = response.redirect;
                            });
                        } else {
                            $btn.prop('disabled', false).text(originalBtnText);
                            $('.otp_error').text(response.msg);
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).text(originalBtnText);
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            if (errors.otp) $('.otp_error').text(errors.otp[0]);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Verification failed. Please try again.'
                            });
                        }
                    }
                });
            });

            // Resend OTP logic
            $('#resend_otp_btn').on('click', function() {
                var mobile = $('#otp_mobile_no').val();
                var $btn = $(this);
                
                $btn.hide();
                $('#resend_timer').show();
                var seconds = 30;
                var countdown = setInterval(function() {
                    seconds--;
                    $('#timer_sec').text(seconds);
                    if (seconds <= 0) {
                        clearInterval(countdown);
                        $('#resend_timer').hide();
                        $btn.show();
                    }
                }, 1000);

                $.ajax({
                    url: "{{ route('resend.otp') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        mobile_no: mobile
                    },
                    success: function(response) {
                        if (response.status === 'otp_sent') {
                            Swal.fire({
                                icon: 'success',
                                title: 'OTP Resent',
                                text: response.msg,
                                timer: 2000
                            });
                        }
                    }
                });
            });

            // Toggle Password Visibility
            window.togglePasswordVisibility = function(inputId) {
                const input = document.getElementById(inputId);
                const icon = event.currentTarget.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            };

            // Back to registration
            $('#back_to_register').on('click', function() {
                $('#otp_verification_section').fadeOut(300, function() {
                    $('#registration_form_section').fadeIn(300);
                });
            });

            // OTP Input Handling
            const $otpFields = $('.otp-field');
            const $otpInput = $('#otp_input');

            $otpFields.on('input', function(e) {
                const $this = $(this);
                const value = $this.val();

                if (!/^\d$/.test(value)) {
                    $this.val('');
                    return;
                }

                $this.css('border-color', '#3498db');
                $this.css('background', '#f0f7ff');

                if (value.length === 1) {
                    $this.next('.otp-field').focus();
                }
                updateCombinedOtp();
            });

            $otpFields.on('keydown', function(e) {
                const $this = $(this);
                
                if (e.key === 'Backspace') {
                    if ($this.val() === '') {
                        const $prev = $this.prev('.otp-field');
                        $prev.focus().val('');
                        $prev.css('border-color', '#e0e6ed');
                        $prev.css('background', '#fff');
                    } else {
                        $this.val('');
                        $this.css('border-color', '#e0e6ed');
                        $this.css('background', '#fff');
                    }
                    updateCombinedOtp();
                }
            });

            function updateCombinedOtp() {
                let otp = '';
                $otpFields.each(function() {
                    otp += $(this).val();
                });
                $otpInput.val(otp);
            }

            $(document).on('otp_section_shown', function() {
                setTimeout(() => $otpFields.first().focus(), 400);
            });
            
            $('#terms_condition').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.terms_condition_error').hide();
                }
            });
        });
    </script>
</body>

</html>