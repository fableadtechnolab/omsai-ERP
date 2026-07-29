<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Fablead Inventory-Billing Software">
    <meta name="keywords"
        content="inventory management, billing system, invoice generator, purchase orders, inventory control, POS system, admin dashboard">
    <meta name="author" content="Fablead Developers Technolab">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ (!empty($settings) && !empty($settings->name)) ? $settings->name : 'Login' }}</title>

    <link rel="shortcut icon" type="image/x-icon"
        href="{{ asset('public/admin/assets/img/favicon-192x192.webp') }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/css/bootstrap.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/plugins/fontawesome/css/fontawesome.min.css'}}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/plugins/fontawesome/css/all.min.css'}}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/css/style.css' }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        :root {
            --auth-primary: #F7933A;
            --auth-primary-dark: #ea7417;
            --auth-secondary: #1F2937;
            --auth-muted: #667085;
            --auth-border: #d9dee8;
            --auth-bg: #f7f8fb;
        }
        img.logo-img {
            margin: 0 auto !important;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body.account-page {
            height: 100%;
        }

        body.account-page {
            position: relative;
            display: flex;
            flex-direction: column;
            margin: 0;
            height: 100vh;
            height: 100dvh;
            padding: clamp(10px, 2.4vh, 24px) 20px clamp(8px, 1.7vh, 16px);
            overflow: hidden;
            color: var(--auth-secondary);
            font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
            background:
                radial-gradient(circle at 0% 68%, rgba(247, 147, 58, .10) 0 0, transparent 168px),
                radial-gradient(circle at 100% 78%, rgba(247, 147, 58, .12) 0 0, transparent 198px),
                linear-gradient(135deg, #ffffff 0%, #f6f8fb 46%, #ffffff 100%) !important;
        }

        body.account-page::before,
        body.account-page::after {
            content: "";
            position: fixed;
            pointer-events: none;
            z-index: 0;
            opacity: .24;
        }

        body.account-page::before {
            top: -88px;
            left: -82px;
            width: 360px;
            height: 255px;
            border-radius: 0 0 100% 0;
            background: repeating-radial-gradient(ellipse at 0% 0%, transparent 0 13px, rgba(247, 147, 58, .55) 14px 15px, transparent 16px 24px);
        }

        body.account-page::after {
            right: -92px;
            bottom: -78px;
            width: 380px;
            height: 260px;
            border-radius: 100% 0 0 0;
            background: repeating-radial-gradient(ellipse at 100% 100%, transparent 0 13px, rgba(247, 147, 58, .52) 14px 15px, transparent 16px 24px);
        }

        .main-wrapper {
            position: relative;
            z-index: 1;
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .account-content,
        .login-wrapper {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .login-wrapper .login-content {
            width: min(100%, 560px) !important;
            max-width: none !important;
            padding: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
            border-radius: 0 !important;
        }

        .login-userset {
            position: relative;
            /* width: 100%; */
            max-height: calc(100vh - 58px);
            max-height: calc(100dvh - 58px);
            padding: clamp(18px, 3vh, 25px) clamp(28px, 7vw, 50px);
            border: 0;
            border-radius: 22px;
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 24px 60px rgba(31, 41, 55, .13);
            backdrop-filter: blur(16px);
            overflow: visible;
        }

        .login-userset::before {
            content: "";
            position: absolute;
            top: 15px;
            left: 50%;
            width: 92px;
            height: 4px;
            border-radius: 0 0 999px 999px;
            transform: translateX(-50%);
            background: #F5A623;
        }

        .login-logo {
            display: flex !important;
            justify-content: center !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 0 clamp(10px, 1.9vh, 18px) !important;
            text-align: center !important;
        }

        .login-logo .logo-img {
            display: block;
            width: clamp(104px, 16vw, 132px);
            max-width: 70%;
            max-height: clamp(62px, 11vh, 82px);
            object-fit: contain;
            /* margin: 0 auto !important; */
        }

        .login-userheading {
            margin-bottom: clamp(16px, 2.8vh, 24px);
            text-align: center;
        }

        .login-userheading h3 {
            margin: 0 0 clamp(5px, 1vh, 8px);
            color: var(--auth-secondary);
            font-size: clamp(24px, 3.8vh, 30px);
            line-height: 1.18;
            font-weight: 800;
            letter-spacing: 0;
        }

        /* ── "Back" stays orange ─────────────────── */
        .login-userheading h3 span {
            color: #F5A623;
        }

        .login-userheading h4 {
            margin: 0;
            color: var(--auth-muted);
            font-size: clamp(13px, 1.9vh, 15px);
            line-height: 1.55;
            font-weight: 400;
        }

        .form-login {
            margin-bottom: clamp(12px, 2vh, 17px);
        }

        .form-login label {
            display: block;
            margin-bottom: clamp(5px, 1vh, 8px);
            color: #111827;
            font-size: 14px;
            font-weight: 600;
        }

        .form-addons,
        .pass-group {
            position: relative;
            display: flex;
            align-items: center;
            min-height: clamp(42px, 6.3vh, 48px);
            border: 1px solid var(--auth-border);
            border-radius: 9px;
            background: #fff;
            overflow: hidden;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .form-addons:focus-within,
        .pass-group:focus-within {
            border-color: rgba(247, 147, 58, .78);
            box-shadow: 0 0 0 4px rgba(247, 147, 58, .14);
        }

        .form-addons::before,
        .pass-group::before {
            content: "";
            align-self: stretch;
            width: 56px;
            flex: 0 0 56px;
            border-right: 0;
            background: #fff;
        }

        .form-addons::after,
        .pass-group::after {
            position: absolute;
            left: 19px;
            z-index: 2;
            color: var(--auth-primary);
            font-family: "Font Awesome 5 Free", "Font Awesome 6 Free", FontAwesome;
            font-size: 16px;
            font-weight: 900;
            line-height: 1;
        }

        .form-addons::after {
            content: "\f0e0";
        }

        .pass-group::after {
            content: "\f023";
        }

        .form-addons input,
        .pass-group input {
            width: 100%;
            height: clamp(42px, 6.3vh, 48px);
            min-width: 0;
            padding: 0 18px 0 8px;
            border: 0;
            outline: 0;
            color: var(--auth-secondary);
            font-size: 15px;
            background: transparent;
        }

        /* Override browser autofill styles to remove default background and borders */
        .form-addons input:-webkit-autofill,
        .pass-group input:-webkit-autofill,
        .form-addons input:-webkit-autofill:hover,
        .pass-group input:-webkit-autofill:hover,
        .form-addons input:-webkit-autofill:focus,
        .pass-group input:-webkit-autofill:focus,
        .form-addons input:-webkit-autofill:active,
        .pass-group input:-webkit-autofill:active,
        .form-addons input:autofill,
        .pass-group input:autofill,
        .form-addons input:autofill:hover,
        .pass-group input:autofill:hover,
        .form-addons input:autofill:focus,
        .pass-group input:autofill:focus,
        .form-addons input:autofill:active,
        .pass-group input:autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #e8f0fe inset !important;
            -webkit-text-fill-color: var(--auth-secondary) !important;
            border: 0 !important;
            outline: 0 !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* When inputs are autofilled, color the entire parent container background to prevent gaps on the right */
        .form-addons:has(input:-webkit-autofill),
        .pass-group:has(input:-webkit-autofill),
        .form-addons:has(input:autofill),
        .pass-group:has(input:autofill) {
            background-color: #e8f0fe !important;
        }

        .form-addons input::placeholder,
        .pass-group input::placeholder {
            color: #7a8597;
        }

        .form-addons img {
            display: none;
        }

        .pass-group .toggle-password {
            position: static;
            flex: 0 0 48px;
            color: #8a94a6;
            cursor: pointer;
            text-align: center;
            transition: color .2s ease;
        }

        .pass-group .toggle-password:hover {
            color: var(--auth-primary);
        }

        .signin-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: -1px;
            margin-bottom: clamp(14px, 2.5vh, 21px);
        }

        .remember-login {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--auth-secondary);
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            cursor: pointer;
        }

        .remember-login input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: var(--auth-primary);
            cursor: pointer;
        }

        /* ── Sign In button — solid style ─────── */
        .btn-login {
            width: 100%;
            min-height: clamp(42px, 6.5vh, 48px);
            border: 0;
            border-radius: 30px;
            color: #fff !important;
            background: linear-gradient(135deg, #ff9b45 0%, #F5A623 54%, #f47d23 100%) !important;
            box-shadow: 0 13px 26px rgba(247, 147, 58, .30);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0;
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .login-wrapper .login-content .form-login .btn-login:hover,
        .login-wrapper .login-content .form-login .btn-login:focus {
            color: #fff !important;
            background: linear-gradient(135deg, #ff9b45 0%, #F5A623 54%, #f47d23 100%) !important;
            box-shadow: 0 16px 30px rgba(247, 147, 58, .36) !important;
            transform: translateY(-1px);
            filter: saturate(1.04);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .signin-arrow {
            margin-left: 12px;
            font-weight: 500;
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 24px;
            margin: clamp(15px, 2.5vh, 22px) 0 clamp(10px, 1.8vh, 14px);
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
        }

        .login-divider::before,
        .login-divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e2e7ef;
        }

        #faceLoginBtn {
            width: 100% !important;
            min-height: clamp(42px, 6.3vh, 48px);
            border: 1px solid #e2e7ef !important;
            border-radius: 999px !important;
            background: #fff !important;
            color: var(--auth-secondary) !important;
            box-shadow: 0 8px 22px rgba(31, 41, 55, .07);
            font-size: 14px !important;
            font-weight: 700 !important;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease, color .2s ease;
        }

        #faceLoginBtn i {
            color: var(--auth-primary);
            font-size: 15px !important;
            margin-right: 8px;
        }

        #faceLoginBtn:hover,
        #faceLoginBtn:focus {
            border-color: rgba(247, 147, 58, .55) !important;
            color: var(--auth-primary-dark) !important;
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(31, 41, 55, .10);
        }

        #loginMessage,
        #faceLoginMessage {
            text-align: center;
            font-size: 13px;
            font-weight: 500;
        }

        .login-footer {
            position: relative;
            z-index: 1;
            flex: 0 0 auto;
            padding-top: clamp(6px, 1.4vh, 12px);
            text-align: center;
            color: #667085;
        }

        .login-footer h1 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .login-footer a {
            color: inherit;
            text-decoration: none;
        }

        /* Face recognition video styles (kept from original) */
        .face-recognition-video-shell {
            border: 2px solid #ffedd5;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #111827, #374151);
        }

        .face-recognition-video {
            width: 100%;
            min-height: 340px;
            object-fit: cover;
            display: block;
            background: #111827;
        }

        @media screen and (max-width: 768px) {
            body.account-page {
                padding: 12px 14px 10px;
            }

            .main-wrapper {
                min-height: 0;
            }

            .login-wrapper .login-content {
                /* width: 100% !important; */
            }

            .login-userset {
                padding: 18px 22px;
                border-radius: 20px;
            }

            .login-logo .logo-img {
               width: 112px;
                max-width: 100%;
            }
          

            .login-userheading h3 {
                font-size: 28px;
            }

            .signin-options {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }
        }

        @media screen and (max-width: 420px) {
            .login-userset {
                padding: 16px 16px;
            }

            .login-userheading h3 {
                font-size: 26px;
            }

            .login-userheading h4 {
                font-size: 14px;
            }
        }

        @media screen and (max-height: 680px) {
            body.account-page {
                padding-top: 8px;
                padding-bottom: 6px;
            }

            .login-userset {
                padding-top: 16px;
                padding-bottom: 16px;
                border-radius: 18px;
            }

            .login-logo {
                margin-bottom: 8px;
            }

            .login-logo .logo-img {
                /* width: 98px;
                max-height: 58px; */
            }

            .login-userheading {
                margin-bottom: 12px;
            }

            .login-userheading h3 {
                font-size: 23px;
                margin-bottom: 4px;
            }

            .login-userheading h4 {
                font-size: 12px;
            }

            .form-login {
                margin-bottom: 10px;
            }

            .form-addons,
            .pass-group {
                min-height: 40px;
            }

            .form-addons input,
            .pass-group input {
                height: 40px;
            }

            .signin-options {
                margin-bottom: 12px;
            }

            .btn-login,
            #faceLoginBtn {
                min-height: 40px;
            }

            .login-divider {
                margin: 12px 0 8px;
            }

            .login-footer h1 {
                font-size: 12px;
            }
        }
    </style>
