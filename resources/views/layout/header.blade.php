@php
    $settings = App\Models\Setting::first();
    $admin = App\Models\User::where('role', 'admin')->first();
@endphp

{{-- <style>
    .select2-container--default .select2-selection--single .select2-selection__clear {
        display: none;
    }

    .web_button {
        width: 25px;
        height: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .bar-icon span {
        display: block;
        height: 3px;
        width: 100%;
        background-color: #333;
        margin: 3px 0;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .search-view {
        width: 465px;
    }

    @media (max-width: 991px) {
        .web_button {
            display: none;
        }
    }

    /* iPad landscape specific fixes */
    @media (min-width: 992px) and (max-width: 1024px) {
        .web_button {
            display: flex !important;
            z-index: 1000;
            position: relative;
        }

        #toggle_btn1 {
            pointer-events: auto !important;
            cursor: pointer !important;
        }
    }

    /* iPad Mini / iPad Air portrait header alignment */
    @media (min-width: 768px) and (max-width: 991px) {
        .header {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 60px;
            padding: 0 14px;
        }

        .header-left {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: auto !important;
            margin: 0;
            padding: 0;
            z-index: 2;
        }

        .header-left .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .header-left .logo .logo-view {
            max-width: 130px !important;
            margin: 0 auto !important;
        }

        #mobile_btn {
            display: flex !important;
            margin-right: auto;
            z-index: 3;
        }

        #toggle_btn1 {
            display: none !important;
        }

        .nav.user-menu {
            margin-left: auto;
            align-items: center;
            z-index: 3;
        }

        .nav.user-menu .user-img img {
            width: 34px;
            height: 34px;
            object-fit: cover;
            border-radius: 50%;
        }
    }

    /* iPad Pro specific (1024px) */
    @media screen and (width: 1024px) {
        .web_button {
            display: flex !important;
        }

        .mobile_btn {
            display: none !important;
        }
    }

    @media (max-width: 983px) and (min-width: 575px) {
        .logo-view {
            float: left;
            margin-left: 3rem;
        }

        .search-view {
            width: 366px;
        }
    }

    div#subBranchContainer {
        width: 200px !important;
    }

    /* Mobile Bottom Navigation */
    .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #ff9f43;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        display: none;
        justify-content: space-around;
        align-items: center;
        padding: 8px 0;
        z-index: 1050;
    }

    .mobile-bottom-nav .nav-item {
        text-align: center;
        color: #fff;
        text-decoration: none;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: color 0.3s;
    }

    .mobile-bottom-nav .nav-item i {
        font-size: 18px;
        margin-bottom: 4px;
    }

    .mobile-bottom-nav .nav-item span {
        font-size: 11px;
        font-weight: 500;
    }

    .mobile-bottom-nav .nav-item.active {
        color: #1b2850;
    }

    .notification-wrapper {
        position: relative;
    }

    .package-alert-trigger {
        position: relative;
    }

    .package-alert-btn {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        /* border: 1px solid #e5e7eb; */
        border-radius: 6px;
        background: #fff;
        color: #0d6efd;
        transition: all 0.2s ease;
    }

    .package-alert-btn:hover {
        background: #f8fbff;
        border-color: #cfe2ff;
        color: #0b5ed7;
    }

    .package-alert-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #ff6b35;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        line-height: 18px;
        text-align: center;
    }

    /* Bell */
    .notification-bell {
        font-size: 20px;
        color: #1b2850;
        transition: all 0.3s ease;
    }

    .notification-bell:hover {
        color: #ff9f43;
    }

    /* Badge */
    .notification-badge {
        position: absolute;
        top: -4px;
        right: -0px;
        background: #ff3b30;
        color: #fff;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 50px;
        min-width: 18px;
        text-align: center;
        font-weight: bold;
        animation: pulse 2s infinite;
    }

    /* Dropdown */
    .notification-dropdown {
        position: absolute;
        top: 45px;
        right: 0;
        width: 350px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        display: none;
        overflow: hidden;
        z-index: 9999;
        border: 1px solid #eaeaea;
    }

    /* Header */
    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        font-weight: 600;
        border-bottom: 1px solid #eaeaea;
        background: #fff;
    }

    .notification-header a {
        font-size: 12px;
        color: #ff9f43;
        text-decoration: none;
        font-weight: 500;
    }

    .notification-header a:hover {
        text-decoration: underline;
    }

    /* Body */
    .notification-body {
        max-height: 380px;
        overflow-y: auto;
        background: #fff;
    }

    /* Empty State */
    .empty-notification {
        padding: 40px 20px;
        text-align: center;
        color: #8c8c8c;
        font-size: 14px;
    }

    .empty-notification i {
        font-size: 40px;
        margin-bottom: 10px;
        display: block;
        color: #ddd;
    }

    /* Notification Item */
    .notification-item {
        padding: 12px 15px;
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
        transition: 0.2s;
        position: relative;
    }

    .notification-item:hover {
        background: #fef9f0;
    }

    .notification-item.unread-notification {
        background: #fff9f0;
        border-left: 3px solid #ff9f43;
    }

    .notification-dot {
        width: 8px;
        height: 8px;
        background-color: #ff3b30;
        border-radius: 50%;
        position: absolute;
        top: 15px;
        right: 15px;
    }

    .notification-title {
        font-size: 14px;
        font-weight: 600;
        color: #1b2850;
        display: block;
        margin-bottom: 4px;
    }

    .notification-message {
        font-size: 12px;
        color: #6c757d;
        display: block;
        margin-bottom: 6px;
        line-height: 1.4;
    }

    .notification-time {
        font-size: 11px;
        color: #adb5bd;
    }

    .notification-time i {
        font-size: 10px;
        margin-right: 3px;
    }

    .notification-footer {
        padding: 10px;
        border-top: 1px solid #eaeaea;
        text-align: center;
        background: #fff;
        position: sticky;
        bottom: 0;
    }

    .notification-footer button {
        color: #ff9f43;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
    }

    .notification-footer button:hover {
        text-decoration: underline;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }

    @media (max-width: 991px) {
        .mobile-bottom-nav {
            display: flex;
        }

        body {
            padding-bottom: 60px !important;
        }

        .sidebar {
            bottom: 60px !important;
        }

        .sidebar-inner,
        .slimScrollDiv {
            height: calc(100vh - 120px) !important;
        }

        .tab-view {
            display: flex !important;
            position: absolute;
            right: 52px;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 !important;
            z-index: 4;
        }

        .tab-view > :not(#subBranchContainer) {
            display: none !important;
        }

        #subBranchContainer {
            display: block !important;
            width: 120px !important;
            margin: 0 !important;
        }

        #subBranchContainer #subBrandSelect,
        #subBranchContainer .select2-container {
            width: 163px !important;
        }

        .notification-dropdown {
            width: 320px;
            right: -10px;
        }
    }

    @media (max-width: 575px) {
        .nav.user-menu {
            display: flex !important;
            align-items: center;
            margin-left: auto;
            padding-right: 60px;
        }

        .nav.user-menu > :not(.tab-view) {
            display: none !important;
        }

        .header {
            min-height: 60px;
            padding: 0;
        }

        .header .header-left {
            position: absolute !important;
            left: 56px !important;
            right: auto !important;
            width: auto !important;
            height: 60px;
            padding: 0 6px !important;
            border-right: 0 !important;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            z-index: 3;
        }

        .header .header-left .logo {
            width: auto !important;
            margin: 0 !important;
            text-align: left !important;
            display: inline-flex;
            align-items: center;
        }

        .header .header-left .logo .logo-view {
            max-width: 86px !important;
            margin: 0 !important;
        }

        .tab-view {
            right: 64px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            z-index: 6;
        }

        #subBranchContainer {
            width: 110px !important;
        }

       #subBranchContainer #subBrandSelect, #subBranchContainer .select2-container {
            width: 138px !important;
            font-size: 12px;
            color: #212529;
            margin-top: 58px;
            margin-left: 77px;
        }
    }
</style> --}}


