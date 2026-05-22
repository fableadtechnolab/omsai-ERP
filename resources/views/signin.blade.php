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
    <title>Login</title>

    <link rel="shortcut icon" type="image/x-icon"
        href="https://omsai-erp.fableadtech.in/public//storage/favicons/DnXrn5OvDmQ8XrXKCcBT5No3cL64mlI0dwNbfSf7.png">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/css/bootstrap.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/plugins/fontawesome/css/fontawesome.min.css'}}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/plugins/fontawesome/css/all.min.css'}}">
    <link rel="stylesheet" href="{{ env('ImagePath') . 'admin/assets/css/style.css' }}">
    <style>
        .logo-img {
            margin-left: 9rem;
        }

        .face-login-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #6c757d;
            font-size: 13px;
            font-weight: 600;
            margin: 16px 0;
            text-transform: uppercase;
        }

        .face-login-divider::before,
        .face-login-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .btn-face-login {
            width: 100%;
            border: 1px solid #ff9f43;
            color: #ff9f43;
            background: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 11px 14px;
        }

        .btn-face-login:hover {
            background: #fff7ef;
            color: #e8892f;
        }

        .btn-face-login i {
            margin-right: 8px;
        }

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

        body.account-page {
            padding-bottom: 50px;
        }

        @media screen and (max-width: 768px) {
            .login-wrapper .login-content {
                width: 90% !important;
            }

            .logo-img {
                margin-left: 63px !important;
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
                        <div class="login-logo">
                            <img src="{{ env('ImagePath') . '/storage/' . $settings->logo ?? 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp'}}"
                                alt="img" class="logo-img">
                        </div>
                        <div class="login-userheading">
                            <h3>Sign In</h3>
                            <h4>Please login to your account</h4>
                        </div>
                        <form id="loginForm">
                            <div class="form-login">
                                <label>Email</label>
                                <div class="form-addons">
                                    <input type="text" id="email" placeholder="Enter your email address">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/mail.svg'}}" alt="img">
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

                            <div class="form-login">
                                <div class="alreadyuser"></div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Sign In</button>
                            </div>

                            <div class="face-login-divider">OR</div>
                            <div class="form-login">
                                <button type="button" class="btn btn-face-login" id="faceLoginBtn">
                                    <i class="fas fa-camera"></i>Login with Face
                                </button>
                            </div>

                            <div id="loginMessage" class="text-danger"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.face-recognition-modal')

    <footer
        style="position: fixed; bottom: 0; left: 0; right: 0; text-align: center; padding: 10px 0; background-color: #f4f4f4; height: 50px; z-index: 1000; box-shadow: 0 -2px 5px rgba(0,0,0,0.1);">
        <h1 style="font-size: 14px; font-weight: 600; margin: 0;">&copy; {{ date('Y') }}
            <a href="https://fableadtechnolabs.com" target="_blank" style="color: inherit; text-decoration: none;">
                Copyright - Fablead Developers Technolab
            </a>
        </h1>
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
</body>

</html>
