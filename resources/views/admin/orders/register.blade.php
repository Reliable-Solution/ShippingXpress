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
                        <img style="width: 100%; height: 80%;" src="{{ asset('assets/img/backgrounds/global_register_image.png') }}" alt="">
                    </div>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px; max-width: 500px; padding: 40px;">
                <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 20px;">
                    <h1>Register</h1>
                </div>
                <form action="{{ route('register') }}" method="POST" style="width: 100%;">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Company Name<span style="color: #e74c3c;">*</span>
                            </label>
                            <input type="text" name="company" required
                                placeholder="Company Name" value="{{ old('company') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('company')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Name<span style="color: #e74c3c;">*</span>
                            </label>
                            <input type="text" name="name" required
                                placeholder="Name" value="{{ old('name') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('name')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Email ID<span style="color: #e74c3c;">*</span>
                            </label>
                            <input type="email" name="email" required
                                placeholder="Email ID" value="{{ old('email') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('email')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Contact No.<span style="color: #e74c3c;">*</span>
                            </label>
                            <input type="tel" name="mobile_no" required
                                placeholder="Contact No." value="{{ old('mobile_no') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('mobile_no')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Gender
                            </label>
                            <select name="gender"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                            Address
                        </label>
                        <textarea name="address" rows="2"
                            placeholder="Address"
                            style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa; resize: vertical;"
                            onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                            onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">{{ old('address') }}</textarea>
                        @error('address')
                        <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Zip Code
                            </label>
                            <input type="text" name="zip_code" id="zip_code"
                                placeholder="Zip Code" value="{{ old('zip_code') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('zip_code')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                City
                            </label>
                            <input type="text" name="city" id="city"
                                placeholder="City" value="{{ old('city') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('city')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                State
                            </label>
                            <input type="text" name="state" id="state"
                                placeholder="State" value="{{ old('state') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('state')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Country
                            </label>
                            <input type="text" name="country" id="country"
                                placeholder="Country" value="{{ old('country', 'India') }}"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('country')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Password<span style="color: #e74c3c;">*</span>
                            </label>
                            <input type="password" name="password" required
                                placeholder="Password"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('password')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                                Confirm Password<span style="color: #e74c3c;">*</span>
                            </label>
                            <input type="password" name="password_confirmation" required
                                placeholder="Confirm Password"
                                style="width: 100%; padding: 12px 16px; border: 2px solid #e0e6ed; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa;"
                                onfocus="this.style.borderColor='#3498db'; this.style.background='white'; this.style.boxShadow='0 0 0 3px rgba(52,152,219,0.1)'"
                                onblur="this.style.borderColor='#e0e6ed'; this.style.background='#f8f9fa'; this.style.boxShadow='none'">
                            @error('password_confirmation')
                            <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; font-size: 14px;">
                            Terms & Conditions<span style="color: #e74c3c;">*</span>
                        </label>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="terms_condition" value="1" required
                                style="width: 20px; height: 20px; cursor: pointer;">
                            <span style="font-size: 14px; color: #555;">
                                I agree to the <a href="#" style="color: #3498db; text-decoration: none; font-weight: 500;">Terms & Conditions</a>
                            </span>
                        </div>
                        @error('terms_condition')
                        <span style="color: #e74c3c; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit"
                        style="width: 100%; padding: 15px; background: linear-gradient(45deg, #e74c3c, #c0392b); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 5px 15px rgba(231,76,60,0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(231,76,60,0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(231,76,60,0.3)'">
                        Register
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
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
                            if (response.city) {
                                $('#city').val(response.city);
                            }
                            if (response.state) {
                                $('#state').val(response.state);
                            }
                        },
                        error: function() {
                            console.log('Error fetching city and state');
                        }
                    });
                }
            });
        });
    </script>

    <style>
        @media (max-width: 1024px) {
            body>div {
                flex-direction: column;
                align-items: stretch;
            }

            body>div>div:first-child,
            body>div>div:last-child {
                flex: none;
                max-width: none;
            }
        }

        @media (max-width: 768px) {
            body>div {
                padding: 10px;
                min-height: auto;
            }

            body>div>div {
                padding: 20px;
                margin-bottom: 20px;
            }

            form>div {
                grid-template-columns: 1fr !important;
            }
        }

        @media (max-width: 480px) {
            body>div>div {
                padding: 15px;
                border-radius: 15px;
            }

            h1 {
                font-size: 1.8rem !important;
            }
        }

        input:focus,
        select:focus {
            outline: none;
        }

        input[type="checkbox"] {
            border-radius: 4px;
        }

        button:active {
            transform: translateY(1px) !important;
        }
    </style>
</body>

</html>