<style>
    .select2-container--default .select2-selection--single .select2-selection__clear {
        display: none;
    }

    .web_button {
        width: 25px;
        height: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .bar-icon span {
        display: block;
        height: 3px;
        width: 100%;
        background-color: #333;
        margin: 3px 0;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .search-view {
        width: 465px;
    }

    .header .header-left .logo img {
        width: 110px !important;
    }

    @media (max-width: 991px) {
        .web_button {
            display: none;
        }
    }

    /* iPad landscape specific fixes */
    @media (min-width: 992px) and (max-width: 1024px) {
        .web_button {
            display: flex !important;
            z-index: 1000;
            position: relative;
        }

        #toggle_btn1 {
            pointer-events: auto !important;
            cursor: pointer !important;
        }
    }

    /* iPad Mini / iPad Air portrait header alignment */
    @media (min-width: 768px) and (max-width: 991px) {
        .header {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 60px;
            padding: 0 14px;
        }

        .header-left {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: auto !important;
            margin: 0;
            padding: 0;
            z-index: 2;
        }

        .header-left .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .header-left .logo .logo-view {
            max-width: 130px !important;
            margin: 0 auto !important;
        }

        #mobile_btn {
            display: flex !important;
            margin-right: auto;
            z-index: 3;
        }

        #toggle_btn1 {
            display: none !important;
        }

        .nav.user-menu {
            margin-left: auto;
            align-items: center;
            z-index: 3;
        }

        .nav.user-menu .user-img img {
            width: 34px;
            height: 34px;
            object-fit: cover;
            border-radius: 50%;
        }
    }

    /* iPad Pro specific (1024px) */
    @media screen and (width: 1024px) {
        .web_button {
            display: flex !important;
        }

        .mobile_btn {
            display: none !important;
        }

        .user-menu.nav>li>a {
            padding: 0 0px !important;
        }

        .header .user-img img {
            margin-top: 30px !important;
        }
    }

    /* iPad Pro landscape/tablet header layout */
    @media (min-width: 992px) and (max-width: 1024px) {
        :root {
            --ipad-pro-sidebar-width: 260px;
            --ipad-pro-mini-sidebar-width: 78px;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            display: flex;
            align-items: center;
            gap: 0;
            min-height: 64px;
            padding: 0;
            background: #fff;
        }

        .header-left {
            width: var(--ipad-pro-sidebar-width) !important;
            min-width: var(--ipad-pro-sidebar-width);
            max-width: var(--ipad-pro-sidebar-width);
            flex: 0 0 var(--ipad-pro-sidebar-width);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 0 14px;
            box-sizing: border-box;
            border-right: 1px solid #eef1f6;
        }

        .header-left .logo {
            display: flex;
            align-items: center;
            margin: 0;
            flex: 1 1 auto;
            min-width: 0;
        }

        .header-left .logo .logo-view {
            max-width: 110px !important;
            width: auto;
        }

        #toggle_btn1 {
            flex: 0 0 28px;
            margin-left: 0;
        }

        .nav.user-menu {
            flex: 1 1 auto;
            width: calc(100% - var(--ipad-pro-sidebar-width));
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: nowrap;
            gap: 8px;
            margin: 0;
            padding: 0 14px;
            box-sizing: border-box;
        }

        .header-search-container {
            flex: 1 1 auto;
            min-width: 0;
            display: flex !important;
            align-items: center;
            gap: 2px;
        }

        div#subBranchContainer {
            width: 160px !important;
            min-width: 160px;
            flex: 0 0 160px;
        }

        .header-search {
            flex: 1 1 220px;
            min-width: 180px;
            margin-right: 0 !important;
        }

        .header-search input.form-control {
            width: 100%;
            min-width: 0;
        }

        .notification-wrapper,
        .header-search-container>.me-3,
        .header-search-container>.dropdown,
        .header-search-container>div:last-child {
            flex-shrink: 0;
        }

        .header .btn.btn-sm,
        .header .dropdown-toggle.btn.btn-sm {
            height: 36px !important;
            padding: 0 10px;
            font-size: 12px;
            white-space: nowrap;
        }

        .page-wrapper,
        .content {
            padding-top: 74px;
        }

        .sidebar {
            top: 64px;
            height: calc(100vh - 64px);
        }

        .sidebar-inner,
        .slimScrollDiv {
            height: calc(100vh - 64px) !important;
        }

        body.mini-sidebar .header {
            left: 0;
        }

        body.mini-sidebar .header-left {
            width: var(--ipad-pro-mini-sidebar-width) !important;
            min-width: var(--ipad-pro-mini-sidebar-width);
            max-width: var(--ipad-pro-mini-sidebar-width);
            flex: 0 0 var(--ipad-pro-mini-sidebar-width);
            justify-content: center;
            gap: 0;
            padding-left: 0;
            padding-right: 0;
        }

        body.mini-sidebar .header-left .logo,
        body.mini-sidebar .header-left .logo-small {
            display: none !important;
        }

        body.mini-sidebar #toggle_btn1 {
            flex: 0 0 28px;
            margin: 0 auto;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        body.mini-sidebar .nav.user-menu {
            width: calc(100% - var(--ipad-pro-mini-sidebar-width));
        }
    }

    /* Small desktop / responsive landscape header fix */
    @media (min-width: 1025px) and (max-width: 1199.98px) {
        :root {
            --responsive-header-sidebar-width: 190px;
            --responsive-header-mini-width: 78px;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            display: flex;
            align-items: center;
            gap: 0;
            min-height: 64px;
            padding: 0;
            background: #fff;
        }

        .header-left {
            width: var(--responsive-header-sidebar-width) !important;
            min-width: var(--responsive-header-sidebar-width);
            max-width: var(--responsive-header-sidebar-width);
            flex: 0 0 var(--responsive-header-sidebar-width);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 0 14px;
            box-sizing: border-box;
            border-right: 1px solid #eef1f6;
        }

        .header-left .logo {
            display: flex;
            align-items: center;
            margin: 0;
            flex: 1 1 auto;
            min-width: 0;
        }

        .header-left .logo .logo-view {
            max-width: 105px !important;
            width: auto;
        }

        #toggle_btn1 {
            flex: 0 0 28px;
            margin-left: 0;
            display: flex !important;
        }

        .nav.user-menu {
            flex: 1 1 auto;
            width: calc(100% - var(--responsive-header-sidebar-width));
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            margin: 0;
            padding: 0 12px;
            box-sizing: border-box;
        }

        .header-search-container {
            flex: 1 1 auto;
            min-width: 0;
            display: flex !important;
            align-items: center;
            gap: 8px;
        }

        div#subBranchContainer {
            width: 140px !important;
            min-width: 140px;
            flex: 0 0 140px;
        }

        .header-search {
            flex: 1 1 180px;
            min-width: 150px;
            margin-right: 0 !important;
        }

        .header-search input.form-control {
            width: 100%;
            min-width: 0;
        }

        .notification-wrapper,
        .header-search-container>.me-3,
        .header-search-container>.dropdown,
        .header-search-container>div:last-child {
            flex-shrink: 0;
        }

        .header .btn.btn-sm,
        .header .dropdown-toggle.btn.btn-sm {
            height: 36px !important;
            padding: 0 8px;
            font-size: 11px;
            white-space: nowrap;
        }

        .page-wrapper,
        .content {
            padding-top: 74px;
        }

        .sidebar {
            top: 64px;
            height: calc(100vh - 64px);
        }

        .sidebar-inner,
        .slimScrollDiv {
            height: calc(100vh - 64px) !important;
        }

        body.mini-sidebar .header-left {
            width: var(--responsive-header-mini-width) !important;
            min-width: var(--responsive-header-mini-width);
            max-width: var(--responsive-header-mini-width);
            flex: 0 0 var(--responsive-header-mini-width);
            justify-content: center;
            gap: 0;
            padding-left: 0;
            padding-right: 0;
        }

        body.mini-sidebar .header-left .logo,
        body.mini-sidebar .header-left .logo-small {
            display: none !important;
        }

        body.mini-sidebar #toggle_btn1 {
            flex: 0 0 28px;
            margin: 0 auto;
            align-items: center;
            justify-content: center;
        }

        body.mini-sidebar .nav.user-menu {
            width: calc(100% - var(--responsive-header-mini-width));
        }
    }

    @media (max-width: 983px) and (min-width: 575px) {
        .logo-view {
            float: left;
            margin-left: 3rem;
        }

        .search-view {
            width: 366px;
        }
    }

    div#subBranchContainer {
        width: 200px !important;
    }

    /* Mobile Bottom Navigation */
    .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #ff9f43;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        display: none;
        justify-content: space-around;
        align-items: center;
        padding: 8px 0;
        z-index: 1050;
    }

    .mobile-bottom-nav .nav-item {
        text-align: center;
        color: #fff;
        text-decoration: none;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: color 0.3s;
    }

    .mobile-bottom-nav .nav-item i {
        font-size: 18px;
        margin-bottom: 4px;
    }

    .mobile-bottom-nav .nav-item span {
        font-size: 11px;
        font-weight: 500;
    }

    .mobile-bottom-nav .nav-item.active {
        color: #1b2850;
    }

    .notification-wrapper {
        position: relative;
    }

    /* Bell */
    .notification-bell {
        font-size: 20px;
        color: #1b2850;
        transition: all 0.3s ease;
    }

    .notification-bell:hover {
        color: #ff9f43;
    }

    /* Badge */
    .notification-badge {
        position: absolute;
        top: -4px;
        right: -0px;
        background: #ff3b30;
        color: #fff;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 50px;
        min-width: 18px;
        text-align: center;
        font-weight: bold;
        animation: pulse 2s infinite;
    }

    /* Dropdown */
    .notification-dropdown {
        position: absolute;
        top: 45px;
        right: 0;
        width: 350px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        display: none;
        overflow: hidden;
        z-index: 9999;
        border: 1px solid #eaeaea;
    }

    /* Header */
    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        font-weight: 600;
        border-bottom: 1px solid #eaeaea;
        background: #fff;
    }

    .notification-header a {
        font-size: 12px;
        color: #ff9f43;
        text-decoration: none;
        font-weight: 500;
    }

    .notification-header a:hover {
        text-decoration: underline;
    }

    /* Body */
    .notification-body {
        max-height: 380px;
        overflow-y: auto;
        background: #fff;
    }

    /* Empty State */
    .empty-notification {
        padding: 40px 20px;
        text-align: center;
        color: #8c8c8c;
        font-size: 14px;
    }

    .empty-notification i {
        font-size: 40px;
        margin-bottom: 10px;
        display: block;
        color: #ddd;
    }

    /* Notification Item */
    .notification-item {
        padding: 12px 15px;
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
        transition: 0.2s;
        position: relative;
    }

    .notification-item:hover {
        background: #fef9f0;
    }

    .notification-item.unread-notification {
        background: #fff9f0;
        border-left: 3px solid #ff9f43;
    }

    .notification-dot {
        width: 8px;
        height: 8px;
        background-color: #ff3b30;
        border-radius: 50%;
        position: absolute;
        top: 15px;
        right: 15px;
    }

    .notification-title {
        font-size: 14px;
        font-weight: 600;
        color: #1b2850;
        display: block;
        margin-bottom: 4px;
    }

    .notification-message {
        font-size: 12px;
        color: #6c757d;
        display: block;
        margin-bottom: 6px;
        line-height: 1.4;
    }

    .notification-time {
        font-size: 11px;
        color: #adb5bd;
    }

    .notification-time i {
        font-size: 10px;
        margin-right: 3px;
    }

    .notification-footer {
        padding: 10px;
        border-top: 1px solid #eaeaea;
        text-align: center;
        background: #fff;
        position: sticky;
        bottom: 0;
    }

    .notification-footer button {
        color: #ff9f43;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
    }

    .notification-footer button:hover {
        text-decoration: underline;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    @media (max-width: 991px) {
        .mobile-bottom-nav {
            display: flex;
        }

        body {
            padding-bottom: 60px !important;
        }

        .sidebar {
            bottom: 60px !important;
        }

        .sidebar-inner,
        .slimScrollDiv {
            height: calc(100vh - 120px) !important;
        }

        /* .tab-view {
            display: none !important;
        } */

        .tab-view {
            display: flex !important;
            position: absolute;
            right: 52px;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 !important;
            z-index: 4;
        }

        .tab-view> :not(#subBranchContainer) {
            display: none !important;
        }

        #subBranchContainer {
            display: block !important;
            width: 120px !important;
            margin: 0 !important;
        }

        #subBranchContainer #subBrandSelect,
        #subBranchContainer .select2-container {
            width: 163px !important;
        }

        .notification-dropdown {
            width: 320px;
            right: -10px;
        }
    }

    @media (max-width: 575px) {
        .nav.user-menu {
            display: flex !important;
            align-items: center;
            margin-left: auto;
            padding-right: 60px;
        }

        .nav.user-menu> :not(.tab-view) {
            display: none !important;
        }

        .header {
            min-height: 60px;
            padding: 0;
        }

        .header .header-left {
            position: absolute !important;
            left: 56px !important;
            right: auto !important;
            width: auto !important;
            height: 60px;
            padding: 0 6px !important;
            border-right: 0 !important;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            z-index: 3;
        }

        .header .header-left .logo {
            width: auto !important;
            margin: 0 !important;
            text-align: left !important;
            display: inline-flex;
            align-items: center;
        }

        .header .header-left .logo .logo-view {
            max-width: 86px !important;
            margin: 0 !important;
        }

        .tab-view {
            right: 64px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            z-index: 6;
        }

        #subBranchContainer {
            width: 110px !important;
        }

        #subBranchContainer #subBrandSelect,
        #subBranchContainer .select2-container {
            width: 138px !important;
            font-size: 12px;
            color: #212529;
            margin-top: 58px;
            margin-left: 77px;
        }
    }
     .package-expiry-modal .modal-dialog {
        max-width: 600px !important;
        width: 60vw !important;
    }

    .eye-btn-hader {
        background-color: transparent !important;
        color: #555 !important;
        border-radius: 25px !important;
        border: none;
    }

    .package-expiry-modal .modal-content {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.18);
    }

    .package-expiry-modal .modal-header {
        border-bottom: 1px solid #eef2f7;
        padding: 22px 24px 16px;
    }

    .package-expiry-modal .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #243041;
    }

    .package-expiry-total {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 78px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #fff4e8;
        color: #d66a11;
        font-size: 13px;
        font-weight: 700;
    }

    .package-expiry-close-btn {
        width: 36px;
        height: 36px;
        border: 1px solid #d7deea;
        border-radius: 50%;
        background: #fff;
        color: #5c6b7a;
        font-size: 22px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    .package-expiry-close-btn:hover {
        background: #f4f7fb;
        color: #243041;
        border-color: #c7d2e3;
    }

    .package-expiry-close-btn:focus {
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(36, 48, 65, 0.18);
    }

    .package-expiry-modal .modal-body {
        padding: 18px 24px 24px;
    }

    .package-expiry-modal .package-expiry-table {
        table-layout: fixed;
        width: 100%;
        margin-bottom: 0;
    }

    .package-expiry-modal .package-expiry-table thead th {
        white-space: nowrap;
        background: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 600;
        color: #2e3f51;
        font-size: 13px;
        padding: 12px 15px;
        vertical-align: middle;
    }

    .package-expiry-modal .package-expiry-table tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #f1f3f7;
        font-size: 14px;
        vertical-align: middle;
        color: #445467;
    }

    .package-expiry-modal .package-expiry-table tbody tr:last-child td {
        border-bottom: none;
    }

    .package-expiry-modal .package-expiry-table th:nth-child(1),
    .package-expiry-modal .package-expiry-table td:nth-child(1) {
        width: 6%;
    }

    .package-expiry-modal .package-expiry-table th:nth-child(2),
    .package-expiry-modal .package-expiry-table td:nth-child(2) {
        width: 34%;
    }

    .package-expiry-modal .package-expiry-table th:nth-child(3),
    .package-expiry-modal .package-expiry-table td:nth-child(3) {
        width: 20%;
    }

    .package-expiry-modal .package-expiry-table th:nth-child(4),
    .package-expiry-modal .package-expiry-table td:nth-child(4) {
        width: 20%;
    }

    .package-expiry-modal .package-expiry-table th:nth-child(5),
    .package-expiry-modal .package-expiry-table td:nth-child(5) {
        width: 20%;
    }

    .package-expiry-modal .package-expiry-table .package-expiry-customer-cell,
    .package-expiry-modal .package-expiry-table .package-expiry-package-cell {
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
        vertical-align: top;
    }

    .package-expiry-modal .package-customer-name {
        display: block;
        font-weight: 500;
        color: #445467;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .package-expiry-modal .package-customer-username {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #7b8795;
        line-height: 1.2;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .package-expiry-modal .package-expiry-end-date {
        color: #dc3545;
        font-weight: 700;
    }

    .package-expiry-ok-btn {
        min-width: 86px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #ff9f43, #ff7b22);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(255, 159, 67, 0.28);
    }
</style>


@php
    $user = auth()->user();
    $logoRedirectRoute = route('auth.dashboard');
@endphp

<div class="header">
    <div class="header-left active">
        <a href="{{ $logoRedirectRoute }}" class="logo">
            <img src="{{ !empty($settings) && !empty($settings->logo) ? env('ImagePath') . '/storage/' . $settings->logo : 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp' }}"
                alt="" style="max-width: 80% !important;" class="logo-view">
        </a>
        <a href="{{ $logoRedirectRoute }}" class="logo-small">
            <img src="{{ !empty($settings) && !empty($settings->favicon) ? env('ImagePath') . '/storage/' . $settings->favicon : 'https://fableadtechnolabs.com/favicon-192x192.webp' }}"
                alt="">
        </a>

        <div id="toggle_btn1" class="web_button">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </div>
    </div>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>
  
    <ul class="nav user-menu">
        <div class="d-flex align-items-center header-search-container tab-view">
            @php
                $activePlan = auth()->check() ? auth()->user()->getActivePlan() : null;
            @endphp
            @if($activePlan)
                @php
                    $isExpiringSoon = false;
                    if ($activePlan->end_date) {
                        $daysLeft = \Carbon\Carbon::now('Asia/Kolkata')->diffInDays(\Carbon\Carbon::parse($activePlan->end_date), false);
                        if ($daysLeft >= 0 && $daysLeft <= 15) {
                            $isExpiringSoon = true;
                        }
                    }
                @endphp
                <a href="{{ route('expiry_plan.myplan') }}" class="text-decoration-none">
                    <div class="d-flex align-items-center border rounded px-2 py-1 me-2 bg-white" style="border-color: #e0e0e0 !important; min-width: max-content; height: 38px;">
                        <i class="fas fa-crown me-2" style="color: #ff9f43; font-size: 16px;"></i>
                        <div class="d-flex flex-column me-2" style="line-height: 1.2;">
                            <span style="font-size: 12px; font-weight: 600; color: #333;">{{ $activePlan->name ?? 'Plan' }}</span>
                            <span style="font-size: 10px; color: #888;">Expires: {{ $activePlan->end_date ? \Carbon\Carbon::parse($activePlan->end_date)->format('d-m-Y') : 'N/A' }}</span>
                        </div>
                        @if($isExpiringSoon)
                            <span class="badge" style="background-color: #ff9f43; color: white; font-size: 9px; padding: 4px 6px; font-weight: 500; border-radius: 4px;">Expiring Soon</span>
                        @endif
                    </div>
                </a>
            @endif
            @if (in_array($user->role, ['admin']))
                <div class="me-3" id="subBranchContainer" style="display: none;">
                    <div class="d-flex align-items-center">
                        <select id="subBrandSelect" class="form-select form-select-sm" style="width: 300px;">
                        </select>
                        <div id="currentSelection" class="ms-2 text-muted d-none" style="font-size: 12px;"></div>
                    </div>
                </div>
            @endif


            <!-- Search Field Container -->
            <div class="header-search d-flex align-items-center position-relative me-1">
                <!-- Search Icon -->
                <img src="{{ env('ImagePath') . '/admin/assets/img/icons/search.svg' }}" alt="Search"
                    style="position: absolute; left: 12px; width: 18px; height: 18px; z-index: 10; opacity: 0.6;">

                <!-- Input Field -->
                <input type="text" id="customerSearch" class="form-control form-control-sm rounded px-3 ps-5"
                    placeholder="Search..." autocomplete="off" style="height: 38px; font-size: 14px;">

                <!-- Search Results -->
                <div id="searchResults" class="list-group bg-white position-absolute rounded shadow mt-1 w-100"
                    style="z-index: 1050; max-height: 400px; overflow-y: auto; display: none; top: 100%; left: 0;">
                </div>
            </div>

            <!-- Notifications -->
            @if($user->role !== 'staff')
            <li class="nav-item package-alert-trigger">
                <button type="button" class="nav-link package-alert-btn eye-btn-hader" id="packageExpiryReminderBtn"
                    title="View package expiry reminder">
                    <i class="fa-regular fa-clock" style="font-size: 20px;color:#1b2850 ;"></i>
                </button>
                <!-- <span class="package-alert-badge"></span> -->
            </li>

            <li class="nav-item dropdown notification-wrapper">
                <a href="javascript:void(0);" class="nav-link position-relative" id="notificationToggle">
                    <i class="fa fa-bell notification-bell"></i>
                    <span id="notificationCount" class="notification-badge d-none">0</span>
                </a>

                <!-- Notification Dropdown -->
                <div id="notificationMenu" class="notification-dropdown">
                    <div class="notification-header">
                        <span>Notifications</span>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('notifications.index') }}" class="text-decoration-none">View All</a>
                            {{-- <button onclick="markAllNotificationsAsRead()" id="markAllReadBtn" class="btn btn-link btn-sm p-0 text-decoration-none" style="display: none;">Mark all as read</button> --}}
                        </div>
                    </div>
                    <div class="notification-body" id="notificationList">
                        <div class="empty-notification">
                            <i class="fa fa-bell-slash"></i>
                            No notifications
                        </div>
                    </div>
                    <div class="notification-footer">
                        <a href="{{ route('notifications.index') }}" class="text-decoration-none">View all notifications
                            →</a>
                    </div>
                </div>
            </li>
            @endif

            <!-- New Bill Dropdown -->
            @if (in_array($user->role, ['sales-manager', 'inventory-manager', 'admin']))
            {{-- New Purchase Button --}}
            <div class="me-1">
                <a href="{{ route('purchase.add') }}"
                    class="btn btn-sm d-flex align-items-center justify-content-center"
                    style="height: 38px; background-color: #ff9f43; color: white; border-radius: 6px; border: none;">
                    <i class="fa fa-plus me-1"></i> Material In
                </a>
            </div>
                <div class="dropdown me-1">
                    {{-- <button
                        class="btn btn-sm d-flex align-items-center justify-content-center header-new-order-button dropdown-toggle"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        style="height: 38px; background-color: #ff9f43; color: white; border-radius: 6px; border: none;">
                        <i class="fa fa-plus me-1"></i> Material Out
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <i class="fa fa-plus me-1"></i> Material Out
                    </button> --}}
                    <a href="{{ route('sales.add', ['sale_type' => 'sales', 'entry_type' => 'package']) }}"
                    class="btn btn-sm d-flex align-items-center justify-content-center"
                    style="height: 38px; background-color: #ff9f43; color: white; border-radius: 6px; border: none;">
                    <i class="fa fa-plus me-1"></i> Subscription
                </a>
                    {{-- <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('sales.add', ['sale_type' => 'sales']) }}">
                                New Sales
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('sales.add', ['sale_type' => 'quotation']) }}">
                                New Quotation
                            </a>
                        </li>
                    </ul> --}}
                </div>
            @endif
        </div>{{-- END .tab-view --}}

        @if ($user->role === 'staff')
        <li class="nav-item" id="headerAttendanceContainer"
            style="display:flex; align-items:center; gap:8px; margin-right:12px;">
            <button id="btnHeaderCheckIn" class="btn-check-in"
                style="display:flex; align-items:center; height:38px; background:#ff9f43; color:#fff;
                       border:none; border-radius:6px; padding:0 15px; font-weight:600;
                       font-size:13px; cursor:pointer; gap:6px; white-space:nowrap;">
                <i class="fa fa-sign-in-alt"></i>&nbsp;Check In
            </button>
            <button id="btnHeaderCheckOut" class="btn-check-out"
                style="display:none; align-items:center; height:38px; background:#ff9f43; color:#fff;
                       border:none; border-radius:6px; padding:0 15px; font-weight:600;
                       font-size:13px; cursor:pointer; gap:6px; white-space:nowrap;">
                <i class="fa fa-sign-out-alt"></i>&nbsp;Check Out
            </button>
        </li>
        @endif

        <li class="nav-item dropdown has-arrow main-drop">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                <span class="user-img">
                    <img src="{{ !empty($user->profile_image) ? env('ImagePath') . '/storage/' . $user->profile_image : env('ImagePath') . '/admin/assets/img/customer/customer5.jpg' }}"
                        alt="">
                    <span class="status online"></span>
                </span>
            </a>
            <div class="dropdown-menu menu-drop-user">
                <div class="profilename">
                    <div class="profileset">
                        <span class="user-img">
                            <img src="{{ !empty($user->profile_image) ? env('ImagePath') . '/storage/' . $user->profile_image : env('ImagePath') . '/admin/assets/img/customer/customer5.jpg' }}"
                                alt="">
                        </span>
                        <div class="profilesets">
                            <h6>{{ $user->name ?? 'User' }}</h6>
                            <h5>{{ ucfirst($user->role ?? 'user') }}</h5>
                        </div>
                    </div>
                    <hr class="m-0">
                    <a class="dropdown-item" href="{{ route('auth.profile') }}">
                        <i class="me-2" data-feather="user"></i> My Profile
                    </a>
                    @if ($user->role === 'admin')
                        <a class="dropdown-item" href="{{ route('setting.generalsettings') }}">
                            <i class="me-2" data-feather="settings"></i> Settings
                        </a>
                        <a class="dropdown-item new_branch" href="{{ route('subbranch.list') }}">
                            <i class="me-2" data-feather="layers"></i> My Branch
                        </a>
                    @endif
                    <hr class="m-0">
                    <a class="dropdown-item logout pb-0" href="{{ route('logout') }}">
                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/log-out.svg' }}" class="me-2"
                            alt="img"> Logout
                    </a>
                </div>
            </div>
        </li>
    </ul>

    @if ($user->role === 'staff')
    <div class="mobile-attendance-btn d-lg-none" style="position: absolute; right: 55px; top: 13px;">
        <button class="btn-check-in"
            style="display:flex; align-items:center; height:34px; background:#ff9f43; color:#fff;
                   border:none; border-radius:6px; padding:0 12px; font-weight:600;
                   font-size:12px; cursor:pointer; gap:4px; white-space:nowrap;">
            <i class="fa fa-sign-in-alt"></i>&nbsp;Check In
        </button>
        <button class="btn-check-out"
            style="display:none; align-items:center; height:34px; background:#ff9f43; color:#fff;
                   border:none; border-radius:6px; padding:0 12px; font-weight:600;
                   font-size:12px; cursor:pointer; gap:4px; white-space:nowrap;">
            <i class="fa fa-sign-out-alt"></i>&nbsp;Check Out
        </button>
    </div>
    @endif

    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="{{ route('auth.profile') }}">My Profile</a>
            @if ($user->role === 'admin')
                <a class="dropdown-item" href="{{ route('setting.generalsettings') }}">Settings</a>
                <a class="dropdown-item new_branch" href="{{ route('subbranch.list') }}">My Branch</a>
            @endif
            <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
        </div>
    </div>
