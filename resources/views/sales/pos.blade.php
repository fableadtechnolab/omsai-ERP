@php
    $initialPosEntryType = request('entry_type');
    $initialResolvedPosEntryType = in_array($initialPosEntryType, ['material', 'package'], true) ? $initialPosEntryType : 'material';
    $initialPosQuotationMode = request('sale_type') === 'quotation';
    $initialPosPageTitle = $initialPosQuotationMode
        ? 'Add Quotation'
        : ($initialResolvedPosEntryType === 'package' ? 'Add Subscription' : 'Add Material Out');
@endphp

@extends('layout.app')

@section('title', $initialPosPageTitle)

@section('content')
    <style>
        .setvaluecash ul li a {
            border: 1px solid #e9ecef;
            /* color: #000; */
            font-size: 12px;
            font-weight: 600;
            /* min-height: 59px; */
            /* border-radius: 5px; */
            /* padding: 8px 7px; */
                padding: 0px 35px !important;

        }

        .setvaluecash ul li {
    width: 100% !important;
    /* margin-right: 10px; */
}
        .disabled-product {
            opacity: 0.6;
            pointer-events: none;
            /* disables clicking inside */
        }

        .paymentmethod.active {
            /* background-color: #1b2850; */
            color: white;
            /* border-radius: 5px; */
        }

        .paymentmethod.active:hover {
            /* background-color: white; */
            color: white;
            /* Dark text for contrast */
            /* border: 1px solid #1b2850; */
            /* Optional: border to define shape */
        }

        .tabs_wrapper ul.tabs {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding: 0;
            margin: 0;
            list-style: none;
            scrollbar-width: thin;
            width: auto;
            /* scrollbar-color: #ff9f43 #f1f1f1; */
        }

        .tabs_wrapper ul.tabs::-webkit-scrollbar {
            display: none;
        }

        .tabs_wrapper ul.tabs li {
            flex: 0 0 auto;
            cursor: pointer;
            white-space: nowrap;
            width: auto;
            /* ðŸ‘ˆ Prevent tab name from wrapping */
            padding: 0;
        }

        .product-details {
            background: #fff;
            padding: 10px 16px;
            box-shadow: none;
            border: none !important;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: 0.3s ease;
            min-width: max-content;
            /* ðŸ‘ˆ Ensure box width fits content */
        }

        .product-details h6 {
            font-size: 14px;
            color: #000;
            margin: 0;
            text-align: center;
            white-space: nowrap;
            /* ðŸ‘ˆ Prevent text wrap */
            overflow: hidden;
            text-overflow: ellipsis;
            /* ðŸ‘ˆ Optional: show ... if too long */
            max-width: 100%;
            /* ðŸ‘ˆ Avoid overflow outside parent */
        }

        .tabs_wrapper ul.tabs li.active .product-details {
            background: transparent;
            /* border-bottom: 2px solid #ff9f43 !important; */
        }

        .tabs_wrapper ul.tabs li.active .product-details h6 {
            color: #ff9f43;
        }

        .product-catalog-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .product-catalog-toolbar .product-type-select {
            /* min-width: 165px;
            max-width: 161px; */
            border: 1px solid #221d19;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
        }

        .product-catalog-search {
            position: relative;
            flex: 1 1 320px;
        }

        .product-catalog-search img {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            opacity: 0.65;
            pointer-events: none;
        }

        .product-catalog-search input {
            padding-left: 36px;
            height: 38px;
            border-radius: 6px;
        }

        @media screen and (max-width: 480px) {
            .product-catalog-toolbar {
                flex-direction: column;
                gap: 8px;
            }

            .product-catalog-toolbar .product-type-select {
                width: 100%;
                min-width: auto;
            }

            .product-catalog-search {
                flex: 1 1 100%;
                width: 100%;
            }

            .product-catalog-search input {
                width: 100%;
                height: 36px;
                font-size: 13px;
            }
        }

        @media screen and (min-width: 481px) and (max-width: 767px) {
            .product-catalog-toolbar {
                gap: 8px;
            }

            .product-catalog-toolbar .product-type-select {
                flex: 0 0 auto;
                width: 120px;
            }

            .product-catalog-search {
                flex: 1 1 auto;
            }
        }

        .pos-catalog-section {
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 0;
        }

        .pos-catalog-section.is-packaged-layout {
            /* border-color: #e5e7eb; */
            /* padding: 12px; */
            /* background: #fff; */
        }

        .pos-catalog-section + .pos-catalog-section {
            margin-top: 14px;
        }

        .pos-catalog-section .section-heading {
            display: none;
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }

        .pos-catalog-section.is-packaged-layout .section-heading {
            display: block;
        }

        @media screen and (max-width: 767px) {
            .pos-catalog-section {
                padding: 0 2px;
            }
        }

        .product-catalog-track {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            overflow: visible;
            overflow-y: visible;
            padding: 4px 4px 4px;
            width: 100%;
            scroll-behavior: auto;
        }

        @media screen and (max-width: 767px) {
            .product-catalog-track {
                gap: 8px;
                padding: 4px 2px 4px;
            }
        }

        .product-catalog-track::-webkit-scrollbar {
            height: 0;
        }

        .product-catalog-track::-webkit-scrollbar-thumb {
            background: #d7dce8;
            border-radius: 999px;
        }

        .product-catalog-track::-webkit-scrollbar-track {
            background: transparent;
        }

        .product-catalog-track .productset-shell {
            flex: 0 0 129px;
            max-width: 130px;
        }

        /* Mobile: Full width product boxes */
        @media screen and (max-width: 480px) {
            .product-catalog-track .productset-shell {
                flex: 0 0 calc(50% - 6px);
                max-width: calc(50% - 6px);
                min-width: 0;
            }
        }

        /* Tablet: Wider boxes */
        @media screen and (min-width: 481px) and (max-width: 767px) {
            .product-catalog-track .productset-shell {
                flex: 0 0 calc(50% - 6px);
                max-width: calc(50% - 6px);
                min-width: 0;
            }
        }

        @media screen and (min-width: 1025px) {
            .product-catalog-toolbar {
                flex-wrap: nowrap;
                gap: 10px;
            }

            .product-catalog-toolbar .product-type-select {
                flex: 0 0 180px;
                /* width: 180px;
                min-width: 180px;
                max-width: 180px; */
                width: 145px;
                min-width: 118px;
                max-width: 128px;
            }

            .product-catalog-search {
                flex: 1 1 auto;
                min-width: 0;
            }
        }

        .payment_panel {
            position: fixed;
            bottom: 0;
            background-color: white;
            width: 38%;
        }

        .card-order .card-body {
            --pos-payment-panel-height: 0px;
            padding-bottom: calc(var(--pos-payment-panel-height) + 20px);
        }

        .body_space {
            /*margin-bottom: 2rem;*/
        }

        .paymentmethod.active {
            background-color: #1b2850;
            color: #ffffff;
        }

        .paymentmethod.active svg {
            fill: #ffffff;
        }

        .productsetimgin {
            height: 100px;
            object-fit: contain;
            margin: 1rem auto 0;
            display: block;
        }

        .productsetbtn button {
            display: none;
        }

        .search_custom_product {
            width: 100%;
        }

        .scanner-search-wrap {
            width: 100%;
        }

        .scanner-search-wrap .header-search {
            margin-bottom: 4px !important;
        }

        .mobile-scanner-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            line-height: 1.2;
            border-radius: 4px;
            border: 1px solid #d1d5db;
            padding: 3px 8px;
            background: #ffffff;
            color: #6b7280;
            min-height: 22px;
        }

        .mobile-scanner-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.8;
        }

        .mobile-scanner-status.is-connected {
            color: #166534;
            border-color: #86efac;
            background: #f0fdf4;
        }

        .mobile-scanner-status.is-disconnected {
            color: #6b7280;
            border-color: #d1d5db;
            background: #ffffff;
        }

        .mobile-scanner-status.is-checking {
            color: #475569;
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .payment_panel {
            z-index: 999;
        }

        .payment_panel {
            /* border: 1px solid #e5e7eb;
            border-bottom: none;
            border-radius: 12px 12px 0 0; */
            /* box-shadow: 0 -10px 24px rgba(15, 23, 42, 0.1); */
            max-height: calc(100vh - 90px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #paymentSection {
            padding: 12px 12px 8px;
            overflow-y: auto;
        }

        #paymentSection>ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
            margin: 0;
            padding: 0;
        }

        #paymentSection>ul>li {
            list-style: none;
            margin: 0;
        }

        #paymentSection .paymentmethod {
            min-height: 58px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-align: center;
            transition: all 0.2s ease;
            width: 100%;
            white-space: nowrap;
        }

        #paymentSection .paymentmethod i {
            margin: 0 !important;
            font-size: 15px !important;
            line-height: 1;
        }

        #paymentSection .paymentmethod:hover {
            border-color: #ff9f43;
            color: #ff9f43;
            background: #fff7ed;
        }

        .payment_panel .btn-totallabel {
            position: sticky;
            bottom: 0;
            z-index: 3;
            margin-top: auto;
        }

        .price {
            display: flex;
            flex-direction: column;
            width: 100%;
            min-width: 190px;
            font-size: 13px;
        }

        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .price-row span:first-child {
            font-weight: 600;
            color: #3f3f46;
        }

        .price-row span:last-child {
            text-align: right;
            white-space: nowrap;
            font-weight: 700;
        }

        .sub-total span:last-child {
            color: #ea580c;
        }

        .gst-inc span:last-child {
            color: #2563eb;
        }

        .discount span:last-child {
            color: #dc2626;
        }

        .final-total {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
        }

        .final-total span:first-child {
            font-weight: 700;
            color: #111827;
        }

        .final-total span:last-child {
            color: #15803d;
            /* font-size: 18px; */
        }

        .responsive-mobile-view-1 {
            display: none !important;
        }

        .pos-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 1px solid #ff9f43;
            background: #ff9f43;
            color: #fff;
            border-radius: 4px;
            padding: 3px 8px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            height: 30px;
        }

        .pos-back-btn:hover {
            background: #ff9f43;
            color: #fff;
        }

        .pos-back-btn i {
            font-size: 12px;
            line-height: 1;
        }

        .pos-top-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .pos-top-controls-left {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .pos-gst-options {
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .pos-gst-options .custom-radio-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            white-space: nowrap;
            font-size: 14px;
        }

        .pos-quotation-toggle {
            margin: 0;
            padding-left: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .pos-quotation-toggle .form-check-input {
            margin: 0;
            margin-left: 0;
            float: none;
        }

        .pos-quotation-toggle .form-check-label {
            margin: 0;
            font-weight: 500;
        }

        .totalitem {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .totalitem h4 {
            margin: 0;
            padding: 6px 12px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }

        .totalitem .clear_items {
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .totalitem .clear_items:hover {
            color: #b91c1c;
            text-decoration: underline;
        }

        @media screen and (max-width: 992px) {
            .pos-top-controls {
                align-items: flex-start;
            }
        }

        @media screen and (min-width: 768px) and (max-width: 992px) {
            .payment_panel {
                position: fixed;
                left: 16px;
                right: 16px;
                bottom: 10px;
                width: auto;
                margin-left: 0;
                border-radius: 14px 14px 0 0;
                background-color: white;
                overflow: hidden;
                box-sizing: border-box;
            }

            .card-order .card-body {
                padding-bottom: calc(var(--pos-payment-panel-height) + 20px);
            }

            #paymentSection>ul {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media screen and (min-width: 1025px) and (max-width: 1199px) {
            .payment_panel {
                position: fixed;
                right: 16px;
                left: auto;
                bottom: 220px;
                width: min(560px, calc(100vw - 32px));
                margin-left: 0;
                border-radius: 14px;
                background-color: white;
                overflow: visible;
                box-sizing: border-box;
                z-index: 999;
            }

            .payment_panel .setvaluecash {
                display: block !important;
                margin: 0 0 12px;
            }

            .payment_panel .setvaluecash ul {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 10px;
                margin: 0;
                padding: 0;
            }

            .payment_panel .setvaluecash ul li {
                width: auto;
                margin: 0;
                list-style: none;
            }

            .payment_panel .setvaluecash ul li a {
                min-height: 54px;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 8px;
                text-align: center;
                white-space: nowrap;
            }

            .payment_panel .btn-totallabel {
                margin: 0;
            }

            .card-order .card-body {
                padding-bottom: calc(var(--pos-payment-panel-height) + 20px);
            }
        }

        @media screen and (max-width: 767px) {
            .payment_panel {
                position: fixed;
                left: 0px;
                right: 0px;
                bottom: 50px;
                background-color: white;
                width: auto;
                margin-left: 0;
                border-radius: 14px 14px 0 0;
                /* box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12); */
                overflow: hidden;
            }

            /* #paymentSection>ul {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            } */

            #paymentSection .paymentmethod {
                min-height: 52px;
            }
            .gst-info {
                margin: 4px 0 !important;
                padding: 3px 8px !important;
                background: #f8f9fa !important;
                border-radius: 4px !important;
                border-left: 3px solid #4caf50 !important;
                width:80% !important;
            }
            .product-lists .gst-no-message {
            margin: 4px 0 !important;
            padding: 6px 8px !important;
            background: #fff8e1 !important;
            border-left: 3px solid #ff9f43 !important;
            border-radius: 4px !important;
            color: #640a06 !important;
            font-size: 12px !important;
            line-height: 1.4 !important;
            width: 80% !important;
        }

            .responsive-mobile-view {
                display: none !important;
            }

            .responsive-mobile-view-1 {
                display: block !important;
            }


            .productset {
                display: flex;
            }

            .productset .productsetimg {

                width: 30%;
            }

            .productsetimgin {
                object-fit: cover;
                height: 90px;
                margin: 0;
                max-width: 110px;
            }

            .productsetcontent {
                text-align: left !important;
            }

            @media screen and (max-width: 767px) {
                .productsetcontent {
                    padding: 0.3rem !important;
                }

                .productsetcontent h4 {
                    font-size: 12px !important;
                    line-height: 1.2;
                    word-break: break-word;
                }

                .productsetcontent h5 {
                    font-size: 11px !important;
                }

                .productsetcontent h6 {
                    font-size: 13px !important;
                    margin: 0.25rem 0 !important;
                }

                .productsetimg {
                    margin: 0.5rem auto 0.25rem;
                }

                .productsetimgin {
                    height: 70px;
                    max-width: 100%;
                }

                .productset {
                    min-height: auto;
                    padding: 0.5rem;
                }
            }



            .productsetbtn {
                position: absolute;
                right: 10px;
                top: 43px;
            }

            .productsetbtn button {
                display: block;
                width: 100%;
                height: 33px;
                background-color: #1b2850;
                color: white !important;
                border: none;
                border-radius: 5px;
            }

            .productsetbtn button:active {
                color: white;
            }

            .product-lists {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                grid-template-areas:
                    "details delete"
                    "package package"
                    "pricing pricing";
                align-items: flex-start;
                position: relative;
                /* overflow: hidden; */
                gap: 10px;
                padding: 10px 42px 10px 0;
            }

            .product-lists>li:first-child {
                grid-area: details;
                min-width: 0;
            }

            .product-lists>li.package-col {
                grid-area: package;
                width: 100%;
            }

            .product-lists>li.pricing-col {
                grid-area: pricing;
                width: 100%;
                margin-top: 0;
                padding: 8px 10px;
                border-radius: 10px;
                background: #f8f9fa;
            }

            .product-lists>li.delete-col {
                grid-area: delete;
                width: 32px;
                margin-left: 0;
                text-align: right;
                flex-shrink: 0;
                position: absolute;
                top: 0px;
                right: 0px;
                z-index: 2;
            }

            .productimg {
                display: flex;
                /* align-items: flex-start; */
                gap: 5px;
            }

            .productimgs {
                flex: 0 0 72px;
            }

            .productimgs img {
                width: 72px;
                height: 72px;
                object-fit: cover;
                border-radius: 10px;
            }

            .productcontet {
                flex: 1 1 auto;
                min-width: 0;
            }

            .productcontet h4 {
                max-width: none;
                margin-bottom: 8px;
            }

            .increment-decrement {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }

            .increment-decrement .input-groups {
                width: 60%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
            }
            .increment-decrement .input-groups input[type=button] {
                width: 75px;
                height: 25px;
            }

            .increment-decrement .quantity-field {
                flex: 1 1 auto;
                width: 100% !important;
                min-width: 0;
            }

            .increment-decrement>div:last-child {
                order: 0;
                margin: 0 !important;
                width: 100%;
                padding-left: 40px;
                padding-right: 46px;
            }

            .increment-decrement .product-price-input {
                width: 100%;
            }

            .price {
                width: 100%;
            }

            .price-row {
                margin-bottom: 4px;
            }

            .product-table {
                max-height: none;
                overflow: visible;
                -ms-overflow-style: none;
                scrollbar-width: none;
                padding-bottom: 8px;
            }

            .product-table::-webkit-scrollbar {
                display: none;
            }

            /* .body_space_two {
                                margin-bottom: 4rem;
                            } */

            a.confirm-text.remove-item {
                /* font-size: 116px; */
                margin: 6px;
            }


            .mobile-top-options {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                background: #ffffff;
                padding: 10px 15px;
                z-index: 9999;
                border-bottom: 1px solid #eee;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            /* Give space below so content not hide */
            .card-order .card-body {
                margin-top: 10px;
                padding: 12px 12px calc(var(--pos-payment-panel-height) + 20px);
            }

            /* Make radio inline properly */
            .mobile-top-options label {
                font-size: 13px;
                font-weight: 600;
                margin-right: 10px;
            }

            .mobile-top-options input[type="radio"],
            .mobile-top-options input[type="checkbox"] {
                margin-right: 4px;
            }

            .totalitem {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                flex-wrap: wrap;
                margin-bottom: 10px;
            }

            .product-discount-box {
                width: 100%;
                gap: 10px;
                margin-top: 0;
            }

            .discount-field {
                flex: 1 1 0;
            }

            .product-discount-percentage,
            .product-discount-amount {
                width: 100%;
                min-width: 145px;
            }

            .price-row {
                gap: 10px;
            }

            .price-row span:last-child {
                text-align: right;
            }

            .setvalue {
                padding: 0 0 250px 0 !important;
            }

            .setvalue ul li {
                padding: 8px 0;
            }

            .setvaluecash ul {
                /* display: grid; */
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                margin: 0;
                padding: 0px;
            }

            .setvaluecash ul li {
                margin: 0;
            }

            .setvaluecash ul li a {
                min-height: 44px;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                text-align: center;
            }

            #posPaidTypeBox,
            #cashOnlineBox,
            #bankSelectionBox {
                padding: 0 12px 12px;
            }

            .btn-totallabel {
                margin: 0;
            }

        }

        .gst-info {
            margin: 4px 0;
            padding: 3px 8px;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #4caf50;
            width:135px;
        }

        .product-lists .gst-info small {
            display: block;
            line-height: 1.3;
        }

        .product-lists .gst-no-message {
            margin: 4px 0;
            padding: 6px 8px;
            background: #fff8e1;
            border-left: 3px solid #ff9f43;
            border-radius: 4px;
            color: #640a06;
            font-size: 12px;
            line-height: 1.4;
            width: 135px;
        }

        .productset .productsetimg .gst-hover-badge {
            position: absolute;
            color: #fff;
            font-size: 10px;
            padding: 5px;
            border-radius: 5px;
            top: 55px;
            right: 20px;
            transform: translatey(-100px);
            transition: all .5s;
            z-index: 11;
            font-weight: 600;
        }

        .productset:hover .productsetimg .gst-hover-badge {
            transform: translatey(0);
        }

        .gst-hover-badge.with-gst {
            background: #4caf50;
        }

        .gst-hover-badge.no-gst {
            background: #9e9e9e;
        }

        .product-discount-box {
            display: flex;
            gap: 12px;
            align-items: flex-end;
            margin-top: 6px;
            /* padding-right: 20px; */
        }

        .discount-field {
            display: flex;
            flex-direction: column;
        }

        .discount-field label {
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 3px;
            color: #444;
        }

        .product-discount-percentage,
        .product-discount-amount {
            width: 50px;
            height: 30px;
            padding: 4px 6px;
            font-size: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #f9f9f9;
            text-align: center;
        }

        .product-discount-percentage:focus,
        .product-discount-amount:focus {
            border-color: #ff9f43;
            background: #fff;
            box-shadow: 0 0 3px rgba(255, 159, 67, 0.3);
        }

        .product-price-input {
            width: 90px;
            height: 34px;
            padding: 4px 8px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid #7a7979;
            border-radius: 5px;
            background: #fff;
            text-align: center;
        }

        .product-price-input:focus {
            outline: none;
            border-color: #ff9f43;
            box-shadow: 0 0 0 2px rgba(255, 159, 67, 0.15);
        }

        .product-lists {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 0px 0px 4px 0px;
            border-bottom: 1px solid #eee;
            /* width: 600px; */
            gap: 5px;
        }

        .product-lists>li {
            list-style: none;
        }

        .product-lists li:last-child {
            width: 40px;
            text-align: right;
            flex-shrink: 0;
        }

        .product-lists>li.pricing-col {
            width: 100%;
            max-width: 390px;
            margin-left: 0;
        }

        .product-lists .product-discount-box {
            /* display: grid; */
            /* grid-template-columns: max-content max-content; */
            align-items: start;
            justify-content: start;
            gap: 1px;
            margin-top: 8px;
        }

        .product-lists .discount-controls {
            display: grid;
            /* grid-template-columns: repeat(2, minmax(76px, 1fr)); */
            gap: 8px;
            padding: 10px 0;
            max-width: 130px;
            /* border: 1px solid #e2e8f0; */
            /* border-radius: 10px; */
            /* background: #f8fafc; */
        }

        .product-lists .discount-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: center;
        }

        .product-lists .discount-field label {
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 0;
            /* color: #374151; */
        }

        .product-lists .product-discount-percentage,
        .product-lists .product-discount-amount {
            width: 50%;
            min-width: 0;
            height: 34px;
            padding: 6px 8px;
            /* border: 1px solid #d1d5db; */
            /* border-radius: 8px; */
            /* background: #fff; */
            text-align: center;
            font-size: 13px;
            font-weight: 600;
        }

        .product-lists .pos-price-summary {
            width: max-content;
            min-width: 0;
            padding: 7px 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-self: center;
            /* border: 1px solid #fed7aa; */
            /* border-radius: 12px; */
            /* background: #fff; */
            /* box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06); */
        }

        .product-lists .pos-price-summary .price-row {
            display: grid;
            grid-template-columns: max-content max-content;
            justify-content: start;
            column-gap: 10px;
        }

        .product-lists .pos-price-summary .price-row span:last-child {
            text-align: left;
        }

        @media screen and (min-width: 768px) {
            .product-lists .product-discount-box {
                display: flex;
                align-items: center;
            }

            .product-lists .discount-controls {
                align-self: center;
            }
        }

        @media screen and (max-width: 767px) {
            .product-lists>li.pricing-col {
                max-width: none;
            }

            .product-lists .product-discount-box {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .product-lists .discount-controls {
                display: grid;
                /* grid-template-columns: repeat(2, minmax(86px, 1fr)); */
                gap: 8px;
            }

            .product-lists .price {
                min-width: 0;
            }
        }

        .remove-item img {
            width: 25px;
            height: 25px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .remove-item img:hover {
            transform: scale(1.1);
            opacity: 0.7;
        }

        .setvalue ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .product-table {
            max-height: 400px;
            overflow: auto;
        }

        .product-table::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        .product-table::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .product-table::-webkit-scrollbar-thumb {
            background: #FF9F43;
            border-radius: 4px;
        }

        .product-table::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .setvalue ul li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 0;
            border-bottom: 1px dashed #eee;
        }

        .setvalue ul li:last-child {
            border-bottom: none;
        }

        .setvalue h5 {
            font-size: 14px;
            font-weight: 500;
            margin: 0;
            color: #555;
        }

        .setvalue h6 {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
            color: #222;
        }

        .setvalue {
            padding: 0 0 40px 0 !important;
        }

        .setvalue .total-value h6 {
            font-size: 18px;
            font-weight: 700;
            color: #28a745;
        }

        /* Fix customer row layout */
        .row.select-group.w-100 {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 15px;
            /* space between boxes */
            margin: 0;
        }

        /* Ensure both columns use equal width */
        .row.select-group .col-md-6 {
            flex: 1;
            max-width: 50%;
            padding: 0;
        }

        /* Remove unnecessary nested width conflicts */
        .select-split,
        .select-group {
            width: 100%;
        }

        /* Improve input/select appearance */
        #customer_name,
        #customer_phone,
        #order_date,
        #order_date_display {
            width: 100%;
        }

        .pos-order-date-group .input-groupicon {
            position: relative;
        }

        .pos-order-date-group .addonset {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            z-index: 2;
        }

        .pos-order-date-group .addonset img {
            width: 16px;
            height: 16px;
        }

        #order_date_display {
            padding-right: 38px;
            background-color: #fff;
            cursor: pointer;
        }

        /* Fix for labour items select */
        .select2-labour+.select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            height: 38px;
            padding-top: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px !important;
        }

        #qr-reader {
            min-height: 300px;
            width: 100%;
            background: #f5f5f5;
            /* optional: shows a background while loading */
        }

        .productcontet h4 {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: break-word;
            font-size: 13px;
            line-height: 1.3;
            max-width: 150px;
        }
        /* ===== POS PAYMENT PANEL FIELDS FIX ===== */
