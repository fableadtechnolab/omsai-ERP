@php
    $settings = App\Models\Setting::first();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0"> -->

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Fablead Inventory-Billing Software">
    <meta name="keywords"
        content="inventory management, billing system, invoice generator, purchase orders, inventory control, POS system, admin dashboard">
    <meta name="author" content="Fablead Developers Technolab">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Default Title')</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/admin/assets/img/favicon-192x192.webp') }}">


    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/css/bootstrap.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/plugins/owlcarousel/owl.carousel.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/plugins/owlcarousel/owl.theme.default.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/css/animate.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/plugins/select2/css/select2.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/css/bootstrap-datetimepicker.min.css' }}">

    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/css/dataTables.bootstrap4.min.css' }}">

    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/plugins/fontawesome/css/fontawesome.min.css' }}">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/plugins/fontawesome/css/all.min.css' }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ env('ImagePath') . '/admin/assets/css/style.css' }}">
    @stack('css')
</head>

<body style="min-height: 100vh; display: flex; flex-direction: column;">

    <div id="global-loader">
        <div class="whirly-loader"></div>
    </div>

    <div class="main-wrapper" style="flex: 1;">
        @include('layout.header')
        @include('layout.sidebar')

        <!-- Main Content Section -->
        <div class="page-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Footer with copyright -->
    <footer style="text-align: center; padding: 10px 0; background-color: #f4f4f4; height: 50px;">
        <h1 style="font-size: 14px; font-weight: 600;">© <?= date('Y') ?> Copyright - Fablead Developers Technolab</h1>
    </footer>

    @include('layout.footer')
    <div class="mobile-bottom-nav">
        <a href="{{ route('auth.dashboard') }}"
            class="nav-item {{ request()->routeIs('auth.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('product.list') }}"
            class="nav-item {{ request()->routeIs('product.list') ? 'active' : '' }}">
            <i class="fas fa-cubes"></i>
            <span>Materials</span>
        </a>
        <a href="{{ route('sales.list', ['entry_type' => 'package']) }}"
            class="nav-item {{ request()->routeIs('sales.list') ? 'active' : '' }}">
            <i class="fas fa-shopping-cart"></i>
            <span>Subscriptions</span>
        </a>
        <a href="{{ route('purchase.lists') }}"
            class="nav-item {{ request()->routeIs('purchase.lists') ? 'active' : '' }}">
            <i class="fas fa-shopping-bag"></i>
            <span>Material In</span>
        </a>
        <a href="{{ route('customer.list') }}"
            class="nav-item {{ request()->routeIs('customer.list') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Customers</span>
        </a>
    </div>

    @if (session()->has('plan_warning_message'))
        @php $planWarn = session('plan_warning_message'); @endphp
        <!-- Plan Expiration Warning Modal -->
        <div class="modal fade" id="planExpirationModal" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
                <div class="modal-content border-0 shadow-lg"
                    style="border-radius: 20px; overflow: hidden; padding: 15px 10px;">
                    <div class="modal-header border-0 pb-0 position-relative">
                        <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal"
                            data-dismiss="modal" onclick="closePlanModal()" aria-label="Close"
                            style="right: 20px; top: 15px; font-weight: bold; color: #ff5e62; opacity: 1; border: none; background: none; font-size: 1.2rem; z-index: 9999;">
                            &#10005;
                        </button>
                    </div>
                    <div class="modal-body text-center pt-0 px-4">
                        <!-- Red Exclamation Icon -->
                        <div class="d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 70px; height: 70px; background-color: #ff5252; color: #fff; border-radius: 50%; font-size: 38px; font-weight: bold; box-shadow: 0 4px 15px rgba(255, 82, 82, 0.4);">
                            !
                        </div>

                        <!-- Title -->
                        <h3 class="fw-bold mb-3" style="color: #2c2c2c; font-size: 24px; letter-spacing: -0.5px;">Plan
                            Expiration Warning !!</h3>

                        <!-- Subtitle -->
                        <p class="text-secondary mb-4" style="font-size: 14px; line-height: 1.5; color: #6c757d;">
                            Your subscription plan will expire in <strong>{{ $planWarn['days_text'] }}</strong>. Please
                            renew it to avoid interruption in service.
                        </p>

                        <!-- Details Card -->
                        <div class="p-3 mb-4 text-start"
                            style="background-color: #f8fafb; border-radius: 14px; border-left: 4px solid #4cd1a6;">
                            <div class="d-flex justify-content-between py-1">
                                <span style="color: #6c757d; font-size: 14px; font-weight: 500;">Plan:</span>
                                <span class="fw-bold"
                                    style="color: #ff5252; font-size: 14px;">{{ $planWarn['plan_name'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span style="color: #6c757d; font-size: 14px; font-weight: 500;">Expires On:</span>
                                <span class="fw-bold"
                                    style="color: #ff5252; font-size: 14px;">{{ $planWarn['end_date'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span style="color: #6c757d; font-size: 14px; font-weight: 500;">Days Remaining:</span>
                                <span class="fw-bold"
                                    style="color: #ff5252; font-size: 14px;">{{ $planWarn['days_text'] }}</span>
                            </div>
                        </div>

                        <!-- Contact Us Section -->
                        <div class="text-start">
                            <h6 class="fw-bold mb-2" style="color: #ff9800; font-size: 15px;">Contact us to Renew:
                            </h6>
                            <div class="d-flex align-items-center mb-2" style="color: #6c757d; font-size: 13.5px;">
                                <i class="fas fa-phone-alt me-2" style="color: #6c757d; width: 18px;"></i>
                                <span>+91 9824734531</span>
                            </div>
                            <div class="d-flex align-items-center" style="color: #6c757d; font-size: 13.5px;">
                                <i class="fas fa-envelope me-2" style="color: #6c757d; width: 18px;"></i>
                                <span>info@fableadtechnolabs.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function closePlanModal() {
                var modalEl = document.getElementById('planExpirationModal');
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) {
                        modal.hide();
                    } else {
                        modalEl.classList.remove('show');
                        modalEl.style.display = 'none';
                        document.body.classList.remove('modal-open');
                        var backdrop = document.querySelector('.modal-backdrop');
                        if (backdrop) backdrop.remove();
                    }
                } else if (typeof jQuery !== 'undefined' && typeof jQuery.fn.modal === 'function') {
                    jQuery(modalEl).modal('hide');
                } else {
                    modalEl.style.display = 'none';
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                var modalEl = document.getElementById('planExpirationModal');
                if (modalEl) {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        new bootstrap.Modal(modalEl).show();
                    } else if (typeof jQuery !== 'undefined' && typeof jQuery.fn.modal === 'function') {
                        jQuery(modalEl).modal('show');
                    }
                }
            });
        </script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('js')
</body>

</html>