</div>

<div class="modal fade package-expiry-modal" id="packageExpiryReminderModal" tabindex="-1"
    aria-labelledby="packageExpiryReminderLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header align-items-start">
                <div>
                    <h5 class="modal-title" id="packageExpiryReminderLabel">Subscriptions Expiring Soon</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="package-expiry-total">Total: <span id="packageExpiryReminderCount">0</span></span>
                    <button type="button" class="package-expiry-close-btn" data-bs-dismiss="modal"
                        aria-label="Close">&times;</button>
                </div>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table package-expiry-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Package</th>
                                <th>End Date</th>
                            </tr>
                        </thead>
                        <tbody id="packageExpiryReminderBody">
                            <tr>
                                <td colspan="5" class="text-center text-muted">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <button type="button" class="btn package-expiry-ok-btn px-4" data-bs-dismiss="modal">Ok</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const currentUserRole = "{{ auth()->user()->role }}";
        const currentUserId = "{{ auth()->user()->id }}";
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const triggerButton = document.getElementById('packageExpiryReminderBtn');
            const modalElement = document.getElementById('packageExpiryReminderModal');
            const tableBody = document.getElementById('packageExpiryReminderBody');
            const totalCountElement = document.getElementById('packageExpiryReminderCount');

            if (!triggerButton || !modalElement || !tableBody || !totalCountElement || typeof bootstrap ===
                'undefined') {
                return;
            }

            const reminderModal = new bootstrap.Modal(modalElement);
            const endpoint = "{{ route('package.expiry.reminder') }}";

            const escapeHtml = (value) => {
                const text = String(value ?? '');
                return text
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            const formatDate = (value) => {
                if (!value) {
                    return 'N/A';
                }

                const date = new Date(value + 'T00:00:00');
                if (Number.isNaN(date.getTime())) {
                    return value;
                }

                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                return day + '/' + month + '/' + year;
            };

            const renderRows = (packages) => {
                if (!Array.isArray(packages) || packages.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No expiring packages found</td></tr>';
                    return;
                }

                tableBody.innerHTML = packages.map((item, index) => {
                    const customerName = escapeHtml(item.customer_name || 'N/A');
                    const customerUsername = item.customer_username ?
                        '<span class="package-customer-username">' + escapeHtml(item.customer_username) + '</span>' :
                        '';
                    const phone = escapeHtml(item.customer_phone || 'N/A');
                    const packageName = escapeHtml(item.package_name || 'N/A');
                    const endDate = formatDate(item.end_date);

                    return '<tr>' +
                        '<td>' + (index + 1) + '</td>' +
                        '<td class="package-expiry-customer-cell"><span class="package-customer-name">' + customerName +
                        '</span>' + customerUsername + '</td>' +
                        '<td>' + phone + '</td>' +
                        '<td class="package-expiry-package-cell">' + packageName + '</td>' +
                        '<td class="package-expiry-end-date">' + endDate + '</td>' +
                        '</tr>';
                }).join('');
            };

            const loadAndOpenReminder = async () => {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Loading...</td></tr>';
                totalCountElement.textContent = '0';
                reminderModal.show();

                try {
                    const response = await fetch(endpoint, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                                'content') || ''
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        throw new Error('Failed to fetch reminder data.');
                    }

                    const data = await response.json();
                    totalCountElement.textContent = String(data.count ?? 0);
                    renderRows(data.packages ?? []);
                } catch (error) {
                    tableBody.innerHTML =
                        '<tr><td colspan="5" class="text-center text-danger">Unable to load reminder data.</td></tr>';
                }
            };

            triggerButton.addEventListener('click', function(event) {
                event.preventDefault();
                loadAndOpenReminder();
            });
        });
    </script>

    <script>
        // ==================== ATTENDANCE CHECK IN/OUT ====================
        (function() {
            // ── Debug: log current user role ───────────────────────────────
            console.log('[Attendance] currentUserRole =', typeof currentUserRole !== 'undefined' ? currentUserRole : 'UNDEFINED');

            // Guard: only run for staff role
            if (typeof currentUserRole === 'undefined' || currentUserRole !== 'staff') {
                console.log('[Attendance] Skipping — user is not staff.');
                return;
            }

            var btnIns  = document.querySelectorAll('.btn-check-in');
            var btnOuts = document.querySelectorAll('.btn-check-out');

            console.log('[Attendance] check-in buttons found:', btnIns.length, '| check-out buttons found:', btnOuts.length);

            if (btnIns.length === 0 || btnOuts.length === 0) return;

            var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute('content');

            // ── State helpers ──────────────────────────────────────────────
            function showCheckIn()  {
                btnIns.forEach(function(btn) { btn.style.display = 'flex'; });
                btnOuts.forEach(function(btn) { btn.style.display = 'none'; });
                console.log('[Attendance] → Showing Check In');
            }
            function showCheckOut() {
                btnIns.forEach(function(btn) { btn.style.display = 'none'; });
                btnOuts.forEach(function(btn) { btn.style.display = 'flex'; });
                console.log('[Attendance] → Showing Check Out');
            }
            // NOTE: hideAll() intentionally removed — after checkout we always show Check In
            // to allow multiple sessions per day (lunch break re-check-in)

            // ── Fetch today's status on page load ──────────────────────────
            function fetchStatus() {
                fetch("{{ route('staff.checkstatus') }}", {
                    method: 'GET',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                })
                .then(function(r) {
                    console.log('[Attendance] status response HTTP:', r.status);
                    return r.ok ? r.json() : Promise.reject('HTTP ' + r.status);
                })
                .then(function(data) {
                    console.log('[Attendance] status data:', data);
                    if (data.status === 'checked_in') {
                        showCheckOut();
                    } else {
                        // 'not_checked_in' OR anything else (including 'checked_out') → show Check In
                        showCheckIn();
                    }
                })
                .catch(function(err) {
                    console.warn('[Attendance] status fetch failed:', err);
                    showCheckIn(); // safe fallback
                });
            }

            fetchStatus();

            // ── Haversine distance calculation (frontend) ─────────────────
            function calculateDistance(lat1, lon1, lat2, lon2) {
                lat1 = parseFloat(lat1);
                lon1 = parseFloat(lon1);
                lat2 = parseFloat(lat2);
                lon2 = parseFloat(lon2);

                var R = 6371000; // Earth radius in METERS
                var dLat = (lat2 - lat1) * Math.PI / 180;
                var dLon = (lon2 - lon1) * Math.PI / 180;
                var a =
                    Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(lat1 * Math.PI/180) *
                    Math.cos(lat2 * Math.PI/180) *
                    Math.sin(dLon/2) * Math.sin(dLon/2);
                var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                return R * c; // Returns distance in METERS
            }

            // ── Get accurate GPS location with retry ──────────────────────
            function getAccurateLocation(successCallback, errorCallback) {
                if (!navigator.geolocation) {
                    errorCallback('Geolocation not supported on this device.');
                    return;
                }

                var attempts = 0;
                var maxAttempts = 2;

                function tryGetLocation() {
                    attempts++;
                    console.log('[CheckIn] GPS attempt ' + attempts + '/' + maxAttempts);

                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            var accuracy = position.coords.accuracy;
                            console.log('[CheckIn] GPS success — accuracy: ' + accuracy + 'm');

                            // If accuracy is very poor (>1000m) and we have retries left, try again
                            if (accuracy > 1000 && attempts < maxAttempts) {
                                console.log('[CheckIn] Accuracy too low (' + accuracy + 'm), retrying...');
                                setTimeout(tryGetLocation, 1500);
                                return;
                            }

                            successCallback(
                                position.coords.latitude,
                                position.coords.longitude,
                                accuracy
                            );
                        },
                        function(error) {
                            console.warn('[CheckIn] GPS error (attempt ' + attempts + '):', error.code, error.message);

                            // If timeout and we have retries left, try once more with longer timeout
                            if (error.code === 3 && attempts < maxAttempts) {
                                console.log('[CheckIn] Timeout — retrying with longer timeout...');
                                setTimeout(tryGetLocation, 500);
                                return;
                            }

                            errorCallback(error);
                        },
                        {
                            enableHighAccuracy: true,  // FORCE real GPS hardware
                            timeout: 15000,            // Wait 15 seconds for GPS lock
                            maximumAge: 0              // NO cached location — always fresh
                        }
                    );
                }

                tryGetLocation();
            }

            // ── Check In click ─────────────────────────────────────────────
            btnIns.forEach(function(btn) {
                btn.addEventListener('click', function() {

                    // Disable all check-in buttons and show spinner
                    btnIns.forEach(function(b) {
                        b.disabled = true;
                        b.innerHTML = '<i class="fa fa-spinner fa-spin"></i>&nbsp;Getting GPS...';
                    });

                    // ── Helper: reset all buttons back to normal ────────────
                    function resetBtnIns() {
                        btnIns.forEach(function(b) {
                            b.disabled = false;
                            b.innerHTML = '<i class="fa fa-sign-in-alt"></i>&nbsp;Check In';
                        });
                    }

                    // ── Helper: POST lat/lon to check-in route ──────────────
                    function doCheckIn(latitude, longitude) {
                        btnIns.forEach(function(b) {
                            b.innerHTML = '<i class="fa fa-spinner fa-spin"></i>&nbsp;Checking In...';
                        });

                        var body = {};
                        if (latitude !== undefined && longitude !== undefined) {
                            body.latitude  = latitude;
                            body.longitude = longitude;
                        }

                        fetch("{{ route('staff.checkin') }}", {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify(body)
                        })
                        .then(function(r) { return r.json(); })
                        .then(function(data) {
                            if (data.success) {
                                Swal.fire({ toast:true, position:'top', icon:'success', title: data.message, showConfirmButton:false, timer:1500, timerProgressBar:true })
                                    .then(function() { window.location.reload(); });
                                showCheckOut();
                            } else {
                                Swal.fire({ toast:true, position:'top', icon:'error', title: data.error || 'Check In failed.', showConfirmButton:false, timer:5000 });
                            }
                        })
                        .catch(function() {
                            Swal.fire({ toast:true, position:'top', icon:'error', title:'Check In failed. Please try again.', showConfirmButton:false, timer:3000 });
                        })
                        .finally(resetBtnIns);
                    }

                    // ── Main flow: get GPS then check in ───────────────────
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            function(position) {
                                var lat      = position.coords.latitude;
                                var lon      = position.coords.longitude;
                                var accuracy = position.coords.accuracy;
                                console.log('[CheckIn] GPS: ' + lat + ', ' + lon + ' | Accuracy: ' + accuracy + 'm');
                                // Always proceed with GPS coords — server validates distance
                                doCheckIn(lat, lon);
                            },
                            function(error) {
                                console.warn('[CheckIn] GPS error (code ' + error.code + '):', error.message);
                                if (error.code === 1) {
                                    // PERMISSION_DENIED — must ask user to allow
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Location Access Required',
                                        html: 'Please allow location access in your browser and try again.<br><br><small>On iPhone: Settings → Safari → Location → Allow</small>',
                                        confirmButtonText: 'OK'
                                    });
                                    resetBtnIns();
                                } else {
                                    // GPS timeout / unavailable — proceed without coords
                                    doCheckIn();
                                }
                            },
                            {
                                enableHighAccuracy: true,
                                timeout:            15000,
                                maximumAge:         0
                            }
                        );
                    } else {
                        // Geolocation not supported — proceed without coords
                        doCheckIn();
                    }

                }); // end click listener
            }); // end btnIns.forEach



            // ── Check Out click ────────────────────────────────────────────
            btnOuts.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    btnOuts.forEach(function(b) { b.disabled = true; });
                    fetch("{{ route('staff.checkout') }}", {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken },
                        credentials: 'same-origin'
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (data.success) {
                            Swal.fire({ toast:true, position:'top', icon:'success', title: data.message, showConfirmButton:false, timer:1500, timerProgressBar:true }).then(function() {
                                window.location.reload();
                            });
                            // After checkout → show Check In again (multi-session support)
                            showCheckIn();
                        } else {
                            Swal.fire({ toast:true, position:'top', icon:'error', title: data.error || 'Check Out failed.', showConfirmButton:false, timer:3000 });
                        }
                    })
                    .catch(function() {
                        Swal.fire({ toast:true, position:'top', icon:'error', title:'Check Out failed. Please try again.', showConfirmButton:false, timer:3000 });
                    })
                    .finally(function() { 
                        btnOuts.forEach(function(b) { b.disabled = false; }); 
                    });
                });
            });

        })();
    </script>

    <script>
        // // ==================== SEARCH FUNCTIONALITY ====================
        // document.addEventListener('DOMContentLoaded', function() {
        //     const searchInput = document.getElementById('customerSearch');
        //     const resultBox = document.getElementById('searchResults');

        //     if (searchInput) {
        //         searchInput.addEventListener('input', function() {
        //             const query = this.value.trim();

        //             if (query.length < 1) {
        //                 resultBox.style.display = 'none';
        //                 return;
        //             }

        //             fetch(`/search-users?query=${encodeURIComponent(query)}`)
        //                 .then(response => response.json())
        //                 .then(data => {
        //                     resultBox.innerHTML = '';
        //                     let hasResults = false;

        //                     // Customers section
        //                     if (['admin', 'sales-manager', 'inventory-manager'].includes(currentUserRole) && data.users?.length > 0) {
        //                         hasResults = true;
        //                         resultBox.innerHTML += `<div class="list-group-item fw-bold bg-light">Customers</div>`;
        //                         data.users.forEach(user => {
        //                             const profileUrl = `/customer-view/${user.id}`;
        //                             resultBox.innerHTML += `
    //                                 <a href="${profileUrl}" class="list-group-item list-group-item-action d-flex align-items-center">
    //                                     <img src="${user.profile_image}" alt="User Image" class="rounded-circle me-2" style="width:35px; height:35px; object-fit: cover;">
    //                                     <div>
    //                                         <strong>${escapeHtml(user.name) ?? 'N/A'}</strong><br>
    //                                         <small class="text-muted">${escapeHtml(user.email) ?? 'N/A'}</small>
    //                                     </div>
    //                                 </a>
    //                             `;
        //                         });
        //                     }

        //                     // Vendors section
        //                     if (['admin', 'purchase-manager', 'inventory-manager'].includes(currentUserRole) && data.vendors?.length > 0) {
        //                         hasResults = true;
        //                         resultBox.innerHTML += `<div class="list-group-item fw-bold bg-light mt-2">Vendors</div>`;
        //                         data.vendors.forEach(vendor => {
        //                             const vendorUrl = `/vendor-view/${vendor.id}`;
        //                             resultBox.innerHTML += `
    //                                 <a href="${vendorUrl}" class="list-group-item list-group-item-action d-flex align-items-center">
    //                                     <img src="${vendor.profile_image}" alt="Vendor Image" class="rounded-circle me-2" style="width:35px; height:35px; object-fit: cover;">
    //                                     <div>
    //                                         <strong>${escapeHtml(vendor.name) ?? 'N/A'}</strong><br>
    //                                         <small class="text-muted">${escapeHtml(vendor.email) ?? 'N/A'}</small>
    //                                     </div>
    //                                 </a>
    //                             `;
        //                         });
        //                     }

        //                     // Products section
        //                     if (['admin', 'purchase-manager', 'inventory-manager'].includes(currentUserRole) && data.products?.length > 0) {
        //                         hasResults = true;
        //                         resultBox.innerHTML += `<div class="list-group-item fw-bold bg-light mt-2">Products</div>`;
        //                         data.products.forEach(product => {
        //                             resultBox.innerHTML += `
    //                                 <a href="/product-view/${product.id}" class="list-group-item list-group-item-action d-flex align-items-center">
    //                                     <img src="${product.image}" alt="Product Image" class="rounded me-2" style="width:35px; height:35px; object-fit: cover;">
    //                                     <div>
    //                                         <strong>${escapeHtml(product.name) ?? 'N/A'}</strong><br>
    //                                         <small class="text-muted">Price: ₹${product.price ?? 'N/A'}</small>
    //                                     </div>
    //                                 </a>
    //                             `;
        //                         });
        //                     }

        //                     // Orders section
        //                     if (['admin', 'sales-manager', 'inventory-manager'].includes(currentUserRole) && data.orders?.length > 0) {
        //                         hasResults = true;
        //                         resultBox.innerHTML += `<div class="list-group-item fw-bold bg-light mt-2">Orders</div>`;
        //                         data.orders.forEach(order => {
        //                             resultBox.innerHTML += `
    //                                 <a href="/sales-details/${order.id}" class="list-group-item list-group-item-action">
    //                                     <div class="d-flex align-items-center mb-1">
    //                                         <img src="{{ env('ImagePath') . '/admin/assets/img/icons/cart.svg' }}" width="20" height="20" class="me-2" alt="cart">
    //                                         <strong>Order #: ${order.order_number ?? 'N/A'}</strong>
    //                                     </div>
    //                                     <div>
    //                                         <small>Customer: ${escapeHtml(order.user_name) ?? 'N/A'}</small><br>
    //                                         <small>Total: ₹${order.total_amount ?? 'N/A'} | Status: ${order.payment_status ?? 'N/A'}</small>
    //                                     </div>
    //                                 </a>
    //                             `;
        //                         });
        //                     }

        //                     if (!hasResults) {
        //                         resultBox.innerHTML = '<div class="list-group-item text-center text-muted">No results found</div>';
        //                     }

        //                     resultBox.style.display = 'block';
        //                 })
        //                 .catch(error => {
        //                     console.error('Search error:', error);
        //                     resultBox.innerHTML = '<div class="list-group-item text-center text-danger">Error loading results</div>';
        //                     resultBox.style.display = 'block';
        //                 });
        //         });
        //     }

        //     // Hide dropdown on outside click
        //     document.addEventListener('click', function(e) {
        //         if (searchInput && resultBox && !searchInput.contains(e.target) && !resultBox.contains(e.target)) {
        //             resultBox.style.display = 'none';
        //         }
        //     });
        // });

        // // Helper function to escape HTML
        // function escapeHtml(text) {
        //     if (!text) return '';
        //     const div = document.createElement('div');
        //     div.textContent = text;
        //     return div.innerHTML;
        // }

        // // ==================== SIDEBAR TOGGLE FUNCTIONALITY ====================
        // $(document).on('mouseover', function(e) {
        //     const $toggleBtn = $('#toggle_btn1');
        //     const isTabletSize = $(window).width() >= 768 && $(window).width() <= 1024;
        //     const isButtonAvailable = $toggleBtn.length > 0 && (isTabletSize || $toggleBtn.is(':visible'));

        //     if ($('body').hasClass('mini-sidebar') && isButtonAvailable) {
        //         const isInsideSidebar = $(e.target).closest('.sidebar').length;
        //         if (isInsideSidebar) {
        //             $('body').addClass('expand-menu');
        //             $('.subdrop + ul').slideDown();
        //         } else {
        //             $('body').removeClass('expand-menu');
        //             $('.subdrop + ul').slideUp();
        //         }
        //     }
        // });

        // // Toggle button handler
        // $(document).on('click', '#toggle_btn1', function(e) {
        //     e.preventDefault();
        //     e.stopPropagation();

        //     if ($(this).data('processing')) {
        //         return false;
        //     }
        //     $(this).data('processing', true);

        //     const body = $('body');
        //     const $btn = $(this);

        //     if (body.hasClass('mini-sidebar')) {
        //         body.removeClass('mini-sidebar');
        //         $btn.addClass('active');
        //         $('.subdrop + ul').slideDown();
        //         localStorage.setItem('screenModeNightTokenState', 'night');
        //         setTimeout(function() {
        //             body.removeClass('mini-sidebar');
        //             $('.header-left').addClass('active');
        //         }, 100);
        //     } else {
        //         body.addClass('mini-sidebar');
        //         $btn.removeClass('active');
        //         $('.subdrop + ul').slideUp();
        //         localStorage.removeItem('screenModeNightTokenState');
        //         setTimeout(function() {
        //             body.addClass('mini-sidebar');
        //             $('.header-left').removeClass('active');
        //         }, 100);
        //     }

        //     setTimeout(() => {
        //         $btn.data('processing', false);
        //     }, 300);

        //     return false;
        // });

        // // ==================== BRANCH DROPDOWN FUNCTIONALITY ====================
        // (function initializeBranchDropdown() {
        //     const container = document.getElementById('subBranchContainer');
        //     const select = document.getElementById('subBrandSelect');
        //     if (container) {
        //         container.style.display = 'block';
        //     }
        //     if (select) {
        //         select.innerHTML = "";
        //         const mainOption = document.createElement('option');
        //         mainOption.value = "";
        //         mainOption.textContent = 'Main Branch';
        //         select.appendChild(mainOption);
        //         if (window.$ && $.fn && $.fn.select2) {
        //             $('#subBrandSelect').select2({
        //                 placeholder: 'Select a branch',
        //                 allowClear: true
        //             });
        //         }
        //     }
        // })();

        // fetch('/api/get_subadmin', {
        //     headers: {
        //         "Authorization": "Bearer " + localStorage.getItem("authToken"),
        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //     }
        // })
        // .then(res => res.json())
        // .then(response => {
        //     if (!response) {
        //         console.warn('No response from /api/get_subadmin');
        //         return;
        //     }

        //     const select = document.getElementById("subBrandSelect");
        //     if (!select) return;

        //     select.innerHTML = "";
        //     document.getElementById('subBranchContainer').style.display = 'block';

        //     const mainOption = document.createElement("option");
        //     mainOption.value = "";
        //     mainOption.textContent = "Main Branch";
        //     select.appendChild(mainOption);

        //     (response.data || []).forEach(function(item) {
        //         const option = document.createElement("option");
        //         option.value = item.id;
        //         option.textContent = item.name;
        //         select.appendChild(option);
        //     });

        //     if (window.$ && $.fn && $.fn.select2) {
        //         $('#subBrandSelect').select2({
        //             placeholder: 'Select a branch',
        //             allowClear: true
        //         });
        //     }

        //     const savedId = localStorage.getItem('selectedSubAdminId');
        //     if (savedId) {
        //         const exists = (response.data || []).some(function(item) {
        //             return String(item.id) === String(savedId);
        //         });
        //         if (exists) {
        //             $('#subBrandSelect').val(savedId).trigger('change.select2');
        //         } else {
        //             $.post('/clear-subadmin-session', {
        //                 _token: $('meta[name="csrf-token"]').attr('content')
        //             }, function() {
        //                 localStorage.removeItem('selectedSubAdminId');
        //             });
        //         }
        //     }
        // })
        // .catch(function(error) {
        //     console.error('Failed to load sub-admin list:', error);
        // });

        // $('#subBrandSelect').on('change', function() {
        //     const selectedId = $(this).val();
        //     const selectedText = $(this).find('option:selected').text() || '';
        //     $('#currentSelection').text(selectedId ? ('Selected: ' + selectedText) : '');

        //     if (selectedId) {
        //         localStorage.setItem('selectedSubAdminId', selectedId);
        //         $.post('/set-subadmin-session', {
        //             _token: $('meta[name="csrf-token"]').attr('content'),
        //             subAdminId: selectedId
        //         }, function() {
        //             window.location.href = "{{ route('auth.dashboard') }}";
        //         });
        //     } else if (selectedText === "Main Branch") {
        //         $.post('/clear-subadmin-session', {
        //             _token: $('meta[name="csrf-token"]').attr('content')
        //         }, function() {
        //             localStorage.removeItem('selectedSubAdminId');
        //             window.location.href = '/dashboard';
        //         });
        //     }
        // });

        // // ==================== NOTIFICATION FUNCTIONALITY ====================
        // let notificationRefreshInterval = null;

        // document.addEventListener('DOMContentLoaded', function() {
        //     initializeNotifications();

        //     // Auto-refresh every 30 seconds
        //     if (notificationRefreshInterval) {
        //         clearInterval(notificationRefreshInterval);
        //     }
        //     notificationRefreshInterval = setInterval(() => {
        //         const menu = document.getElementById('notificationMenu');
        //         if (menu && menu.style.display === 'block') {
        //             loadNotifications();
        //         }
        //     }, 30000);
        // });

        // function initializeNotifications() {
        //     const notificationToggle = document.getElementById('notificationToggle');
        //     const notificationMenu = document.getElementById('notificationMenu');

        //     if (notificationToggle) {
        //         // Remove any existing event listeners
        //         const newToggle = notificationToggle.cloneNode(true);
        //         notificationToggle.parentNode.replaceChild(newToggle, notificationToggle);

        //         newToggle.addEventListener('click', function(e) {
        //             e.preventDefault();
        //             e.stopPropagation();

        //             if (notificationMenu.style.display === 'block') {
        //                 notificationMenu.style.display = 'none';
        //             } else {
        //                 loadNotifications();
        //                 notificationMenu.style.display = 'block';
        //             }
        //         });
        //     }

        //     // Close dropdown when clicking outside
        //     document.addEventListener('click', function(e) {
        //         if (notificationToggle && notificationMenu) {
        //             if (!notificationToggle.contains(e.target) && !notificationMenu.contains(e.target)) {
        //                 notificationMenu.style.display = 'none';
        //             }
        //         }
        //     });

        //     // Initial load
        //     loadNotifications();
        // }

        // function loadNotifications() {
        //     const token = document.querySelector('meta[name="csrf-token"]');
        //     if (!token) {
        //         console.error('CSRF token not found');
        //         return;
        //     }

        //     fetch('/notifications', {
        //         headers: {
        //             'X-CSRF-TOKEN': token.getAttribute('content'),
        //             'Content-Type': 'application/json',
        //             'Accept': 'application/json'
        //         },
        //         credentials: 'same-origin'
        //     })
        //     .then(response => {
        //         if (!response.ok) {
        //             throw new Error('Network response was not ok');
        //         }
        //         return response.json();
        //     })
        //     .then(response => {
        //         const list = document.getElementById('notificationList');
        //         const count = document.getElementById('notificationCount');
        //         const markAllBtn = document.getElementById('markAllReadBtn');

        //         if (!list) return;

        //         list.innerHTML = '';

        //         if (!response.status || !response.data || response.data.length === 0) {
        //             list.innerHTML = `
    //                 <div class="empty-notification">
    //                     <i class="fa fa-bell-slash"></i>
    //                     No notifications
    //                 </div>
    //             `;
        //             if (count) count.classList.add('d-none');
        //             if (markAllBtn) markAllBtn.style.display = 'none';
        //             return;
        //         }

        //         // Update count badge
        //         if (count) {
        //             const unreadCount = response.count || response.data.filter(n => !n.is_read).length;
        //             if (unreadCount > 0) {
        //                 count.innerText = unreadCount > 99 ? '99+' : unreadCount;
        //                 count.classList.remove('d-none');
        //             } else {
        //                 count.classList.add('d-none');
        //             }
        //         }

        //         // Show mark all button if there are unread notifications
        //         if (markAllBtn) {
        //             const hasUnread = response.data.some(n => !n.is_read);
        //             markAllBtn.style.display = hasUnread ? 'block' : 'none';
        //         }

        //         // Render notifications
        //         response.data.forEach(item => {
        //             const notificationItem = document.createElement('div');
        //             notificationItem.className = `notification-item ${!item.is_read ? 'unread-notification' : ''}`;
        //             notificationItem.setAttribute('data-id', item.id);
        //             notificationItem.onclick = function() {
        //                 handleNotificationClick(item.id, item.link);
        //             };

        //             notificationItem.innerHTML = `
    //                 <div class="d-flex justify-content-between align-items-start">
    //                     <div class="flex-grow-1">
    //                         <strong class="notification-title">${escapeHtml(item.title)}</strong>
    //                         <span class="notification-message">${escapeHtml(item.message)}</span>
    //                         <small class="notification-time">
    //                             <i class="fa fa-clock-o"></i>
    //                             ${formatDate(item.created_at)}
    //                         </small>
    //                     </div>
    //                     ${!item.is_read ? '<span class="notification-dot"></span>' : ''}
    //                 </div>
    //             `;

        //             list.appendChild(notificationItem);
        //         });
        //     })
        //     .catch(error => {
        //         console.error('Error loading notifications:', error);
        //         const list = document.getElementById('notificationList');
        //         if (list) {
        //             list.innerHTML = `
    //                 <div class="empty-notification text-danger">
    //                     <i class="fa fa-exclamation-circle"></i>
    //                     Failed to load notifications
    //                 </div>
    //             `;
        //         }
        //     });
        // }

        // function handleNotificationClick(id, link) {
        //     // Mark as read
        //     const token = document.querySelector('meta[name="csrf-token"]');
        //     if (!token) return;

        //     fetch(`/notifications/${id}/read`, {
        //         method: 'POST',
        //         headers: {
        //             'X-CSRF-TOKEN': token.getAttribute('content'),
        //             'Content-Type': 'application/json'
        //         },
        //         credentials: 'same-origin'
        //     })
        //     .then(() => {
        //         // Update the UI
        //         const notificationItem = document.querySelector(`.notification-item[data-id="${id}"]`);
        //         if (notificationItem) {
        //             notificationItem.classList.remove('unread-notification');
        //             const dot = notificationItem.querySelector('.notification-dot');
        //             if (dot) dot.remove();
        //         }

        //         // Update count
        //         updateNotificationCount();

        //         // Redirect if link exists
        //         if (link && link !== '#') {
        //             window.location.href = link;
        //         }
        //     })
        //     .catch(error => {
        //         console.error('Error marking notification as read:', error);
        //         // Still redirect even if marking fails
        //         if (link && link !== '#') {
        //             window.location.href = link;
        //         }
        //     });
        // }

        // function markAllNotificationsAsRead() {
        //     const token = document.querySelector('meta[name="csrf-token"]');
        //     if (!token) return;

        //     fetch('/notifications/mark-all-read', {
        //         method: 'POST',
        //         headers: {
        //             'X-CSRF-TOKEN': token.getAttribute('content'),
        //             'Content-Type': 'application/json'
        //         },
        //         credentials: 'same-origin'
        //     })
        //     .then(response => response.json())
        //     .then(() => {
        //         // Reload notifications to update UI
        //         loadNotifications();
        //     })
        //     .catch(error => {
        //         console.error('Error marking all as read:', error);
        //     });
        // }

        // function updateNotificationCount() {
        //     const token = document.querySelector('meta[name="csrf-token"]');
        //     if (!token) return;

        //     fetch('/notifications', {
        //         headers: {
        //             'X-CSRF-TOKEN': token.getAttribute('content'),
        //             'Content-Type': 'application/json'
        //         },
        //         credentials: 'same-origin'
        //     })
        //     .then(response => response.json())
        //     .then(response => {
        //         const count = document.getElementById('notificationCount');
        //         if (count) {
        //             const unreadCount = response.count || (response.data ? response.data.filter(n => !n.is_read).length : 0);
        //             if (unreadCount > 0) {
        //                 count.innerText = unreadCount > 99 ? '99+' : unreadCount;
        //                 count.classList.remove('d-none');
        //             } else {
        //                 count.classList.add('d-none');
        //             }
        //         }
        //     })
        //     .catch(error => {
        //         console.error('Error updating count:', error);
        //     });
        // }

        // function formatDate(dateString) {
        //     const date = new Date(dateString);
        //     const now = new Date();
        //     const diffMs = now - date;
        //     const diffMins = Math.floor(diffMs / 60000);
        //     const diffHours = Math.floor(diffMs / 3600000);
        //     const diffDays = Math.floor(diffMs / 86400000);

        //     if (diffMins < 1) return 'Just now';
        //     if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
        //     if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
        //     if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;

        //     return date.toLocaleDateString('en-IN', {
        //         day: 'numeric',
        //         month: 'short',
        //         year: 'numeric'
        //     });
        // }

        // ==================== SEARCH FUNCTIONALITY ====================
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('customerSearch');
            const resultBox = document.getElementById('searchResults');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.trim();

                    if (query.length < 1) {
                        resultBox.style.display = 'none';
                        return;
                    }

                    fetch(`/search-users?query=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            resultBox.innerHTML = '';
                            let hasResults = false;

                            // ✅ Customers section
                            if (['admin', 'sales-manager', 'inventory-manager', 'staff'].includes(
                                    currentUserRole) && data.users?.length > 0) {
                                hasResults = true;
                                resultBox.innerHTML +=
                                    `<div class="list-group-item fw-bold bg-light">Customers</div>`;
                                data.users.forEach(user => {
                                    const profileUrl = `/customer-view/${user.id}`;
                                    resultBox.innerHTML += `
                                    <a href="${profileUrl}" class="list-group-item list-group-item-action d-flex align-items-center">
                                        <img src="${user.profile_image}" alt="User Image" class="rounded-circle me-2" style="width:35px; height:35px; object-fit: cover;">
                                        <div>
                                            <strong>${escapeHtml(user.name) ?? 'N/A'}</strong><br>
                                            <small class="text-muted">${escapeHtml(user.email) ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                                });
                            }

                            // ✅ Vendors section
                            if (['admin', 'purchase-manager', 'inventory-manager', 'staff'].includes(
                                    currentUserRole) && data.vendors?.length > 0) {
                                hasResults = true;
                                resultBox.innerHTML +=
                                    `<div class="list-group-item fw-bold bg-light mt-2">Vendors</div>`;
                                data.vendors.forEach(vendor => {
                                    const vendorUrl = `/vendor-view/${vendor.id}`;
                                    resultBox.innerHTML += `
                                    <a href="${vendorUrl}" class="list-group-item list-group-item-action d-flex align-items-center">
                                        <img src="${vendor.profile_image}" alt="Vendor Image" class="rounded-circle me-2" style="width:35px; height:35px; object-fit: cover;">
                                        <div>
                                            <strong>${escapeHtml(vendor.name) ?? 'N/A'}</strong><br>
                                            <small class="text-muted">${escapeHtml(vendor.email) ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                                });
                            }

                            // ✅ Products section
                            if (['admin', 'purchase-manager', 'inventory-manager', 'staff'].includes(
                                    currentUserRole) && data.products?.length > 0) {
                                hasResults = true;
                                resultBox.innerHTML +=
                                    `<div class="list-group-item fw-bold bg-light mt-2">Products</div>`;
                                data.products.forEach(product => {
                                    resultBox.innerHTML += `
                                    <a href="/product-view/${product.id}" class="list-group-item list-group-item-action d-flex align-items-center">
                                        <img src="${product.image}" alt="Product Image" class="rounded me-2" style="width:35px; height:35px; object-fit: cover;">
                                        <div>
                                            <strong>${escapeHtml(product.name) ?? 'N/A'}</strong><br>
                                            <small class="text-muted">Price: ₹${product.price ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                                });
                            }

                            // ✅ Orders section
                            if (['admin', 'sales-manager', 'inventory-manager', 'staff'].includes(
                                    currentUserRole) && data.orders?.length > 0) {
                                hasResults = true;
                                resultBox.innerHTML +=
                                    `<div class="list-group-item fw-bold bg-light mt-2">Orders</div>`;
                                data.orders.forEach(order => {
                                    resultBox.innerHTML += `
                                    <a href="/sales-details/${order.id}" class="list-group-item list-group-item-action">
                                        <div class="d-flex align-items-center mb-1">
                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/cart.svg' }}" width="20" height="20" class="me-2" alt="cart">
                                            <strong>Order #: ${order.order_number ?? 'N/A'}</strong>
                                        </div>
                                        <div>
                                            <small>Customer: ${escapeHtml(order.user_name) ?? 'N/A'}</small><br>
                                            <small>Total: ₹${order.total_amount ?? 'N/A'} | Status: ${order.payment_status ?? 'N/A'}</small>
                                        </div>
                                    </a>
                                `;
                                });
                            }

                            if (!hasResults) {
                                resultBox.innerHTML =
                                    '<div class="list-group-item text-center text-muted">No results found</div>';
                            }

                            resultBox.style.display = 'block';
                        })
                        .catch(error => {
                            console.error('Search error:', error);
                            resultBox.innerHTML =
                                '<div class="list-group-item text-center text-danger">Error loading results</div>';
                            resultBox.style.display = 'block';
                        });
                });
            }

            // Hide dropdown on outside click
            document.addEventListener('click', function(e) {
                if (searchInput && resultBox && !searchInput.contains(e.target) && !resultBox.contains(e
                        .target)) {
                    resultBox.style.display = 'none';
                }
            });
        });

        // Helper function to escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // ==================== SIDEBAR TOGGLE FUNCTIONALITY ====================
        $(document).on('mouseover', function(e) {
            const $toggleBtn = $('#toggle_btn1');
            const isTabletSize = $(window).width() >= 768 && $(window).width() <= 1024;
            const isButtonAvailable = $toggleBtn.length > 0 && (isTabletSize || $toggleBtn.is(':visible'));

            if ($('body').hasClass('mini-sidebar') && isButtonAvailable) {
                const isInsideSidebar = $(e.target).closest('.sidebar').length;
                if (isInsideSidebar) {
                    $('body').addClass('expand-menu');
                    $('.subdrop + ul').slideDown();
                } else {
                    $('body').removeClass('expand-menu');
                    $('.subdrop + ul').slideUp();
                }
            }
        });

        // Toggle button handler
        $(document).on('click', '#toggle_btn1', function(e) {
            e.preventDefault();
            e.stopPropagation();

            if ($(this).data('processing')) {
                return false;
            }
            $(this).data('processing', true);

            const body = $('body');
            const $btn = $(this);

            if (body.hasClass('mini-sidebar')) {
                body.removeClass('mini-sidebar');
                $btn.addClass('active');
                $('.subdrop + ul').slideDown();
                localStorage.setItem('screenModeNightTokenState', 'night');
                setTimeout(function() {
                    body.removeClass('mini-sidebar');
                    $('.header-left').addClass('active');
                }, 100);
            } else {
                body.addClass('mini-sidebar');
                $btn.removeClass('active');
                $('.subdrop + ul').slideUp();
                localStorage.removeItem('screenModeNightTokenState');
                setTimeout(function() {
                    body.addClass('mini-sidebar');
                    $('.header-left').removeClass('active');
                }, 100);
            }

            setTimeout(() => {
                $btn.data('processing', false);
            }, 300);

            return false;
        });

        // ==================== BRANCH DROPDOWN FUNCTIONALITY ====================
        function isBranchMobileView() {
            return window.matchMedia('(max-width: 991px)').matches;
        }

        function syncMainBranchOptionVisibility() {
            const select = document.getElementById('subBrandSelect');
            if (!select) return;

            const existingMainOption = Array.from(select.options).find(function(option) {
                return option.value === '' && option.textContent.trim() === 'Main Branch';
            });

            if (isBranchMobileView()) {
                if (existingMainOption) {
                    const wasSelected = existingMainOption.selected;
                    existingMainOption.remove();
                    if (wasSelected && select.options.length > 0) {
                        select.selectedIndex = 0;
                    }
                }
                return;
            }

            if (!existingMainOption) {
                const mainOption = document.createElement('option');
                mainOption.value = '';
                mainOption.textContent = 'Main Branch';
                select.insertBefore(mainOption, select.firstChild);
            }
        }

        function applyBranchDropdownUI() {
            if (!(window.$ && $.fn && $.fn.select2)) return;

            const $select = $('#subBrandSelect');
            if (!$select.length) return;

            // On mobile, keep native select for reliable rendering in tight header space.
            if (isBranchMobileView()) {
                if ($select.data('select2')) {
                    $select.select2('destroy');
                }
                $select.css('display', 'block');
                return;
            }

            // On desktop/tablet, keep existing Select2 behavior.
            if ($select.data('select2')) {
                $select.select2('destroy');
            }
            $select.select2({
                placeholder: 'Select a branch',
                allowClear: true,
                width: '100%'
            });
        }

        (function initializeBranchDropdown() {
            const container = document.getElementById('subBranchContainer');
            const select = document.getElementById('subBrandSelect');
            if (container) {
                container.style.display = 'block';
            }
            if (select) {
                select.innerHTML = "";
                syncMainBranchOptionVisibility();
                applyBranchDropdownUI();
            }
        })();

        fetch('/api/get_subadmin', {
                headers: {
                    "Authorization": "Bearer " + localStorage.getItem("authToken"),
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .then(res => res.json())
            .then(response => {
                if (!response) {
                    console.warn('No response from /api/get_subadmin');
                    return;
                }

                const select = document.getElementById("subBrandSelect");
                if (!select) return;

                select.innerHTML = "";
                document.getElementById('subBranchContainer').style.display = 'block';

                (response.data || []).forEach(function(item) {
                    const option = document.createElement("option");
                    option.value = item.id;
                    option.textContent = item.name;
                    select.appendChild(option);
                });

                syncMainBranchOptionVisibility();
                applyBranchDropdownUI();

                const savedId = localStorage.getItem('selectedSubAdminId');
                if (savedId) {
                    const exists = (response.data || []).some(function(item) {
                        return String(item.id) === String(savedId);
                    });
                    if (exists) {
                        const $select = $('#subBrandSelect');
                        $select.val(savedId);
                        if ($select.data('select2')) {
                            $select.trigger('change.select2');
                        }
                    } else {
                        $.post('/clear-subadmin-session', {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }, function() {
                            localStorage.removeItem('selectedSubAdminId');
                        });
                    }
                }
            })
            .catch(function(error) {
                console.error('Failed to load sub-admin list:', error);
            });

        let wasBranchMobileView = isBranchMobileView();
        window.addEventListener('resize', function() {
            const nowMobile = isBranchMobileView();
            if (nowMobile !== wasBranchMobileView) {
                wasBranchMobileView = nowMobile;
                syncMainBranchOptionVisibility();
                applyBranchDropdownUI();
            }
        });

        $('#subBrandSelect').on('change', function() {
            const selectedId = $(this).val();
            const selectedText = $(this).find('option:selected').text() || '';
            $('#currentSelection').text(selectedId ? ('Selected: ' + selectedText) : '');

            if (selectedId) {
                localStorage.setItem('selectedSubAdminId', selectedId);
                $.post('/set-subadmin-session', {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    subAdminId: selectedId
                }, function() {
                    window.location.href = "{{ route('auth.dashboard') }}";
                });
            } else if (selectedText === "Main Branch") {
                $.post('/clear-subadmin-session', {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function() {
                    localStorage.removeItem('selectedSubAdminId');
                    window.location.href = '/dashboard';
                });
            }
        });


        // ==================== NOTIFICATION FUNCTIONALITY ====================
        let notificationRefreshInterval = null;

        document.addEventListener('DOMContentLoaded', function() {
            initializeNotifications();

            // Auto-refresh every 30 seconds
            if (notificationRefreshInterval) {
                clearInterval(notificationRefreshInterval);
            }
            notificationRefreshInterval = setInterval(() => {
                const menu = document.getElementById('notificationMenu');
                if (menu && menu.style.display === 'block') {
                    loadNotifications();
                }
            }, 30000);
        });

        function initializeNotifications() {
            const notificationToggle = document.getElementById('notificationToggle');
            const notificationMenu = document.getElementById('notificationMenu');

            if (notificationToggle) {
                // Remove any existing event listeners
                const newToggle = notificationToggle.cloneNode(true);
                notificationToggle.parentNode.replaceChild(newToggle, notificationToggle);

                newToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    if (notificationMenu.style.display === 'block') {
                        notificationMenu.style.display = 'none';
                    } else {
                        loadNotifications();
                        notificationMenu.style.display = 'block';
                    }
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (notificationToggle && notificationMenu) {
                    if (!notificationToggle.contains(e.target) && !notificationMenu.contains(e.target)) {
                        notificationMenu.style.display = 'none';
                    }
                }
            });

            // Initial load
            loadNotifications();
        }

        function loadNotifications() {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (!token) {
                console.error('CSRF token not found');
                return;
            }

            // Get selected subadmin ID from localStorage if exists
            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId') || '';

            fetch('/notifications?selectedSubAdminId=' + selectedSubAdminId, {
                    headers: {
                        'X-CSRF-TOKEN': token.getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    const list = document.getElementById('notificationList');
                    const count = document.getElementById('notificationCount');
                    const markAllBtn = document.getElementById('markAllReadBtn');

                    if (!list) return;

                    list.innerHTML = '';

                    if (!response.status || !response.data || response.data.length === 0) {
                        list.innerHTML = `
                <div class="empty-notification">
                    <i class="fa fa-bell-slash"></i>
                    No notifications
                </div>
            `;
                        if (count) count.classList.add('d-none');
                        if (markAllBtn) markAllBtn.style.display = 'none';
                        return;
                    }

                    // Update count badge
                    if (count) {
                        const unreadCount = response.count || response.data.filter(n => !n.is_read).length;
                        if (unreadCount > 0) {
                            count.innerText = unreadCount > 99 ? '99+' : unreadCount;
                            count.classList.remove('d-none');
                        } else {
                            count.classList.add('d-none');
                        }
                    }

                    // Show mark all button if there are unread notifications
                    if (markAllBtn) {
                        const hasUnread = response.data.some(n => !n.is_read);
                        markAllBtn.style.display = hasUnread ? 'block' : 'none';
                    }

                    // Render notifications
                    response.data.forEach(item => {
                        const notificationItem = document.createElement('div');
                        notificationItem.className =
                            `notification-item ${!item.is_read ? 'unread-notification' : ''}`;
                        notificationItem.setAttribute('data-id', item.id);
                        notificationItem.onclick = function(e) {
                            // Prevent click if clicking on action buttons
                            if (e.target.closest('.notification-action')) {
                                return;
                            }
                            handleNotificationClick(item.id, item.link);
                        };

                        notificationItem.innerHTML = `
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <strong class="notification-title">${escapeHtml(item.title)}</strong>
                        <span class="notification-message">${escapeHtml(item.message)}</span>
                        <small class="notification-time">
                            <i class="fa fa-clock-o"></i>
                            ${formatDate(item.created_at)}
                        </small>
                    </div>
                    ${!item.is_read ? '<span class="notification-dot"></span>' : ''}
                </div>
            `;

                        list.appendChild(notificationItem);
                    });
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                    const list = document.getElementById('notificationList');
                    if (list) {
                        list.innerHTML = `
                <div class="empty-notification text-danger">
                    <i class="fa fa-exclamation-circle"></i>
                    Failed to load notifications
                </div>
            `;
                    }
                });
        }

        function handleNotificationClick(id, link) {
            // Mark as read
            const token = document.querySelector('meta[name="csrf-token"]');
            if (!token) return;

            fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token.getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(() => {
                    // Update the UI
                    const notificationItem = document.querySelector(`.notification-item[data-id="${id}"]`);
                    if (notificationItem) {
                        notificationItem.classList.remove('unread-notification');
                        const dot = notificationItem.querySelector('.notification-dot');
                        if (dot) dot.remove();
                    }

                    // Update count
                    updateNotificationCount();

                    // Redirect if link exists
                    if (link && link !== '#') {
                        window.location.href = link;
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                    // Still redirect even if marking fails
                    if (link && link !== '#') {
                        window.location.href = link;
                    }
                });
        }

        function markAllNotificationsAsRead() {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (!token) return;

            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId') || '';

            fetch('/notifications/mark-all-read?selectedSubAdminId=' + selectedSubAdminId, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token.getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(() => {
                    // Reload notifications to update UI
                    loadNotifications();
                })
                .catch(error => {
                    console.error('Error marking all as read:', error);
                });
        }

        function updateNotificationCount() {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (!token) return;

            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId') || '';

            fetch('/notifications?selectedSubAdminId=' + selectedSubAdminId, {
                    headers: {
                        'X-CSRF-TOKEN': token.getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(response => {
                    const count = document.getElementById('notificationCount');
                    if (count) {
                        const unreadCount = response.count || 0;
                        if (unreadCount > 0) {
                            count.innerText = unreadCount > 99 ? '99+' : unreadCount;
                            count.classList.remove('d-none');
                        } else {
                            count.classList.add('d-none');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error updating count:', error);
                });
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);

            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
            if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
            if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;

            return date.toLocaleDateString('en-IN', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

    <style>
        /* Additional styles for search results */
        .list-group-item-action {
            transition: all 0.2s ease;
        }

        .list-group-item-action:hover {
            background-color: #fef9f0 !important;
            transform: translateX(2px);
        }

        /* Notification animation */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-dropdown {
            animation: slideDown 0.2s ease;
        }

        /* Scrollbar styling */
        .notification-body::-webkit-scrollbar {
            width: 5px;
        }

        .notification-body::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .notification-body::-webkit-scrollbar-thumb {
            background: #ff9f43;
            border-radius: 5px;
        }

        .notification-body::-webkit-scrollbar-thumb:hover {
            background: #ff8c2e;
        }

        /* Search input focus */
        #customerSearch:focus {
            border-color: #ff9f43;
            box-shadow: 0 0 0 0.2rem rgba(255, 159, 67, 0.25);
        }
    </style>
    <style>
        @media only screen and (max-width: 767px) {
            .select2-container {
                min-width: unset !important;
            }
        }

        /* iPhone SE */
        @media screen and (max-width: 340px) {
            .select2-container {
                width: 123px !important;
            }
        }

        @media screen and (min-width: 341px) and (max-width: 374px) {
            .select2-container {
                width: 140px !important;
            }
        }

        /* iPhone XR / iPhone 11 */
        @media screen and (min-width: 375px) and (max-width: 390px) {
            .select2-container {
                width: 145px !important;
            }
        }

        /* iPhone XR / iPhone 11 */
        @media screen and (min-width: 391px) and (max-width: 420px) {
            .select2-container {
                width: 165px !important;
            }
        }

        /* iPhone XR / iPhone 11 */
        @media screen and (min-width: 430px) and (max-width: 480px) {
            .select2-container {
                width: 175px !important;
            }
        }

        @media screen and (min-width: 768px) and (max-width: 819px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 340px !important;
            }
        }

        @media screen and (min-width: 820px) and (max-width: 1023px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 368px !important;
            }

            .header-new-order-button {
                display: none !important;
            }

            #toggle_btn1 {
                display: none !important;
            }


            .header-search {
                display: none !important;
            }

            .header-search-container {
                display: none !important;
            }

            .logo-view {
                float: none;
            }
        }

        @media screen and (width: 768px) and (height: 1024px) {
            .header-new-order-button {
                display: none !important;
            }

            .header-search {
                display: none !important;
            }

            .header-search-container {
                display: none !important;
            }

            .logo-view {
                float: none;
            }

            #toggle_btn1 {
                display: none !important;
            }
        }


        @media screen and (width: 1024px) and (height: 1366px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 151px !important;
            }

            /* .header .header-left {
                width: 78px !important;
               } */
            /* .web_button{
                position: absolute;
                z-index: 9999;
               }


               #toggle_btn1  {
                display: none !important;
               }
               .header .mobile_btn {
                display: block !important;
               }
        */
            /* .header-search{
                display: none !important;
               }
               .header-search-container{
                display: none !important;
               } */
            .search-view {
                width: 285px !important;
            }

            .logo-view {
                float: none;
                /* display: none !important; */
            }

            /* .header-new-order-button{
                display: none !important;
               } */
            .mini-sidebar .header-left .logo-small {
                display: none !important;
            }
        }

        @media screen and (width: 540px) and (height: 720px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 225px !important;
            }
        }

        @media screen and (width: 1024px) and (height: 600px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 155px !important;
            }

            /* .header .header-left {
                width: 78px !important;
               } */
            .web_button {
                position: absolute;
                z-index: 9999;
            }

            .search-view {
                width: 285px !important;
            }

            .logo-view {
                float: none;
                /* display: none !important; */
            }

            .mini-sidebar .header-left .logo-small {
                display: none !important;
            }

            div#toggle_btn1 {
                position: relative !important;
            }
        }

        @media screen and (width: 1280px) and (height: 800px) {
            .select2-container {
                min-width: auto !important;
            }

            .select2-container {
                width: 215px !important;
            }

            /* .header .header-left {
                width: 78px !important;
               } */

            .web_button {
                position: absolute;
                z-index: 9999;
            }
        }

        .search-view {
            width: 285px !important;
        }

        .logo-view {
            float: none;
            /* display: none !important; */
        }

        .mini-sidebar .header-left .logo-small {
            display: none !important;
        }

        div#toggle_btn1 {
            position: relative !important;
        }
    </style>
@endpush