#posPendingDateBox,
#posPaidTypeBox,
#cashOnlineBox,
#bankSelectionBox {
    width: 100%;
    box-sizing: border-box;
}

#posPendingDateBox .form-group,
#posPaidTypeBox .form-group,
#cashOnlineBox .form-group,
#bankSelectionBox .form-group {
    display: flex;
    flex-direction: column;
    width: 100%;
    margin-bottom: 10px;
}

#posPendingDateBox .form-group label,
#posPaidTypeBox .form-group label,
#cashOnlineBox .form-group label,
#bankSelectionBox .form-group label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 4px;
    color: #444;
    width: 100%;
}

#posPendingDateBox .form-group input,
#posPaidTypeBox .form-group select,
#posPaidTypeBox .form-group input,
#cashOnlineBox .form-group input,
#bankSelectionBox .form-group select {
    width: 100% !important;
    box-sizing: border-box;
    height: 36px;
    font-size: 13px;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 4px 10px;
    background: #fff;
}

#posPaidAmountFields {
    width: 100%;
}

#cashOnlineBox .row,
#bankSelectionBox .row {
    margin-left: -6px;
    margin-right: -6px;
}

#cashOnlineBox .row > [class*="col-"],
#bankSelectionBox .row > [class*="col-"] {
    padding-left: 6px;
    padding-right: 6px;
}

.bank-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 4px;
}

.bank-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    border: 1px solid #ff9f43;
    background: #fff7ed;
    color: #ff9f43;
    border-radius: 4px;
    padding: 3px 10px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.2;
    text-decoration: none;
}

.bank-add-btn:hover {
    color: #fff;
    background: #ff9f43;
}

#posPaidAmountFields .form-group {
    display: flex;
    flex-direction: column;
    width: 100%;
    margin-bottom: 10px;
}

#posPaidAmountFields .form-group label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 4px;
    color: #444;
}

#posPaidAmountFields .form-group input {
    width: 100% !important;
    box-sizing: border-box;
    height: 36px;
    font-size: 13px;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 4px 10px;
    background: #fff;
}

#posPendingAmount {
    background: #f8f9fa !important;
    color: #555;
}

/* Readonly/computed fields */
#posPaidAmount[readonly],
#posCashOnlineOnlineAmount[readonly] {
    background: #f8f9fa !important;
    color: #555;
    cursor: not-allowed;
}
/* ===== POS PAYMENT PANEL - TWO COLUMN LAYOUT FOR FIELDS ===== */

/* Make the payment panel containers use grid layout */
.payment_panel #posPaidTypeBox,
.payment_panel #cashOnlineBox,
.payment_panel #posPendingDateBox,
.payment_panel #bankSelectionBox {
    display: block;
    width: 100%;
}

/* Apply grid to form groups inside payment boxes */
.payment_panel #posPendingDateBox .form-group,
.payment_panel #posPaidTypeBox .form-group,
.payment_panel #cashOnlineBox .form-group,
.payment_panel #bankSelectionBox .form-group {
    display: block;
    width: 100%;
    margin-bottom: 12px;
}

/* For the Paid Type Box - keep select full width, but amount fields in 2 columns */
#posPaidTypeBox #posPaidAmountFields {
    display: grid;
    /* grid-template-columns: repeat(2, 1fr); */
    gap: 12px;
    margin-top: 8px;
}

#posPaidTypeBox #posPaidAmountFields .form-group {
    margin-bottom: 0;
}

#posPaidTypeBox #posPaidAmountFields .form-group:first-child {
    grid-column: 1 / 2;
}

#posPaidTypeBox #posPaidAmountFields .form-group:last-child {
    grid-column: 2 / 3;
}

/* For Cash+Online box - cash and online amounts in 2 columns */
/* #cashOnlineBox {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-top: 10px;
} */

#cashOnlineBox .form-group {
    margin-bottom: 0;
}

/* For Bank Selection box - keep full width (but can be full width) */
#bankSelectionBox .form-group {
    width: 100%;
}

/* Make all inputs inside payment panel have consistent styling */
.payment_panel input,
.payment_panel select {
    width: 100% !important;
    box-sizing: border-box;
}

/* Responsive adjustments for mobile */
@media screen and (max-width: 767px) {
    /* On mobile, stack them vertically */
    #posPaidTypeBox #posPaidAmountFields {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    #cashOnlineBox {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .bank-label-row {
        align-items: flex-start;
        /* flex-direction: column; */
        gap: 6px;
    }

    #posPaidTypeBox #posPaidAmountFields .form-group:first-child,
    #posPaidTypeBox #posPaidAmountFields .form-group:last-child {
        grid-column: auto;
    }

    /* Mobile validation message styling */
    .error_total {
        display: block !important;
        width: 100% !important;
        min-height: auto !important;
        height: auto !important;
        /* padding: 12px !important; */
        margin-bottom: 15px !important;
        margin-top: 10px !important;
        box-sizing: border-box !important;
        line-height: 1.4 !important;
        white-space: normal !important;
        word-wrap: break-word !important;
    }
}

/* For tablet devices */
@media screen and (min-width: 768px) and (max-width: 1024px) {
    .pos-tablet-layout {
        row-gap: 20px;
    }

    .pos-tablet-layout > [class*="col-"] {
        width: 100%;
        max-width: 100%;
        flex: 0 0 100%;
    }

    .product-catalog-toolbar {
        gap: 12px;
    }

    .product-catalog-toolbar .product-type-select {
        flex: 0 0 220px;
        max-width: 220px;
    }

    .product-catalog-search {
        flex: 1 1 260px;
    }

    .card-order .card-body {
        margin-top: 0;
        padding: 16px 16px calc(var(--pos-payment-panel-height) + 24px);
    }

    .pos-top-controls {
        margin-bottom: 16px;
    }

    .pos-gst-options {
        flex-wrap: wrap;
        gap: 12px;
    }

    .pos-tablet-customer-row {
        row-gap: 12px;
    }

    .pos-tablet-customer-row > [class*="col-"] {
        flex: 0 0 50%;
        max-width: 50%;
    }

    .pos-tablet-customer-row .select-split,
    .pos-tablet-customer-row .select-group,
    .pos-tablet-customer-row .select2-container,
    .pos-tablet-customer-row .select2-selection--single {
        width: 100% !important;
    }

    .pos-tablet-customer-row label {
        margin-bottom: 6px;
        display: inline-block;
    }

    .pos-tablet-customer-row #customer_address,
    .pos-tablet-customer-row #remarks {
        min-height: 40px;
    }

    .payment_panel {
        position: fixed;
        /* left: 295px; */
        right: 16px;
        bottom: calc(56px + env(safe-area-inset-bottom));
        width: auto;
        max-width: none;
        border-radius: 14px 14px 0 0;
        background-color: #fff;
        overflow: hidden;
        box-sizing: border-box;
        z-index: 999;
    }

    #paymentSection {
        padding: 12px;
        max-height: min(50vh, calc(100dvh - 180px));
        overflow-y: auto;
    }

    #paymentSection > ul {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    #paymentSection .paymentmethod {
        min-height: 60px;
        padding: 10px 8px;
        white-space: normal;
        word-break: normal;
        overflow-wrap: anywhere;
        line-height: 1.25;
    }

    .setvaluecash ul li a {
        padding: 10px 12px !important;
        justify-content: center;
    }

    .payment_panel .btn-totallabel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 12px;
    }

    .payment_panel .btn-totallabel h6,
    .payment_panel .btn-totallabel h5 {
        margin: 0;
    }

    .payment_panel .btn-totallabel h5 {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-align: right;
    }

    .payment_panel .btn-totallabel {
        margin: 0;
    }

    #posPaidTypeBox #posPaidAmountFields {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    #cashOnlineBox {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}

@media screen and (min-width: 993px) and (max-width: 1024px) {
    #paymentSection {
        padding: 10px 10px 8px;
    }

    #paymentSection > ul {
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 8px;
        align-items: stretch;
    }

    #paymentSection > ul > li {
        min-width: 0;
    }

    #paymentSection .paymentmethod {
        min-height: 56px;
        height: 100%;
        padding: 8px 6px;
        gap: 3px;
        font-size: 12px;
        line-height: 1.2;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    #paymentSection .paymentmethod i {
        font-size: 14px !important;
    }

    .setvaluecash ul li a {
        padding: 8px 6px !important;
    }

    .payment_panel .btn-totallabel {
        padding: 12px 10px;
        gap: 10px;
        flex-wrap: nowrap;
    }

    .payment_panel .btn-totallabel h6,
    .payment_panel .btn-totallabel h5 {
        min-width: 0;
    }
}
.start-end-wrapper {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 8px;
    width: auto;
    min-width: 0;
}

.start-end-date-box {
    width: 100%;
    min-width: 0;
    max-width: 100%;
    padding: 10px 0px;
    /* border: 1px solid #e5e7eb; */
    /* border-radius: 10px;
    background: #f8fafc; */
}

.start-end-date-box .package-date-title {
    font-size: 16px;
    /* font-weight: 700; */
    color: #111827;
    margin-bottom: 8px;
}

.start-end-date-box .package-date-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    width: 100%;
}

.start-end-date-box .package-date-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
    font-size: 12px;
}

.start-end-date-box label {
    font-size: 16px;
    margin-bottom: 0;
    white-space: nowrap;
    /* font-weight: 600; */
    color: #1a1a1b;
}

.start-end-date-box input {
    width: 100%;
    height: 34px;
    font-size: 12px;
    padding: 6px 8px;
}

#posPackageDateSectionContent {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

@media screen and (max-width: 767px) {
    .start-end-date-box .package-date-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
}

    </style>
    <div class="content">
        @php
            $isQuotationMode = request('sale_type') === 'quotation';
            $entryType = request('entry_type');
            $resolvedEntryType = in_array($entryType, ['material', 'package'], true) ? $entryType : null;
            $lockedProductType = match ($resolvedEntryType) {
                'material' => '0',
                default => null,
            };
            $showNewBillModal = request('new_bill') == 1 && !request()->has('sale_type');
            $posPageTitle = $isQuotationMode
                ? 'Add Quotation'
                : ($resolvedEntryType === 'package' ? 'Add Subscription' : 'Add Material Out');
            $isMaterialEntryMode = !$isQuotationMode && $resolvedEntryType === 'material';
        @endphp
        <input type="hidden" id="quotation_status" name="quotation_status"
            value="{{ $isQuotationMode ? 'quotation' : 'sales' }}">
        <input type="hidden" id="order_entry_type" name="entry_type" value="{{ $resolvedEntryType ?? 'material' }}">

        @php
            $salesListRouteParams = $resolvedEntryType === 'package'
                ? ['entry_type' => 'package']
                : [];
        @endphp

        <div class="page-header">
            <div class="page-title">
                <h4 id="posPageTitle">{{ $posPageTitle }}</h4>
            </div>
            <div class="page-btn">
                 <a href="{{ route('sales.list', $salesListRouteParams) }}" class="pos-back-btn">
                                <i class="fa-solid fa-arrow-left"></i>
                                Back
                            </a>
            </div>
        </div>

        @if ($showNewBillModal)
            <div class="modal fade" id="newBillTypeModal" tabindex="-1" aria-labelledby="newBillTypeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center py-4 px-3">
                            <h3 id="newBillTypeModalLabel" class="mb-3" style="font-size: 18px; font-weight: 700;">
                                Create New Bill
                            </h3>
                            <p class="mb-4" style="font-size: 14px; color: #555;">
                                Choose bill type for this new entry.
                            </p>
                            <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                                <a href="{{ route('sales.add', ['sale_type' => 'sales', 'entry_type' => 'package']) }}"
                                    class="btn px-4 py-2 text-white"
                                    style="background-color:#22c55e; border-color:#22c55e;">Sales</a>
                                <a href="{{ route('sales.add', ['sale_type' => 'quotation', 'entry_type' => 'package']) }}"
                                    class="btn px-4 py-2 text-white"
                                    style="background-color:#ff9f43; border-color:#ff9f43;">Quotation</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="modal fade" id="addBankModal" tabindex="-1" aria-labelledby="addBankModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="addBankForm">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addBankModalLabel">Add Bank</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close">x</button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="add_bank_name" class="form-label">Bank Name</label>
                                    <input type="text" class="form-control" id="add_bank_name" name="bank_name">
                                    <div class="text-danger small" id="addBankNameError"></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="add_account_number" class="form-label">Account Number</label>
                                    <input type="text" class="form-control" id="add_account_number"
                                        name="account_number">
                                    <div class="text-danger small" id="addAccountNumberError"></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="add_ifsc_code" class="form-label">IFSC Code</label>
                                    <input type="text" class="form-control" id="add_ifsc_code" name="ifsc_code">
                                    <div class="text-danger small" id="addIfscCodeError"></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="add_branch_name" class="form-label">Branch Name</label>
                                    <input type="text" class="form-control" id="add_branch_name" name="branch_name">
                                    <div class="text-danger small" id="addBranchNameError"></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="add_opening_balance" class="form-label">Opening Balance</label>
                                    <input type="number" class="form-control" id="add_opening_balance"
                                        name="opening_balance" min="0" step="0.01" value="0">
                                    <div class="text-danger small" id="addOpeningBalanceError"></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="add_bank_status" class="form-label">Status</label>
                                    <select class="form-select" id="add_bank_status" name="status">
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <div class="text-danger small" id="addBankStatusError"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-submit text-white" id="saveBankBtn"
                                style="background-color: #ff9f43;">Save Bank</button>
                            <button type="button" class="btn btn-secondary btn-cancel"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3  responsive-mobile-view-1">

            <!-- Left Side -->

            <!-- Center / Right Controls -->
            {{-- <div class="d-flex align-items-center gap-3"> --}}

            <div class=" d-flex justify-content-between ">

                <div class="d-flex gap-3" id="mobileGstOptions">
    <label class="custom-radio-label m-0">
        <input type="radio" name="gst_option_mobile" id="without_gst_mobile" value="without"
            {{ $resolvedEntryType === 'package' ? '' : 'checked' }}>
        Without GST
    </label>
    <label class="custom-radio-label m-0">
        <input type="radio" name="gst_option_mobile" id="with_gst_mobile" value="with"
            {{ $resolvedEntryType === 'package' ? 'checked' : '' }}>
        With GST
    </label>
