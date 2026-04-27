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
        }
    </style>
</head>

<body>
    <div style="min-height: 100vh; background: #F7F7F7; padding: 20px;">
        <div style="max-width: 1400px; margin: 0 auto; display: flex; min-height: calc(100vh - 40px); gap: 40px; flex-wrap: wrap;">
            <div style=" width: 50%; padding: 40px;position: relative; overflow: hidden;">
                <div style="position: relative; z-index: 1;">
                    <h1 style="font-size: clamp(2rem, 4vw, 2.5rem); font-weight: 600; margin-bottom: 10px; color: #2c3e50;">
                        Simplify eCommerce Shipping,
                        <span style="color: #e74c3c; background: linear-gradient(45deg, #e74c3c, #c0392b); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Grow Faster!</span>
                    </h1>

                    <p style="font-size: clamp(1.1rem, 2vw, 1.3rem); color: #7f8c8d; margin-bottom: 40px; font-weight: 500;">
                        Experience The Next-level Logistics
                    </p>

                    <div style="position: relative; margin-top:30px; margin-bottom: 30px;">
                        <img style="width: 100%; height: 80%;" src="{{ asset('img/ChatGPT Image Apr 21, 2026, 07_01_19 PM.png') }}" alt="">
                    </div>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px; max-width: 500px; padding: 40px;">
                <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 20px;">
                    <h1>Register</h1>
                </div>
                    <div id="registration_form_section">
                        <form id="registration_form" style="width: 100%;">
                            @csrf
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Company Name<span style="color: #e74c3c;">*</span>
                                    </label>
                                    <input type="text" name="company" required
                                        placeholder="Company Name" value="{{ old('company') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger company_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Name<span style="color: #e74c3c;">*</span>
                                    </label>
                                    <input type="text" name="name" required
                                        placeholder="Name" value="{{ old('name') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger name_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Email ID<span style="color: #e74c3c;">*</span>
                                    </label>
                                    <input type="email" name="email" required
                                        placeholder="Email ID" value="{{ old('email') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger email_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>

                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Contact No.<span style="color: #e74c3c;">*</span>
                                    </label>
                                    <input type="tel" name="mobile_no" required
                                        placeholder="Contact No." value="{{ old('mobile_no') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger mobile_no_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Gender
                                    </label>
                                    <select name="gender"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <span class="error-msg text-danger gender_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                    Address
                                </label>
                                <textarea name="address" rows="2"
                                    placeholder="Address"
                                    style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa; resize: vertical;">{{ old('address') }}</textarea>
                                <span class="error-msg text-danger address_error" style="color: #e74c3c; font-size: 12px;"></span>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Zip Code
                                    </label>
                                    <input type="text" name="zip_code" id="zip_code"
                                        placeholder="Zip Code" value="{{ old('zip_code') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger zip_code_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        City
                                    </label>
                                    <input type="text" name="city" id="city"
                                        placeholder="City" value="{{ old('city') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger city_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        State
                                    </label>
                                    <input type="text" name="state" id="state"
                                        placeholder="State" value="{{ old('state') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger state_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Country
                                    </label>
                                    <input type="text" name="country" id="country"
                                        placeholder="Country" value="{{ old('country', 'India') }}"
                                        style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                    <span class="error-msg text-danger country_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Password<span style="color: #e74c3c;">*</span>
                                    </label>
                                    <div style="position: relative;">
                                        <input type="password" name="password" id="password" required
                                            placeholder="Password"
                                            style="width: 100%; padding: 12px 45px 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <span class="toggle-password" onclick="togglePasswordVisibility('password')" 
                                            style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #7f8c8d;">
                                            <i class="fa fa-eye-slash"></i>
                                        </span>
                                    </div>
                                    <span class="error-msg text-danger password_error" style="color: #e74c3c; font-size: 12px;"></span>
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                        Confirm Password<span style="color: #e74c3c;">*</span>
                                    </label>
                                    <div style="position: relative;">
                                        <input type="password" name="password_confirmation" id="password_confirmation" required
                                            placeholder="Confirm Password"
                                            style="width: 100%; padding: 12px 45px 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <span class="toggle-password" onclick="togglePasswordVisibility('password_confirmation')" 
                                            style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #7f8c8d;">
                                            <i class="fa fa-eye-slash"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Terms & Conditions<span style="color: #e74c3c;">*</span>
                            </label>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <input type="checkbox" name="terms_condition" id="terms_condition" value="1"
                                    style="width: 20px; height: 20px; cursor: pointer; accent-color: #3498db;">
                                <span style="font-size: 14px; color: #555;">
                                    I agree to the <a href="#" style="color: #3498db; text-decoration: none; font-weight: 500;">Terms & Conditions</a>
                                </span>
                            </div>
                            <span class="error-msg terms_condition_error" 
                                style="display: none; color: #e74c3c; font-size: 12px; margin-top: 6px; display: none; align-items: center; gap: 4px;">
                                <i class="fas fa-exclamation-circle"></i> Please accept the Terms & Conditions to continue.
                            </span>
                        </div>     
                       <button type="submit" id="submit_register"
                                style="width: 100%; padding: 15px; background: linear-gradient(45deg, #e74c3c, #c0392b); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 5px 15px rgba(231,76,60,0.3);">
                                Register
                            </button>
                        </form>
                    </div>

                    <!-- OTP Verification Section (Hidden by default) -->
                    <div id="otp_verification_section" style="display: none; width: 100%;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <h3 style="color: #2c3e50; margin-bottom: 10px;">Verify Your Mobile Number</h3>
                            <p style="color: #7f8c8d;">An OTP has been sent to <span id="display_mobile"></span></p>
                        </div>
                        <form id="otp_form" style="width: 100%;">
                            @csrf
                            <input type="hidden" id="otp_mobile_no" name="mobile_no">
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 15px; font-weight: 600; color: #2c3e50; font-size: 14px; text-align: center;">
                                    Enter 6-digit OTP
                                </label>
                                <div class="otp-wrapper" style="display: flex; gap: 12px; justify-content: center; margin-bottom: 10px;">
                                    <input type="text" class="otp-field" maxlength="1" required style="width: 45px; height: 55px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 24px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                    <input type="text" class="otp-field" maxlength="1" required style="width: 45px; height: 55px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 24px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                    <input type="text" class="otp-field" maxlength="1" required style="width: 45px; height: 55px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 24px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                    <input type="text" class="otp-field" maxlength="1" required style="width: 45px; height: 55px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 24px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                    <input type="text" class="otp-field" maxlength="1" required style="width: 45px; height: 55px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 24px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                    <input type="text" class="otp-field" maxlength="1" required style="width: 45px; height: 55px; border: 2px solid #e0e6ed; border-radius: 10px; font-size: 24px; text-align: center; font-weight: 700; color: #2c3e50; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                </div>
                                <input type="hidden" name="otp" id="otp_input">
                                <span class="error-msg text-danger otp_error" style="color: #e74c3c; font-size: 12px; text-align: center; display: block; margin-top: 10px;"></span>
                            </div>
                            <button type="submit" id="verify_otp_btn"
                                style="width: 100%; padding: 15px; background: linear-gradient(45deg, #2ecc71, #27ae60); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px;">
                                Verify & Register
                            </button>
                            <div style="text-align: center; margin-top: 20px;">
                                <a href="javascript:void(0)" id="resend_otp_btn" style="color: #3498db; text-decoration: none; font-size: 14px; font-weight: 500;">
                                    Didn't receive code? Resend OTP
                                </a>
                                <div id="resend_timer" style="font-size: 12px; color: #7f8c8d; margin-top: 5px; display: none;">
                                    Resend available in <span id="timer_sec">30</span>s
                                </div>
                            </div>
                            <div style="text-align: center; margin-top: 15px;">
                                <a href="javascript:void(0)" id="back_to_register" style="color: #7f8c8d; text-decoration: none; font-size: 14px;">
                                    <i class="fa fa-arrow-left"></i> Edit Details
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Zip code lookup
            $('#zip_code').on('blur', function() {
                var zipCode = $(this).val();
                if (zipCode.length === 6) {
                    $.ajax({
                        url: '/get-city-state',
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
                
                // Combine registration data and OTP data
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

                // Only allow numbers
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

            // Auto focus first field when section is shown
            $(document).on('otp_section_shown', function() {
                setTimeout(() => $otpFields.first().focus(), 400);
            });
        });
    </script>
    <script>
    // Simple JS to handle checkbox click and error visibility
    document.addEventListener('DOMContentLoaded', function() {
        const termsCheckbox = document.getElementById('terms_condition');
        const errorMsg = document.querySelector('.terms_condition_error');
        
        // Show/hide error when checkbox is clicked
        termsCheckbox.addEventListener('change', function() {
            if (termsCheckbox.checked) {
                errorMsg.style.display = 'none';
            }
        });
        
            // Prevent form submission if checkbox is not checked
            const registerForm = document.getElementById('registration_form');
            registerForm.addEventListener('submit', function(e) {
                if (!termsCheckbox.checked) {
                    e.preventDefault();
                    errorMsg.style.display = 'flex';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Information',
                        text: 'Please accept the Terms & Conditions to continue.',
                        confirmButtonColor: '#e74c3c'
                    });
                }
            });
        });
    </script>

    <style>
        .error-msg { font-weight: 500; margin-top: 4px; display: block; }
        input:focus, select:focus, textarea:focus { 
            border-color: #3498db !important; 
            background: white !important; 
            box-shadow: 0 0 0 3px rgba(52,152,219,0.1) !important;
            outline: none;
        }

        @media (max-width: 1024px) {
            body>div { flex-direction: column; align-items: stretch; }
        }

        @media (max-width: 768px) {
            form>div { grid-template-columns: 1fr !important; }
        }

        button:active { transform: translateY(1px) !important; }
    </style>
</body>

</html>
</body>

</html>