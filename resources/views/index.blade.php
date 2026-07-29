@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $role = auth()->user()->role ?? '';
    @endphp
    {{-- <style>
        .color_box {
            display: block;
            width: 100%;
            text-decoration: none;
            color: inherit;
        }

        /* Dashboard widget styles remain the same */
        @media screen and (min-width: 768px) and (max-width: 1400px) {
            .dash-count .dash-imgs svg {
                width: 40px !important;
                height: 36px !important;
            }

            .dash-widgetcontent h6 {
                font-size: 10px !important;
            }

            .dash-counts h5 {
                font-size: 10.5px !important;
            }

            .dash-count {
                min-height: 90px !important;
                margin: 0 0 15px !important;
                padding: 17px;
            }
        }

        @media screen and (max-width: 767px) {
            .dash-widget {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin-bottom: 15px !important;
                text-align: center;
                padding: 12px 20px !important;
            }

            .col-4 {
                display: flex;
                justify-content: center;
            }

            .dash-widgetcontent {
                margin-left: 0 !important;
                width: 68px !important;
            }

            .dash-widgetcontent h5 {
                margin-top: .5rem !important;
                font-size: 13px !important;
            }

            .dash-widgetcontent h6 {
                font-size: 10px !important;
            }

            .dash-count {
                min-height: 90px !important;
                margin: 0 0 15px !important;
                padding: 15px;
            }

            .dash-counts h5 {
                font-size: 10.5px !important;
            }

            .dash-count .dash-imgs svg {
                width: 37px !important;
                height: 37px !important;
            }

            .dash-count h4 {
                font-size: 19px !important;
            }

            .table-responsive {
                font-size: 12px !important;
            }

            /* NEW: Mobile table styles for sales/purchases */
            .dataview table thead th:nth-child(n+3),
            .dataview table tbody td:nth-child(n+3) {
                display: none !important;
            }

            .dataview table thead th.details-column,
            .dataview table tbody td:nth-child(2) {
                display: table-cell !important;
                text-align: center;
                vertical-align: middle;
                width: 50px;
            }

            .dataview .toggle-details i {
                font-size: 18px;
                transition: transform 0.3s ease;
            }

            /* Order ID column styling */
            .dataview table tbody td:first-child {
                display: flex !important;
                align-items: center !important;
                max-width: calc(100vw - 100px) !important;
            }

            .dataview .order-id {
                display: inline-block !important;
                max-width: calc(100% - 50px) !important;
                margin-left: 8px !important;
                font-size: 14px !important;
                word-break: break-word !important;
            }
        }

        /* Desktop: hide details toggle column */
        @media (min-width: 769px) {

            .dataview table thead th.details-column,
            .dataview table tbody td:nth-child(2) {
                display: none !important;
            }
        }

        /* Mobile collapse styles */
        .mobile-details-collapse {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-top: 10px;
            padding: 12px;
            background-color: #f8f9fa;
        }

        .mobile-details-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #dee2e6;
        }

        .mobile-details-label {
            font-weight: 600;
            color: #495057;
        }

    .mobile-details-value {
        color: #212529;
        text-align: right;
    }

    .dataview .product-link {
        display: flex;
        align-items: flex-start;
        max-width: 250px;
        text-decoration: none;
        color: inherit;
    }

    .dataview .product-name {
        flex: 1;
        min-width: 0;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.35;
    }

    .mobile-product-info {
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
        gap: 8px;
        width: 100%;
    }

    .mobile-product-info .product-name {
        text-align: right;
    }

    .material-mobile-details-row {
        display: none;
    }

    .material-mobile-details-cell {
        padding: 0 !important;
        border: 0 !important;
        background: transparent !important;
    }
    </style> --}}
    <style>
    .color_box {
        display: block;
        width: 100%;
        text-decoration: none;
        color: inherit;
    }

    /* Dashboard widget styles */
    .dash-widget {
        transition: all 0.3s ease;
        border-radius: 8px !important;
    }

    .dash-widget:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* Tablet view (768px - 1400px) */
    @media screen and (min-width: 768px) and (max-width: 1400px) {
        .dash-widget {
            padding: 15px !important;
        }

        .dash-widgetimg span img {
            width: 40px !important;
            height: 36px !important;
        }

        .dash-widgetcontent h6 {
            font-size: 10px !important;
            line-height: 1.2 !important;
        }

        .dash-widgetcontent h5 {
            font-size: 10.5px !important;
            margin-bottom: 5px !important;
        }

        .dash-widget {
            min-height: 90px !important;
            margin: 0 0 15px !important;
        }

        /* Ensure proper alignment in tablet */
        .col-lg-4.col-sm-6.col-4 {
            padding-left: 7.5px !important;
            padding-right: 7.5px !important;
        }
    }

    /* Mobile view (max-width: 767px) */
    @media screen and (max-width: 767px) {

         .dash-count {
                min-height: 90px !important;
                margin: 0 0 15px !important;
                padding: 15px;
            }

            .dash-counts h5 {
                font-size: 10.5px !important;
            }

            .dash-count .dash-imgs svg {
                width: 37px !important;
                height: 37px !important;
            }

            .dash-count h4 {
                font-size: 19px !important;
            }

        /* Dashboard widgets container */
        .row {
            margin-left: -5px !important;
            margin-right: -5px !important;
            display: flex !important;
            flex-wrap: wrap !important;
        }

        /* First row (Purchase, Expense, Sales) - 3 in one row */
        .col-lg-4.col-sm-6.col-4:first-child,
        .col-lg-4.col-sm-6.col-4:nth-child(2),
        .col-lg-4.col-sm-6.col-4:nth-child(3) {
            width: 33.333% !important; /* Equal width for 3 widgets */
            padding-left: 5px !important;
            padding-right: 5px !important;
            margin-bottom: 10px !important;
            float: left !important;
        }

        /* Remaining widgets (Invoice counts, Vendors, Customers) - 2 per row */
        .col-lg-4.col-sm-6.col-4:nth-child(4),
        .col-lg-4.col-sm-6.col-4:nth-child(5),
        .col-lg-4.col-sm-6.col-4:nth-child(6),
        .col-lg-4.col-sm-6.col-4:nth-child(7) {
            width: 50% !important;
            padding-left: 5px !important;
            padding-right: 5px !important;
            margin-bottom: 10px !important;
            float: left !important;
        }

        /* Clear floats */
        .row::after {
            content: "";
            display: table;
            clear: both;
        }

        /* Dashboard widget styling */
        .dash-widget {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            padding: 12px 5px !important;
            margin-bottom: 0 !important;
            height: 110px !important; /* Slightly shorter for 3 in a row */
            justify-content: center !important;
        }

        .dash-widgetimg {
            margin-bottom: 6px !important;
        }

        .dash-widgetimg span img {
            width: 30px !important;
            height: 30px !important;
        }

        .dash-widgetcontent {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 0 3px !important;
        }

        .dash-widgetcontent h5 {
            margin-top: 0.2rem !important;
            margin-bottom: 0.2rem !important;
            font-size: 12px !important;
            line-height: 1.2 !important;
            word-break: break-word !important;
        }

        .dash-widgetcontent h6 {
            font-size: 10px !important;
            line-height: 1.2 !important;
            margin-bottom: 0 !important;
            color: #6c757d !important;
        }

        /* Currency symbol and amount styling */
        .dash-widgetcontent h5 .counters {
            font-size: 12px !important;
            font-weight: 600 !important;
        }

        /* Adjust for first row (financial amounts) */
        .col-lg-4.col-sm-6.col-4:first-child .dash-widgetcontent h5,
        .col-lg-4.col-sm-6.col-4:nth-child(2) .dash-widgetcontent h5,
        .col-lg-4.col-sm-6.col-4:nth-child(3) .dash-widgetcontent h5 {
            font-size: 11px !important; /* Slightly smaller for amounts */
        }

        .col-lg-4.col-sm-6.col-4:first-child .dash-widgetcontent h6,
        .col-lg-4.col-sm-6.col-4:nth-child(2) .dash-widgetcontent h6,
        .col-lg-4.col-sm-6.col-4:nth-child(3) .dash-widgetcontent h6 {
            font-size: 9px !important; /* Slightly smaller labels */
        }

        /* Adjust for count widgets (4th onwards) */
        .col-lg-4.col-sm-6.col-4:nth-child(n+4) .dash-widgetcontent h5 {
            font-size: 14px !important; /* Larger for counts */
        }

        .col-lg-4.col-sm-6.col-4:nth-child(n+4) .dash-widgetcontent h6 {
            font-size: 11px !important;
        }

        .col-lg-4.col-sm-6.col-4:nth-child(n+4) .dash-widget {
            height: 100px !important; /* Slightly shorter for count widgets */
        }

        /* Table responsive styles */
        .table-responsive {
            font-size: 12px !important;
        }

        /* Mobile table styles for sales/purchases */
        .dataview table thead th:nth-child(n+3),
        .dataview table tbody td:nth-child(n+3) {
            display: none !important;
        }

        .dataview table thead th.details-column,
        .dataview table tbody td:nth-child(2) {
            display: table-cell !important;
            text-align: center;
            vertical-align: top;
            width: 50px;
        }

        .dataview table tbody td.details-column,
        .dataview table tbody td:nth-child(2) {
            padding-top: 10px !important;
        }

        .dataview .toggle-details i {
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        /* Order ID column styling */
        .dataview table tbody td:first-child {
            display: flex !important;
            align-items: center !important;
            max-width: calc(100vw - 100px) !important;
        }

        .dataview .order-id {
            display: inline-block !important;
            max-width: calc(100% - 50px) !important;
            margin-left: 8px !important;
            font-size: 14px !important;
            word-break: break-word !important;
        }

        .dataview .mobile-party-name {
            display: block !important;
            margin-left: 8px !important;
            margin-top: 2px !important;
            font-size: 12px !important;
            line-height: 1.35 !important;
            color: #6c757d !important;
            word-break: break-word !important;
        }

        .material-mobile-details-row {
            display: table-row;
        }

        .dataview table tbody tr.material-mobile-details-row td:first-child {
            display: table-cell !important;
            max-width: none !important;
        }

        .material-mobile-details-row .mobile-details-collapse {
            margin: 0;
        }

        .latest-material-out-card {
            margin-bottom: 16px !important;
        }
    }

    /* Desktop: hide details toggle column */
    @media (min-width: 768px) {
        .dataview table thead th.details-column,
        .dataview table tbody td:nth-child(2) {
            display: none !important;
        }

        /* Desktop widget spacing */
        .col-lg-4.col-sm-6.col-4 {
            /* margin-bottom: 25px !important; */
        }
    }

    @media screen and (min-width: 768px) and (max-width: 1180px) {
        .content > .row:first-child > div.col-lg-4.col-sm-6.col-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
            padding-left: 8px !important;
            padding-right: 8px !important;
            margin-bottom: 12px !important;
        }

        .content > .row:first-child > div.col-lg-4.col-sm-6.col-4 .dash-widget {
            min-height: 86px;
            margin: 0 !important;
        }

        .content > .row:first-child > div.d-flex {
            flex: 0 0 50%;
            max-width: 50%;
            padding-left: 8px !important;
            padding-right: 8px !important;
            margin-bottom: 12px !important;
        }

        .content > .row:first-child > div.d-flex .color_box {
            width: 100%;
            height: 100%;
        }

        .content > .row:first-child > div.d-flex .dash-count {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 86px;
            height: 100%;
            margin: 0 !important;
            padding: 14px 16px;
        }

        .content > .row:first-child > div.d-flex .dash-counts h4 {
            margin-bottom: 4px;
        }

        .content > .row:first-child > div.d-flex .dash-counts h5 {
            margin-bottom: 0;
            line-height: 1.25;
        }
    }

    /* Mobile collapse styles */
    .mobile-details-collapse {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin-top: 10px;
        padding: 12px;
        background-color: #f8f9fa;
    }

    .mobile-details-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        padding-bottom: 8px;
        border-bottom: 1px dashed #dee2e6;
    }

    .mobile-details-label {
        font-weight: 600;
        color: #495057;
    }

    .mobile-details-value {
        color: #212529;
        text-align: right;
    }

    .dataview .product-link {
        display: flex;
        align-items: flex-start;
        max-width: 250px;
        text-decoration: none;
        color: inherit;
    }

    .dataview .product-name {
        flex: 1;
        min-width: 70px;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.35;
    }

    .mobile-product-info {
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
        gap: 8px;
        width: 100%;
    }

    .mobile-product-info .product-name {
        text-align: right;
    }

    .material-mobile-details-cell {
        background: #f8f9fc;
        padding: 0 !important;
    }

    .material-mobile-details {
        padding: 12px 15px;
    }

    .material-mobile-details.mobile-details-collapse {
        border: 0;
        border-radius: 0;
        margin: 0;
        background: transparent;
        box-shadow: none;
    }

    .material-mobile-details .mobile-details-row {
        margin-bottom: 0;
        padding: 6px 0;
        border-bottom: 1px dashed #d9dfeb;
        gap: 12px;
    }

    .material-mobile-details .mobile-details-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .material-mobile-details .mobile-details-label {
        color: #2e3f51;
    }

    .material-mobile-details .mobile-details-value {
        color: #4c5a67;
    }

    /* Style for chart select2 dropdowns */
    .chart-select-container .select2-container--default .select2-selection--single {
        height: 31px !important;
        border: 1px solid #ced4da !important;
        border-radius: 4px !important;
    }

    .chart-select-container .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 29px !important;
        font-size: 13px !important;
        padding-left: 10px !important;
        padding-right: 25px !important;
    }

    .chart-select-container .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 29px !important;
        width: 10px !important;
    }

    /* Clearfix for mobile grid */
    @media screen and (max-width: 767px) {
        .dashboard-widgets-row::after {
            content: "";
            display: table;
            clear: both;
        }
    }

    /* Package Tables Styles */
    .package-tables-section {
        margin: 25px 0;
    }

    .package-summary-row {
        margin-bottom: 18px;
    }

    .package-summary-row .summary-col {
        display: flex;
    }

    .package-summary-card {
        width: 100%;
        border-radius: 8px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .package-summary-card.active-card {
        background: #1f2d5c;
    }

    .package-summary-card.expired-card {
        background: #19bfd3;
    }

    .package-summary-card.attendance-card {
        background: linear-gradient(135deg, #ff9f43, #e07b00);
    }

    .package-summary-card.leave-card {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
    }

    .package-summary-content h4 {
        margin: 0 0 4px;
        font-size: 28px;
        font-weight: 700;
        color: #fff;
    }

    .package-summary-content h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.95);
    }

    .package-summary-icon i {
        width: 34px;
        height: 34px;
        color: #fff;
    }

    .package-table-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        border: 1px solid #e3e6f0;
        height: 100%;
    }

    .package-table-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e3e6f0;
        background: #f8f9fc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .package-table-title {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #2e3f51;
    }

    .package-table-body {
        padding: 0;
    }

    .package-table {
        margin-bottom: 0;
    }

    .package-table thead th {
        background: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 600;
        color: #2e3f51;
        font-size: 13px;
        padding: 12px 15px;
    }

    .package-table tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #f1f3f7;
        font-size: 14px;
        vertical-align: middle;
    }

    .package-table tbody tr:last-child td {
        border-bottom: none;
    }

    .package-table tbody tr:hover {
        background: #f8f9fc;
    }

    .package-expiry-modal .modal-content {
        border: 0;
        /* border-radius: 16px; */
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

    .package-expiry-modal .modal-body {
        padding: 18px 24px 24px;
    }

    .package-expiry-helper {
        margin-bottom: 16px;
        color: #5c6b7a;
        font-size: 14px;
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

    .package-expiry-table thead th {
        white-space: nowrap;
    }

    .package-expiry-table {
        table-layout: fixed;
        width: 100%;
    }

    .package-expiry-table th:nth-child(1),
    .package-expiry-table td:nth-child(1) {
        width: 6%;
    }

    .package-expiry-table th:nth-child(2),
    .package-expiry-table td:nth-child(2) {
        width: 34%;
    }

    .package-expiry-table th:nth-child(3),
    .package-expiry-table td:nth-child(3) {
        width: 20%;
    }

    .package-expiry-table th:nth-child(4),
    .package-expiry-table td:nth-child(4) {
        width: 20%;
    }

    .package-expiry-table th:nth-child(5),
    .package-expiry-table td:nth-child(5) {
        width: 20%;
    }

    .package-expiry-end-date {
        color: #dc3545;
        font-weight: 700;
    }

    .package-expiry-customer-cell,
    .package-expiry-package-cell {
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
        vertical-align: top;
    }

    .package-customer-name {
        display: block;
        font-weight: 500;
        color: #445467;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .package-customer-username {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #7b8795;
        line-height: 1.2;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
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

    .package-mobile-toggle-column,
    .package-mobile-details-row {
        display: none;
    }

    .package-mobile-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border: none;
        border-radius: 50%;
        background: #ff9f43;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        line-height: 1;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.18);
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .package-mobile-toggle-btn::before {
        content: "+";
    }

    .package-mobile-toggle-btn:hover {
        transform: scale(1.05);
    }

    .package-mobile-toggle-btn[aria-expanded="true"]::before {
        content: "-";
    }

    .package-mobile-toggle-btn[aria-expanded="true"] {
        background: #ff0000;
    }

    .package-mobile-details-cell {
        background: #f8f9fc;
        padding: 0 !important;
    }

    .package-mobile-details {
        padding: 12px 15px;
    }

    .package-mobile-detail-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        border-bottom: 1px dashed #d9dfeb;
    }

    .package-mobile-detail-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .package-mobile-detail-label {
        font-weight: 600;
        color: #2e3f51;
    }

    .package-mobile-detail-value {
        text-align: right;
        color: #4c5a67;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-expired {
        background: #f8d7da;
        color: #721c24;
    }

    .package-action-head,
    .package-action-cell {
        width: 72px;
        text-align: center;
        vertical-align: middle !important;
    }

    .renew-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #ffd4af;
        background: #fff4e8;
        color: #ff8f2a;
        transition: all 0.2s ease;
    }

    /* .renew-action-btn:hover {
        border-color: #ff9f43;
        background: #ff9f43;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(255, 159, 67, 0.28);
    } */

    .renew-action-btn i,
    .renew-action-btn svg {
        width: 15px;
        height: 15px;
        stroke-width: 2.2;
    }

    /* Word wrap for package table cells */
    /* .package-name-cell,
    .customer-name-cell {
        white-space: normal;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        max-width: 200px;
        min-width: 120px;
        hyphens: auto;
    } */
    .package-table {
        table-layout: fixed;
        width: 100%;
    }

    .package-table th,
    .package-table td {
        vertical-align: top;
    }
    .package-name-cell,
    .customer-name-cell {
        width: 180px;
        max-width: 180px;
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: anywhere;
        line-height: 1.4;
    }

    .package-table td:nth-child(3),
    .package-table td:nth-child(4) {
        white-space: nowrap;
        width: 110px;
    }

    /* Tablet: keep package tables readable on common 1024px layouts */
    @media screen and (min-width: 768px) and (max-width: 1199.98px) {
        .package-tables-section .col-lg-6 {
            flex: 0 0 100%;
            max-width: 100%;
            margin-bottom: 16px;
        }

        .package-table-header {
            padding: 14px 16px;
        }

        .package-table-title {
            font-size: 15px;
        }

        .package-table {
            table-layout: auto;
        }

        .package-table th,
        .package-table td {
            white-space: nowrap;
            padding-left: 10px;
            padding-right: 10px;
            font-size: 12px;
        }

        .package-name-cell,
        .customer-name-cell {
            min-width: 140px;
            white-space: normal !important;
        }

        .package-table td:nth-child(3),
        .package-table th:nth-child(3),
        .package-table td:nth-child(4),
        .package-table th:nth-child(4),
        .package-table td:nth-child(5) {
            min-width: 95px;
        }

        .package-table th:nth-child(5),
        .package-table td:nth-child(5) {
            min-width: 78px;
        }
    }

    /* Mobile responsive for package tables */
    @media screen and (max-width: 767px) {
        .package-table {
            table-layout: auto;
        }

        .package-tables-section .row {
            margin-left: -5px !important;
            margin-right: -5px !important;
        }

        .package-summary-row {
            margin-bottom: 12px;
        }

        .package-summary-row .summary-col {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 5px !important;
            padding-right: 5px !important;
            margin-bottom: 10px !important;
        }

        .package-summary-card {
            min-height: 90px;
            padding: 16px;
        }

        .package-summary-content h4 {
            font-size: 24px;
        }

        .package-summary-content h5 {
            font-size: 12px;
        }

        .package-summary-icon i {
            width: 28px;
            height: 28px;
        }

        .package-tables-section .col-lg-6,
        .package-tables-section .col-md-6 {
            padding-left: 5px !important;
            padding-right: 5px !important;
            margin-bottom: 10px !important;
        }

        .package-table-header {
            padding: 12px 15px;
        }

        .package-table-title {
            font-size: 14px;
        }

        .package-table thead th {
            font-size: 12px;
            padding: 8px 10px;
            white-space: normal;
            line-height: 1.35;
        }

        .package-table tbody td {
            font-size: 12px;
            padding: 8px 10px;
        }

        .package-table thead th:nth-child(3),
        .package-table thead th:nth-child(4),
        .package-table thead th:nth-child(5),
        .package-table tbody tr:not(.package-mobile-details-row) td:nth-child(3),
        .package-table tbody tr:not(.package-mobile-details-row) td:nth-child(4),
        .package-table tbody tr:not(.package-mobile-details-row) td:nth-child(5) {
            display: none;
        }

        .expired-package-table .package-action-head,
        .expired-package-table .package-action-cell {
            display: none;
        }

        .package-mobile-toggle-column,
        .package-mobile-details-row {
            display: table-cell;
        }

        .package-mobile-details-row {
            display: table-row;
        }

        .package-mobile-toggle-column {
            width: 52px;
            text-align: center;
        }

        .package-table tbody tr:not(.package-mobile-details-row) td.package-mobile-toggle-column {
            text-align: center;
            vertical-align: middle;
        }

        .package-name-cell,
        .customer-name-cell {
            width: 40%;
            max-width: none;
            min-width: 0;
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            line-height: 1.4;
        }

        .package-table thead th:nth-child(1),
        .package-table thead th:nth-child(2) {
            width: 40%;
        }
    }
</style>
    <div class="content">
        <div class="row">

            @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                <div class="col-lg-4 col-sm-6 col-4">
                    <a href="{{ route('sales.list', ['entry_type' => 'package']) }}">
                        <div class="dash-widget dash1">
                            <div class="dash-widgetimg">
                                <span><img src="{{ env('ImagePath') . 'admin/assets/img/icons/dash2.svg' }}"
                                        alt="img"></span>
                            </div>
                            <div class="dash-widgetcontent">
                                <h5>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters" data-count="{{ $totalSalesAmount }}">
                                        {{ number_format($totalSalesAmount, 2) }}</span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h5>
                                <h6>Total Subscriptions Amount</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
             @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                <div class="col-lg-4 col-sm-6 col-4">
                    <a href="{{ route('purchase.lists') }}">
                        <div class="dash-widget">
                            <div class="dash-widgetimg">
                                <span><img src="{{ env('ImagePath') . 'admin/assets/img/icons/dash1.svg' }}"
                                        alt="img"></span>
                            </div>
                            <div class="dash-widgetcontent">
                                <h5>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters" data-count="{{ $totalPurchaseAmount }}">
                                        {{ number_format($totalPurchaseAmount, 2) }}
                                    </span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h5>
                                <h6>Total Material In Amount</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                <div class="col-lg-4 col-sm-6 col-4">
                    <a href="{{ route('expense.list') }}">
                        <div class="dash-widget dash2">
                            <div class="dash-widgetimg">
                                <span><img src="{{ env('ImagePath') . 'admin/assets/img/icons/dash3.svg' }}"
                                        alt="img"></span>
                            </div>
                            <div class="dash-widgetcontent">
                                <h5>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters"
                                        data-count="{{ $totalExpenseAmount }}">{{ number_format($totalExpenseAmount, 2) }}</span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h5>
                                <h6>Total Expense Amount</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['sales-manager']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('sales.list', ['entry_type' => 'package']) }}" class="color_box box4">
                        <div class="dash-count das1">
                            <div class="dash-counts">
                                <h4>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters"
                                        data-count="{{ $totalSalesAmount }}">{{ number_format($totalSalesAmount, 2) }}</span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h4>
                                <h5>Total Subscriptions Amount</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="user-check"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif

            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('sales.list', ['entry_type' => 'package']) }}" class="color_box box1">
                        <div class="dash-count das3">
                            <div class="dash-counts">
                                <h4>{{ number_format($salesInvoiceCount, 0) }}</h4>
                                <h5>Subscriptions Invoice</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="file"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['purchase-manager']))
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('purchase.lists') }}" class="color_box box1">
                        <div class="dash-count das3">
                            <div class="dash-counts">
                                <h4>
                                    @if ($currencyPosition === 'left')
                                        {{ $currencySymbol }}
                                    @endif
                                    <span class="counters" data-count="{{ $totalPurchaseAmount }}">
                                        {{ number_format($totalPurchaseAmount, 2) }}
                                    </span>
                                    @if ($currencyPosition === 'right')
                                        {{ $currencySymbol }}
                                    @endif
                                </h4>
                                <h5>Total Material In Amount</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="file"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('purchase.lists') }}" class="color_box box2">
                        <div class="dash-count das2">
                            <div class="dash-counts">
                                <h4>{{ number_format($purchaseInvoiceCount, 0) }}</h4>
                                <h5>Material In Invoice</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="file-text"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'sales-manager',
                ])>
                    <a href="{{ route('customer.list') }}" class="color_box box3">
                        <div class="dash-count">
                            <div class="dash-counts">
                                <h4>{{ number_format($customerCount, 0) }}</h4>
                                <h5>Customers</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="user"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <div @class([
                    'col-lg-3 col-sm-6 col-6 d-flex' => in_array($role, [
                        'inventory-manager',
                        'admin',
                        'sub-admin',
                    ]),
                    'col-lg-4 col-sm-6 col-6 d-flex' => $role === 'purchase-manager',
                ])>
                    <a href="{{ route('vendor.list') }}" class="color_box box4">
                        <div class="dash-count das1">
                            <div class="dash-counts">
                                <h4>{{ number_format($vendorCount, 0) }}</h4>
                                <h5>Vendors</h5>
                            </div>
                            <div class="dash-imgs">
                                <i data-feather="user-check"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endif

        </div>

        <!-- Package Tables Section -->
        <div class="package-tables-section">
            @if ($role === 'staff')
                <div class="row package-summary-row">
                    <div class="col-lg-3 col-sm-6 col-12 summary-col">
                        <div class="package-summary-card active-card">
                            <div class="package-summary-content">
                                <h4>
                                    {{ number_format(($staffCanViewMaterialOut ?? false) ? ($totalMaterialOutCount ?? 0) : 0, 0) }}
                                </h4>
                                <h5>Total Material Out Records</h5>
                            </div>
                            <div class="package-summary-icon">
                                <i data-feather="trending-up"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-12 summary-col">
                        <div class="package-summary-card expired-card">
                            <div class="package-summary-content">
                                <h4>
                                    @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                    {{ number_format(($staffCanViewMaterialIn ?? false) ? ($totalMaterialInAmount ?? 0) : 0, 2) }}
                                    @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                </h4>
                                <h5>Total Material In Amount</h5>
                            </div>
                            <div class="package-summary-icon">
                                <i data-feather="trending-down"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-12 summary-col">
                        <div class="package-summary-card attendance-card">
                            <div class="package-summary-content">
                                <h4>{{ rtrim(rtrim(number_format($totalAttendanceCount ?? 0, 1), '0'), '.') }}</h4>
                                <h5>Total Attendance</h5>
                                <small style="color:rgba(255,255,255,0.8);font-size:11px;">{{ \Carbon\Carbon::now()->format('F Y') }}</small>
                            </div>
                            <div class="package-summary-icon">
                                <i data-feather="calendar"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-12 summary-col">
                        <div class="package-summary-card leave-card">
                            <div class="package-summary-content">
                                <h4>{{ number_format($totalLeaveCount ?? 0, 0) }}</h4>
                                <h5>Total Leave</h5>
                                <small style="color:rgba(255,255,255,0.8);font-size:11px;">{{ \Carbon\Carbon::now()->format('F Y') }}</small>
                            </div>
                            <div class="package-summary-icon">
                                <i data-feather="user-x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Staff: Latest Material Out & Latest Material In tables based on permissions --}}
                @if (($staffCanViewMaterialOut ?? false) || ($staffCanViewMaterialIn ?? false))
                <div class="row">
                    @if ($staffCanViewMaterialOut ?? false)
                    <div class="col-md-6 latest-material-out-card">
                        <div class="card mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="card-title mb-0">Latest Material Out</h4>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('sales.list', ['entry_type' => 'material']) }}" class="btn btn-sm btn-primary">View All</a>
                                    </div>
                                </div>
                                <div class="table-responsive dataview">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Order No</th>
                                                <th class="details-column">Details</th>
                                                <th>Material</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($latestMaterialOut as $index => $item)
                                                @php
                                                    $images = json_decode($item->images, true);
                                                    $imagePath = !empty($images[0])
                                                        ? env('ImagePath') . 'storage/' . $images[0]
                                                        : env('ImagePath') . 'admin/assets/img/product/noimage.png';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <span class="mobile-party-name d-md-none">{{ $item->customer_name ?? 'N/A' }}</span>
                                                        <div style="display:flex;align-items:center;">
                                                            <a href="/sales-details/{{ $item->order_id }}" class="d-flex align-items-center text-decoration-none">
                                                                <span class="order-id">{{ $item->order_number ?? 'N/A' }}</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td class="details-column">
                                                        <a href="#staff-matout-{{ $item->order_id ?? $index }}" class="toggle-details" data-bs-toggle="collapse">
                                                            <i class="fas fa-plus-circle" style="color:#ff9f43;"></i>
                                                        </a>
                                                    </td>
                                                    <td class="productimgname d-none d-md-table-cell">
                                                        <a href="/product-view/{{ $item->product_id }}" class="product-link">
                                                            <img src="{{ asset($imagePath) }}" alt="Product Image" style="width:40px;height:40px;object-fit:cover;border-radius:4px;margin-right:10px;flex-shrink:0;">
                                                            <span class="product-name">{{ $item->product_name ?? 'N/A' }}</span>
                                                        </a>
                                                    </td>
                                                    <td class="d-none d-md-table-cell">
                                                        {{ \Carbon\Carbon::parse($item->order_date)->format('d F Y') }}
                                                    </td>
                                                </tr>
                                                <tr class="material-mobile-details-row">
                                                    <td colspan="4" class="material-mobile-details-cell">
                                                        <div class="collapse mobile-details-collapse material-mobile-details d-md-none" id="staff-matout-{{ $item->order_id ?? $index }}">
                                                            <div class="mobile-details-row">
                                                                <span class="mobile-details-label">Material:</span>
                                                                <div class="mobile-details-value">
                                                                    <div class="mobile-product-info">
                                                                        <span class="product-name">{{ $item->product_name ?? 'N/A' }}</span>
                                                                        <img src="{{ asset($imagePath) }}" alt="Product" style="width:30px;height:30px;object-fit:cover;border-radius:4px;">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="mobile-details-row">
                                                                <span class="mobile-details-label">Date:</span>
                                                                <span class="mobile-details-value">{{ \Carbon\Carbon::parse($item->order_date)->format('d F Y') }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No Material Out records found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if ($staffCanViewMaterialIn ?? false)
                    <div class="col-md-6">
                        <div class="card mb-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="card-title mb-0">Latest Material In</h4>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('purchase.lists') }}" class="btn btn-sm btn-primary">View All</a>
                                    </div>
                                </div>
                                <div class="table-responsive dataview">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Bill No</th>
                                                <th class="details-column">Details</th>
                                                <th>Material Name</th>
                                                <th>Grand Total</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($latestMaterialIn as $index => $item)
                                                @php
                                                    $images = json_decode($item->images, true);
                                                    $imagePath = !empty($images[0])
                                                        ? env('ImagePath') . 'storage/' . $images[0]
                                                        : env('ImagePath') . 'admin/assets/img/product/noimage.png';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <span class="mobile-party-name d-md-none">{{ $item->vendor_name ?? 'N/A' }}</span>
                                                        <div style="display:flex;align-items:center;">
                                                            <a href="/print-purchase/{{ $item->invoice_id }}" class="d-flex align-items-center text-decoration-none">
                                                                <span class="order-id">{{ $item->bill_no ?? 'N/A' }}</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td class="details-column">
                                                        <a href="#staff-matin-{{ $item->invoice_id ?? $index }}" class="toggle-details" data-bs-toggle="collapse">
                                                            <i class="fas fa-plus-circle" style="color:#ff9f43;"></i>
                                                        </a>
                                                    </td>
                                                    <td class="productimgname d-none d-md-table-cell">
                                                        <a href="/product-view/{{ $item->product_id }}" class="product-link">
                                                            <img src="{{ asset($imagePath) }}" alt="Product Image" style="width:40px;height:40px;object-fit:cover;border-radius:4px;margin-right:10px;flex-shrink:0;">
                                                            <span class="product-name">{{ $item->product_name ?? 'N/A' }}</span>
                                                        </a>
                                                    </td>
                                                    <td class="d-none d-md-table-cell">
                                                        @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                                        {{ number_format($item->grand_total ?? 0, 2) }}
                                                        @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                                    </td>
                                                    <td class="d-none d-md-table-cell">
                                                        {{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y') }}
                                                    </td>
                                                </tr>
                                                <tr class="material-mobile-details-row">
                                                    <td colspan="5" class="material-mobile-details-cell">
                                                        <div class="collapse mobile-details-collapse material-mobile-details d-md-none" id="staff-matin-{{ $item->invoice_id ?? $index }}">
                                                            <div class="mobile-details-row">
                                                                <span class="mobile-details-label">Material:</span>
                                                                <div class="mobile-details-value">
                                                                    <div class="mobile-product-info">
                                                                        <span class="product-name">{{ $item->product_name ?? 'N/A' }}</span>
                                                                        <img src="{{ asset($imagePath) }}" alt="Product" style="width:30px;height:30px;object-fit:cover;border-radius:4px;">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="mobile-details-row">
                                                                <span class="mobile-details-label">Grand Total:</span>
                                                                <span class="mobile-details-value">
                                                                    @if ($currencyPosition === 'left'){{ $currencySymbol }}@endif
                                                                    {{ number_format($item->grand_total ?? 0, 2) }}
                                                                    @if ($currencyPosition === 'right'){{ $currencySymbol }}@endif
                                                                </span>
                                                            </div>
                                                            <div class="mobile-details-row">
                                                                <span class="mobile-details-label">Date:</span>
                                                                <span class="mobile-details-value">{{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y') }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">No Material In records found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            @endif

            {{-- Active / Expired Subscriptions tables (non-staff only) --}}
            <div class="row">
                @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                    <div class="col-lg-6">
                        <div class="package-table-card">
                            <div class="package-table-header">
                                <h4 class="package-table-title">Active Subscriptions</h4>
                                <a href="{{ route('sales.list', ['entry_type' => 'package']) }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="package-table-body">
                                <div class="table-responsive">
                                    <table class="table package-table">
                                        <thead>
                                            <tr>
                                                <th>Package</th>
                                                <th>Customer</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Status</th>
                                                <th class="package-mobile-toggle-column"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($activePackages ?? [] as $package)
                                                <tr>
                                                    <td class="package-name-cell">{{ $package->package_name ?? 'N/A' }}</td>
                                                    <td class="customer-name-cell">
                                                        <span class="package-customer-name">{{ $package->customer_name ?? 'N/A' }}</span>
                                                        @if (!empty($package->customer_username))
                                                            <span class="package-customer-username">{{ $package->customer_username }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($package->start_date)->format('d M Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($package->end_date)->format('d M Y') }}</td>
                                                    <td>
                                                        <span class="status-badge status-active">Active</span>
                                                    </td>
                                                    <td class="package-mobile-toggle-column">
                                                        <button class="package-mobile-toggle-btn" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#active-package-{{ $loop->index }}"
                                                            aria-expanded="false"
                                                            aria-controls="active-package-{{ $loop->index }}">
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr class="package-mobile-details-row">
                                                    <td colspan="6" class="package-mobile-details-cell">
                                                        <div class="collapse" id="active-package-{{ $loop->index }}">
                                                            <div class="package-mobile-details">
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">Start Date</span>
                                                                    <span class="package-mobile-detail-value">{{ \Carbon\Carbon::parse($package->start_date)->format('d M Y') }}</span>
                                                                </div>
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">End Date</span>
                                                                    <span class="package-mobile-detail-value">{{ \Carbon\Carbon::parse($package->end_date)->format('d M Y') }}</span>
                                                                </div>
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">Status</span>
                                                                    <span class="package-mobile-detail-value">
                                                                        <span class="status-badge status-active">Active</span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No active packages found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (in_array($role, ['inventory-manager', 'admin', 'sub-admin']))
                    <div class="col-lg-6">
                        <div class="package-table-card">
                            <div class="package-table-header">
                                <h4 class="package-table-title">Expired Subscriptions</h4>
                                <a href="{{ route('sales.list', ['entry_type' => 'package']) }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="package-table-body">
                                <div class="table-responsive">
                                    <table class="table package-table expired-package-table">
                                        <thead>
                                            <tr>
                                                <th>Package</th>
                                                <th>Customer</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Status</th>
                                                <th class="package-action-head">Action</th>
                                                <th class="package-mobile-toggle-column"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($expiredPackages ?? [] as $package)
                                                @php
                                                    $renewUrl = route('sales.add', [
                                                        'sale_type' => 'sales',
                                                        'entry_type' => 'package',
                                                        'renew_order_item' => $package->id,
                                                    ]);
                                                @endphp
                                                <tr>
                                                    <td class="package-name-cell">{{ $package->package_name ?? 'N/A' }}</td>
                                                    <td class="customer-name-cell">
                                                        <span class="package-customer-name">{{ $package->customer_name ?? 'N/A' }}</span>
                                                        @if (!empty($package->customer_username))
                                                            <span class="package-customer-username">{{ $package->customer_username }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($package->start_date)->format('d M Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($package->end_date)->format('d M Y') }}</td>
                                                    <td>
                                                        <span class="status-badge status-expired">Expired</span>
                                                    </td>
                                                    <td class="package-action-cell">
                                                        <a href="{{ $renewUrl }}" class="renew-action-btn" title="Renew Subscription" aria-label="Renew Subscription">
                                                            <i data-feather="rotate-cw"></i>
                                                        </a>
                                                    </td>
                                                    <td class="package-mobile-toggle-column">
                                                        <button class="package-mobile-toggle-btn" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#expired-package-{{ $loop->index }}"
                                                            aria-expanded="false"
                                                            aria-controls="expired-package-{{ $loop->index }}">
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr class="package-mobile-details-row">
                                                    <td colspan="7" class="package-mobile-details-cell">
                                                        <div class="collapse" id="expired-package-{{ $loop->index }}">
                                                            <div class="package-mobile-details">
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">Start Date</span>
                                                                    <span class="package-mobile-detail-value">{{ \Carbon\Carbon::parse($package->start_date)->format('d M Y') }}</span>
                                                                </div>
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">End Date</span>
                                                                    <span class="package-mobile-detail-value">{{ \Carbon\Carbon::parse($package->end_date)->format('d M Y') }}</span>
                                                                </div>
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">Status</span>
                                                                    <span class="package-mobile-detail-value">
                                                                        <span class="status-badge status-expired">Expired</span>
                                                                    </span>
                                                                </div>
                                                                <div class="package-mobile-detail-item">
                                                                    <span class="package-mobile-detail-label">Action</span>
                                                                    <span class="package-mobile-detail-value">
                                                                        <a href="{{ $renewUrl }}" class="renew-action-btn" title="Renew Subscription" aria-label="Renew Subscription">
                                                                            <i data-feather="rotate-cw"></i>
                                                                        </a>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">No expired packages found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @php
            $currentYear = \Carbon\Carbon::now()->year;
            $previousYear = $currentYear - 1;
        @endphp

        <div class="row">
            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <!-- <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title mb-0">Package Bill</div>
                            <div class="chart-select-container">
                                <select class="form-control form-control-sm chart-select2" id="salesYearSelect" style="width: 130px;">
                                    <option value="month">This month ({{ date('F') }})</option>
                                    <option value="{{ $previousYear }}">Previous year ({{ $previousYear }})</option>
                                    <option value="{{ $currentYear }}" selected>This year ({{ $currentYear }})</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body chart-set">
                            <div class="h-250" style="width: 100%;" id="saleschart"></div>
                        </div>
                    </div>
                </div> -->
            @endif
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <!-- <div class="col-lg-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title mb-0">Material In</div>
                            <div class="chart-select-container">
                                <select class="form-control form-control-sm chart-select2" id="purchaseYearSelect" style="width: 130px;">
                                    <option value="month">This month ({{ date('F') }})</option>
                                    <option value="{{ $previousYear }}">Previous year ({{ $previousYear }})</option>
                                    <option value="{{ $currentYear }}" selected>This year ({{ $currentYear }})</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body chart-set">
                            <div class="h-250" style="width: 100%;" id="purchasechart"></div>
                        </div>
                    </div>
                </div> -->
            @endif

            @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <div class="col-md-6 latest-material-out-card">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title mb-0">Latest Subscriptions</h4>
                                <a href="{{ route('sales.list', ['entry_type' => 'package']) }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="table-responsive dataview">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Subscription No</th>
                                            <th class="details-column">Details</th>
                                            <th>Package</th>
                                            <th>Grand Total</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($latestSales as $index => $item)
                                            @php
                                                $images = json_decode($item->images, true);
                                                $imagePath = !empty($images) && isset($images[0])
                                                    ? env('ImagePath') . 'storage/' . $images[0]
                                                    : env('ImagePath') . '/admin/assets/img/product/noimage.png';
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div>
                                                         <span class="mobile-party-name d-md-none">
                                                            {{ $item->customer_name ?? 'N/A' }}
                                                        </span>
                                                        <div style="display: flex; align-items: center;">
                                                            <a href="/sales-details/{{ $item->order_id }}"
                                                                class="d-flex align-items-center text-decoration-none">
                                                                <span
                                                                    class="order-id">{{ $item->order_number ?? 'N/A' }}</span>
                                                            </a>
                                                        </div>

                                                    </div>
                                                </td>

                                                <td class="details-column">
                                                    <a href="#sales-details-{{ $item->order_id ?? $index }}"
                                                        class="toggle-details" data-bs-toggle="collapse">
                                                        <i class="fas fa-plus-circle" style="color: #ff9f43;"></i>
                                                    </a>
                                                </td>

                                                <td class="productimgname d-none d-md-table-cell">
                                                    <a href="/product-view/{{ $item->product_id }}"
                                                        class="product-link">
                                                        <img src="{{ asset($imagePath) }}" alt="Product Image"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px; flex-shrink: 0;">
                                                        <span class="product-name">
                                                            {{ $item->product_name ?? 'N/A' }}
                                                        </span>
                                                    </a>
                                                </td>

                                                <td class="d-none d-md-table-cell">
                                                    @if ($currencyPosition === 'left')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                    {{ number_format($item->total_amount ?? 0, 2) }}
                                                    @if ($currencyPosition === 'right')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                </td>

                                                <td class="d-none d-md-table-cell">
                                                    {{ \Carbon\Carbon::parse($item->order_date)->format('d F Y') }}
                                                </td>
                                            </tr>
                                            <tr class="material-mobile-details-row">
                                                <td colspan="5" class="material-mobile-details-cell">
                                                    <div class="collapse mobile-details-collapse material-mobile-details d-md-none"
                                                        id="sales-details-{{ $item->order_id ?? $index }}">
                                                        <div class="mobile-details-row">
                                                            <span class="mobile-details-label">Material:</span>
                                                            <div class="mobile-details-value">
                                                                <div class="mobile-product-info">
                                                                    <span class="product-name">{{ $item->product_name ?? 'N/A' }}</span>
                                                                    <img src="{{ asset($imagePath) }}" alt="Product"
                                                                        style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mobile-details-row">
                                                            <span class="mobile-details-label">Grand Total:</span>
                                                            <span class="mobile-details-value">
                                                                @if ($currencyPosition === 'left')
                                                                    {{ $currencySymbol }}
                                                                @endif
                                                                {{ number_format($item->total_amount ?? 0, 2) }}
                                                                @if ($currencyPosition === 'right')
                                                                    {{ $currencySymbol }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                        <div class="mobile-details-row">
                                                            <span class="mobile-details-label">Package Bill Date:</span>
                                                            <span class="mobile-details-value">
                                                                {{ \Carbon\Carbon::parse($item->order_date)->format('d F Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No Package Bill records found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Latest Purchases Table - UPDATED -->
            @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']) && $role !== 'staff')
                <div class="col-md-6">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title mb-0">Latest Material In</h4>
                                <a href="{{ route('purchase.lists') }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="table-responsive dataview">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bill No</th>
                                            <th class="details-column">Details</th>
                                            <th>Material Name</th>
                                            <th>Grand Total</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($latestPurchases as $index => $item)
                                            @php
                                                $images = json_decode($item->images, true);
                                                $imagePath = !empty($images[0])
                                                    ? env('ImagePath') . 'storage/' . $images[0]
                                                    : env('ImagePath') . 'admin/assets/img/product/noimage.png';
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div>
                                                        <span class="mobile-party-name d-md-none">
                                                            {{ $item->vendor_name ?? 'N/A' }}
                                                        </span>
                                                        <div style="display: flex; align-items: center;">
                                                            <a href="/print-purchase/{{ $item->invoice_id }}"
                                                                class="d-flex align-items-center text-decoration-none">
                                                                <span
                                                                    class="order-id">{{ $item->bill_no ?? 'N/A' }}</span>
                                                            </a>
                                                        </div>

                                                    </div>
                                                </td>

                                                <td class="details-column">
                                                    <a href="#purchase-details-{{ $item->invoice_id ?? $index }}"
                                                        class="toggle-details" data-bs-toggle="collapse">
                                                        <i class="fas fa-plus-circle" style="color: #ff9f43;"></i>
                                                    </a>
                                                </td>

                                                <td class="productimgname d-none d-md-table-cell">
                                                    <a href="/product-view/{{ $item->product_id }}"
                                                        class="product-link">
                                                        <img src="{{ asset($imagePath) }}" alt="Product Image"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px; flex-shrink: 0;">
                                                        <span class="product-name">
                                                            {{ $item->product_name ?? 'N/A' }}
                                                        </span>
                                                    </a>
                                                </td>

                                                <td class="d-none d-md-table-cell">
                                                    @if ($currencyPosition === 'left')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                    {{ number_format($item->grand_total ?? 0, 2) }}
                                                    @if ($currencyPosition === 'right')
                                                        {{ $currencySymbol }}
                                                    @endif
                                                </td>

                                                <td class="d-none d-md-table-cell">
                                                    {{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y') }}
                                                </td>
                                            </tr>
                                            <tr class="material-mobile-details-row">
                                                <td colspan="5" class="material-mobile-details-cell">
                                                    <div class="collapse mobile-details-collapse material-mobile-details d-md-none"
                                                        id="purchase-details-{{ $item->invoice_id ?? $index }}">
                                                        <div class="mobile-details-row">
                                                            <span class="mobile-details-label">Material:</span>
                                                            <div class="mobile-details-value">
                                                                <div class="mobile-product-info">
                                                                    <span class="product-name">{{ $item->product_name ?? 'N/A' }}</span>
                                                                    <img src="{{ asset($imagePath) }}" alt="Product"
                                                                        style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mobile-details-row">
                                                            <span class="mobile-details-label">Grand Total:</span>
                                                            <span class="mobile-details-value">
                                                                @if ($currencyPosition === 'left')
                                                                    {{ $currencySymbol }}
                                                                @endif
                                                                {{ number_format($item->grand_total ?? 0, 2) }}
                                                                @if ($currencyPosition === 'right')
                                                                    {{ $currencySymbol }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                        <div class="mobile-details-row">
                                                            <span class="mobile-details-label">Material In Date:</span>
                                                            <span class="mobile-details-value">
                                                                {{ \Carbon\Carbon::parse($item->purchase_date)->format('d F Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No purchase records
                                                    found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Toggle details icon animation
            $(document).on('click', '.toggle-details', function() {
                let icon = $(this).find('i');
                if (icon.hasClass('fa-plus-circle')) {
                    icon.removeClass('fa-plus-circle')
                        .addClass('fa-minus-circle')
                        .css('color', 'red');
                } else {
                    icon.removeClass('fa-minus-circle')
                        .addClass('fa-plus-circle')
                        .css('color', '#ff9f43');
                }
            });
        });
    </script>
    <script>
        // const currentYear = {{ $currentYear }};
        // const previousYear = {{ $previousYear }};
        // const salesThisMonth = @json($salesChartThisMonth);
        // const purchaseThisMonth = @json($purchaseChartThisMonth);

        // const salesChartData = {
        //     [currentYear]: @json($salesChartthisyear),
        //     [previousYear]: @json($salesChartpreviousyear),
        //     'thisMonth': salesThisMonth
        // };

        // const purchaseChartData = {
        //     [currentYear]: @json($purchaseChartthisyear),
        //     [previousYear]: @json($purchaseChartpreviousyear),
        //     'thisMonth': purchaseThisMonth
        // };

        // // ✅ Updated chart options
        // const options = {
        //     grid: {
        //         borderWidth: 1,
        //         borderColor: 'rgba(67, 87, 133, .09)',
        //         hoverable: true
        //     },
        //     xaxis: {
        //         ticks: [], // dynamically set below
        //         tickColor: 'rgba(67, 87, 133, .09)',
        //         font: {
        //             color: '#8e9cad',
        //             size: 9
        //         },
        //         autoscaleMargin: 0.02
        //     },
        //     yaxis: {
        //         tickColor: 'rgba(67, 87, 133, .09)',
        //         font: {
        //             color: '#8e9cad',
        //             size: 10
        //         },
        //         tickFormatter: function(val, axis) {
        //             return val.toLocaleString();
        //         }
        //     },
        //     legend: {
        //         show: true,
        //         position: "nw"
        //     },
        //     tooltip: true,
        //     tooltipOpts: {
        //         content: function(label, xval, yval, flotItem) {
        //             return label + ": " + yval.toLocaleString(undefined, {
        //                 minimumFractionDigits: 2,
        //                 maximumFractionDigits: 2
        //             });
        //         },
        //         shifts: {
        //             x: 10,
        //             y: 20
        //         },
        //         defaultTheme: false
        //     }
        // };

        // // ✅ Fixed: Tick generator for day labels 1–31
        // function getDayTicks(length) {
        //     return Array.from({
        //         length
        //     }, (_, i) => [i, (i + 1).toString()]);
        // }

        // Optional: Only show every 2nd or 5th tick (use if labels are still crowded)
        // function getDayTicks(length) {
        //     return Array.from({ length }, (_, i) => [i, (i + 1).toString()])
        //         .filter(([, label]) => parseInt(label) % 2 === 1); // odd days only
        // }

        // function renderChart(containerId, label, data, barColor, isMonthly = true) {
        //     const series = data.map((val, idx) => [idx, val]);

        //     options.xaxis.ticks = isMonthly ? [
        //             [0, 'Jan'],
        //             [1, 'Feb'],
        //             [2, 'Mar'],
        //             [3, 'Apr'],
        //             [4, 'May'],
        //             [5, 'Jun'],
        //             [6, 'Jul'],
        //             [7, 'Aug'],
        //             [8, 'Sep'],
        //             [9, 'Oct'],
        //             [10, 'Nov'],
        //             [11, 'Dec']
        //         ] :
        //         getDayTicks(data.length); // ✅ this ensures 1–31 labels

        //     $.plot(containerId, [{
        //         label,
        //         data: series,
        //         bars: {
        //             show: true,
        //             barWidth: 0.3, // ✅ adjusted for tight spacing
        //             align: "center",
        //             fillColor: barColor
        //         },
        //         color: barColor
        //     }], options);
        // }

        // $(document).ready(function () {
        //     renderChart('#saleschart', 'Sales', salesChartData[currentYear], '#44c4fa');
        //     renderChart('#purchasechart', 'Purchases', purchaseChartData[currentYear], '#fa6c7c');

        //     $('#salesYearSelect').on('change', function () {
        //         const year = $(this).val();
        //         if (year === 'month') {
        //             renderChart('#saleschart', 'Sales (This Month)', salesChartData['thisMonth'], '#44c4fa', false);
        //         } else {
        //             renderChart('#saleschart', 'Sales', salesChartData[year], '#44c4fa');
        //         }
        //     });

        //     $('#purchaseYearSelect').on('change', function () {
        //         const year = $(this).val();
        //         if (year === 'month') {
        //             renderChart('#purchasechart', 'Purchases (This Month)', purchaseChartData['thisMonth'], '#fa6c7c', false);
        //         } else {
        //             renderChart('#purchasechart', 'Purchases', purchaseChartData[year], '#fa6c7c');
        //         }
        //     });
        // });

        // $(document).ready(function() {
        //     $('.chart-select2').select2({
        //         minimumResultsForSearch: -1,
        //         width: '100%'
        //     });
        //     @if (in_array($role, ['inventory-manager', 'sales-manager', 'admin', 'sub-admin']) && $role !== 'staff')
        //         renderChart('#saleschart', 'Package Bill', salesChartData[currentYear], '#44c4fa');
        //         $('#salesYearSelect').on('change', function() {
        //             const year = $(this).val();
        //             if (year === 'month') {
        //                 renderChart('#saleschart', 'Package Bill (This Month)', salesChartData['thisMonth'],
        //                     '#44c4fa', false);
        //             } else {
        //                 renderChart('#saleschart', 'Package Bill', salesChartData[year], '#44c4fa');
        //             }
        //         });
        //     @endif

        //     @if (in_array($role, ['inventory-manager', 'purchase-manager', 'admin', 'sub-admin']) && $role !== 'staff')
        //         renderChart('#purchasechart', 'Material In', purchaseChartData[currentYear], '#fa6c7c');
        //         $('#purchaseYearSelect').on('change', function() {
        //             const year = $(this).val();
        //             if (year === 'month') {
        //                 renderChart('#purchasechart', 'Material In (This Month)', purchaseChartData[
        //                     'thisMonth'], '#fa6c7c', false);
        //             } else {
        //                 renderChart('#purchasechart', 'Material In', purchaseChartData[year], '#fa6c7c');
        //             }
        //         });
        //     @endif

        // });
    </script>
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
            let url = "{{ url('/api/dashboard-api') }}";

            if (selectedSubAdminId) {
                url += `?selectedSubAdminId=${selectedSubAdminId}`;
            }
            $.ajax({
                url: url,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken,
                },
                dataType: "json",
                success: function(response) {
                    // console.log("Branch:", response.branch_id);
                    if (response.status) {
                        // console.log(response.data);

                        // Example: Update totals
                        $('#totalPurchase').text(parseFloat(response.data.totals.purchase).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                        $('#totalSales').text(parseFloat(response.data.totals.sales).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                        $('#totalExpense').text(parseFloat(response.data.totals.expense).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                    }
                },
                error: function(xhr) {
                    // console.error(xhr.responseText);
                }
            });
        });
    </script>
@endpush
@include('partials.plan-expiry-alert')