</div>

            </div>

        </div>

        <div class="row pos-tablet-layout">
            <div class="col-lg-6 col-sm-12 tabs_wrapper">


                <div class="product-catalog-toolbar">
                    @php
                        $packageLocationOptions = collect($products ?? [])
                            ->pluck('located_in')
                            ->filter(fn($value) => filled($value))
                            ->map(fn($value) => trim((string) $value))
                            ->filter()
                            ->unique(fn($value) => strtolower($value))
                            ->sortBy(fn($value) => strtolower($value))
                            ->values();
                    @endphp
                    <select id="productTypeFilter" class="form-select product-type-select {{ $resolvedEntryType === 'package' ? '' : 'd-none' }}">
                        @if ($lockedProductType === '0')
                            <option value="0" selected>Material</option>
                        @else
                            <option value="all">All (Material + Package)</option>
                            <option value="0" {{ $resolvedEntryType === 'package' ? '' : 'selected' }}>Material</option>
                            <option value="1" {{ $resolvedEntryType === 'package' ? 'selected' : '' }}>Package</option>
                        @endif
                    </select>
                    <select id="productLocationFilter" class="form-select product-type-select">
                        <option value="">All Category</option>
                        @foreach ($packageLocationOptions as $locationOption)
                            <option value="{{ strtolower($locationOption) }}">{{ ucwords($locationOption) }}</option>
                        @endforeach
                    </select>
                    <div id="posPartyTypeSelectorWrap" class="product-type-select" style="display:none;">
                        <select id="posPartyTypeSelector" class="form-select product-type-select">
                            <option value="customer" selected>Select Customer</option>
                            <option value="staff">Select Staff</option>
                        </select>
                    </div>
                    <div class="product-catalog-search">
                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/search.svg' }}" alt="Search">
                        <input type="text" id="productCatalogSearch" class="form-control form-control-sm"
                            placeholder="{{ $resolvedEntryType === 'package' ? 'Search package name...' : 'Search material name...' }}"
                            autocomplete="off">
                    </div>
                </div>

                <div class="pos-catalog-section {{ $resolvedEntryType === 'package' ? 'is-packaged-layout' : '' }}">
                    {{-- <div class="section-heading">Package Products</div> --}}
                    <div class="tabs_container" id="productCatalogContainer"></div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 ">

                <div class="card card-order">
                    <div class="card-body body_space">

                        @php
                            $user = auth()->user();
                        @endphp
                        @php
                            $subAdminId = session('selectedSubAdminId');
                            // Ensure $role is set - use from controller if available, otherwise get from auth
                            if (empty($role ?? '')) {
                                $role = Auth::user()->role ?? '';
                            }
                        @endphp
                        <div class="pos-top-controls responsive-mobile-view">
                            <div class="pos-top-controls-left">
                                <div class="pos-gst-options" id="desktopGstOptions">
                                    <label class="custom-radio-label">
                                        <input type="radio" name="gst_option" id="without_gst" value="without"
                                            {{ $resolvedEntryType === 'package' ? '' : 'checked' }} />
                                        Without GST
                                    </label>

                                    <label class="custom-radio-label">
                                        <input type="radio" name="gst_option" id="with_gst" value="with"
                                            {{ $resolvedEntryType === 'package' ? 'checked' : '' }} />
                                        With GST
                                    </label>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-lg-12">
                                {{-- <div class="scanner-search-wrap me-3 mb-3 search_custom_product">
                                    <div class="header-search d-flex align-items-center position-relative">
                                        <!-- Scanner Button (New) -->
                                        <button type="button" id="scanBarcodeBtn" class="btn btn-sm"
                                            style="background: #f0f0f0; border: 1px solid #ccc; border-radius: 4px; padding: 6px 8px; margin-right: 8px; color: #333; display: inline-flex; align-items: center; justify-content: center;min-width: 40px;height: 40px;"
                                            title="Scan Barcode">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                fill="currentColor" class="bi bi-qr-code-scan" viewBox="0 0 16 16">
                                                <path
                                                    d="M0 .5A.5.5 0 0 1 .5 0h3a.5.5 0 0 1 0 1H1v2.5a.5.5 0 0 1-1 0zm12 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V1h-2.5a.5.5 0 0 1-.5-.5M.5 12a.5.5 0 0 1 .5.5V15h2.5a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1 0-1H15v-2.5a.5.5 0 0 1 .5-.5M4 4h1v1H4z" />
                                                <path d="M7 2H2v5h5zM3 3h3v3H3zm2 8H4v1h1z" />
                                                <path d="M7 9H2v5h5zm-4 1h3v3H3zm8-6h1v1h-1z" />
                                                <path
                                                    d="M9 2h5v5H9zm1 1v3h3V3zM8 8v2h1v1H8v1h2v-2h1v2h1v-1h2v-1h-3V8zm2 2H9V9h1zm4 2h-1v1h-2v1h3zm-4 2v-1H8v1z" />
                                                <path d="M12 9h2V8h-2z" />
                                            </svg>
                                        </button>
                                        <!-- Search Icon and Input (existing) -->
                                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/search.svg' }}"
                                            alt="Search"
                                            style="position: absolute; left: 55px; width: 18px; height: 18px; z-index: 10; opacity: 0.6;">
                                        <input type="text" id="customerSearch1"
                                            class="form-control form-control-sm rounded px-3 ps-5"
                                            placeholder="Search..." autocomplete="off"
                                            style="height: 38px; font-size: 14px; padding-left: 42px;">
                                        <!-- Search Results (existing) -->
                                        <div id="searchResults1"
                                            class="list-group bg-white position-absolute rounded shadow mt-1 w-100"
                                            style="z-index: 1050; max-height: 300px; overflow-y: auto; display: none; top: 100%; left: 0;">
                                        </div>
                                    </div>
                                    <div id="mobileScannerStatus" class="mobile-scanner-status is-checking">
                                        Mobile scanner: checking...
                                    </div>
                                </div> --}}

                                <!-- Barcode Scanner Modal -->
                                {{-- <div class="modal fade" id="barcodeScannerModal" tabindex="-1"
                                    aria-labelledby="barcodeScannerModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="barcodeScannerModalLabel">Scan Barcode</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close">x</button>
                                            </div>
                                            <div class="modal-body">
                                                <div id="qr-reader" style="width:100%; min-height:300px;"></div>
                                                <div id="scan-message" class="text-center mt-2 small text-muted">
                                                    Initializing camera...</div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="row w-105 pos-tablet-customer-row">
                                    <!-- Customer Name -->
                                    <div class="col-md-4 col-6 pos-customer-field">
                                        <div class="select-split select-group w-100">
                                            <div class="select-group w-100">
                                                <label>Customer Name</label>
                                                <select id="customer_name" name="customer_name" style="z-index:1;"
                                                    class="form-control select2">
                                                    <option value="">Select Customer</option>
                                                    @foreach ($customers as $username)
                                                        <option value="{{ $username->id }}"
                                                            data-phone="{{ $username->phone }}"
                                                            data-username="{{ $username->username }}"
                                                            data-address="{{ optional($username->userDetail)->address }}">
                                                            {{ $username->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="error_customername text-danger"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Customer Phone -->
                                    <div class="col-md-4 col-6 pos-customer-field">
                                        <div class="select-split">
                                            <div class="select-group w-100">
                                                <label>Customer Phone</label>
                                                <input type="tel" id="customer_phone" class="form-control"
                                                    placeholder="Customer number" name="customer_phone"
                                                    inputmode="numeric" maxlength="10" pattern="[0-9]{10}">
                                                <span class="error_customerphone text-danger"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-6 pos-customer-field">
                                        <div class="select-split">
                                            <div class="select-group w-100">
                                                <label>Customer Username</label>
                                                <input type="text" id="customer_username" class="form-control"
                                                    placeholder="Customer username" name="customer_username">
                                            </div>
                                    </div>
                                </div>
                                
                                    <div class="col-md-4 col-6 mt-2 pos-customer-field">
                                        <div class="select-split">
                                            <div class="select-group w-100">
                                                <label>Customer Address</label>
                                                <input type="text" id="customer_address" class="form-control"
                                                    placeholder="Customer address" name="customer_address">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-6 mt-2 pos-customer-field">
                                        <div class="select-split pos-order-date-group">
                                            <div class="select-group w-100">
                                                <label>Created Date</label>
                                                <input type="hidden" id="order_date" name="order_date"
                                                    value="{{ now()->format('Y-m-d') }}">
                                                <div class="input-groupicon">
                                                    <input type="text" id="order_date_display" class="form-control"
                                                        value="{{ now()->format('d/m/Y') }}" autocomplete="off"
                                                        placeholder="DD/MM/YYYY">
                                                    <a class="addonset">
                                                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/calendars.svg' }}"
                                                            alt="Calendar">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if (auth()->user()->role !== 'staff')
                                        <div class="col-md-4 col-6 mt-2" id="posStaffField">
                                            <div class="select-split">
                                                <div class="select-group w-100">
                                                    <label>Staff</label>
                                                    <select id="staff_id" name="staff_id" class="form-control">
                                                        <option value="">Select Staff</option>
                                                        @foreach ($staffs as $staff)
                                                            <option value="{{ $staff->id }}"
                                                                {{ auth()->id() == $staff->id ? 'selected' : '' }}>
                                                                {{ $staff->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <input type="hidden" id="staff_id" name="staff_id" value="{{ auth()->id() }}">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <script>
                            function normalizeCustomerPhone(phone) {
                                return String(phone || '').replace(/\D/g, '').slice(0, 10);
                            }

                            const customerPhoneInput = document.getElementById('customer_phone');
                            if (customerPhoneInput) {
                                customerPhoneInput.addEventListener('input', function() {
                                    this.value = normalizeCustomerPhone(this.value);
                                    var phoneError = document.querySelector('.error_customerphone');
                                    if (phoneError) {
                                        phoneError.textContent = '';
                                    }
                                });
                            }

                            document.getElementById('customer_name').addEventListener('change', function() {
                                var phone = this.options[this.selectedIndex].getAttribute('data-phone');
                                var username = this.options[this.selectedIndex].getAttribute('data-username');
                                var address = this.options[this.selectedIndex].getAttribute('data-address');
                                document.getElementById('customer_phone').value = normalizeCustomerPhone(phone);
                                document.getElementById('customer_username').value = username || '';
                                document.getElementById('customer_address').value = address || '';
                            });
                        </script>

                        <div class="split-card">

                        </div>
                        <div class="pt-0">
                            <div class="totalitem" id="posTotalItemsRow"
                                style="{{ $resolvedEntryType === 'package' ? 'display: none;' : '' }}">
                                <h4>Total items : 0</h4>
                                <a href="javascript:void(0);" class="clear_items">Clear all</a>
                            </div>
                            <div class="product-table">

                            </div>
                        </div>
                        <div class="split-card">
                        </div>
                        <div class="pt-0 pb-2 body_space_two select-group w-100">
                            {{-- @if ($role == 'admin' || $role == 'staff' || $role == 'sub-admin')
                                <!-- Labour Items Section -->
                                <div class="col-lg-12 mb-3">
                                    <div class="select-split">
                                        <div class="select-group w-100">
                                            <hr>
                                            <h5 style=" font-weight: 400; font-size: 16px; ">Labour Items</h5>
                                            <div id="labour-items-container">
                                                <!-- Labour items will be added here dynamically -->
                                            </div>
                                            <!-- <button type="button" class="btn btn-primary mt-2" id="add-labour-item">
                                                                                                                                            <i class="fas fa-plus"></i> Add Labour Item
                                                                                                                                        </button> -->
                                            <hr>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Labour Items Section -->
                            @endif --}}
                            <div class="row">

                            </div>
                            <div class="row mb-2" id="posPackageDateSection" style="display:none;">
                                <div class="col-lg-12">
                                    <div class="select-split">
                                        <div class="select-group w-100" id="posPackageDateSectionContent"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row " id="materialShippingSection"
                                style="{{ $resolvedEntryType === 'package' ? 'display: none;' : '' }}">
                                <div class="col-lg-12">
                                    <div class="select-split ">
                                        <div class="select-group w-100">
                                            <label for="shipping">Shipping Cost</label>
                                            <input type="number" class="form-control" placeholder="Shipping Cost."
                                                name="shipping" id="shipping" min="0" step="0.01">
                                            <span class="error_shipping"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ((bool) ($setting->tds_apply ?? false))
                                <div class="row mt-2" id="materialTdsSection">
                                    <div class="col-lg-6 col-6">
                                        <div class="select-group w-100">
                                            <label for="tds_percentage">TDS Percentage (%)</label>
                                            <input type="text" class="form-control" name="tds_percentage"
                                                id="tds_percentage" >
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-6">
                                        <div class="select-group w-100 ">
                                            <label for="tds_amount">TDS Amount</label>
                                            <input type="text" class="form-control" name="tds_amount" id="tds_amount"
                                                min="0"  value="0.00" readonly>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-12 ">
                            <div class="select-split ">
                                <div class="select-group w-100">
                                    <label for="remarks">Remarks (Optional)</label>
                                    <textarea class="form-control" name="remarks" id="remarks" rows="4" cols="50"
                                        placeholder="Enter remarks"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="setvalue" id="posCalculationSummary">
                            <ul>
                                <li>

                                    <h5>Total (Product)</h5>
                                    <h6 style="color: green;">
                                        @if ($currency_position === 'right')
                                            <span class="subtotal-value">0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span class="subtotal-value">0.00</span>
                                        @endif
                                    </h6>
                                    <input type="hidden" name="subtotal" value="" class="tax-hidden">
                                </li>

                                <li class="gst-summary-row" style="display: none;">
                                    <h5>Total GST Amount</h5>
                                    <h6 class="gst-total-amount">
                                        @if ($currency_position === 'right')
                                            <span>0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span>0.00</span>
                                        @endif
                                    </h6>
                                </li>

                                <li class="discount-summary-row" style="display: none;">
                                    <h5>Discount Amount</h5>
                                    <h6 class="discount-amount">
                                        @if ($currency_position === 'right')
                                            <span>0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span>0.00</span>
                                        @endif
                                    </h6>
                                    <input type="hidden" name="discount_amount" value="0.00" class="tax-hidden">
                                </li>

                                <li class="subtotal-summary-row" style="display: none;">
                                    <h5>SubTotal</h5>
                                    <h6 class="price-after-discount">
                                        {{-- @if ($currency_position === 'right')
                                            0.00{{ $currency_symbol }} + 0.00{{ $currency_symbol }} - 0.00{{ $currency_symbol }} = 0.00{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}0.00 + {{ $currency_symbol }}0.00 - {{ $currency_symbol }}0.00 = {{ $currency_symbol }}0.00
                                        @endif --}}
                                    </h6>
                                    <input type="hidden" name="price_after_discount" value="0.00" class="tax-hidden">
                                </li>

                                <li class="shipping-summary-row" style="display: none;">
                                    <h5>Shipping Cost</h5>
                                    <h6 class="shipping-cost-summary">
                                        @if ($currency_position === 'right')
                                            <span>0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span>0.00</span>
                                        @endif
                                    </h6>
                                </li>

                                <li class="labour-summary-row" style="display: none;">
                                    <h5>Labour Charge</h5>
                                    <h6 class="labour-total-amount">
                                        @if ($currency_position === 'right')
                                            <span>0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span>0.00</span>
                                        @endif
                                    </h6>
                                </li>

                                <li class="tds-summary-row" style="display: none;">
                                    <h5>TDS (<span class="tds-percentage-summary">0.00</span>%)</h5>
                                    <h6 class="tds-amount-summary">
                                        @if ($currency_position === 'right')
                                            <span>0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span>0.00</span>
                                        @endif
                                    </h6>
                                </li>

                                {{-- @foreach ($taxRates as $tax)
                                        <li class="taxList">
                                            <h5>{{ $tax->tax_name }} ({{ $tax->tax_rate }}%) Tax</h5>
                                            <h6 class="tax-value" data-rate="{{ $tax->tax_rate }}"
                                                data-symbol="{{ $currency_symbol }}"
                                                data-position="{{ $currency_position }}">
                                                @if ($currency_position === 'right')
                                                    <span>0.00</span>{{ $currency_symbol }}
                                                @else
                                                    {{ $currency_symbol }}<span>0.00</span>
                                                @endif
                                            </h6>
                                        </li>
                                    @endforeach --}}




                                <li class="round-off-row d-none">
                                    <h5>Round Off</h5>
                                    <h6 class="round-off-amount">
                                        @if ($currency_position === 'right')
                                            <span>0.00</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span>0.00</span>
                                        @endif
                                    </h6>
                                    <input type="hidden" name="round_off" value="0.00" class="tax-hidden">
                                </li>

                                <li class="total-value">
                                    <h5>Total</h5>
                                    <h6>
                                        @if ($currency_position === 'right')
                                            <span class="total-amount">0</span>{{ $currency_symbol }}
                                        @else
                                            {{ $currency_symbol }}<span class="total-amount">0</span>
                                        @endif
                                    </h6>
                                    <input type="hidden" name="total" value="" class="tax-hidden">
                                </li>

                                <li class="error-message-container">
                                    <span class="error_total" style="color:red; display:none;"></span>
                                </li>
                            </ul>
                        </div>
                        <div class="payment_panel" id="posPaymentPanel">
                            <div class="setvaluecash" id="paymentSection">
                                <ul>
                                    <li>
                                        <a href="javascript:void(0);" class="paymentmethod">
                                            <input type="radio" name="payment_method" value="pending" hidden>
                                            <i class="fas fa-history" style="font-size: 16px; display: block; margin-bottom: 4px;"></i>
                                            Pay Later
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="paymentmethod">
                                            <input type="radio" name="payment_method" value="cash" hidden>
                                            <i class="fas fa-money-bill-wave" style="font-size: 16px; display: block; margin-bottom: 4px;"></i>
                                            Cash
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="paymentmethod">
                                            <input type="radio" name="payment_method" value="debit card" hidden>
                                            <i class="fas fa-credit-card" style="font-size: 16px; display: block; margin-bottom: 4px;"></i>
                                            Debit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="paymentmethod">
                                            <input type="radio" name="payment_method" value="cash+online" hidden>
                                            <i class="fas fa-money-check-alt" style="font-size: 16px; display: block; margin-bottom: 4px;"></i>
                                            Cash+Online
                                        </a>
                                    </li>

                                    <li>
                                        <a href="javascript:void(0);" class="paymentmethod">
                                            <input type="radio" name="payment_method" value="scan" hidden>
                                            <i class="fas fa-qrcode" style="font-size: 16px; display: block; margin-bottom: 4px;"></i>
                                            Scan
                                        </a>
                                    </li>

                                </ul>
                                <div id="posPendingDateBox" style="display:none; margin-top:10px;">
                                    <div class="form-group mb-2">
                                        <label for="posPendingDate">Pending Date</label>
                                        <input type="date" class="form-control" id="posPendingDate">
                                        <span class="error_pendingdate text-danger"></span>
                                    </div>
                                </div>
                                <div id="posPaidTypeBox" style="display:none; margin-top:10px;">
                                    <div class="form-group mb-2">
                                        <label for="posPaidType">Paid Type</label>
                                        <select id="posPaidType" class="form-control">
                                            <option value="" selected disabled>Select Paid Type</option>
                                            <option value="fully">Fully</option>
                                            <option value="partially">Partially</option>
                                        </select>
                                        <span class="error_paidtype text-danger"></span>
                                    </div>
                                    <div id="posPaidAmountFields" style="display:none;">
                                        <div class="row g-2">
                                            <div class="col-md-6 col-6">
                                                <div class="form-group mb-2">
                                                    <label for="posPaidAmount">Enter Amount</label>
                                                    <input type="number" class="form-control" id="posPaidAmount"
                                                        placeholder="0.00" min="0" step="0.01">
                                                    <span class="error_paidamount text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-6">
                                                <div class="form-group">
                                                    <label for="posPendingAmount">Pending Amount</label>
                                                    <input type="number" class="form-control" id="posPendingAmount"
                                                        placeholder="0.00" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="cashOnlineBox" style="display:none; margin-top:10px;">
                                    <div class="row g-2">
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label>Cash Amount</label>
                                                <input type="number" class="form-control" id="posCashOnlineCashAmount"
                                                    placeholder="Enter Cash Amount">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label>Online Amount</label>
                                                <input type="number" class="form-control" id="posCashOnlineOnlineAmount"
                                                    placeholder="Enter Online Amount" value="0" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="bankSelectionBox" style="display:none; margin-top:10px;">
                                    <div class="row g-2">
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <div class="bank-label-row">
                                                    <label>Select Bank</label>
                                                    <button type="button" id="openAddBankModal"
                                                        class="bank-add-btn">Add Bank</button>
                                                </div>
                                                <select name="bank_id" id="bank_id" class="form-control">
                                                    <option value="">Select Bank</option>
                                                    @foreach ($banks as $bank)
                                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}
                                                            ({{ $bank->account_number }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="error_bank text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label for="posPaymentRemark">Remark</label>
                                                <input type="text" class="form-control" id="posPaymentRemark"
                                                    placeholder="Enter remark">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <span class="error_peymentmethod"></span>
                            </div>

                            <div class="btn-totallabel">
                                <h6 id="posBottomTotalLabel">Total Amount : 60.00$</h6>
                                <h5><span id="posPrimaryActionLabel">{{ $resolvedEntryType === 'package' ? 'Generate Subscription' : 'Generate Material Out' }}</span> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16"
                                        style="margin-bottom: 0.1rem;">
                                        <path fill-rule="evenodd"
                                            d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8" />
                                    </svg></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('js')
    {{-- <script src="https://unpkg.com/html5-qrcode@2.3.4/minified/html5-qrcode.min.js"></script> --}}
    <script>
        if (typeof Html5Qrcode === 'undefined') {
            var script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.4/html5-qrcode.min.js';
            script.onload = function() {
                console.log('Library loaded from fallback');
            };
            document.head.appendChild(script);
        }
    </script>
    <script>
        // ==================== BARCODE SCANNER ====================
        // let html5QrCode = null;
        // ✅ MUST be defined BEFORE initScanner calls it
        // async function onScanSuccess(decodedText) {
        //     console.log("Scan success:", decodedText);
        //     stopScanner();

        //     document.activeElement && document.activeElement.blur();
        //     $('#barcodeScannerModal').modal('hide');
        //     $('#scan-message').text('');

        //     try {
        //         const product = await fetchProductByBarcode(decodedText);
        //         if (product) {
        //             addProductToCart(product);
        //             Swal.fire({
        //                 icon: 'success',
        //                 title: 'Product Added',
        //                 text: product.name + ' added to cart',
        //                 timer: 1500,
        //                 showConfirmButton: false
        //             });
        //         } else {
        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Product Not Found',
        //                 text: 'No product with barcode: ' + decodedText
        //             });
        //         }
        //     } catch (error) {
        //         Swal.fire({
        //             icon: 'error',
        //             title: 'Error',
        //             text: error || 'Failed to fetch product. Please try again.'
        //         });
        //     }
        // }
        let html5QrCode = null;

        // 🔊 ADD THIS FUNCTION HERE
        function playBeep() {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();

            function beep(time, freq) {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();

                osc.connect(gain);
                gain.connect(audioCtx.destination);

                osc.type = "square";
                osc.frequency.setValueAtTime(freq, audioCtx.currentTime + time);

                gain.gain.setValueAtTime(1, audioCtx.currentTime + time);

                osc.start(audioCtx.currentTime + time);
                osc.stop(audioCtx.currentTime + time + 0.2);
            }

            // 🔥 DOUBLE BEEP
            beep(0, 1200);
            beep(0.25, 1500);
        }
        async function onScanSuccess(decodedText) {
            console.log("Scan success:", decodedText);

            // 🔊 NEW SOUND
            playBeep();

            stopScanner();

            document.activeElement && document.activeElement.blur();
            $('#barcodeScannerModal').modal('hide');
            $('#scan-message').text('');

            try {
                const product = await fetchProductByBarcode(decodedText);
                if (product) {
                    await addProductToCart(product);
                }
            } catch (error) {
                console.log(error);
            }
        }
        function onScanError(errorMessage) {
            console.debug("Scan error:", errorMessage);
        }

        function stopScanner() {
            if (!html5QrCode) return;

            if (html5QrCode.isScanning) {
                html5QrCode.stop()
                    .then(() => {
                        html5QrCode = null;
                    })
                    .catch(err => {
                        console.error("Stop error:", err);
                        html5QrCode = null;
                    });
            } else {
                html5QrCode = null;
            }
            $('#scan-message').text('');
        }

        function waitForLibrary(callback, retries = 20) {
            if (typeof Html5Qrcode !== "undefined") {
                callback();
            } else if (retries > 0) {
                setTimeout(() => waitForLibrary(callback, retries - 1), 200);
            } else {
                $('#scan-message').text('Scanner library failed to load. Please refresh.').css('color', 'red');
            }
        }

        function startScanner() {
            console.log("startScanner called");
            waitForLibrary(function() {
                if (html5QrCode) {
                    let stopPromise = html5QrCode.isScanning ?
                        html5QrCode.stop() :
                        Promise.resolve();
                    stopPromise.then(() => {
                        html5QrCode = null;
                        initScanner();
                    }).catch(() => {
                        html5QrCode = null;
                        initScanner();
                    });
                } else {
                    initScanner();
                }
            });
        }

        // function initScanner() {
        //     try {
        //         html5QrCode = new Html5Qrcode("qr-reader");
        //     } catch (e) {
        //         console.error("Failed to create Html5Qrcode:", e);
        //         $('#scan-message').text('Failed to initialize scanner.').css('color', 'red');
        //         return;
        //     }

        //     const config = {
        //         fps: 10,
        //         qrbox: {
        //             width: 250,
        //             height: 250
        //         }
        //     };
        //     $('#scan-message').text('Starting camera...').css('color', '');

        //     // Try rear camera first
        //     html5QrCode.start({
        //             facingMode: "environment"
        //         },
        //         config,
        //         onScanSuccess,
        //         onScanError
        //     ).then(() => {
        //         $('#scan-message').text('Point camera at barcode').css('color', 'green');
        //     }).catch(() => {
        //         console.warn("Rear camera failed, trying front camera...");
        //         html5QrCode.start({
        //                 facingMode: "user"
        //             },
        //             config,
        //             onScanSuccess,
        //             onScanError
        //         ).then(() => {
        //             $('#scan-message').text('Point camera at barcode').css('color', 'green');
        //         }).catch(() => {
        //             console.warn("Front camera also failed, trying any camera...");
        //             Html5Qrcode.getCameras().then(cameras => {
        //                 if (cameras && cameras.length > 0) {
        //                     html5QrCode.start(
        //                         cameras[0].id,
        //                         config,
        //                         onScanSuccess,
        //                         onScanError
        //                     ).then(() => {
        //                         $('#scan-message').text('Point camera at barcode').css(
        //                             'color', 'green');
        //                     }).catch(err => {
        //                         console.error("All camera attempts failed:", err);
        //                         html5QrCode = null;
        //                         showManualBarcodeInput();
        //                     });
        //                 } else {
        //                     html5QrCode = null;
        //                     showManualBarcodeInput();
        //                 }
        //             }).catch(() => {
        //                 html5QrCode = null;
        //                 showManualBarcodeInput();
        //             });
        //         });
        //     });
        // }
        function initScanner() {
            try {
                html5QrCode = new Html5Qrcode("qr-reader");
            } catch (e) {
                console.error("Failed to create Html5Qrcode:", e);
                return;
            }

            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            };

            $('#scan-message').text('Starting camera...');

            // 🔥 NEW CODE (IMPORTANT)
            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {

                    let cameraId = devices.find(device =>
                        device.label.toLowerCase().includes('back') ||
                        device.label.toLowerCase().includes('rear')
                    )?.id;

                    // fallback
                    if (!cameraId) {
                        cameraId = devices[0].id;
                    }

                    html5QrCode.start(
                        cameraId,
                        config,
                        onScanSuccess,
                        onScanError
                    ).then(() => {
                        $('#scan-message').text('Point camera at barcode').css('color', 'green');
                    }).catch(err => {
                        console.error("Camera start failed:", err);
                    });

                } else {
                    console.log("No camera found");
                }
            }).catch(err => {
                console.error("Camera error:", err);
            });
        }

        function showManualBarcodeInput() {
            $('#scan-message').text('').hide();
            $('#qr-reader').html(`
        <div style="text-align:center; padding: 30px 20px;">
            <div style="font-size: 48px; margin-bottom: 10px;margin-top: 60px;"></div>
            <p style="color:#666; font-size:14px; margin-bottom:16px;">
                No camera found on this device.<br>Enter barcode manually below:
            </p>
            <div style="display:flex; gap:8px; justify-content:center;">
                <input type="text" id="manualBarcodeInput" class="form-control"
                    placeholder="Enter barcode / product code"
                    style="max-width:260px; font-size:14px;">
                <button type="button" class="btn btn-primary" id="manualBarcodeSubmit">Search</button>
            </div>
            <div id="manualBarcodeError" class="text-danger" style=" font-size:14px; margin-top:8px;"></div>
        </div>
                `);

            $('#qr-reader').off('click', '#manualBarcodeSubmit').on('click', '#manualBarcodeSubmit', function() {
                handleManualBarcode();
            });

            $('#qr-reader').off('keydown', '#manualBarcodeInput').on('keydown', '#manualBarcodeInput', function(e) {
                if (e.key === 'Enter') {
                    handleManualBarcode();
                }
            });
        }

        async function handleManualBarcode() {
            let barcode = $('#manualBarcodeInput').val().trim();

            if (!barcode) {
                $('#manualBarcodeError').text('Please enter a barcode.');
                return;
            }

            $('#manualBarcodeSubmit').prop('disabled', true).text('Searching...');
            $('#manualBarcodeError').text('');

            try {
                const product = await fetchProductByBarcode(barcode);

                document.activeElement && document.activeElement.blur();
                $('#barcodeScannerModal').modal('hide');
                $('#manualBarcodeInput').val('');

                if (product) {
                    await addProductToCart(product);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Material Not Found',
                        text: 'No product with barcode: ' + barcode
                    });
                }
            } catch (error) {
                $('#manualBarcodeError').text('Material not found or error occurred.');
                // Swal.fire({
                //     icon: 'error',
                //     title: 'Error',
                //     text: 'Failed to fetch product. Please try again.'
                // });
            } finally {
                $('#manualBarcodeSubmit').prop('disabled', false).text('Search');
            }
        }

        function fetchProductByBarcode(barcode) {
            return new Promise((resolve, reject) => {
                const entryType = String($('#order_entry_type').val() || 'material').trim();
                $.ajax({
                    url: '/api/product-by-barcode/' + encodeURIComponent(barcode) + '?entry_type=' +
                        encodeURIComponent(entryType),
                    type: 'GET',
                    headers: {
                        "Authorization": "Bearer " + authToken,
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        resolve(response.status && response.product ? response.product : null);
                    },
                    error: function(xhr) {
                        reject(xhr.responseJSON?.message || 'Network error');
                    }
                });
            });
        }

        function isQuotationModeEnabled() {
            return ($('#quotation_status').val() || '').toLowerCase() === 'quotation' ||
                new URLSearchParams(window.location.search).get('sale_type') === 'quotation';
        }

        function normalizeSerialNoValue(value) {
            const normalized = String(value ?? '').trim();
            return normalized === '' ? null : normalized;
        }

        function getAvailableSerialsFromProduct(product) {
            const directSerials = Array.isArray(product?.available_serial_numbers) ? product.available_serial_numbers : [];
            return directSerials
                .map(normalizeSerialNoValue)
                .filter((serial) => serial !== null);
        }

        function getSerialNumbersFromProduct(product) {
            // Only show serials that are explicitly available for this product.
            // Do not fall back to the raw serial_no field because it can contain
            // serials that are already assigned or otherwise unavailable.
            return getAvailableSerialsFromProduct(product);
        }

        function fetchAvailableSerialsByProduct(productId, options = {}) {
            const entryType = String(options.entryType || $('#order_entry_type').val() || 'material').trim();
            const orderId = options.orderId ? `&order_id=${encodeURIComponent(options.orderId)}` : '';
            return new Promise((resolve) => {
                $.ajax({
                    url: `/api/products/${encodeURIComponent(productId)}/available-serials?entry_type=${encodeURIComponent(entryType)}${orderId}`,
                    type: 'GET',
                    headers: {
                        "Authorization": "Bearer " + authToken,
                        "X-CSRF-TOKEN": $('meta[name=\"csrf-token\"]').attr('content')
                    },
                    success: function(response) {
                        const serials = Array.isArray(response?.serial_numbers) ? response.serial_numbers : [];
                        resolve(serials.map(normalizeSerialNoValue).filter((serial) => serial !== null));
                    },
                    error: function() {
                        resolve([]);
                    }
                });
            });
        }

        function promptSerialSelection(productName, serialNumbers, preselectedSerial = null) {
            return new Promise((resolve) => {
                const optionsHtml = serialNumbers
                    .map((serial) => `<option value=\"${String(serial).replace(/\"/g, '&quot;')}\">${serial}</option>`)
                    .join('');

                Swal.fire({
                    title: `Select Serial Number`,
                    html: `
                        <div class=\"text-start\">
                            <div class=\"mb-2 fw-semibold\">${productName}</div>
                            <select id=\"posSerialSelectionInput\" class=\"form-control\" style=\"width:100%\">
                                <option value=\"\">Select serial number</option>
                                ${optionsHtml}
                            </select>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Add',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#ff9f43',
                    didOpen: function() {
                        const $serialSelect = $('#posSerialSelectionInput');
                        // Use native select - no Select2, so placeholder option shows properly

                        const selectedValue = normalizeSerialNoValue(preselectedSerial);
                        if (selectedValue) {
                            $serialSelect.val(selectedValue);
                        }
                    },
                    preConfirm: function() {
                        // Serial number is optional - return null if not selected
                        return normalizeSerialNoValue($('#posSerialSelectionInput').val());
                    }
                }).then((result) => {
                    resolve({
                        confirmed: !!result.isConfirmed,
                        serialNo: result.isConfirmed ? normalizeSerialNoValue(result.value) : null
                    });
                });
            });
        }

        /**
         * Add product to cart (works for both barcode and manual search)
         * FIX: Ensure product ID is stored as a string so that Map keys match
         */
        /**
         * Add product to cart (works for barcode scan, manual entry, or any product source)
         * @param {Object} product - Product object from API or search
         */

        // Utility helpers defined at script scope so they are accessible from
        // addProductToCart (which is also at script scope, outside document.ready).
        function parseItemPriceValue(price) {
            return parseFloat(String(price).replace(/[^0-9.-]+/g, "")) || 0;
        }

        async function addProductToCart(product) {
            // ----------------------------------------------------------------------
            // 1. Convert ID to both string (Map key) and number (DOM targeting)
            //    Trim any whitespace to avoid mismatches
            // ----------------------------------------------------------------------
            const rawId = String(product.id || '').trim();
            const numericId = parseInt(rawId, 10) || 0; // use parseInt for integers
            const stringId = String(numericId); // string key for Map

            // ----------------------------------------------------------------------
            // 2. Basic product data
            // ----------------------------------------------------------------------
            const productName = product.name || 'Unknown';
            const rawPrice = parseFloat(product.price) || 0;

            // ----------------------------------------------------------------------
            // 3. Price formatting (use global currency settings)
            // ----------------------------------------------------------------------
            const currencySymbol = '{{ $currency_symbol }}';
            const currencyPosition = '{{ $currency_position }}';
            const productPrice = currencyPosition === 'right' ?
                rawPrice.toFixed(2) + currencySymbol :
                currencySymbol + rawPrice.toFixed(2);

            // ----------------------------------------------------------------------
            // 4. Image handling (fallback to noimage.png)
            // ----------------------------------------------------------------------
            let productImage = '{{ env('ImagePath') }}/admin/assets/img/product/noimage.png';
            if (product.image) {
                try {
                    let cleanImage = product.image.replace(/\\/g, '').replace(/^"(.*)"$/, '$1');
                    let basePath = '{{ env('ImagePath') }}';
                    if (/^https?:\/\//i.test(cleanImage) || cleanImage.startsWith('/')) {
                        productImage = cleanImage;
                    } else if (cleanImage.startsWith('[')) {
                        let imagesArray = JSON.parse(cleanImage);
                        if (Array.isArray(imagesArray) && imagesArray.length > 0) {
                            productImage = `${basePath}/storage/${imagesArray[0]}`;
                        }
                    } else {
                        productImage = `${basePath}/storage/${cleanImage}`;
                    }
                } catch (e) {
                    console.warn('Image parse error, using default');
                }
            }

            // ----------------------------------------------------------------------
            // 5. GST option – ensure it's exactly "with_gst" or "without_gst"
            // ----------------------------------------------------------------------
            let gstOption = product.gst_option || 'without_gst';
            if (gstOption !== 'with_gst' && gstOption !== 'without_gst') {
                gstOption = 'without_gst';
            }

            // ----------------------------------------------------------------------
            // 6. GST data – parse JSON string to array if needed
            // ----------------------------------------------------------------------
            let productGst = product.product_gst || null;
            if (productGst) {
                if (typeof productGst === 'string') {
                    productGst = productGst.replace(/\\/g, '');
                    if (productGst === 'null' || productGst === '' || productGst === '[]') {
                        productGst = null;
                    } else {
                        try {
                            productGst = JSON.parse(productGst);
                        } catch (e) {
                            console.error('Failed to parse product_gst:', e);
                            productGst = null;
                        }
                    }
                }
                if (!Array.isArray(productGst) || productGst.length === 0) {
                    productGst = null;
                }
            }

            // If no valid GST data, force gst_option to 'without_gst'
            if (!productGst) {
                gstOption = 'without_gst';
            }

            // ----------------------------------------------------------------------
            // 7. Stock and category
            //    NOTE: If your API uses 'stock' instead of 'quantity', change here
            // ----------------------------------------------------------------------
            const stock = parseQuantityValue(product.quantity); // adjust field name if needed
            const categoryId = product.category_id || 0;
            const isPlan = String(product.is_plan ?? 0);
            const isPackageProduct = isPackagePlan(isPlan);
            const packageDurationDays = getPackageDurationDays(product.plan_duration_days);
            const packageDates = isPackageProduct
                ? resolvePackageDatesByDuration(packageDurationDays, product.start_date, product.end_date)
                : {
                    start_date: normalizeDateInputValue(product.start_date),
                    end_date: normalizeDateInputValue(product.end_date)
                };

            if (!isPackageProduct && !isQuotationModeEnabled() && stock <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Out of Stock',
                    text: 'This Material is currently out of stock.'
                });
                return;
            }

            if (isPackageProduct && !canAddPackageProduct(numericId, productName)) {
                return false;
            }

            // Determine if this product has serial numbers defined.
            // Any item in material or package entry mode should use the same
            // serial-selection flow when serial numbers exist.
            let availableSerialNumbers = getSerialNumbersFromProduct(product);
            let selectedSerialNo = normalizeSerialNoValue(product.serial_no_selected);

            // Pre-fetch serials from the API only when the product already has
            // some serial data attached (i.e. the API returned available_serial_numbers).
            // This avoids a blocking API call for products that have no serials at all.
            const productHasSerialsDefined = (isMaterialEntryModeEnabled() || isPackageEntryModeEnabled()) && availableSerialNumbers.length > 0;

            if ((isMaterialEntryModeEnabled() || isPackageEntryModeEnabled()) && !availableSerialNumbers.length) {
                // Try fetching from API to confirm whether this product has serials
                const fetched = await fetchAvailableSerialsByProduct(numericId, {
                    entryType: $('#order_entry_type').val() || 'material'
                });
                if (fetched.length) {
                    availableSerialNumbers = fetched;
                }
            }

            // requiresSerialSelection is true only when the product actually has
            // serial numbers available (either from the catalog response or the API).
            const requiresSerialSelection = (isMaterialEntryModeEnabled() || isPackageEntryModeEnabled()) && availableSerialNumbers.length > 0;

            // ----------------------------------------------------------------------
            // 8. Check if product already exists in cart (use string ID as key)
            // ----------------------------------------------------------------------
            if (selectedItems.has(stringId)) {
                let item = selectedItems.get(stringId);
                if (isPackagePlan(item.is_plan)) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Package Already Added',
                        text: 'Package quantity is limited to 1.'
                    });
                    return false;
                }
                const nextQuantity = parseQuantityValue(item.quantity) + 1;

                if (isQuotationModeEnabled() || nextQuantity <= parseQuantityValue(item.stock)) {
                    item.quantity = nextQuantity;

                    let price = parseItemPriceValue(item.price);
                    let baseAmount = price * item.quantity;

                    if (item.discount_percentage > 0) {
                        item.discount_amount = (baseAmount * item.discount_percentage) / 100;
                    }

                    selectedItems.set(stringId, item);
                    updateTotalItems();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stock Limit',
                        text: 'Cannot add more than available stock (' + item.stock + ')'
                    });
                }

                return true;
            }

            if (requiresSerialSelection) {
                const serialSelection = await promptSerialSelection(productName, availableSerialNumbers, selectedSerialNo);
                if (!serialSelection?.confirmed) {
                    return false;
                }
                selectedSerialNo = serialSelection.serialNo;
            }

            // ----------------------------------------------------------------------
            // 9. Add new item (store both string ID for Map and numeric productId)
            // ----------------------------------------------------------------------
            selectedItems.set(stringId, {
                id: stringId, // string key (for Map)
                productId: numericId, // numeric original ID (for DOM targeting)
                categoryId: categoryId,
                name: productName,
                price: productPrice,
                image: productImage,
                code: "PT001", // placeholder, adjust if you have real code
                quantity: 1,
                stock: stock,
                is_plan: isPlan,
                plan_duration_days: packageDurationDays,
                gst_option: gstOption,
                product_gst: productGst,
                serial_no: selectedSerialNo,
                available_serial_numbers: availableSerialNumbers,
                start_date: packageDates.start_date,
                end_date: packageDates.end_date,
                discount_percentage: 0,
                discount_amount: 0
            });

            // ----------------------------------------------------------------------
            // 10. Refresh the cart UI
            // ----------------------------------------------------------------------
            updateTotalItems();
            return true;
        }

        let deviceScanPollTimer = null;
        let deviceScanRequestInFlight = false;
        let mobileScannerConnected = false;

        function setMobileScannerStatus(connected, deviceName = '') {
            const $status = $('#mobileScannerStatus');
            if (!$status.length) return;

            mobileScannerConnected = !!connected;
            $status.removeClass('is-checking is-connected is-disconnected');

            if (mobileScannerConnected) {
                const label = deviceName ? `Mobile scanner: ${deviceName}` : 'Mobile scanner: connected';
                $status
                    .text(label)
                    .addClass('is-connected');
            } else {
                $status
                    .text('Mobile scanner: disconnected')
                    .addClass('is-disconnected');
            }
        }

        async function processConnectedDeviceScans(scans) {
            if (!Array.isArray(scans) || scans.length === 0) {
                return;
            }

            for (const scan of scans) {
                const barcode = String(scan?.barcode || '').trim();
                if (!barcode) {
                    continue;
                }

                try {
                    const product = await fetchProductByBarcode(barcode);
                    if (product) {
                        await addProductToCart(product);
                    }
                } catch (error) {
                    console.warn('Failed to process mobile scan:', barcode, error);
                }
            }
        }

        // function pullConnectedDeviceScans() {
        //     if (deviceScanRequestInFlight) {
        //         return;
        //     }

        //     deviceScanRequestInFlight = true;

        //     $.ajax({
        //         url: '/pull-device-scans',
        //         type: 'GET',
        //         data: {
        //             limit: 15
        //         },
        //         success: async function(response) {
        //             if (!response || response.connected !== true) {
        //                 setMobileScannerStatus(false);
        //                 return;
        //             }

        //             setMobileScannerStatus(true, response.device_name || '');
        //             await processConnectedDeviceScans(response.scans || []);
        //         },
        //         error: function() {
        //             // Keep previous status; next polling cycle will refresh.
        //         },
        //         complete: function() {
        //             deviceScanRequestInFlight = false;
        //         }
        //     });
        // }

        // function startConnectedDeviceScannerSync() {
        //     if (deviceScanPollTimer) {
        //         return;
        //     }

        //     $.get('/get-session-device', function(res) {
        //         setMobileScannerStatus(!!res.connected, res.device_name || '');
        //     }).fail(function() {
        //         // Keep initial "checking" state if this check fails once.
        //     });

        //     pullConnectedDeviceScans();
        //     deviceScanPollTimer = setInterval(pullConnectedDeviceScans, 1200);
        // }

        // ==================== MODAL EVENT LISTENERS ====================
        $('#scanBarcodeBtn').on('click', function() {
            if (mobileScannerConnected) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mobile scanner is active',
                    text: 'Scan products from your connected phone in Setting > Connected Devices. Products will auto-add here.',
                    timer: 1800,
                    showConfirmButton: false
                });
                return;
            }
            $('#barcodeScannerModal').modal('show');
        });

        $('#barcodeScannerModal').on('shown.bs.modal', function() {
            setTimeout(startScanner, 400);
        });

        $('#barcodeScannerModal').on('hidden.bs.modal', function() {
            stopScanner();
            $('#qr-reader').html('').css('min-height', '300px');
            $('#scan-message').text('Initializing camera...').show().css('color', '');
        });
    </script>
    <script>
        let labourItemsList = [];
        let authToken = localStorage.getItem("authToken");
        let selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

        function loadLabourItems() {

            $.ajax({
                url: "/api/get-all-labour-items",
                type: "GET",
                dataType: "json",
                data: {
                    selectedSubAdminId: selectedSubAdminId
                },
                headers: {
                    "Authorization": "Bearer " + authToken,
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    if (response.status) {
                        labourItemsList = response.data;

                        $("#labour-items-container").html(""); // clear
                        addLabourRow(); // first row
                    }
                },
                error: function() {
                    // console.log("Labour items load failed");
                }
            });
        }

        function labourOptionsHtml() {

            let html = `<option value="">Select Labour</option>`;

            labourItemsList.forEach(item => {
                html += `
            <option value="${item.id}" data-price="${item.price}">
                ${item.item_name}
            </option>`;
            });

            return html;
        }

        function addLabourRow() {

            let row = `
                <div class="row gx-1 align-items-center labour-row mb-2">
                    <div class="col-5">
                        <select class="form-control labour-select select2-labour">
                            ${labourOptionsHtml()}
                        </select>
                    </div>
                    <div class="col-3">
                        <input type="number" class="form-control form-control labour-qty"
                            value="1" min="1" disabled>
                    </div>
                    <div class="col-3">
                        <input type="number" class="form-control form-control labour-price"
                            placeholder="Price" disabled>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn-danger  remove-labour" style="display:none; width: 40px; height: 38px; padding: 0;">×</button>
                        <button type="button" class="btn btn-success  add-labour" style="width: 40px; height: 38px; padding: 0;">+</button>
                    </div>
                </div>
            `;

            let $row = $(row);
            $("#labour-items-container").append($row);
            $row.find(".select2-labour").select2();
            updateLabourButtons();
        }

        function updateLabourButtons() {
            let rows = $(".labour-row");
            rows.each(function(index) {
                if (index === rows.length - 1) {
                    $(this).find(".add-labour").show();
                    $(this).find(".remove-labour").hide();
                } else {
                    $(this).find(".add-labour").hide();
                    $(this).find(".remove-labour").show();
                }
            });
        }

        $(document).on("click", ".remove-labour", function() {
            $(this).closest(".labour-row").remove();
            updateLabourButtons();
            calculateTotals();
        });

        $(document).on("input change", ".labour-qty, .labour-price", function() {
            calculateTotals();
        });

        $(document).on("change", ".labour-select", function() {

            let labourId = $(this).val();
            let price = $(this).find(":selected").data("price") || 0;
            let $row = $(this).closest(".labour-row");
            let $qtyInput = $row.find(".labour-qty");
            let $priceInput = $row.find(".labour-price");

            if (!labourId) {
                $qtyInput.val(1).prop("disabled", true);
                $priceInput.val("").prop("disabled", true);
                calculateTotals();
                return;
            }

            $qtyInput.prop("disabled", false);
            $priceInput.val(price).prop("disabled", false);

            const isLastRow = $row.is($(".labour-row").last());
            const allRowsSelected = $(".labour-row").toArray().every(function(rowEl) {
                return $(rowEl).find(".labour-select").val();
            });

            if (isLastRow && allRowsSelected) {
                addLabourRow();
            } else {
                updateLabourButtons();
            }

            calculateTotals(); // recalc bill
        });
        $(document).on("click", ".add-labour", function() {
            let $currentRow = $(this).closest(".labour-row");
            let selectedLabourId = $currentRow.find(".labour-select").val();

            if (!selectedLabourId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select Labour Item',
                    text: 'Please select a labour item before adding a new labour row.'
                });
                return;
            }

            addLabourRow();
        });
        loadLabourItems();
    </script>
    <script>
        let selectedItems = new Map();
        const isTdsEnabled = @json((bool) ($setting->tds_apply ?? false));
        const PACKAGE_PLAN_TYPE = '1';
        const LOCKED_PRODUCT_TYPE = @json($lockedProductType);
        const IS_MATERIAL_ENTRY_MODE = @json($isMaterialEntryMode);
        const RENEWAL_PREFILL = @json($renewalPrefill);
        let packageGstDefaultApplied = false;
        let renewalPrefillApplied = false;

        function isPackagePlan(planValue) {
            return String(planValue ?? '0') === PACKAGE_PLAN_TYPE;
        }

        function getCurrentProductTypeFilter() {
            return String($('#productTypeFilter').val() || '0');
        }

        function isMaterialEntryModeEnabled() {
            return IS_MATERIAL_ENTRY_MODE === true;
        }

        function isPackageEntryModeEnabled() {
            return String($('#order_entry_type').val() || '').trim() === 'package';
        }

        function getPosPrimaryActionLabels() {
            if (isPackageEntryModeEnabled()) {
                return {
                    action: 'Generate Subscription',
                    loading: 'Placing Subscription...'
                };
            }

            return {
                action: 'Generate Material Out',
                loading: 'Placing Material Out...'
            };
        }

        function findExistingPackageItem(excludeProductId = null) {
            let existingPackageItem = null;
            selectedItems.forEach(function(item) {
                if (existingPackageItem) {
                    return;
                }

                if (!item || !isPackagePlan(item.is_plan)) {
                    return;
                }

                if (excludeProductId !== null && String(item.productId) === String(excludeProductId)) {
                    return;
                }

                existingPackageItem = item;
            });

            return existingPackageItem;
        }

        function canAddPackageProduct(productId, productName) {
            const existingPackageItem = findExistingPackageItem(productId);
            if (!existingPackageItem) {
                return true;
            }

            // Keep the existing package in the cart. The current flow allows
            // package + material items to coexist, so we only block duplicate
            // package selections for the same product.
            Swal.fire({
                icon: 'info',
                title: 'Package Already Added',
                text: 'This package is already selected.'
            });
            return false;
        }

        function updatePosPageTitle(isQuotationMode) {
            const entryType = String($('#order_entry_type').val() || 'material');
            const titleText = isQuotationMode ? 'Add Quotation' : (entryType === 'package' ? 'Add Subscription' : 'Add Material Out');
            $('#posPageTitle').text(titleText);
            document.title = titleText;
        }

        function applyEntryTypeModeUi() {
            const isMaterialMode = isMaterialEntryModeEnabled();
            const isPackageMode = isPackageEntryModeEnabled();
            const selectedType = String($('#productTypeFilter').val() || '0');
            const selectedPartyType = String($('#posPartyTypeSelector').val() || 'customer');
            const isMaterialCustomerMode = (isMaterialMode || isPackageMode) && selectedPartyType === 'customer';
            const actionLabels = getPosPrimaryActionLabels();

            // Keep GST controls visible for both package and material flows.
            // The selected GST state is still used later for calculation and submission.
            const showGstOptions = isPackageMode || isMaterialMode;
            $('#mobileGstOptions').toggle(showGstOptions);
            $('#desktopGstOptions').toggle(showGstOptions);
            $('#productLocationFilter').toggle(!isMaterialMode && selectedType !== '0');
            $('#materialShippingSection').toggle(!isMaterialMode && !isPackageMode);
            $('#posTotalItemsRow').toggle(!isPackageMode);
            $('#materialTdsSection').toggle(!isMaterialMode);
            $('#posCalculationSummary').toggle(!isMaterialMode || isMaterialCustomerMode);
            $('#paymentSection').toggle(!isMaterialMode || isMaterialCustomerMode);
            $('#posBottomTotalLabel').toggle(!isMaterialMode);
            $('#posPartyTypeSelectorWrap').toggle(isMaterialMode);
            if (isPackageMode && $('#posPartyTypeSelector').val() !== 'customer') {
                $('#posPartyTypeSelector').val('customer').trigger('change.select2');
            }
            $('#posPrimaryActionLabel').text(actionLabels.action);

            if (isMaterialMode && !isMaterialCustomerMode) {
                $('#productLocationFilter').val('');
                $('input[name="gst_option"][value="without"]').prop('checked', true);
                $('input[name="gst_option_mobile"][value="without"]').prop('checked', true);
                $('#shipping').val('0');
                $("input[name='payment_method']").prop('checked', false);
                $('.paymentmethod').removeClass('active');
                if (typeof window.resetPosPaymentUi === "function") {
                    window.resetPosPaymentUi();
                }
            }

            if (isMaterialMode && isMaterialCustomerMode) {
                $('input[name="gst_option"][value="with"]').prop('checked', true);
                $('input[name="gst_option_mobile"][value="with"]').prop('checked', true);
            }

            if (isPackageMode) {
                $('#shipping').val('0');
                $('.shipping-summary-row').hide();
                if (!packageGstDefaultApplied) {
                    $('input[name="gst_option"][value="with"]').prop('checked', true).trigger('change');
                    $('input[name="gst_option_mobile"][value="with"]').prop('checked', true);
                    packageGstDefaultApplied = true;
                }
            }

            if (selectedType === '0') {
                $('#productLocationFilter').val('');
            }

            if (typeof requestPosPaymentPanelLayoutSync === "function") {
                requestPosPaymentPanelLayoutSync();
            }

            applyPosPartyTypeUi();
        }

        function applyPosPartyTypeUi() {
            const isMaterialMode = isMaterialEntryModeEnabled();
            const isPackageMode = isPackageEntryModeEnabled();
            const hasStaffField = $('#posStaffField').length > 0;
            if (!hasStaffField) {
                $('#posPartyTypeSelectorWrap').toggle(false);
            }
            const selectedPartyType = String($('#posPartyTypeSelector').val() || 'customer');
            const showCustomer = true;
            const showStaff = isMaterialMode && !isPackageMode && hasStaffField && selectedPartyType === 'staff';

            $('.pos-customer-field').toggle(showCustomer);
            $('#posStaffField').toggle(showStaff);
        }

        function shouldShowPosPricingFields() {
            if (!isMaterialEntryModeEnabled()) {
                return true;
            }
            return String($('#posPartyTypeSelector').val() || 'customer') === 'customer';
        }

        function isMaterialCustomerSelectedForGst() {
            if (isPackageEntryModeEnabled()) {
                return true;
            }
            if (!isMaterialEntryModeEnabled()) {
                return false;
            }
            return String($('#posPartyTypeSelector').val() || 'customer') === 'customer';
        }

        function resetPosAddBankForm() {
            if ($('#addBankForm').length) {
                $('#addBankForm')[0].reset();
            }
            $('#add_opening_balance').val('0');
            $('#add_bank_status').val('1');
            $('#addBankForm .text-danger').text('');
        }

        function upsertPosBankOption(bank) {
            if (!bank || !bank.id) {
                return;
            }

            const bankId = String(bank.id);
            const bankName = bank.bank_name || 'Unnamed Bank';
            const accountNumber = bank.account_number ? ` (${bank.account_number})` : '';
            const optionLabel = `${bankName}${accountNumber}`;
            const existingOption = $('#bank_id option[value="' + bankId + '"]');

            if (existingOption.length) {
                existingOption.text(optionLabel);
            } else {
                $('#bank_id').append(new Option(optionLabel, bankId));
            }

            $('#bank_id').val(bankId).trigger('change');
        }

        function formatPosOrderDateForDisplay(value) {
            if (!value) {
                return '';
            }

            if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) {
                return value;
            }

            if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                const parts = value.split('-');
                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            const parsed = moment(value, ['YYYY-MM-DD', 'DD/MM/YYYY', moment.ISO_8601], true);
            return parsed.isValid() ? parsed.format('DD/MM/YYYY') : value;
        }

        function formatPosOrderDateForApi(value) {
            if (!value) {
                return '';
            }

            if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                return value;
            }

            if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) {
                const parts = value.split('/');
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            const parsed = moment(value, ['DD/MM/YYYY', 'YYYY-MM-DD', moment.ISO_8601], true);
            return parsed.isValid() ? parsed.format('YYYY-MM-DD') : value;
        }

        function setPosOrderDate(value) {
            const apiValue = formatPosOrderDateForApi(value);
            $('#order_date').val(apiValue);
            $('#order_date_display').val(formatPosOrderDateForDisplay(apiValue));
        }

        function normalizeDateInputValue(value) {
            if (!value) {
                return '';
            }

            const rawValue = String(value).trim();
            if (!rawValue) {
                return '';
            }

            if (/^\d{4}-\d{2}-\d{2}$/.test(rawValue)) {
                return rawValue;
            }

            const parsed = moment(rawValue, ['YYYY-MM-DD', 'DD/MM/YYYY', moment.ISO_8601], true);
            return parsed.isValid() ? parsed.format('YYYY-MM-DD') : '';
        }

        function getPackageDurationDays(value) {
            const parsed = parseInt(value, 10);
            return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
        }

        function getDefaultPackageStartDatePos() {
            const orderDate = normalizeDateInputValue($('#order_date').val()) || moment().format('YYYY-MM-DD');
            return moment(orderDate, 'YYYY-MM-DD').add(1, 'day').format('YYYY-MM-DD');
        }

        function resolvePackageDatesByDuration(durationDays, startDate = '', endDate = '') {
            const normalizedStartDate = normalizeDateInputValue(startDate);
            const normalizedEndDate = normalizeDateInputValue(endDate);
            const validDurationDays = getPackageDurationDays(durationDays);

            if (validDurationDays <= 0) {
                return {
                    start_date: normalizedStartDate,
                    end_date: normalizedEndDate
                };
            }

            const resolvedStartDate = normalizedStartDate || getDefaultPackageStartDatePos();
            const autoResolvedEndDate = resolvedStartDate
                ? moment(resolvedStartDate, 'YYYY-MM-DD').add(validDurationDays - 1, 'days').format('YYYY-MM-DD')
                : '';
            const resolvedEndDate = normalizedEndDate || autoResolvedEndDate;

            return {
                start_date: resolvedStartDate,
                end_date: resolvedEndDate
            };
        }

        function getPackageDisplayName(name, durationDays, isPlan) {
            const baseName = String(name || '').trim();
            if (!isPackagePlan(isPlan)) {
                return baseName;
            }

            const validDurationDays = getPackageDurationDays(durationDays);
            if (validDurationDays <= 0) {
                return baseName;
            }

            return `${baseName} (${validDurationDays} days)`;
        }

        function getPackageDisplayMarkup(name, durationDays, isPlan) {
            const baseName = String(name || '').trim();
            if (!isPackagePlan(isPlan)) {
                return `<span style="display: inline-block; white-space: nowrap;">${baseName}</span>`;
            }

            const validDurationDays = getPackageDurationDays(durationDays);
            if (validDurationDays <= 0) {
                return `<span style="display: inline-block; white-space: nowrap;">${baseName}</span>`;
            }

            return `<span style="display: inline-block; white-space: nowrap;">${baseName} <span style="font-size: 14px; font-weight: 500;">(${validDurationDays} days)</span></span>`;
        }

        function applyRenewalPrefillIfNeeded() {
            if (renewalPrefillApplied || !RENEWAL_PREFILL) {
                return;
            }

            const customerId = String(RENEWAL_PREFILL.customer_id || '').trim();
            const productId = String(RENEWAL_PREFILL.product_id || '').trim();
            if (!customerId || !productId) {
                renewalPrefillApplied = true;
                return;
            }

            const $customerSelect = $('#customer_name');
            if ($customerSelect.length) {
                const customerOptionExists = $customerSelect.find(`option[value="${customerId}"]`).length > 0;
                if (customerOptionExists) {
                    $customerSelect.val(customerId).trigger('change');
                } else {
                    $('#customer_phone').val(normalizeCustomerPhone(RENEWAL_PREFILL.customer_phone || ''));
                    $('#customer_username').val(RENEWAL_PREFILL.customer_username || '');
                    $('#customer_address').val(RENEWAL_PREFILL.customer_address || '');
                }
            }

            const $productCard = $(`.productset[data-id="${productId}"]`);
            if (!$productCard.length) {
                return;
            }

            $productCard.trigger('click');

            const selectedItemKey = String(RENEWAL_PREFILL.product_id);
            if (!selectedItems.has(selectedItemKey)) {
                return;
            }

            const item = selectedItems.get(selectedItemKey);
            const startDate = normalizeDateInputValue(RENEWAL_PREFILL.start_date);
            const endDate = normalizeDateInputValue(RENEWAL_PREFILL.end_date);

            if (startDate) {
                item.start_date = startDate;
            }
            if (endDate) {
                item.end_date = endDate;
            }

            selectedItems.set(selectedItemKey, item);
            updateTotalItems();

            if (startDate) {
                $(`.package-start-date[data-id="${selectedItemKey}"]`).val(formatPosOrderDateForDisplay(startDate));
            }
            if (endDate) {
                $(`.package-end-date[data-id="${selectedItemKey}"]`).val(formatPosOrderDateForDisplay(endDate));
            }

            renewalPrefillApplied = true;
        }

        function initPackageDatePickersPos() {
            if (typeof $.fn.datetimepicker !== 'function') {
                return;
            }

            $('.package-start-date, .package-end-date').each(function() {
                const $input = $(this);
                if ($input.data('DateTimePicker')) {
                    return;
                }

                $input.datetimepicker({
                    format: 'DD/MM/YYYY',
                    useCurrent: false,
                    showTodayButton: true,
                    icons: {
                        date: 'fa fa-calendar',
                        previous: 'fa fa-chevron-left',
                        next: 'fa fa-chevron-right',
                        today: 'fa fa-crosshairs',
                        clear: 'fa fa-trash',
                        close: 'fa fa-times'
                    }
                });

                $input.on('dp.change', function(e) {
                    if (e.date) {
                        $(this).val(e.date.format('DD/MM/YYYY'));
                    }
                    $(this).trigger('change');
                });
            });
        }

        function initPosOrderDatePicker() {
            const $orderDateDisplay = $('#order_date_display');

            if (!$orderDateDisplay.length || typeof $orderDateDisplay.datetimepicker !== 'function') {
                return;
            }

            $orderDateDisplay.val(formatPosOrderDateForDisplay($('#order_date').val()));
            $orderDateDisplay.datetimepicker({
                format: 'DD/MM/YYYY',
                useCurrent: true,
                showTodayButton: true,
                icons: {
                    date: 'fa fa-calendar',
                    previous: 'fa fa-chevron-left',
                    next: 'fa fa-chevron-right',
                    today: 'fa fa-crosshairs',
                    clear: 'fa fa-trash',
                    close: 'fa fa-times'
                }
            });

            $orderDateDisplay.on('dp.change', function(e) {
                const formattedDate = e.date ? e.date.format('YYYY-MM-DD') : formatPosOrderDateForApi($(this)
                    .val());
                setPosOrderDate(formattedDate);
            });

            $orderDateDisplay.on('blur', function() {
                setPosOrderDate($(this).val());
            });
        }

        function syncPosPaymentPanelLayout() {
            const panel = document.getElementById('posPaymentPanel');
            const paymentSection = document.getElementById('paymentSection');
            const cardBody = document.querySelector('.card-order .card-body');

            if (!panel || !paymentSection || !cardBody) {
                return;
            }

            const panelVisible = window.getComputedStyle(panel).display !== 'none' && $(paymentSection).is(':visible');
            const panelHeight = panelVisible ? Math.ceil(panel.getBoundingClientRect().height) : 0;
            cardBody.style.setProperty('--pos-payment-panel-height', `${panelHeight}px`);
        }

        function requestPosPaymentPanelLayoutSync() {
            window.requestAnimationFrame(function() {
                window.setTimeout(syncPosPaymentPanelLayout, 230);
            });
        }

        document.querySelectorAll('.paymentmethod').forEach(el => {
            el.addEventListener('click', function() {
                document.querySelectorAll('input[name="payment_method"]').forEach(radio => radio.checked =
                    false);
                this.querySelector('input[type="radio"]').checked = true;
                document.querySelectorAll('.paymentmethod').forEach(item => item.classList.remove(
                    'active'));
                this.classList.add('active');
            });
        });
        $(document).ready(function() {
            initPosOrderDatePicker();

            function toAmount(value) {
                const parsed = parseFloat(value);
                return Number.isFinite(parsed) ? parsed : 0;
            }

            function clampAmount(value, min, max) {
                return Math.min(Math.max(value, min), max);
            }

            function getCurrentSaleTotal() {
                return toAmount($("input[name='total']").val());
            }

            function getSelectedPaymentMethod() {
                return $("input[name='payment_method']:checked").val() || "";
            }

            function refreshPosPaymentUi(resetAmounts = false) {
                const selectedPayment = getSelectedPaymentMethod();
                const total = getCurrentSaleTotal();
                const $paidType = $("#posPaidType");

                $(".error_bank, .error_paidtype, .error_paidamount, .error_pendingdate").text("");

                if (!selectedPayment) {
                    $("#posPendingDateBox, #posPaidTypeBox, #posPaidAmountFields, #cashOnlineBox, #bankSelectionBox").slideUp();
                    $("#posPaidAmount, #posPendingAmount, #posCashOnlineCashAmount, #posCashOnlineOnlineAmount")
                        .val("");
                    $("#posPaidType").val("");
                    requestPosPaymentPanelLayoutSync();
                    return;
                }

                if (selectedPayment === "pending") {
                    $("#posPendingDateBox").slideDown();
                    $("#posPaidTypeBox, #posPaidAmountFields, #cashOnlineBox, #bankSelectionBox").slideUp();
                    $("#posPaidAmount, #posPendingAmount, #posCashOnlineCashAmount, #posCashOnlineOnlineAmount")
                        .val("");
                    $("#posPaidType").val("");

                    if (!$("#posPendingDate").val()) {
                        $("#posPendingDate").val($("#order_date").val() || "");
                    }

                    requestPosPaymentPanelLayoutSync();
                    return;
                }

                $("#posPendingDateBox").slideUp();
                $("#posPaidTypeBox").slideDown();
                const paidType = $paidType.val();

                if (!paidType) {
                    $("#posPaidAmountFields, #cashOnlineBox, #bankSelectionBox").slideUp();
                    $("#posPaidAmount, #posPendingAmount, #posCashOnlineCashAmount, #posCashOnlineOnlineAmount")
                        .val("");
                    return;
                }

                if (selectedPayment === "debit card" || selectedPayment === "scan" || selectedPayment ===
                    "cash+online") {
                    $("#bankSelectionBox").slideDown();
                } else {
                    $("#bankSelectionBox").slideUp();
                    $("#bank_id").val("");
                }

                $("#posPaidAmountFields").slideDown();
                let paidAmount = 0;
                let cashAmount = 0;
                let onlineAmount = 0;

                if (selectedPayment === "cash+online") {
                    $("#cashOnlineBox").slideDown();

                    const rawCashAmount = ($("#posCashOnlineCashAmount").val() || "").trim();
                    const rawOnlineAmount = ($("#posCashOnlineOnlineAmount").val() || "").trim();
                    const enteredCashAmount = toAmount(rawCashAmount);
                    const enteredOnlineAmount = toAmount(rawOnlineAmount);

                    cashAmount = clampAmount(enteredCashAmount, 0, total);
                    onlineAmount = enteredOnlineAmount;

                    if (paidType === "fully") {
                        onlineAmount = Math.max(total - cashAmount, 0);
                        $("#posCashOnlineOnlineAmount").prop("readonly", true).addClass("bg-light");
                        $("#posCashOnlineOnlineAmount").val(onlineAmount.toFixed(2));
                    } else {
                        onlineAmount = clampAmount(onlineAmount, 0, total);
                        if (cashAmount + onlineAmount > total) {
                            onlineAmount = Math.max(total - cashAmount, 0);
                        }
                        $("#posCashOnlineOnlineAmount").prop("readonly", false).removeClass("bg-light");

                        if (rawOnlineAmount === "") {
                            $("#posCashOnlineOnlineAmount").val("");
                        } else if (enteredOnlineAmount !== onlineAmount) {
                            $("#posCashOnlineOnlineAmount").val(onlineAmount.toFixed(2));
                        }
                    }

                    paidAmount = clampAmount(cashAmount + onlineAmount, 0, total);

                    if (rawCashAmount === "") {
                        $("#posCashOnlineCashAmount").val("");
                    } else if (enteredCashAmount !== cashAmount) {
                        $("#posCashOnlineCashAmount").val(cashAmount.toFixed(2));
                    }

                    $("#posPaidAmount").val(paidAmount.toFixed(2)).prop("readonly", true).addClass("bg-light");
                } else {
                    $("#cashOnlineBox").slideUp();
                    $("#posCashOnlineCashAmount, #posCashOnlineOnlineAmount").val("");

                    if (paidType === "fully") {
                        paidAmount = total;
                        $("#posPaidAmount").val(total.toFixed(2)).prop("readonly", true).addClass("bg-light");
                    } else {
                        const rawPaidAmount = ($("#posPaidAmount").val() || "").trim();
                        const entered = toAmount(rawPaidAmount);
                        paidAmount = clampAmount(entered, 0, total);

                        if (resetAmounts) {
                            $("#posPaidAmount").val("");
                        } else if (rawPaidAmount === "") {
                            $("#posPaidAmount").val("");
                        } else if (entered !== paidAmount) {
                            $("#posPaidAmount").val(paidAmount.toFixed(2));
                        }

                        $("#posPaidAmount").prop("readonly", false).removeClass("bg-light");
                    }
                }

                const pendingAmount = Math.max(total - paidAmount, 0);
                $("#posPendingAmount").val(pendingAmount.toFixed(2));
                requestPosPaymentPanelLayoutSync();
            }

            function getPosPaymentMeta() {
                const selectedPayment = getSelectedPaymentMethod();
                const paidType = $("#posPaidType").val();
                const paidAmount = toAmount($("#posPaidAmount").val());
                const pendingAmount = toAmount($("#posPendingAmount").val());
                const cashAmount = toAmount($("#posCashOnlineCashAmount").val());
                const onlineAmount = toAmount($("#posCashOnlineOnlineAmount").val());
                const pendingDate = ($("#posPendingDate").val() || "").trim();

                return {
                    selectedPayment,
                    paidType,
                    paidAmount,
                    pendingAmount,
                    cashAmount,
                    onlineAmount,
                    pendingDate
                };
            }

            function resetPosPaymentUi() {
                $("#posPaidType").val("");
                $("#posPaidAmount, #posPendingAmount, #posCashOnlineCashAmount, #posCashOnlineOnlineAmount, #posPaymentRemark, #posPendingDate")
                    .val("");
                $("#bank_id").val("");
                $("#posPendingDateBox, #posPaidTypeBox, #posPaidAmountFields, #cashOnlineBox, #bankSelectionBox")
                    .hide();
            }

            window.refreshPosPaymentUi = refreshPosPaymentUi;
            window.getPosPaymentMeta = getPosPaymentMeta;
            window.resetPosPaymentUi = resetPosPaymentUi;

    // Mobile → Desktop
    $(document).on('change', 'input[name="gst_option_mobile"]', function () {
        var val = $(this).val();
        $('input[name="gst_option"][value="' + val + '"]').prop('checked', true).trigger('change');
    });

    // Desktop → Mobile
    $(document).on('change', 'input[name="gst_option"]', function () {
        var val = $(this).val();
        $('input[name="gst_option_mobile"][value="' + val + '"]').prop('checked', true);
    });

    // On page load: make sure mobile reflects desktop default (without = checked)
    var currentGst = $('input[name="gst_option"]:checked').val() || 'without';
    $('input[name="gst_option_mobile"][value="' + currentGst + '"]').prop('checked', true);


            $(".paymentmethod").on("click", function() {
                const value = $(this).find("input[name='payment_method']").val();

                $("input[name='payment_method']").prop("checked", false);
                $(this).find("input[name='payment_method']").prop("checked", true);

                if (value !== "pending") {
                    $("#posPaidType").val("");
                }
                refreshPosPaymentUi(true);
            });

            $("#posPaidType").on("change", function() {
                refreshPosPaymentUi(false);
            });

            $("#posPaidAmount, #posCashOnlineCashAmount, #posCashOnlineOnlineAmount").on("input", function() {
                refreshPosPaymentUi(false);
            });

            refreshPosPaymentUi(true);
            syncPosPaymentPanelLayout();
            $(window).on('load resize orientationchange', requestPosPaymentPanelLayoutSync);

            if (typeof ResizeObserver !== 'undefined') {
                const paymentPanel = document.getElementById('posPaymentPanel');
                if (paymentPanel) {
                    const paymentPanelObserver = new ResizeObserver(function() {
                        syncPosPaymentPanelLayout();
                    });
                    paymentPanelObserver.observe(paymentPanel);
                }
            }
        });

        $(document).ready(function() {

            // hide payment buttons when quotation checked
            $(document).ready(function() {

                // $("#quotationToggle").on("change", function() {

                //     if ($(this).is(":checked")) {

                //         // Hide payment section
                //         $("#paymentSection").slideUp();

                //         // Optional: clear selected payment
                //         $("input[name='payment_method']").prop("checked", false);
                //         $(".paymentmethod").removeClass("active");

                //         // Hide extra boxes
                //         $("#cashOnlineBox").hide();
                //         $("#bankSelectionBox").hide();

                //     } else {

                //         // Show payment section again
                //         $("#paymentSection").slideDown();
                //     }
                // });
                $("#quotationToggle").on("change", function() {

                    if ($(this).is(":checked")) {

                        // ✅ mark quotation
                        $("#quotation_status").val("quotation");

                        // Hide payment UI
                        $("#paymentSection").slideUp();

                        // Clear payment selection
                        $("input[name='payment_method']").prop("checked", false);
                        $(".paymentmethod").removeClass("active");

                    if (typeof window.resetPosPaymentUi === "function") {
                        window.resetPosPaymentUi();
                    } else {
                        $("#posPendingDateBox, #posPaidTypeBox, #posPaidAmountFields, #cashOnlineBox, #bankSelectionBox")
                            .hide();
                    }
                    requestPosPaymentPanelLayoutSync();

                    } else {

                        // ✅ normal sale
                        $("#quotation_status").val("sales");

                        $("#paymentSection").slideDown();
                        requestPosPaymentPanelLayoutSync();
                    }
                });

            });

            selectedItems = new Map();
            // console.log('authToken', authToken);
            // console.log('selectedSubAdminId', selectedSubAdminId);
            // Setup CSRF token for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize tax rows as hidden on page load
            $(".taxList").hide();

            function formatCurrency(amount, symbol, position) {
                return position === 'right' ? amount + symbol : symbol + amount;
            }

            function parseItemPriceValue(price) {
                return parseFloat(String(price).replace(/[^0-9.-]+/g, "")) || 0;
            }

            // Share price parser across script blocks (addProductToCart is defined at script scope).
            window.parseItemPriceValue = parseItemPriceValue;

            function parseQuantityValue(quantity) {
                const parsedQuantity = parseFloat(String(quantity).replace(/[^0-9.-]+/g, ""));
                return Number.isFinite(parsedQuantity) ? parsedQuantity : 0;
            }

            // Share quantity parser across script blocks.
            window.parseQuantityValue = parseQuantityValue;

            // Share stock availability UI updater across script blocks.
            window.refreshProductAvailabilityUI = function() {
                const allowOutOfStockForQuotation = isQuotationModeEnabled();

                $('.productset').each(function() {
                    const $product = $(this);
                    const stock = window.parseQuantityValue($product.data('stock'));
                    const isPackageProduct = isPackagePlan($product.data('is-plan'));
                    const $button = $product.find('.productsetbtn button');

                    if (isPackageProduct) {
                        $product.removeClass('disabled-product');
                        if ($button.length) {
                            $button.prop('disabled', false);
                        }
                        return;
                    }

                    if (stock <= 0) {
                        $product.toggleClass('disabled-product', !allowOutOfStockForQuotation);
                        if ($button.length) {
                            $button.prop('disabled', !allowOutOfStockForQuotation);
                        }
                    } else {
                        $product.removeClass('disabled-product');
                        if ($button.length) {
                            $button.prop('disabled', false);
                        }
                    }
                });
            };

            function formatQuantityValue(quantity) {
                const parsedQuantity = parseQuantityValue(quantity);
                return Number.isInteger(parsedQuantity) ? String(parsedQuantity) : String(parsedQuantity);
            }

            window.calculateTotals = function() {

                const firstTaxElement = $(".tax-value").first();
                const currencySymbol = firstTaxElement.data("symbol") || '{{ $currency_symbol }}';
                const currencyPosition = firstTaxElement.data("position") || '{{ $currency_position }}';

                let baseSubtotal = 0;
                let subtotalAfterDiscount = 0;
                let totalProductDiscount = 0;
                let totalProductGst = 0;
                let labourTotal = 0;

                const gstOption = $("input[name='gst_option']:checked").val();

                // Calculate Labour Total
                $(".labour-row").each(function() {
                    let qty = parseFloat($(this).find(".labour-qty").val()) || 0;
                    let price = parseFloat($(this).find(".labour-price").val()) || 0;
                    labourTotal += qty * price;
                });

                selectedItems.forEach(function(item) {

                    let price = parseItemPriceValue(item.price);
                    let baseAmount = price * item.quantity;

                    let productGst = 0;

                    // ===== GST CALCULATION =====
                    // Apply GST if: user selected "with" AND product has GST data
                    if (gstOption === "with" && item.product_gst) {
                        try {
                            const gstData = Array.isArray(item.product_gst) ?
                                item.product_gst :
                                JSON.parse(item.product_gst);

                            gstData.forEach(tax => {
                                productGst += baseAmount * (parseFloat(tax.tax_rate) / 100);
                            });

                        } catch (e) {
                            // console.error("GST error:", e);
                        }
                    }

                    // ✅ GST INCLUDED AMOUNT
                    let gstIncludedAmount = baseAmount + productGst;

                    // ===== DISCOUNT ON GST INCLUDED PRICE =====
                    let discountAmount = 0;

                    if (item.discount_percentage > 0) {
                        discountAmount =
                            (gstIncludedAmount * item.discount_percentage) / 100;
                    }

                    item.discount_amount = discountAmount;
                    selectedItems.set(item.id, item);

                    // ✅ FINAL PRODUCT AMOUNT AFTER DISCOUNT
                    let afterDiscountAmount = gstIncludedAmount - discountAmount;

                    // ===== TOTALS =====
                    baseSubtotal += baseAmount;
                    subtotalAfterDiscount += afterDiscountAmount;
                    totalProductDiscount += discountAmount;
                    totalProductGst += productGst;
                });
                // ================= GLOBAL DISCOUNT (REMOVED) =================
                let globalDiscountAmount = 0;
                let priceAfterGlobalDiscount = subtotalAfterDiscount - totalProductGst;

                // ================= FINAL TOTAL =================
                let shipping = parseFloat($("#shipping").val()) || 0;
                if (isPackageEntryModeEnabled()) {
                    shipping = 0;
                }
                const rawTdsPercentage = isTdsEnabled ? ($("#tds_percentage").val() || "").trim() : "";
                const tdsPercentageInput = isTdsEnabled ? (parseFloat(rawTdsPercentage) || 0) : 0;
                const tdsPercentage = Math.max(0, Math.min(100, tdsPercentageInput));

                const preTdsTotal = priceAfterGlobalDiscount + totalProductGst + shipping + labourTotal;
                const tdsAmount = isTdsEnabled ? (preTdsTotal * tdsPercentage) / 100 : 0;

                let finalTotal = preTdsTotal - tdsAmount;
                let roundedTotal = Math.round(finalTotal);
                let roundOffAmount = roundedTotal - finalTotal;

                // ================= UI UPDATE =================

                $(".setvalue li:nth-child(1) h6").html(
                    formatCurrency(baseSubtotal.toFixed(2), currencySymbol, currencyPosition)
                );

                $(".discount-amount").html(
                    formatCurrency((totalProductDiscount + globalDiscountAmount).toFixed(2), currencySymbol,
                        currencyPosition)
                );

                $(".price-after-discount").html(
                    `${formatCurrency((priceAfterGlobalDiscount + totalProductGst).toFixed(2), currencySymbol, currencyPosition)}`
                );

                $(".shipping-cost-summary").html(
                    formatCurrency(shipping.toFixed(2), currencySymbol, currencyPosition)
                );

                if (isTdsEnabled) {
                    $("#tds_amount").val(tdsAmount.toFixed(2));
                    $(".tds-percentage-summary").text(tdsPercentage.toFixed(2));
                    $(".tds-amount-summary").html(
                        `- ${formatCurrency(tdsAmount.toFixed(2), currencySymbol, currencyPosition)}`
                    );
                    $(".tds-summary-row").show();
                } else {
                    $(".tds-summary-row").hide();
                }

                $(".round-off-amount").html(
                    formatCurrency(roundOffAmount.toFixed(2), currencySymbol, currencyPosition)
                );

                $(".total-value h6").html(
                    formatCurrency(roundedTotal.toFixed(0), currencySymbol, currencyPosition)
                );

                $(".btn-totallabel h6").html(
                    'Total Amount : ' + formatCurrency(roundedTotal.toFixed(0), currencySymbol,
                        currencyPosition)
                );

                $("input[name='subtotal']").val(baseSubtotal.toFixed(2));
                $("input[name='discount_amount']").val((totalProductDiscount + globalDiscountAmount).toFixed(
                    2));
                $("input[name='price_after_discount']").val((priceAfterGlobalDiscount + totalProductGst)
                    .toFixed(2));
                $("input[name='round_off']").val(roundOffAmount.toFixed(2));
                $("input[name='total']").val(roundedTotal.toFixed(0));
                if (typeof window.refreshPosPaymentUi === "function") {
                    window.refreshPosPaymentUi(false);
                }

                // ================= GST DISPLAY =================

                if (gstOption === "with") {
                    if ($(".gst-summary-row").length) {
                        $(".gst-summary-row")
                            .show()
                            .find("h6")
                            .html(formatCurrency(totalProductGst.toFixed(2), currencySymbol, currencyPosition));
                    }
                } else {
                    $(".gst-summary-row").hide();
                }

                if ((totalProductDiscount + globalDiscountAmount) > 0) {
                    $(".discount-summary-row").show();
                    $(".subtotal-summary-row").show();
                } else {
                    $(".discount-summary-row").hide();
                    $(".subtotal-summary-row").hide();
                }

                if (!isPackageEntryModeEnabled() && shipping > 0) {
                    $(".shipping-summary-row").show();
                } else {
                    $(".shipping-summary-row").hide();
                }

                // ================= LABOUR DISPLAY =================

                if (labourTotal > 0) {
                    $(".labour-summary-row")
                        .show()
                        .find("h6")
                        .html(formatCurrency(labourTotal.toFixed(2), currencySymbol, currencyPosition));
                } else {
                    $(".labour-summary-row").hide();
                }
            }

            function syncPackageDatesFromInputs(targetItemId = null, options = {}) {
                const forceAutoEndDate = options && options.forceAutoEndDate === true;
                const selectorSuffix = targetItemId ? `[data-id="${targetItemId}"]` : '';
                const syncedItemIds = new Set();

                $(`.package-start-date${selectorSuffix}, .package-end-date${selectorSuffix}`).each(function() {
                    const itemId = String($(this).attr('data-id') || '');
                    if (itemId) {
                        syncedItemIds.add(itemId);
                    }
                });

                syncedItemIds.forEach(function(itemId) {
                    if (!selectedItems.has(itemId)) {
                        return;
                    }

                    const item = selectedItems.get(itemId);
                    const startRaw = String($(`.package-start-date[data-id="${itemId}"]`).val() || '').trim();
                    const endRaw = String($(`.package-end-date[data-id="${itemId}"]`).val() || '').trim();
                    const normalizedStartDate = normalizeDateInputValue(startRaw);
                    const normalizedEndDate = normalizeDateInputValue(endRaw);
                    const durationDays = getPackageDurationDays(item.plan_duration_days);

                    // Keep existing values if a user is mid-typing an invalid date.
                    if (startRaw === '' || normalizedStartDate) {
                        item.start_date = normalizedStartDate;
                    }
                    if (forceAutoEndDate && durationDays > 0 && item.start_date) {
                        item.end_date = moment(item.start_date, 'YYYY-MM-DD').add(durationDays - 1, 'days').format('YYYY-MM-DD');
                        $(`.package-end-date[data-id="${itemId}"]`).val(formatPosOrderDateForDisplay(item.end_date));
                    } else if (endRaw === '' || normalizedEndDate) {
                        item.end_date = normalizedEndDate;
                    }

                    selectedItems.set(itemId, item);
                });
            }

            window.updateTotalItems = function() {
                syncPackageDatesFromInputs();
                let totalQty = 0;
                selectedItems.forEach(item => {
                    totalQty += parseQuantityValue(item.quantity);
                });
                $(".totalitem h4").text("Total items : " + formatQuantityValue(totalQty));
                renderSelectedItems();
                calculateTotals();
            }

            function renderSelectedItems() {
                try {
                    var $productTable = $(".product-table");
                    var productHtml = "";
                    var packageDateSectionHtml = "";

                    // Get the global GST option
                    const globalGstOption = $("input[name='gst_option']:checked").val();

                    selectedItems.forEach(function(item) {
                        // Product has GST if it has product_gst data
                        const hasProductGST = item.product_gst && item.product_gst.length > 0;
                        const gstRate = item.product_gst || null;
                        const showNoGstMessage = globalGstOption === "with" && !hasProductGST;
                        const isPackageItem = isPackagePlan(item.is_plan);
                        const itemDisplayMarkup = getPackageDisplayMarkup(item.name, item.plan_duration_days, item.is_plan);
                        const startDateValue = formatPosOrderDateForDisplay(normalizeDateInputValue(item.start_date));
                        const endDateValue = formatPosOrderDateForDisplay(normalizeDateInputValue(item.end_date));

                        // Parse GST data if available AND global option is "with"
                        let gstDisplay = '';
                        let productGstTotal = 0;

                        const price = parseItemPriceValue(item.price);
                        const productTotal = price * item.quantity;

                        let gstIncludedTotal = productTotal;
                        let discountAmount = 0;
                        let finalProductTotal = productTotal;

                        if (globalGstOption === "with" && gstRate) {

                            try {
                                const gstData = Array.isArray(gstRate) ? gstRate : JSON.parse(gstRate);
                                
                                if (Array.isArray(gstData) && gstData.length > 0) {
                                    gstDisplay = gstData.map(tax => {
                                    const taxRate = parseFloat(tax.tax_rate) / 100;
                                    const taxAmount = productTotal * taxRate;


                                productGstTotal += taxAmount;
                                // console.log(productGstTotal);
                                    return `<small class="d-block" style="font-size: 11px; color: #666;">
                                ${tax.tax_name}: ${tax.tax_rate}%
                                (${formatCurrency(taxAmount.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')})
                            </small>`;
                                    }).join('');

                                    // ✅ GST Included Total
                                    gstIncludedTotal = productTotal + productGstTotal;

                                    // ✅ Discount on GST Included Amount
                                    discountAmount = (gstIncludedTotal * (item.discount_percentage || 0)) / 100;

                                    finalProductTotal = gstIncludedTotal - discountAmount;
                                }

                            } catch (e) {
                                console.error("GST parse error:", e);
                            }

                        } else {

                            // ✅ Discount on Base Amount
                            discountAmount = (productTotal * (item.discount_percentage || 0)) / 100;

                            finalProductTotal = productTotal - discountAmount;
                        }



                        // Build HTML for the product
                        productHtml += `
                                    <ul class="product-lists">
                                        <li>
                                            <div class="productimg">
                                                <div class="productimgs">
                                                    <img src="${item.image}" alt="${item.name}">
                                                </div>
                                                <div class="productcontet">
                                                    <h4 style="text-transform: capitalize; line-height: 1.25; white-space: nowrap;">${itemDisplayMarkup}
                                                        <a href="javascript:void(0);" class="ms-2 edit-item" data-id="${item.id}">
                                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/edit-5.svg' }}" alt="edit">
                                                        </a>
                                                    </h4>

                                                    ${(globalGstOption === "with" && hasProductGST && gstDisplay) ?
                                                        `<div class="gst-info" style="margin: 4px 0; padding: 8px; background: #f8f9fa; border-radius: 6px;width:135px;">
                                                                                                                          ${gstDisplay}
                                                                                                                                     <small class="d-block" id="gstrates"
                                                                                                                                    data-value="${productGstTotal.toFixed(2)}" style="font-weight: bold; color: #333; margin-top: 4px; font-size: 12px;">
                                                                                                                         Product GST Total: ${formatCurrency(productGstTotal.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')}
                                                                                                                                                        </small>
                                                                                                                             <small
                                                                                                                             class="d-block"
                                                                                                                                 id="gstamount"
                                                                                                                                data-value="${gstIncludedTotal.toFixed(2)}"
                                                                                                                               style="font-weight: bold; color: #333; margin-top: 4px; font-size: 12px;"
                                                                                                                          >
                                                                                                                                Product GST WITH Total:
                                                                                                                                    ${formatCurrency(gstIncludedTotal.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')}
                                                                                                                                    </small>
                                                                                                                          </div>`
                                                        : ''
                                                    }

                                                    ${showNoGstMessage ?
                                                        `<div class="gst-no-message">This product has no GST.</div>`
                                                        : ''
                                                    }

                                                    <div class="increment-decrement">
                                                        <div class="input-groups">
                                                            <input type="button" value="-" class="button-minus dec button" data-id="${item.id}">
                                                            <input type="text" name="quantity" value="${formatQuantityValue(item.quantity)}" class="quantity-field" data-id="${item.id}" data-stock="${item.stock}" inputmode="decimal" style="width: 50px;">
                                                            <input type="button" value="+" class="button-plus inc button" data-id="${item.id}">
                                                        </div>
                                                        ${(item.available_serial_numbers || []).length > 0 ? `
                                                        <div class="mt-2 w-100">
                                                            <label class="mb-1" style="font-size: 11px; font-weight: 600; color: #374151;">Serial No</label>
                                                            <select class="form-control serial-number-select" data-id="${item.id}" style="width: 100%;">
                                                                <option value="">Select serial number</option>
                                                                ${(item.available_serial_numbers || []).map(serialNo => `
                                                                    <option value="${serialNo}" ${String(item.serial_no || '') === String(serialNo) ? 'selected' : ''}>${serialNo}</option>
                                                                `).join('')}
                                                            </select>
                                                        </div>` : ''}
                                                        ${shouldShowPosPricingFields() ? `
                                                        <div style="font-size: 14px; color: #333; margin-bottom: 5px; margin-top:5px;">
                                                            <input
                                                                type="text"
                                                                class="product-price-input product-price-field"
                                                                data-id="${item.id}"
                                                                value="${price.toFixed(2)}"
                                                                min="0"
                                                                step="0.01">
                                                        </div>` : ''}
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        ${shouldShowPosPricingFields() ? `
                                        <li class="pricing-col">
                                            <div class="product-discount-box">
                                                <div class="discount-controls">
                                                    <div class="discount-field">
                                                        <label>Disc %</label>
                                                        <input type="text" class="product-discount-percentage" data-id="${item.id}" value="${item.discount_percentage || 0}" min="0" max="100">
                                                    </div>
                                                    <div class="discount-field">
                                                        <label>Disc Amt</label>
                                                        <input type="text"
                                                            class="product-discount-amount"
                                                            data-id="${item.id}"
                                                            value="${item.discount_amount || 0}"
                                                            min="0"
                                                            step="0.01">
                                                    </div>
                                                </div>
                                                <div class="price pos-price-summary">
                                                    <div class="price-row sub-total">
                                                        <span>Sub Total:</span>
                                                        <span>${formatCurrency(productTotal.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')}</span>
                                                    </div>

                                                    ${(globalGstOption === "with" && hasProductGST) ? `
                                                        <div class="price-row gst-inc">
                                                            <span>GST Inc:</span>
                                                            <span>${formatCurrency(gstIncludedTotal.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')}</span>
                                                        </div>` : ''}

                                                    ${discountAmount > 0 ? `
                                                        <div class="price-row discount">
                                                            <span>Disc Amt:</span>
                                                            <span>- ${formatCurrency(discountAmount.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')}</span>
                                                        </div>` : ''}

                                                    <div class="price-row final-total">
                                                        <span>Final Total:</span>
                                                        <span>${formatCurrency(finalProductTotal.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}')}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        ` : ''}

                                        <li class="delete-col">
                                            <a href="javascript:void(0);" class="remove-item" data-id="${item.id}" title="Remove item">
                                                <img src="{{ env('ImagePath') }}/admin/assets/img/icons/delete-2.svg" alt="delete">
                                            </a>
                                        </li>
                                    </ul>
                                `;

                        if (isPackageItem) {
                            packageDateSectionHtml += `
                                <div class="package-date-fields start-end-date-box">

                                    <div class="package-date-grid">
                                        <div class="package-date-item">
                                            <label class="fs-6" style="font-size: 16px;">Start Date</label>
                                            <input type="text" class="form-control form-control-sm package-start-date" data-id="${item.id}" value="${startDateValue}" placeholder="DD/MM/YYYY">
                                        </div>
                                        <div class="package-date-item">
                                            <label class="fs-6" style="font-size: 16px;">End Date</label>
                                            <input type="text" class="form-control form-control-sm package-end-date" data-id="${item.id}" value="${endDateValue}" placeholder="DD/MM/YYYY">
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                    });

                    $productTable.html(productHtml);
                    $("#posPackageDateSectionContent").html(packageDateSectionHtml);
                    $("#posPackageDateSection").toggle(packageDateSectionHtml.trim().length > 0);
                    initPackageDatePickersPos();
                    initCartSerialSelectors();
                } catch (e) {
                    console.error("Error in renderSelectedItems:", e);
                }
            }

            function initCartSerialSelectors() {
                // Use native select - no Select2, so placeholder option shows properly
                $('.serial-number-select').each(function() {
                    const $select = $(this);
                    if ($select.hasClass('select2-hidden-accessible')) {
                        $select.select2('destroy');
                    }
                });
            }

            // Product Discount Percentage
            $(document).on("change", ".product-discount-percentage", function() {

                // let id = $(this).data("id");
                let id = $(this).attr('data-id');
                let percent = parseFloat($(this).val()) || 0;

                if (percent < 0) percent = 0;
                if (percent > 100) percent = 100;

                let item = selectedItems.get(id);

                let baseTotal = getItemBaseAmount(item); // ✅ GST aware

                let discountAmount = (baseTotal * percent) / 100;

                item.discount_percentage = percent;
                item.discount_amount = discountAmount;

                selectedItems.set(id, item);

                $(`.product-discount-amount[data-id="${id}"]`)
                    .val(discountAmount.toFixed(2));

                updateTotalItems();
            });

            $(document).on("change", ".package-start-date, .package-end-date", function() {
                const itemId = String($(this).attr('data-id'));
                const isStartDateInput = $(this).hasClass('package-start-date');
                syncPackageDatesFromInputs(itemId, {
                    forceAutoEndDate: isStartDateInput
                });
                if (!selectedItems.has(itemId)) return;

                const item = selectedItems.get(itemId);

                $(`.package-start-date[data-id="${itemId}"]`).val(formatPosOrderDateForDisplay(item.start_date));
                $(`.package-end-date[data-id="${itemId}"]`).val(formatPosOrderDateForDisplay(item.end_date));
            });

            $(document).on("input", ".package-start-date", function() {
                const itemId = String($(this).attr('data-id') || '');
                if (!itemId || !selectedItems.has(itemId)) {
                    return;
                }

                const normalizedStartDate = normalizeDateInputValue($(this).val());
                if (!normalizedStartDate) {
                    return;
                }

                const item = selectedItems.get(itemId);
                item.start_date = normalizedStartDate;

                const durationDays = getPackageDurationDays(item.plan_duration_days);
                if (durationDays > 0) {
                    item.end_date = moment(normalizedStartDate, 'YYYY-MM-DD').add(durationDays - 1, 'days').format('YYYY-MM-DD');
                    $(`.package-end-date[data-id="${itemId}"]`).val(formatPosOrderDateForDisplay(item.end_date));
                }

                selectedItems.set(itemId, item);
            });

            $(document).on("blur", ".package-start-date, .package-end-date", function() {
                const normalizedDate = normalizeDateInputValue($(this).val());
                $(this).val(formatPosOrderDateForDisplay(normalizedDate));
                const itemId = String($(this).attr('data-id') || '');
                const isStartDateInput = $(this).hasClass('package-start-date');
                syncPackageDatesFromInputs(itemId, {
                    forceAutoEndDate: isStartDateInput
                });
                if (!itemId || !selectedItems.has(itemId)) {
                    return;
                }

                const item = selectedItems.get(itemId);
                $(`.package-start-date[data-id="${itemId}"]`).val(formatPosOrderDateForDisplay(item.start_date));
                $(`.package-end-date[data-id="${itemId}"]`).val(formatPosOrderDateForDisplay(item.end_date));
            });

            $(document).on("change", ".product-price-field", function() {

                let id = $(this).attr('data-id');
                let amount = parseFloat($(this).val());

                if (!selectedItems.has(id)) return;

                let item = selectedItems.get(id);

                if (isNaN(amount) || amount < 0) {
                    amount = 0;
                }

                item.price = formatCurrency(amount.toFixed(2), '{{ $currency_symbol }}', '{{ $currency_position }}');

                let baseTotal = getItemBaseAmount(item);

                if (item.discount_percentage > 0) {
                    item.discount_amount = (baseTotal * item.discount_percentage) / 100;
                } else if (item.discount_amount > 0) {
                    item.discount_amount = Math.min(item.discount_amount, baseTotal);
                    item.discount_percentage = baseTotal > 0 ? (item.discount_amount / baseTotal) * 100 : 0;
                }

                selectedItems.set(id, item);

                $(this).val(amount.toFixed(2));

                updateTotalItems();
            });

            // Product Discount Amount
            $(document).on("change", ".product-discount-amount", function() {

                // let id = $(this).data("id");
                let id = $(this).attr('data-id');
                let amount = parseFloat($(this).val()) || 0;

                if (amount < 0) amount = 0;

                let item = selectedItems.get(id);

                let baseTotal = getItemBaseAmount(item); // ✅ GST aware

                if (amount > baseTotal) amount = baseTotal;

                let percent = (amount / baseTotal) * 100;

                item.discount_percentage = percent;
                item.discount_amount = amount;

                selectedItems.set(id, item);

                $(`.product-discount-percentage[data-id="${id}"]`)
                    .val(percent.toFixed(2));

                updateTotalItems();
            });

            // Add this helper function if not already defined
            function formatCurrency(amount, symbol, position) {
                // Ensure the amount is a float and format it with commas
                let formattedAmount = parseFloat(amount).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                if (position === 'right') {
                    return formattedAmount + symbol;
                } else {
                    return symbol + formattedAmount;
                }
            }
            $(document).on("click", ".productset", async function() {
                var $product = $(this);
                var productGst = $product.data("product-gst");
                if (productGst && productGst !== "null") {
                    try {
                        productGst = JSON.parse(productGst);
                    } catch (e) {
                        // keep original value
                    }
                } else {
                    productGst = null;
                }

                const productData = {
                    id: $product.data("id"),
                    name: $product.find("h4").text().trim(),
                    price: parseItemPriceValue($product.find(".productsetcontent h6").text().trim()),
                    quantity: parseQuantityValue($product.data("stock")),
                    image: $product.find("img").attr("src"),
                    category_id: $product.find(".productsetcontent h1").text().trim(),
                    gst_option: $product.data("gst-option") || "without_gst",
                    product_gst: productGst,
                    is_plan: String($product.data("is-plan") ?? '0'),
                    plan_duration_days: getPackageDurationDays($product.data("plan-duration-days")),
                    start_date: normalizeDateInputValue($product.data("start-date")),
                    end_date: normalizeDateInputValue($product.data("end-date")),
                    available_serial_numbers: Array.isArray($product.data("available-serials")) ?
                        $product.data("available-serials") : []
                };

                await addProductToCart(productData);
                $('#searchResults1').hide();
            });

            function getItemBaseAmount(item) {

                let price = parseItemPriceValue(item.price);
                let productTotal = price * item.quantity;

                const globalGstOption = $("input[name='gst_option']:checked").val();

                if (
                    globalGstOption === "with" &&
                    item.product_gst
                ) {
                    try {
                        const gstData = Array.isArray(item.product_gst) ?
                            item.product_gst :
                            JSON.parse(item.product_gst);

                        let productGstTotal = 0;

                        gstData.forEach(tax => {
                            productGstTotal += productTotal * (parseFloat(tax.tax_rate) / 100);
                        });

                        return productTotal + productGstTotal; // ✅ GST Included Amount

                    } catch (e) {
                        return productTotal;
                    }
                }

                return productTotal; // Without GST
            }

            $(document).on("click", ".button-plus", function() {

                // var itemId = $(this).data("id");
                var itemId = $(this).attr('data-id');

                if (!selectedItems.has(itemId)) return;

                let item = selectedItems.get(itemId);
                if (isPackagePlan(item.is_plan)) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Package Quantity Fixed',
                        text: 'Package quantity is limited to 1.'
                    });
                    return;
                }
                const nextQuantity = parseQuantityValue(item.quantity) + 1;

                if (!isQuotationModeEnabled() && nextQuantity > parseQuantityValue(item.stock)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stock Limit Reached',
                        text: 'Cannot exceed available stock (' + item.stock + ')',
                        confirmButtonColor: '#ff9f43',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Increase quantity
                item.quantity = nextQuantity;

                // 🔥 Recalculate discount properly
                let baseAmount = getItemBaseAmount(item);

                if (item.discount_percentage > 0) {
                    item.discount_amount = (baseAmount * item.discount_percentage) / 100;
                } else if (item.discount_amount > 0) {
                    item.discount_percentage = (item.discount_amount / baseAmount) * 100;
                }

                selectedItems.set(itemId, item);

                updateTotalItems();
            });

            $(document).on("change", ".quantity-field", function() {

                // var itemId = $(this).data("id");
                var itemId = $(this).attr('data-id');
                var newQty = parseQuantityValue($(this).val());

                if (!selectedItems.has(itemId)) return;

                let item = selectedItems.get(itemId);

                if (newQty < 0.01) {
                    newQty = 1;
                }

                if (isPackagePlan(item.is_plan)) {
                    newQty = 1;
                } else if (!isQuotationModeEnabled() && newQty > item.stock) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stock Quantity Exceeded',
                        text: 'Only ' + item.stock + ' quantity are available.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                    newQty = item.stock;
                }

                item.quantity = newQty;

                // 🔥 Recalculate discount properly
                let baseAmount = getItemBaseAmount(item);

                if (item.discount_percentage > 0) {
                    item.discount_amount = (baseAmount * item.discount_percentage) / 100;
                } else if (item.discount_amount > 0) {
                    item.discount_percentage = (item.discount_amount / baseAmount) * 100;
                }

                selectedItems.set(itemId, item);

                $(this).val(formatQuantityValue(newQty));

                updateTotalItems();
            });

            $(document).on("change", ".serial-number-select", function() {
                const itemId = String($(this).attr('data-id') || '');
                if (!itemId || !selectedItems.has(itemId)) {
                    return;
                }

                const selectedSerial = normalizeSerialNoValue($(this).val());
                const duplicateItem = Array.from(selectedItems.entries()).find(([mapItemId, mapItem]) =>
                    mapItemId !== itemId &&
                    normalizeSerialNoValue(mapItem?.serial_no) !== null &&
                    String(mapItem.serial_no).toLowerCase() === String(selectedSerial || '').toLowerCase()
                );

                if (duplicateItem) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Duplicate Serial',
                        text: 'This serial is already selected in cart.'
                    });
                    $(this).val('').trigger('change.select2');
                    return;
                }

                const item = selectedItems.get(itemId);
                item.serial_no = selectedSerial;
                selectedItems.set(itemId, item);
            });

            $(document).on("click", ".button-minus", function() {

                // var itemId = $(this).data("id");
                var itemId = $(this).attr('data-id');

                if (!selectedItems.has(itemId)) return;

                let item = selectedItems.get(itemId);

                if (parseQuantityValue(item.quantity) <= 1) return;

                // Decrease quantity
                item.quantity = Math.max(1, parseQuantityValue(item.quantity) - 1);

                // 🔥 Recalculate discount properly
                let baseAmount = getItemBaseAmount(item);

                if (item.discount_percentage > 0) {
                    item.discount_amount = (baseAmount * item.discount_percentage) / 100;
                } else if (item.discount_amount > 0) {
                    item.discount_percentage = (item.discount_amount / baseAmount) * 100;
                }

                selectedItems.set(itemId, item);

                updateTotalItems();
            });

            $(document).on("click", ".remove-item", function(e) {
                e.preventDefault();
                var itemId = $(this).attr('data-id'); // string key
                var item = selectedItems.get(itemId);
                if (item) {
                    $(".productset[data-id='" + item.productId + "'] .check-product i").removeClass(
                        "selected");
                    selectedItems.delete(itemId);
                    updateTotalItems();
                }
            });

            $(".clear_items").click(function() {
                selectedItems.clear();
                $(".check-product i").removeClass("selected");
                updateTotalItems();
            });

            $("#shipping").on("input", function() {
                calculateTotals();
            });
            $("#tds_percentage").on("input", function() {
                calculateTotals();
            });
            $("#tds_percentage").on("blur", function() {
                if (!isTdsEnabled) {
                    return;
                }

                const rawValue = ($(this).val() || "").trim();
                if (rawValue === "") {
                    $("#tds_amount").val("0.00");
                    calculateTotals();
                    return;
                }

                const normalizedValue = Math.max(0, Math.min(100, parseFloat(rawValue) || 0));
                $(this).val(normalizedValue.toFixed(2));
                calculateTotals();
            });



            $(document).on("change", "input[name='gst_option']", function() {
                syncPackageDatesFromInputs();
                const isMaterialMode = isMaterialEntryModeEnabled();
                let gstOption = isMaterialCustomerSelectedForGst() ? $("input[name='gst_option']:checked").val() : "without";

                if (gstOption === "with") {
                    $(".taxList").show();
                } else {
                    $(".taxList").hide();
                }

                selectedItems.forEach(function(item, id) {

                    let baseAmount = getItemBaseAmount(item); // GST aware amount

                    if (item.discount_percentage > 0) {
                        item.discount_amount = (baseAmount * item.discount_percentage) / 100;
                    } else if (item.discount_amount > 0) {
                        item.discount_percentage = (item.discount_amount / baseAmount) * 100;
                    }

                    selectedItems.set(id, item);
                });

                updateTotalItems(); // 🔥 re-render + re-calc totals
            });
            $(".btn-totallabel").click(function(event) {
                // ================= LABOUR ITEMS =================
                let labourItems = [];

                syncPackageDatesFromInputs();
                if (typeof window.calculateTotals === "function") {
                    window.calculateTotals();
                }

                $(".labour-row").each(function() {

                    let labourId = $(this).find(".labour-select").val();
                    let qty = parseFloat($(this).find(".labour-qty").val()) || 0;
                    let price = parseFloat($(this).find(".labour-price").val()) || 0;

                    if (labourId && qty > 0) {

                        labourItems.push({
                            labour_item_id: labourId,
                            qty: qty,
                            price: price,
                            total: qty * price
                        });
                    }
                });

                event.preventDefault();
                var $btn = $(this); // cache the button
                var originalText = $btn.html();
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                // Show loading text and disable the button
                const actionLabels = getPosPrimaryActionLabels();
                $btn.html(
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> ' + actionLabels.loading
                ).prop('disabled', true);

                // Reset errors
                $(".error_customername, .error_customerphone, .error_peymentmethod, .error_discount, .error_bank, .error_paidtype, .error_paidamount")
                    .text(
                        "");
                $(".error_pendingdate").text("");
                $(".error_total").hide().text("");

                // Get form values
                // let name = $("input[name='customer_name']").val().trim();
                let name = $("#customer_name option:selected").val();
                let phone = normalizeCustomerPhone($("input[name='customer_phone']").val());
                $("input[name='customer_phone']").val(phone);
                let customerUsername = $("input[name='customer_username']").val().trim();
                let customerAddress = $("input[name='customer_address']").val().trim();
                let staffId = $("#staff_id").val();
                setPosOrderDate($("#order_date_display").val());
                let orderDate = normalizeDateInputValue($("#order_date").val()) || moment().format('YYYY-MM-DD');
                let selectedPayment = $("input[name='payment_method']:checked").val();
                let bank_id = $("#bank_id").val();
                let subtotal = parseFloat($("input[name='subtotal']").val()) || 0;
                let total = parseFloat($("input[name='total']").val()) || 0;
                let discount_amount = parseFloat($("input[name='discount_amount']").val()) || 0;
                let remarks = $("#remarks").val().trim();
                let paymentRemarks = $("#posPaymentRemark").val().trim();
                let shipping = parseFloat($("#shipping").val()) || 0;
                let tds_percentage = parseFloat($("#tds_percentage").val()) || 0;
                let tds_amount = parseFloat($("#tds_amount").val()) || 0;
                let posPaymentMeta = (typeof window.getPosPaymentMeta === "function") ? window
                    .getPosPaymentMeta() : null;
                const isMaterialMode = isMaterialEntryModeEnabled();

                if (isMaterialMode && (subtotal <= 0 || total <= 0)) {
                    let materialSubtotal = 0;
                    let labourTotal = 0;

                    selectedItems.forEach(function(item) {
                        const price = parseItemPriceValue(item.price);
                        const quantity = parseQuantityValue(item.quantity);
                        materialSubtotal += price * quantity;
                    });

                    labourItems.forEach(function(item) {
                        labourTotal += parseFloat(item.total || 0);
                    });

                    subtotal = materialSubtotal;
                    total = Math.round(materialSubtotal + labourTotal);
                    discount_amount = 0;
                    shipping = 0;
                    tds_percentage = 0;
                    tds_amount = 0;

                    $("input[name='subtotal']").val(subtotal.toFixed(2));
                    $("input[name='total']").val(total.toFixed(0));
                }

                if (isMaterialMode) {
                    selectedPayment = 'pending';
                    shipping = 0;
                    paymentRemarks = '';
                    bank_id = '';
                    posPaymentMeta = {
                        paidType: '',
                        paidAmount: 0,
                        pendingAmount: total,
                        cashAmount: 0,
                        onlineAmount: 0,
                        pendingDate: orderDate
                    };
                }
                // Validation
                let isValid = true;

                if (!name) {
                    $(".error_customername").text("Please select a customer").css("color", "red");
                    isValid = false;
                }

                if (phone === "") {
                    // $(".error_customerphone").text("Customer number is required").css("color", "red");
                    // isValid = false;
                } else if (!/^\d{10}$/.test(phone)) {
                    $(".error_customerphone").text("Enter a valid 10-digit phone number").css("color",
                        "red");
                    isValid = false;
                }

                // Determine if this is a quotation or a sale
                const quotationStatus = ($('#quotation_status').val() || 'sales').toLowerCase() === 'quotation'
                    ? 'quotation'
                    : 'sales';

                // Require a payment method for actual sales so the form does not fail silently.
                if (!isMaterialMode && quotationStatus !== 'quotation' && !selectedPayment) {
                    $(".error_peymentmethod").text("Please select a payment method").css("color",
                        "red");
                    isValid = false;
                }

                if (!isMaterialMode && quotationStatus !== 'quotation' && selectedPayment && selectedPayment !== "pending") {
                    if (!posPaymentMeta || !posPaymentMeta.paidType) {
                        $(".error_paidtype").text("Please select paid type.");
                        isValid = false;
                    } else if (posPaymentMeta.paidAmount <= 0) {
                        $(".error_paidamount").text("Enter a valid payment amount.");
                        isValid = false;
                    } else if (posPaymentMeta.paidType === "partially" && posPaymentMeta.paidAmount >=
                        total) {
                        $(".error_paidamount").text(
                            "Partial amount must be less than total amount.");
                        isValid = false;
                    }

                    if (selectedPayment === "cash+online") {
                        if (posPaymentMeta.cashAmount < 0 || posPaymentMeta.onlineAmount < 0) {
                            $(".error_paidamount").text("Negative amount is not allowed.");
                            isValid = false;
                        }

                        if ((posPaymentMeta.cashAmount + posPaymentMeta.onlineAmount) > total) {
                            $(".error_paidamount").text(
                                "Cash + Online total cannot exceed total amount.");
                            isValid = false;
                        }
                    }
                }

                if (!isMaterialMode && quotationStatus !== 'quotation' && selectedPayment === "pending") {
                    const pendingDate = (posPaymentMeta?.pendingDate || '').trim();
                    if (!pendingDate) {
                        $(".error_pendingdate").text("Please select pending date.");
                        isValid = false;
                    }
                }

                // when quotation, we intentionally skip the generic check below
                // so do not run the unconditional validation block


                if (!isMaterialMode && quotationStatus !== 'quotation' &&
                    (selectedPayment === "debit card" || selectedPayment === "scan" || selectedPayment ===
                        "cash+online") &&
                    !bank_id) {

                    $(".error_bank").text("Please select a bank").css("color", "red");
                    isValid = false;
                }

                if (isMaterialMode) {
                    // Serial number selection is optional - null is submitted if not selected
                }

                // if (subtotal <= 0) {
                //     $(".total-value").append("<span class='error_total' style='color:red; display:block;'>Please select at least one product</span>");
                //     isValid = false;
                // }
                // if (subtotal <= 0) {
                //     $(".error_total")
                //         .text("Please select at least one product")
                //         .show();
                //     isValid = false;
                //     isValid = false;
                // } else {
                //     $(".error_total").hide().text("");
                // }


                // if (!isValid) return;
                if (!isValid) {
                    $btn.html(originalText).prop('disabled', false); // <-- important line
                    return;
                }


                // Prepare tax data
                let taxes = [];
                let gstOption = isMaterialCustomerSelectedForGst() ? ($("input[name='gst_option']:checked").val() || "without") : "without";

                // Prepare order items data
                // In the order submission section
                let orderItems = [];
                selectedItems.forEach(function(item) {
                    const price = parseItemPriceValue(item.price);
                    const itemTotal = price * item.quantity;

                    // Calculate product GST if applicable
                    let productGstDetails = [];
                    let productGstTotal = 0;

                    if (gstOption === "with" && item.gst_option === "with_gst" && item
                        .product_gst) {
                        try {

                            const gstData = Array.isArray(item.product_gst) ? item.product_gst :
                                JSON.parse(item.product_gst);
                            gstData.forEach(tax => {
                                const taxRate = parseFloat(tax.tax_rate) / 100;
                                const taxAmount = itemTotal * taxRate;
                                productGstTotal += taxAmount;

                                productGstDetails.push({
                                    tax_name: tax.tax_name,
                                    tax_rate: tax.tax_rate,
                                    tax_amount: taxAmount
                                });
                            });
                        } catch (e) {
                            // console.error("Error calculating product GST:", e);
                        }
                    }

                    orderItems.push({
                        product_id: item.productId,
                        quantity: item.quantity,
                        serial_no: normalizeSerialNoValue(item.serial_no),
                        categoryId: item.categoryId,
                        price: price,
                        start_date: normalizeDateInputValue(item.start_date),
                        end_date: normalizeDateInputValue(item.end_date),
                        discount_percentage: item.discount_percentage || 0,
                        discount_amount: item.discount_amount || 0,
                        total: itemTotal,
                        gst_option: item.gst_option,
                        product_gst_details: productGstDetails,
                        product_gst_total: productGstTotal,
                        final_price: itemTotal + productGstTotal
                    });
                });

                // Prepare tax data
                // let taxes = [];
                // $(".taxList").each(function () {

                //     const taxName = $(this).find("h5").text().replace(" Tax", "");
                //     const taxAmount = parseFloat($(this).find("h6").text().replace(/[^0-9.]/g, ""));


                //     const taxRate = parseFloat($(this).find(".tax-value").data("rate"));
                //     taxes.push({
                //         tax_name: taxName,
                //         rate: taxRate,
                //         amount: taxAmount
                //     });
                // });
                if (gstOption === "with") {
                    $(".taxList").each(function() {
                        const taxName = $(this).find("h5").text().replace(" Tax", "");
                        const taxAmount = parseFloat($(this).find("h6").text().replace(/[^0-9.]/g,
                            "")) || 0;
                        const taxRate = parseFloat($(this).find(".tax-value").data("rate")) || 0;

                        taxes.push({
                            tax_name: taxName,
                            rate: taxRate,
                            amount: taxAmount
                        });
                    });
                } else {
                    taxes = []; // ✅ explicitly empty when "without GST"
                }

                // Prepare order data
                // In the order submission section, add gst_total to orderData
                // build base payload
                let orderData = {
                    selectedSubAdminId: selectedSubAdminId,
                    customer_id: name,
                    party_type: String($('#posPartyTypeSelector').val() || 'customer'),
                    customer_phone: phone,
                    customer_username: customerUsername,
                    customer_address: customerAddress,
                    entry_type: $('#order_entry_type').val() || (LOCKED_PRODUCT_TYPE === '1' ? 'package' : 'material'),
                    staff_id: staffId ? parseInt(staffId, 10) : null,
                    order_date: orderDate,
                    subtotal: subtotal,
                    discount: 0,
                    discount_amount: discount_amount,
                    tax: taxes,
                    gst_option: gstOption,
                    total: total,
                    items: orderItems,
                    remarks: remarks,
                    shipping: shipping,
                    tds_percentage: tds_percentage,
                    tds_amount: tds_amount,
                    labour_items: labourItems,
                    quotation_status: quotationStatus, // ✅ IMPORTANT
                };

                // add payment fields only when this is a sale
                if (quotationStatus === 'sales') {
                    orderData.payment_method = selectedPayment;
                    orderData.bank_id = bank_id;
                    orderData.payment_amount = posPaymentMeta ? posPaymentMeta.paidAmount : 0;
                    orderData.pending_amount = selectedPayment === "pending"
                        ? total
                        : (posPaymentMeta ? posPaymentMeta.pendingAmount : total);
                    orderData.payment_remarks = paymentRemarks;
                    orderData.pending_date = (selectedPayment === "pending" && posPaymentMeta) ? posPaymentMeta.pendingDate : null;

                    if (selectedPayment === "cash") {
                        orderData.paid_type = (posPaymentMeta && posPaymentMeta.paidType === "partially") ?
                            "cash_partially" : "cash_fully";
                        orderData.amount = posPaymentMeta ? posPaymentMeta.paidAmount : 0;
                    } else if (selectedPayment === "debit card" || selectedPayment === "scan") {
                        orderData.online_type = (posPaymentMeta && posPaymentMeta.paidType === "partially") ?
                            "online_partially" : "online_fully";
                        orderData.amount = posPaymentMeta ? posPaymentMeta.paidAmount : 0;
                    } else if (selectedPayment === "cash+online") {
                        orderData.cash_online_type = (posPaymentMeta && posPaymentMeta.paidType ===
                            "partially") ? "cash_online_partially" : "cash_online_fully";
                        orderData.cash_amount = posPaymentMeta ? posPaymentMeta.cashAmount : 0;
                        orderData.online_amount = posPaymentMeta ? posPaymentMeta.onlineAmount : 0;
                    }
                }

                if (isMaterialMode) {
                    orderData.payment_method = 'pending';
                    orderData.bank_id = null;
                    orderData.payment_amount = 0;
                    orderData.pending_amount = total;
                    orderData.payment_remarks = '';
                    orderData.pending_date = orderDate;
                    delete orderData.paid_type;
                    delete orderData.online_type;
                    delete orderData.cash_online_type;
                    delete orderData.amount;
                    delete orderData.cash_amount;
                    delete orderData.online_amount;
                }



                // Submit order via AJAX
                $.ajax({
                    url: "/api/order_sale",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function(xhr) {
                        // Ensure CSRF token is included
                        xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr(
                            'content'));
                    },
                    data: JSON.stringify(orderData),
                    success: function(response) {
                        // Re-enable and reset the button
                        $btn.html(originalText).prop('disabled', false);
                        if (response.status) {
                            orderId = response.order_id;
                            // alert("Order placed successfully!");
                            // location.reload();
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#ff9f43" // Set custom button color
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open("/sales/invoice/pdf/" + orderId,
                                        "_blank");
                                    window.location.href = "/sales-details/" + orderId;
                                }
                            });
                            // Reset form
                            selectedItems.clear();
                            $(".check-product i").removeClass("selected");
                            $("#customer_name").val('').trigger('change');
                            $("input[name='customer_phone']").val("");
                            $("#customer_username, #customer_address").val("");
                            $("#staff_id").val("{{ auth()->user()->role === 'staff' ? auth()->id() : '' }}");
                            setPosOrderDate("{{ now()->format('Y-m-d') }}");
                            $("input[name='payment_method']").prop("checked", false);
                            $(".paymentmethod").removeClass("active");
                            if (typeof window.resetPosPaymentUi === "function") {
                                window.resetPosPaymentUi();
                            }
                            updateTotalItems();
                        } else {
                            alert("Error: " + response.message);
                        }
                    },
                    // error: function(xhr, status, error) {
                    //     // Re-enable and reset the button
                    //     $btn.html(originalText).prop('disabled', false);

                    //     alert("Error placing order. Please try again.");
                    // }
                    error: function(xhr, status, error) {
                        $btn.html(originalText).prop('disabled', false);

                        // Try to extract error message from response
                        let response = xhr.responseJSON;
                        const customerError = response && response.errors && response.errors
                            .customer_id && response.errors.customer_id.length ? response
                            .errors.customer_id[0] : null;
                        const paymentMethodError = response && response.errors && response.errors
                            .payment_method && response.errors.payment_method.length ? response
                            .errors.payment_method[0] : null;

                        if (customerError) {
                            $(".error_customername").text(customerError).css("color", "red");
                            Swal.fire({
                                title: "Error",
                                text: customerError,
                                icon: "error",
                                confirmButtonColor: "#ff9f43"
                            });
                        } else if (paymentMethodError) {
                            $(".error_peymentmethod").text(paymentMethodError).css("color", "red");
                            Swal.fire({
                                title: "Error",
                                text: paymentMethodError,
                                icon: "error",
                                confirmButtonColor: "#ff9f43"
                            });
                        } else if (response && response.message && response.message.includes(
                                "Duplicate entry")) {
                            // Detect duplicate phone number error
                            $(".error_customerphone").text(
                                "This phone number is already registered. Please use another one."
                            ).css("color", "red");
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: response && response.message ? response.message :
                                    "Error placing order. Please try again.",
                                icon: "error",
                                confirmButtonColor: "#ff9f43"
                            });
                        }
                    }
                });
            });

            $(".owl-carousel").owlCarousel({
                items: 5,
                loop: false,
                nav: true,
                dots: false,
                margin: 10
            });

            const $productTypeFilter = $('#productTypeFilter');
            const $productLocationFilter = $('#productLocationFilter');
            const $productCatalogSearch = $('#productCatalogSearch');
            const $productCatalogContainer = $('#productCatalogContainer');
            const $orderEntryType = $('#order_entry_type');
            const ADD_MATERIAL_URL = @json(url('add-product'));
            const ADD_PACKAGE_URL = @json(url('add-plan'));
            let catalogSearchDebounceTimer = null;
            let previousPosPartyType = String($('#posPartyTypeSelector').val() || 'customer');

            applyEntryTypeModeUi();
            $('#posPartyTypeSelector').on('change', function() {
                const currentPartyType = String($(this).val() || 'customer');
                const switchedCustomerToStaff = previousPosPartyType === 'customer' && currentPartyType === 'staff';
                if (isMaterialEntryModeEnabled() && switchedCustomerToStaff && selectedItems.size > 0) {
                    selectedItems.clear();
                    $(".check-product i").removeClass("selected");
                }
                applyEntryTypeModeUi();
                loadCatalogProducts();
                updateTotalItems();
                previousPosPartyType = currentPartyType;
            });

            function getCatalogEntityLabel() {
                const selectedType = String($productTypeFilter.val() || '0');
                if (selectedType === '1') {
                    return 'package';
                }
                if (selectedType === '0') {
                    return 'material';
                }
                const entryType = String($orderEntryType.val() || 'material').trim();
                return entryType === 'package' ? 'package' : 'product';
            }

            function updateCatalogSearchPlaceholder() {
                const entityLabel = getCatalogEntityLabel();
                if (entityLabel === 'package') {
                    $productCatalogSearch.attr('placeholder', 'Search package name...');
                } else if (entityLabel === 'material') {
                    $productCatalogSearch.attr('placeholder', 'Search material name...');
                } else {
                    $productCatalogSearch.attr('placeholder', 'Search product name...');
                }
            }

            function pruneSelectedItemsByType(selectedType) {
                // Mixed carts are now allowed when entry_type is package.
                // Keep already selected package items when the catalog filter
                // changes so users can add material items alongside them.
                if (selectedType !== '0' && selectedType !== '1') {
                    return 0;
                }

                return 0;
            }

            function loadPackageProducts() {
                const searchTerm = ($('#packageProductSearch').val() || '').trim();
                const requestData = {
                    is_plan: 0,
                    selectedSubAdminId: selectedSubAdminId,
                    entry_type: 'package'
                };

                if (searchTerm) {
                    requestData.search = searchTerm;
                }

                $.ajax({
                    url: "/api/getProductsByCategory/0",
                    type: "GET",
                    dataType: "json",
                    data: requestData,
                    headers: {
                        "Authorization": "Bearer " + authToken,
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        const currencySymbol = response.currency_symbol || 'Rs.';
                        const currencyPosition = response.currency_position || 'left';
                        const responseProducts = response && response.status && Array.isArray(response.data) ? response.data : [];
                        renderPackageProducts(responseProducts, currencySymbol, currencyPosition);
                    },
                    error: function() {
                        renderPackageProducts([], 'Rs.', 'left');
                    }
                });
            }

            function loadCatalogProducts() {
                const selectedType = String($productTypeFilter.val() || '0');
                const searchTerm = ($productCatalogSearch.val() || '').trim();
                const selectedLocation = String($productLocationFilter.val() || '').trim().toLowerCase();
                const requestData = {
                    search: searchTerm,
                    selectedSubAdminId: selectedSubAdminId,
                    entry_type: String($('#order_entry_type').val() || 'material').trim()
                };

                if (selectedType === '0' || selectedType === '1') {
                    requestData.is_plan = selectedType;
                }

                if (selectedType === '0' && searchTerm === '') {
                    requestData.latest_limit = 12;
                }

                if (selectedType === '1' && selectedLocation) {
                    requestData.located_in = selectedLocation;
                }

                $.ajax({
                    url: "/api/getProductsByCategory/0",
                    type: "GET",
                    dataType: "json",
                    data: requestData,
                    headers: {
                        "Authorization": "Bearer " + authToken,
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        const currencySymbol = response.currency_symbol || 'Rs.';
                        const currencyPosition = response.currency_position || 'left';
                        const responseProducts = response && response.status && Array.isArray(response.data) ? response.data : [];
                        refreshPackageLocationOptions(responseProducts);

                        if (response.status) {
                            renderCatalogProducts(responseProducts, currencySymbol, currencyPosition);
                        } else {
                            renderCatalogProducts([], currencySymbol, currencyPosition);
                        }

                    },
                    error: function() {
                        renderCatalogProducts([], 'Rs.', 'left');
                    }
                });
            }

            function formatLocationOptionLabel(location) {
                const normalized = String(location || '').trim().toLowerCase();
                if (!normalized) {
                    return '';
                }

                return normalized.replace(/[_-]+/g, ' ').replace(/\b\w/g, function(char) {
                    return char.toUpperCase();
                });
            }

            function refreshPackageLocationOptions(products) {
                const selectedType = String($productTypeFilter.val() || '0');
                const entryType = String($orderEntryType.val() || 'material').trim();
                if (selectedType !== '1' && entryType !== 'package') {
                    return;
                }

                const currentValue = String($productLocationFilter.val() || '').trim().toLowerCase();
                const existingLocations = ($productLocationFilter.find('option') || []).map(function() {
                    return String($(this).val() || '').trim().toLowerCase();
                }).get().filter(Boolean);
                const responseLocations = (Array.isArray(products) ? products : []).map(function(product) {
                    return String(product?.located_in || '').trim().toLowerCase();
                }).filter(Boolean);
                const uniqueLocations = Array.from(new Set(existingLocations.concat(responseLocations))).sort();

                let optionsHtml = '<option value="">All Category</option>';
                uniqueLocations.forEach(function(location) {
                    const isSelected = location === currentValue ? ' selected' : '';
                    optionsHtml += `<option value="${location}"${isSelected}>${formatLocationOptionLabel(location)}</option>`;
                });

                $productLocationFilter.html(optionsHtml);
                if (currentValue && uniqueLocations.includes(currentValue)) {
                    $productLocationFilter.val(currentValue);
                }
            }

            function renderPackageProducts(products, currencySymbol, currencyPosition) {
                const $container = $('#packageCatalogContainer');
                if (!$container.length) {
                    return;
                }

                if (!Array.isArray(products) || products.length === 0) {
                    $container.html('<div style="padding: 20px; text-align: center; color: #999;">No package products found</div>');
                    return;
                }

                let html = '';
                products.forEach(function(product) {
                    const normalizedPackageProduct = {
                        ...product,
                        available_serial_numbers: getSerialNumbersFromProduct(product)
                    };
                    let productImage = '{{ env('ImagePath') . '/admin/assets/img/product/noimage.png' }}';
                    if (product.image) {
                        try {
                            let cleanImageString = product.image.replace(/\\/g, '').replace(/^"(.*)"$/, '$1');
                            const imageBasePath = '{{ env('ImagePath') }}';
                            if (cleanImageString.startsWith('[')) {
                                const imagesArray = JSON.parse(cleanImageString);
                                if (Array.isArray(imagesArray) && imagesArray.length > 0) {
                                    productImage = `${imageBasePath}/storage/${imagesArray[0]}`;
                                }
                            } else {
                                productImage = `${imageBasePath}/storage/${cleanImageString}`;
                            }
                        } catch (e) {}
                    }

                    // Build GST badge
                    let gstBadge = '';
                    let gstOption = product.gst_option || "without_gst";
                    let productGst = product.product_gst || null;

                    if (gstOption === "with_gst" && productGst) {
                        try {
                            const gstData = JSON.parse(productGst);
                            const totalRate = gstData.reduce((sum, tax) => sum + parseFloat(tax.tax_rate), 0);
                            gstBadge = `<span class="gst-hover-badge with-gst">GST: ${totalRate}%</span>`;
                        } catch (e) {
                            gstBadge = `<span class="gst-hover-badge with-gst">With GST</span>`;
                        }
                    } else {
                        gstBadge = `<span class="gst-hover-badge no-gst">No GST</span>`;
                    }

                    html += `
                        <div class="productset-shell position-relative">
                            <div class="productset flex-fill text-center" data-id="${product.id}"
                                 data-stock="${product.quantity}"
                                 data-is-plan="${product.is_plan ?? 0}"
                                 data-plan-duration-days="${product.plan_duration_days ?? 0}"
                                 data-available-serials='${JSON.stringify(normalizedPackageProduct.available_serial_numbers).replace(/'/g, "&#39;")}'
                                 data-product='${JSON.stringify(normalizedPackageProduct).replace(/'/g, "&#39;")}'
                                 style="position: relative;">
                                <div class="productsetimg">
                                    <img src="${productImage}" alt="${product.name || ''}" class="productsetimgin">
                                    <h6>Qty: ${product.quantity || '0'}</h6>
                                    ${gstBadge}
                                </div>
                                <div class="productsetcontent" style="padding: 0.5rem;">
                                    <h4 style="font-size: 14px;text-transform: capitalize; font-weight: 600; margin: 0.5rem 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        ${product.name || ''}
                                    </h4>
                                    <h6>${formatCurrency(product.price || 0, currencySymbol, currencyPosition)}</h6>
                                </div>
                                <div class="productsetbtn">
                                    <button class="btn btn-added">+ Add</button>
                                </div>
                            </div>
                        </div>`;
                });

                $container.html(`<div class="product-catalog-track">${html}</div>`);
            }

            function renderCatalogProducts(products, currencySymbol, currencyPosition) {
                var productsHtml = '';
                const selectedType = String($productTypeFilter.val() || '0');
                const selectedLocation = String($productLocationFilter.val() || '').trim().toLowerCase();
                const emptyLabel = getCatalogEntityLabel();
                const addItemUrl = emptyLabel === 'package' ? ADD_PACKAGE_URL : ADD_MATERIAL_URL;
                const addItemText = emptyLabel === 'package' ? 'Add Packages' : 'Add Material';
                const filteredProducts = products.filter(function(product) {
                    if (selectedType !== '1' || !selectedLocation) {
                        return true;
                    }

                    return String(product.located_in || '').trim().toLowerCase() === selectedLocation;
                });

                if (filteredProducts.length === 0) {
                    productsHtml =
                        `<div class="col-12"><p>No ${emptyLabel}s found for the selected filter. <a href="${addItemUrl}">${addItemText}</a></p></div>`;
                } else {
                    filteredProducts.forEach(function(product) {
                        let productImage =
                            '{{ env('ImagePath') . '/admin/assets/img/product/noimage.png' }}';

                        if (product.image) {
                            try {
                                let cleanImageString = product.image.replace(/\\/g, '');
                                cleanImageString = cleanImageString.replace(/^"(.*)"$/, '$1');
                                const imageBasePath = '{{ env('ImagePath') }}';

                                if (cleanImageString.startsWith('[')) {
                                    let imagesArray = JSON.parse(cleanImageString);
                                    if (Array.isArray(imagesArray) && imagesArray.length > 0) {
                                        productImage = `${imageBasePath}/storage/${imagesArray[0]}`;
                                    }
                                } else {
                                    productImage = `${imageBasePath}/storage/${cleanImageString}`;
                                }
                            } catch (e) {}
                        }

                        let gstBadge = '';
                        let gstOption = product.gst_option || "without_gst";
                        let productGst = product.product_gst || null;

                        if (gstOption === "with_gst" && productGst) {
                            try {
                                const gstData = JSON.parse(productGst);
                                const totalRate = gstData.reduce((sum, tax) => sum + parseFloat(tax.tax_rate), 0);
                                gstBadge = `<span class="gst-hover-badge with-gst">GST: ${totalRate}%</span>`;
                            } catch (e) {
                                gstBadge = `<span class="gst-hover-badge with-gst">With GST</span>`;
                            }
                        } else {
                            gstBadge = `<span class="gst-hover-badge no-gst">No GST</span>`;
                        }

                        let displayPrice = formatCurrency(product.price || 0, currencySymbol, currencyPosition);
                        const isPackageProduct = isPackagePlan(product.is_plan);
                        const availableSerialsJson = JSON.stringify(getSerialNumbersFromProduct(product)).replace(/'/g, "&#39;");
                        let outOfStockBadge = '';
                        let disabledClass = '';
                        let addButtonDisabled = '';

                        if (!isPackageProduct && Number(product.quantity) === 0) {
                            outOfStockBadge = `<div style="
                position: absolute;
                top: 10px;
                left: 10px;
                background: rgba(255,0,0,0.85);
                color: white;
                font-weight: 700;
                padding: 2px 8px;
                border-radius: 4px;
                font-size: 12px;
                z-index: 10;
                ">Out of Stock</div>`;

                            if (!isQuotationModeEnabled()) {
                                disabledClass = 'disabled-product';
                                addButtonDisabled = 'disabled';
                            }
                        }

                        productsHtml += `
                <div class="productset-shell position-relative">
                    <div class="productset flex-fill text-center ${disabledClass}"
                         data-id="${product.id}"
                         data-stock="${product.quantity}"
                         data-located-in="${String(product.located_in || '').trim().toLowerCase()}"
                         data-is-plan="${product.is_plan ?? 0}"
                         data-plan-duration-days="${product.plan_duration_days ?? 0}"
                         data-start-date="${normalizeDateInputValue(product.start_date)}"
                         data-end-date="${normalizeDateInputValue(product.end_date)}"
                         data-gst-option="${gstOption}"
                         data-product-gst='${JSON.stringify(productGst).replace(/'/g, "&#39;")}'
                         data-available-serials='${availableSerialsJson}'
                         style="position: relative;">
                        ${outOfStockBadge}
                        <div class="productsetimg">
                            <img src="${productImage}" alt="${product.name}" class="productsetimgin">
                            <h6>Qty: ${product.quantity || '0'}</h6>
                            ${gstBadge}
                        </div>
                        <div class="productsetcontent" style="padding: 0.5rem;">
                            <h4 style="font-size: 14px;text-transform: capitalize; font-weight: 600; margin: 0.5rem 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                ${product.name}
                            </h4>
                             ${shouldShowPosPricingFields() ? `<h5 class="text-dark" style="text-transform: capitalize; ">${product.unit || ''}</h5>` : ''}
                            <h1 class="d-none">${product.categoryId || 0}</h1>
                            ${shouldShowPosPricingFields() ? `<h6>${displayPrice}</h6>` : ''}
                        </div>
                        <div class="productsetbtn">
                            <button class="btn btn-added" ${addButtonDisabled}>+ Add</button>
                        </div>
                    </div>
                </div>
            `;
                    });
                }

                $productCatalogContainer.html('<div class="product-catalog-track">' + productsHtml + '</div>');
                window.refreshProductAvailabilityUI();
                applyRenewalPrefillIfNeeded();
            }

            $productTypeFilter.on('change', function() {
                const selectedType = String($(this).val() || '0');
                if (selectedType !== '1') {
                    $productLocationFilter.val('');
                }
                updateCatalogSearchPlaceholder();
                loadCatalogProducts();
                applyEntryTypeModeUi();
            });

            $productLocationFilter.on('change', function() {
                loadCatalogProducts();
            });

            $productCatalogSearch.on('input', function() {
                clearTimeout(catalogSearchDebounceTimer);
                catalogSearchDebounceTimer = setTimeout(function() {
                    loadCatalogProducts();
                }, 250);
            });

            $(document).on('input', '#packageProductSearch', function() {
                const searchTerm = ($(this).val() || '').trim();
                if (!searchTerm) {
                    loadPackageProducts();
                    return;
                }

                $.ajax({
                    url: "/api/getProductsByCategory/0",
                    type: "GET",
                    dataType: "json",
                    data: {
                        search: searchTerm,
                        is_plan: 0,
                        entry_type: 'package',
                        selectedSubAdminId: selectedSubAdminId
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        const currencySymbol = response.currency_symbol || 'Rs.';
                        const currencyPosition = response.currency_position || 'left';
                        const products = response && response.status && Array.isArray(response.data) ? response.data.filter(function(product) {
                            return Number(product.is_plan || 0) === 0;
                        }) : [];
                        renderPackageProducts(products, currencySymbol, currencyPosition);
                    },
                    error: function() {
                        renderPackageProducts([], 'Rs.', 'left');
                    }
                });
            });

            $(document).on('click', '#packageSearchResults .productset, #packageSearchResults .btn-added', function() {
                const product = $(this).closest('.productset').data('product') || $(this).data('product');
                if (!product) return;
                if (!Array.isArray(product.available_serial_numbers) || product.available_serial_numbers.length === 0) {
                    product.available_serial_numbers = getSerialNumbersFromProduct(product);
                }
                addProductToCart(product);
                $('#packageSearchResults').hide().empty();
                $('#packageProductSearch').val('');
            });

            updateCatalogSearchPlaceholder();
            loadCatalogProducts();

            // Initialize with empty state
            // startConnectedDeviceScannerSync();
            updateTotalItems();
        });
        // Custom matcher: search customer by name, username, or phone
        function customerMatcher(params, data) {
            if ($.trim(params.term) === '') return data;
            if (typeof data.text === 'undefined') return null;

            var term = params.term.toLowerCase();
            var $option = $(data.element);
            var name     = (data.text || '').toLowerCase();
            var username = ($option.data('username') || '').toLowerCase();
            var phone    = String($option.data('phone') || '').toLowerCase();

            if (name.indexOf(term) > -1 || username.indexOf(term) > -1 || phone.indexOf(term) > -1) {
                return data;
            }
            return null;
        }

        $(".select2").each(function() {
            if (this.id === "customer_name") {
                $(this).select2({
                    tags: true,
                    matcher: customerMatcher,
                    placeholder: "Select Customer"
                });
            } else {
                $(this).select2({
                    tags: this.id === "customer_name"
                });
            }
        });
        // $(document).ready(function() {
        $('#customer_name').on('change', function() {
            var phone = $(this).find(':selected').data('phone');
            var username = $(this).find(':selected').data('username');
            var address = $(this).find(':selected').data('address');
            $('#customer_phone').val(normalizeCustomerPhone(phone));
            $('#customer_username').val(username || '');
            $('#customer_address').val(address || '');
        });
        // });
        $(document).ready(function() {
            const $searchInput = $('#customerSearch1');
            const $resultBox = $('#searchResults1');
            const addBankModalElement = document.getElementById('addBankModal');
            const addBankModal = addBankModalElement ? new bootstrap.Modal(addBankModalElement) : null;

            @if ($showNewBillModal)
                const newBillTypeModalElement = document.getElementById('newBillTypeModal');
                if (newBillTypeModalElement) {
                    const newBillTypeModal = new bootstrap.Modal(newBillTypeModalElement, {
                        backdrop: 'static',
                        keyboard: false
                    });
                    newBillTypeModal.show();
                }
            @endif

            $('#openAddBankModal').on('click', function() {
                resetPosAddBankForm();
                if (addBankModal) {
                    addBankModal.show();
                }
            });

            $('#addBankForm').on('submit', function(e) {
                e.preventDefault();

                $('#addBankForm .text-danger').text('');

                const formData = new FormData(this);
                if (selectedSubAdminId && selectedSubAdminId !== "null" && selectedSubAdminId !==
                    "undefined") {
                    formData.append('selectedSubAdminId', selectedSubAdminId);
                }

                const saveButton = $('#saveBankBtn');
                saveButton.prop('disabled', true).text('Saving...');

                $.ajax({
                    url: '/api/banks',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        upsertPosBankOption(response.data || null);
                        $(".error_bank").text("");

                        if (addBankModal) {
                            addBankModal.hide();
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message || 'Bank added successfully.',
                            confirmButtonText: 'OK'
                        });
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors || {};

                        $('#addBankNameError').text(errors.bank_name ? errors.bank_name[0] : '');
                        $('#addAccountNumberError').text(errors.account_number ? errors
                            .account_number[0] : '');
                        $('#addIfscCodeError').text(errors.ifsc_code ? errors.ifsc_code[0] : '');
                        $('#addBranchNameError').text(errors.branch_name ? errors.branch_name[0] :
                            '');
                        $('#addOpeningBalanceError').text(errors.opening_balance ? errors
                            .opening_balance[0] : '');
                        $('#addBankStatusError').text(errors.status ? errors.status[0] : '');

                        if (!Object.keys(errors).length) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Failed to add bank.',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    complete: function() {
                        saveButton.prop('disabled', false).text('Save Bank');
                    }
                });
            });

            $searchInput.on('input', function() {
                const query = $(this).val().trim();

                if (query.length < 1) {
                    $resultBox.hide();
                    return;
                }

                $.ajax({
                    url: `/search-users`,
                    method: 'GET',
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        query: query,
                        entry_type: String($('#order_entry_type').val() || 'material').trim()
                    },
                    dataType: 'json',
                    success: function(data) {
                        $resultBox.empty();

                        let hasResults = false;

                        // Users section
                        // (add user search results here if needed)

                        // Products section
                        if (data.products && data.products.length > 0) {
                            hasResults = true;
                            $resultBox.append(
                                `<div class="list-group-item fw-bold mt-2 d-flex justify-content-between align-items-center">
            <span>Products</span>
            <button type="button" class="btn-close close-search-result"></button>
        </div>`);
                            data.products.forEach(product => {
                                // In the search AJAX success handler, update the product button:
                                $resultBox.append(`
                                <div class="list-group-item d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <img src="${product.image}" alt="Product Image" class="rounded me-2" style="width:30px; height:30px; object-fit: cover;">
                                        <div>
                                            <strong>${product.name ?? 'N/A'}</strong><br>
                                            <small>Price: ${product.price_formatted ?? product.price ?? 'N/A'}</small>
                                            ${product.gst_option === 'with_gst' ?
                                                `<br><small style="color: green;">With GST</small>` :
                                                `<br><small style="color: gray;">Without GST</small>`
                                            }
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-primary add-product"
                                        data-id="${product.id}"
                                        data-name="${product.name}"
                                        data-price="${product.price}"
                                        data-image="${product.image}"
                                        data-stock="${product.quantity ?? product.stock ?? product.current_stock ?? product.available_qty ?? 0}"
                                        data-is-plan="${product.is_plan ?? 0}"
                                        data-plan-duration-days="${product.plan_duration_days ?? 0}"
                                        data-start-date="${normalizeDateInputValue(product.start_date)}"
                                        data-end-date="${normalizeDateInputValue(product.end_date)}"
                                        data-category="${product.category_id ?? 0}"
                                        data-gst-option="${product.gst_option || 'without_gst'}"
                                        data-product-gst='${product.product_gst || ''}'
                                        data-available-serials='${JSON.stringify(product.available_serial_numbers || []).replace(/'/g, "&#39;")}'>+ Add</button>
                                </div>
                            `);
                            });
                        }

                        // Orders section
                        // (add orders section if needed)

                        if (!hasResults) {
                            $resultBox.html(
                                '<div class="list-group-item">No results found</div>');
                        }

                        $resultBox.show();
                    },
                    error: function(xhr, status, error) {

                        $resultBox.hide();
                    }
                });
            });

                $(document).on('click', '.close-search-result', function () {
                    $resultBox.hide().empty();
                });

            $(document).on("click", ".add-product", async function() {
                const $btn = $(this);
                const productIdNum = $btn.data("id");
                let productGst = $btn.data("product-gst") || null;

                if (productGst && productGst !== "null" && typeof productGst === 'string' && productGst
                    .startsWith('[')) {
                    try {
                        productGst = JSON.parse(productGst);
                    } catch (e) {
                        // console.error("Error parsing GST data:", e);
                    }
                }

                const productData = {
                    id: productIdNum,
                    name: $btn.data("name"),
                    price: parseFloat($btn.data("price")) || 0,
                    image: $btn.data("image"),
                    quantity: parseQuantityValue($btn.data("stock")),
                    is_plan: String($btn.data("is-plan") ?? 0),
                    plan_duration_days: getPackageDurationDays($btn.data("plan-duration-days")),
                    start_date: normalizeDateInputValue($btn.data("start-date")),
                    end_date: normalizeDateInputValue($btn.data("end-date")),
                    category_id: $btn.data("category"),
                    gst_option: $btn.data("gst-option") || "without_gst",
                    product_gst: productGst,
                    available_serial_numbers: Array.isArray($btn.data("available-serials")) ? $btn.data("available-serials") : getSerialNumbersFromProduct({
                        serial_no: $btn.data("serial-no")
                    })
                };

                await addProductToCart(productData);
            });

            function syncQuotationMode(isChecked) {
                $('#quotation_status').val(isChecked ? 'quotation' : 'sales');
                updatePosPageTitle(isChecked);

                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('sale_type', isChecked ? 'quotation' : 'sales');
                window.history.replaceState({}, '', currentUrl.toString());

                if (isChecked) {
                    $('#paymentSection').hide();
                    $("input[name='payment_method']").prop('checked', false);
                    $('.paymentmethod').removeClass('active');
                    if (typeof window.resetPosPaymentUi === "function") {
                        window.resetPosPaymentUi();
                    } else {
                        $('#posPendingDateBox, #posPaidTypeBox, #posPaidAmountFields, #cashOnlineBox, #bankSelectionBox').hide();
                    }
                    $('.setvaluecash').hide();
                } else {
                    $('#paymentSection').show();
                    $('.setvaluecash').show();
                    if (typeof window.refreshPosPaymentUi === "function") {
                        window.refreshPosPaymentUi(true);
                    }
                }

                window.refreshProductAvailabilityUI();
                applyEntryTypeModeUi();
            }

            syncQuotationMode(new URLSearchParams(window.location.search).get('sale_type') === 'quotation');
            // Optional: Hide dropdown on outside click
            $(document).on('click', function(e) {
                if (!$(e.target).closest($searchInput).length && !$(e.target).closest($resultBox).length) {
                    $resultBox.hide();
                }
            });
        });
    </script>
@endpush