</head>
@php
    use App\Models\Setting;

    $settings = Setting::first();
@endphp

<body class="account-page">
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper">
                <div class="login-content">
                    <div class="login-userset">
                        <div class="login-logo" style="text-align:center;display:flex;justify-content:center;width:100%;max-width:none;">
                            <img src="{{ (!empty($settings) && !empty($settings->logo)) ? env('ImagePath') . 'storage/' . $settings->logo : 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp' }}"
                                onerror="this.onerror=null;this.src='https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp';"
                                alt="img" class="logo-img"
                                style="display:block;margin:0 auto;max-width:132px;max-height:82px;object-fit:contain;">
                        </div>
                        <div class="login-userheading">
                            <h3>Welcome <span>Back</span></h3>
                            <h4>Please sign in to your account to continue</h4>
                        </div>
                        <form id="loginForm">
                            <div class="form-login">
                                <label>Email</label>
                                <div class="form-addons">
                                    <input type="text" id="email" placeholder="Enter your email address">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/mail.svg'}}" alt="img" style="display:none !important;">
                                </div>
                                <small id="emailError" class="text-danger"></small>
                            </div>

                            <div class="form-login">
                                <label>Password</label>
                                <div class="pass-group">
                                    <input type="password" id="password" class="pass-input"
                                        placeholder="Enter your password">
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                                <small id="passwordError" class="text-danger"></small>
                            </div>

                            <div class="signin-options">
                                <label class="remember-login">
                                    <input type="checkbox" id="remember">
                                    <span>Remember me</span>
                                </label>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Sign In &nbsp;&#8594;</button>
                            </div>

                            <div class="login-divider"><span>or continue with</span></div>
                            <div class="form-login">
                                <button type="button" class="btn" id="faceLoginBtn">
                                    <i class="fas fa-camera"></i>Login with Face
                                </button>
                            </div>

                            <div id="loginMessage" class="text-danger">@if(session()->has('error'))
                                    {!! nl2br(e(session('error'))) !!}
                                @endif</div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.face-recognition-modal')

    <footer class="login-footer">
        <h1 class="login-footer-title">&copy; {{ date('Y') }} <a href="https://fableadtechnolabs.com" target="_blank">Copyright - Fablead Developers Technolab</a></h1>
    </footer>

    <script src="{{ env('ImagePath') . 'admin/assets/js/jquery-3.6.0.min.js'}}"></script>
    <script src="{{ env('ImagePath') . 'admin/assets/js/feather.min.js'}}"></script>
    <script src="{{ env('ImagePath') . 'admin/assets/js/bootstrap.bundle.min.js'}}"></script>
    <script src="{{ env('ImagePath') . 'admin/assets/js/script.js'}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    @include('partials.face-recognition-script')

    <script>
        $(document).ready(function() {
            const faceRecognition = window.OmsaiFaceRecognition.init();
            const faceLoginLocationError =
                'Location access is required for face login. Please allow location permission and try again.';

            function getCurrentLocation() {
                return new Promise((resolve, reject) => {
                    if (!navigator.geolocation) {
                        reject(new Error('Geolocation is not supported on this device.'));
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            resolve({
                                latitude: position.coords.latitude,
                                longitude: position.coords.longitude
                            });
                        },
                        function(error) {
                            if (error.code === error.PERMISSION_DENIED) {
                                reject(new Error(faceLoginLocationError));
                                return;
                            }

                            reject(new Error('Unable to fetch your current location. Please try again.'));
                        }, {
                            enableHighAccuracy: true,
                            timeout: 15000,
                            maximumAge: 0
                        }
                    );
                });
            }

            function persistLoginContext(response) {
                const selectedId = response.user.branch_id ?? response.user.id;
                localStorage.setItem("authToken", response.token);

                if (selectedId) {
                    localStorage.setItem("selectedSubAdminId", selectedId);

                    $.post('/set-subadmin-session', {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        subAdminId: selectedId
                    }, function() {
                        window.location.href = response.redirect;
                    });

                    return;
                }

                $.post('/clear-subadmin-session', {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function() {
                    localStorage.removeItem('selectedSubAdminId');
                    window.location.href = response.redirect;
                });
            }

            function handleExpiredPlanResponse(payload) {
                if (!payload || typeof payload !== 'object') {
                    return false;
                }

                const planExpired = payload.plan_expired || payload.expired_plan || null;
                const message = planExpired?.message || payload.error || '';
                const looksExpired = planExpired || /expired|renew/i.test(message);

                if (!looksExpired) {
                    return false;
                }

                showExpiredPlanModal(planExpired || {
                    title: 'Subscription Plan Expired',
                    message: message || 'Your subscription plan has expired. Please renew your plan to continue using the system.',
                    planName: payload.plan_name || 'Active Plan',
                    endDate: payload.plan_end_date || 'N/A',
                    daysText: payload.plan_days_text || 'Expired',
                    statusText: 'Expired'
                });

                return true;
            }

            $("#loginForm").submit(function(e) {
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                e.preventDefault();

                let email    = $("#email").val().trim();
                let password = $("#password").val().trim();
                $("#emailError, #passwordError, #loginMessage").text("");

                if (!email) {
                    $("#emailError").text("Email is required.");
                    return;
                }

                if (!password) {
                    $("#passwordError").text("Password is required.");
                    return;
                }

                let $submitBtn   = $("#loginForm button[type='submit']");
                let originalText = $submitBtn.html();
                $submitBtn.html('<span class="spinner-border spinner-border-sm"></span> Logging in...').prop("disabled", true);

                // Helper: do the actual AJAX login with optional lat/lon
                function doLogin(latitude, longitude) {
                    let postData = {
                        email:             email,
                        password:          password,
                        selectedSubAdminId: selectedSubAdminId,
                        _token:            $('meta[name="csrf-token"]').attr('content'),
                    };
                    if (latitude !== undefined && longitude !== undefined) {
                        postData.latitude  = latitude;
                        postData.longitude = longitude;
                    }

                    $.ajax({
                        url:      "/",
                        type:     "POST",
                        dataType: "json",
                        data:     postData,
                        success: function(response) {
                            if (response.require_location) {
                                $("#loginMessage")
                                    .text('⚠️ Location access is required for staff login. Please allow location and try again.')
                                    .css("color", "orange");
                            } else if (handleExpiredPlanResponse(response)) {
                                $("#loginMessage").text("").css("color", "red");
                            } else if (response.warning) {
                                // Already checked-in warning — show SweetAlert confirm
                                Swal.fire({
                                    icon:              'warning',
                                    title:             'Already Checked In',
                                    text:              response.message,
                                    showCancelButton:  true,
                                    confirmButtonText: 'Yes, start new session',
                                    cancelButtonText:  'Cancel',
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        doLoginForce(latitude, longitude);
                                    }
                                });
                            } else if (response.status && response.token) {
                                persistLoginContext(response);
                            } else if (response.error) {
                                $("#loginMessage").text(response.error).css("color", "red");
                            }
                        },
                        error: function(xhr) {
                            if (handleExpiredPlanResponse(xhr.responseJSON || {})) {
                                $("#loginMessage").text("").css("color", "red");
                                return;
                            }

                            let msg = xhr.responseJSON?.message || xhr.responseJSON?.error || "Login failed.";
                             $("#loginMessage").text(msg).css("color", "red");
                        },
                        complete: function() {
                            $submitBtn.html(originalText).prop("disabled", false);
                        }
                    });
                }

                function doLoginForce(latitude, longitude) {
                    let postData = {
                        email:             email,
                        password:          password,
                        force:             true,
                        selectedSubAdminId: selectedSubAdminId,
                        _token:            $('meta[name="csrf-token"]').attr('content'),
                    };
                    if (latitude !== undefined && longitude !== undefined) {
                        postData.latitude  = latitude;
                        postData.longitude = longitude;
                    }
                    $.ajax({
                        url:      "/",
                        type:     "POST",
                        dataType: "json",
                        data:     postData,
                        success: function(response) {
                            if (response.status && response.token) {
                                persistLoginContext(response);
                            } else if (response.error) {
                                $("#loginMessage").text(response.error).css("color", "red");
                            }
                        },
                        error: function(xhr) {
                            if (handleExpiredPlanResponse(xhr.responseJSON || {})) {
                                $("#loginMessage").text("").css("color", "red");
                                return;
                            }

                            let msg = xhr.responseJSON?.message || xhr.responseJSON?.error || "Login failed.";
                            $("#loginMessage").text(msg).css("color", "red");
                        }
                    });
                }

                // Try to get location first; fall back gracefully for non-staff logins
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            doLogin(position.coords.latitude, position.coords.longitude);
                        },
                        function(err) {
                            // Location denied or unavailable — still attempt login;
                            // server will reject if the account is staff and location is needed
                            doLogin();
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                } else {
                    doLogin();
                }
            });

            $("#faceLoginBtn").on("click", function() {
                faceRecognition.open({
                    title: 'Staff Face Login',
                    subtitle: 'Position your face inside the oval — we\'ll sign you in automatically.',
                    autoDetect: true,
                    onCapture: async function(descriptor, modal, imageDataUrl) {
                        modal.setStatus('✅ Face detected! Matching your identity...', 'success');

                        const csrfToken = $('meta[name="csrf-token"]').attr('content');
                        const currentLocation = await getCurrentLocation();

                        let response;
                        try {
                            response = await $.ajax({
                                url: "{{ route('auth.face-login') }}",
                                type: "POST",
                                contentType: "application/json",
                                dataType: "json",
                                headers: { "X-CSRF-TOKEN": csrfToken },
                                data: JSON.stringify({
                                    face_descriptor: descriptor,
                                    latitude: currentLocation.latitude,
                                    longitude: currentLocation.longitude
                                })
                            });
                        } catch (xhr) {
                            if (handleExpiredPlanResponse(xhr.responseJSON || {})) {
                                throw new Error('Your subscription plan has expired. Please renew your plan to continue using the system.');
                            }

                            const serverMsg = xhr.responseJSON?.error
                                || xhr.responseJSON?.message
                                || 'Face not recognized. Please try again.';
                            throw new Error(serverMsg);
                        }

                        if (!(response.status && response.token)) {
                            throw new Error(response.error || 'Face not recognized. Please try again or use your password.');
                        }

                        modal.showMatchInfo(`✅ Welcome, ${response.user.name}! Redirecting...`);
                        modal.setStatus('Face recognized! Logging you in...', 'success');

                        setTimeout(function() {
                            modal.close();

                            // Show attendance message if present, then redirect
                            if (response.attendance_message) {
                                Swal.fire({
                                    toast: true,
                                    position: 'top',
                                    icon: 'success',
                                    title: response.attendance_message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true,
                                    didOpen: () => {
                                        // Redirect after a brief moment so the toast is visible
                                        setTimeout(() => persistLoginContext(response), 1500);
                                    }
                                });
                            } else {
                                persistLoginContext(response);
                            }
                        }, 800);
                    }
                });
            });
        });
    </script>

     <!-- Expired Subscription Plan Modal -->
    <div class="modal fade" id="expiredPlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
            <div class="modal-content border-0" style="border-radius: 20px; padding: 28px 24px 24px; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.25);">
                
                {{-- Close Button (X) --}}
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 16px; right: 20px; background: none; border: none; font-size: 22px; font-weight: 700; color: #ff5252; cursor: pointer; line-height: 1;">
                    &times;
                </button>

                <div class="modal-body p-0 text-center">
                    {{-- Red Circle Icon with Exclamation --}}
                    <div style="width: 58px; height: 58px; border-radius: 50%; background: #ff5252; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 800; margin: 0 auto 16px; box-shadow: 0 8px 20px rgba(255, 82, 82, 0.35);">
                        !
                    </div>

                    {{-- Modal Header Title --}}
                    <h3 id="expiredModalTitle" style="font-size: 22px; font-weight: 800; color: #1e293b; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">
                        Subscription Plan Expired
                    </h3>

                    {{-- Message --}}
                    <p id="expiredModalMsg" style="font-size: 14px; color: #64748b; margin-bottom: 20px; line-height: 1.5;">
                        Your subscription plan has expired. Please renew your plan to continue using the system.
                    </p>

                    {{-- Details Box --}}
                    <div style="background: #f8fafc; border-left: 4px solid #ef4444; border-radius: 12px; padding: 14px 18px; margin-bottom: 22px; text-align: left;">
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Plan:</span>
                            <strong id="expiredModalPlanName" style="color: #ef4444; font-weight: 700;">Starter</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Expires On:</span>
                            <strong id="expiredModalEndDate" style="color: #ef4444; font-weight: 700;">N/A</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Days Remaining:</span>
                            <strong id="expiredModalDaysRemaining" style="color: #ef4444; font-weight: 700;">Expired</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Status:</span>
                            <span id="expiredModalStatus" class="badge bg-danger">Expired</span>
                        </div>
                    </div>

                    {{-- Contact Information --}}
                    <div style="text-align: left; background: #fff5f5; border-radius: 12px; padding: 14px 16px; border: 1px dashed #fca5a5;">
                        <h5 style="color: #f97316; font-size: 15px; font-weight: 700; margin-bottom: 10px;">
                            Contact us to Renew:
                        </h5>
                        <p style="font-size: 14px; color: #334155; margin-bottom: 8px; font-weight: 600;">
                            <i class="fas fa-phone me-2" style="color: #f97316;"></i> +91 9824734531
                        </p>
                        <p style="font-size: 14px; color: #334155; margin-bottom: 0; font-weight: 600;">
                            <i class="fas fa-envelope me-2" style="color: #f97316;"></i> info@fableadtechnolabs.com
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function showExpiredPlanModal(payload) {
            const data = (payload && typeof payload === 'object' && !Array.isArray(payload))
                ? payload
                : { message: payload };

            $("#expiredModalTitle").text(data.title || 'Subscription Plan Expired');
            $("#expiredModalMsg").text(data.message || 'Your subscription plan has expired. Please renew your plan to continue using the system.');
            $("#expiredModalPlanName").text(data.planName || 'Active Plan');
            $("#expiredModalEndDate").text(data.endDate || 'N/A');
            $("#expiredModalDaysRemaining").text(data.daysText || 'Expired');
            $("#expiredModalStatus").text(data.statusText || 'Expired');

            var modalEl = document.getElementById('expiredPlanModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var myModal = new bootstrap.Modal(modalEl, {
                    backdrop: 'static',
                    keyboard: true
                });
                myModal.show();
            }
        }
    </script>

    @if (session('error') && (str_contains(session('error'), 'expired') || str_contains(session('error'), 'plan')))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showExpiredPlanModal({
                    title: 'Subscription Plan Expired',
                    message: @json(session('error')),
                    planName: @json(session('plan_name', 'Active Plan')),
                    endDate: @json(session('plan_end_date', 'N/A')),
                    daysText: @json(session('plan_days_text', 'Expired')),
                    statusText: 'Expired'
                });
            });
        </script>
    @endif
</body>

</html>
