@php
    $initialResolvedSalesEntryType = $sales->entry_type;
    if (!in_array($initialResolvedSalesEntryType, ['material', 'package'], true)) {
        $initialResolvedSalesEntryType = $sales->order_items->count() > 0 &&
            $sales->order_items->every(fn($item) => (int) ($item->product->is_plan ?? 0) === 1)
            ? 'package'
            : 'material';
    }
    $initialIsSalesQuotation = ($sales->quotation_status ?? 'sales') === 'quotation';
    $initialEditPageTitle = $initialIsSalesQuotation
        ? 'Edit Quotation'
        : ($initialResolvedSalesEntryType === 'package' ? 'Edit Subscription' : 'Edit Material Out');
@endphp

@extends('layout.app')

@section('title', $initialEditPageTitle)

@section('content')
    @php
        $resolvedSalesEntryType = $sales->entry_type;
        if (!in_array($resolvedSalesEntryType, ['material', 'package'], true)) {
            $resolvedSalesEntryType = $sales->order_items->count() > 0 &&
                $sales->order_items->every(fn($item) => (int) ($item->product->is_plan ?? 0) === 1)
                ? 'package'
                : 'material';
        }
        $isSalesQuotation = ($sales->quotation_status ?? 'sales') === 'quotation';
        $editPageTitle = $isSalesQuotation ? 'Edit Quotation' : ($resolvedSalesEntryType === 'package' ? 'Edit Subscription' : 'Edit Material Out');
        $lockedEditProductType = $resolvedSalesEntryType === 'package' ? 'all' : '0';
        $productEntityLabel = $resolvedSalesEntryType === 'package' ? 'Subscription' : 'Material';
        $salesListRouteParams = $resolvedSalesEntryType === 'package' ? ['entry_type' => 'package'] : [];
        $orderNumberLabel = $resolvedSalesEntryType === 'package' ? 'Subscription No' : 'Material Out No';
    @endphp
    <style>
        .d-none {
            display: none !important;
        }

        /* Fix for labour items select */
        .select2-labour+.select2-container,
        .product-select+.select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            height: 38px;
            padding-top: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .img-flag {
            vertical-align: middle;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px !important;
        }

        .material-selection-row {
            display: flex;
            align-items: stretch;
            gap: 10px;
            width: 100%;
        }

        .material-selection-row .material-type-col {
            flex: 0 0 205px;
            min-width: 180px;
        }

        .material-selection-row .material-product-col {
            flex: 1 1 auto;
            min-width: 0;
        }

        .material-selection-row .material-product-col .input-groupicon {
            width: 100%;
        }

        .gst-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        .gst-badge.with {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            width: fit-content;
        }

        .gst-badge.without {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #e9ecef;
            width: fit-content;
        }

        .product-gst-details {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 8px;
            margin-top: 5px;
            font-size: 12px;
        }

        .product-gst-details small {
            display: block;
            line-height: 1.4;
        }

        .package-date-container {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            min-width: 250px;
        }

        .package-date-container > div {
            flex: 1;
            min-width: 0;
        }

        .package-date-container label {
            font-size: 12px;
            margin-bottom: 3px;
            display: block;
        }

        .bank-label-row {
            display: flex;
            align-items: center;
            /* justify-content: space-between; */
            gap: 8px;
            margin-bottom: 8px;
        }

        .bank-add-btn {
            border: 1px solid #ff9f43;
            background: #fff7ed;
            color: #ff9f43;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
        }

        .bank-add-btn:hover {
            background: #ff9f43;
            color: #fff;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1px;
        }

        .page-header .page-title {
            display: flex;
            align-items: center;
        }

        .page-header .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 0;
        }

        .gst-header {
            display: flex;
            align-items: center;
            margin-bottom: 0 !important;
        }

        .gst-header .d-flex {
            display: flex;
            align-items: center;

        }

        .custom-radio-label {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 0;
        }

        .form-check-input {
            margin-top: 0;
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
            height: 28px;
            margin-left: 6px;
        }

        .pos-back-btn:hover {
            background: #ff9f43;
            color: #fff;
        }

        .pos-back-btn i {
            font-size: 12px;
            line-height: 1;
        }

        .edit-form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .edit-form-actions .btn-submit,
        .edit-form-actions .btn-cancel {
            min-width: 120px;
            justify-content: center;
        }

        #payment_inline_fields_col {
            display: none;
        }

        #payment_details_row {
            row-gap: 0;
        }

        @media (max-width: 767.98px) {
            .page-header {
                /* flex-wrap: wrap; */
                align-items: flex-start;
                /* gap: 10px; */
            }

            .material-selection-row {
                flex-direction: column;
                gap: 8px;
            }

            .material-selection-row .material-type-col {
                flex: 1 1 auto;
                min-width: 0;
            }

            .page-header .form-check {
                margin-left: 0 !important;
            }

            .gst-header {
                width: 100%;
                flex-wrap: wrap;
                gap: 10px;
            }

            .gst-header .d-flex {
                flex-wrap: wrap;
                row-gap: 8px;
            }

            .custom-radio-label {
                white-space: nowrap;
            }

            .pos-back-btn {
                margin-left: auto;
                min-width: 70px;
                justify-content: center;
            }

            #paid_type_col,
            #bank_container,
            #cash_amount_col,
            #online_amount_col,
            #pending_amount_col {
                flex: 0 0 50%;
                max-width: 50%;
            }

            #payment_method_col {
                flex: 0 0 100%;
                max-width: 100%;
            }

            #payment_inline_fields_col {
                flex: 0 0 100%;
                max-width: 100%;
            }

            #payment_method_col .select2-container {
                width: 100% !important;
            }

            #payment_details_row {
                row-gap: 0;
            }

            #bank_container .bank-label-row {
                flex-wrap: nowrap;
                justify-content: space-between;
                align-items: center;
                gap: 6px;
            }

            #bank_container .bank-add-btn {
                padding: 3px 8px;
                font-size: 11px;
                white-space: nowrap;
            }

            .edit-form-actions .btn-submit,
            .edit-form-actions .btn-cancel {
                flex: 1 1 100%;
                width: 100%;
                margin-right: 0 !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1024px) {
            .edit-form-actions .btn-submit,
            .edit-form-actions .btn-cancel {
                flex: 1 1 calc(50% - 5px);
                min-width: 0;
            }
        }

        @media (max-width: 991.98px) {
            .table-responsive {
                overflow-x: visible;
            }

            .table-responsive .table thead {
                display: none;
            }

            .table-responsive .table,
            .table-responsive .table tbody,
            .table-responsive .table tr,
            .table-responsive .table td {
                display: block;
                width: 100%;
            }

            #product-table-body {
                display: flex;
                flex-direction: column;
                gap: 14px;
            }

            #product-table-body tr[data-product-id] {
                position: relative;
                padding: 14px 14px 12px;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                background: #fff;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            }

            #product-table-body tr[data-product-id]>td {
                border: 0;
                padding: 0;
            }

            #product-table-body tr[data-product-id]>td:first-child {
                display: none;
            }

            #product-table-body tr[data-product-id]>td:nth-child(2) {
                display: grid;
                grid-template-columns: 56px minmax(0, 1fr);
                gap: 12px;
                align-items: start;
                padding-right: 36px;
                margin-bottom: 12px;
            }

            #product-table-body tr[data-product-id]>td:nth-child(2) .product-img {
                display: block;
                width: 56px;
                height: 56px;
                border-radius: 10px;
                overflow: hidden;
                background: #f8fafc;
            }

            #product-table-body tr[data-product-id]>td:nth-child(2) .product-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            #product-table-body tr[data-product-id]>td:nth-child(2)>a:last-of-type {
                display: block;
                color: #111827;
                font-weight: 600;
                line-height: 1.35;
                margin-bottom: 4px;
                word-break: break-word;
            }

            #product-table-body tr[data-product-id]>td:nth-child(2) .gst-badge {
                margin-left: 0;
                margin-top: 2px;
            }

            #product-table-body tr[data-product-id]>td:not(:first-child):not(:nth-child(2)):not(:last-child) {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 12px;
                padding: 8px 0;
            }

            #product-table-body tr[data-product-id]>td:not(:first-child):not(:nth-child(2)):not(:last-child)::before {
                content: attr(data-label);
                flex: 0 0 96px;
                color: #6b7280;
                font-size: 12px;
                font-weight: 600;
                line-height: 1.4;
            }

            #product-table-body tr[data-product-id]>td[data-label="GST Details"] {
                align-items: flex-start;
            }

            #product-table-body tr[data-product-id]>td[data-label="GST Details"] .product-gst-details,
            #product-table-body tr[data-product-id]>td[data-label="GST Details"] .text-muted {
                flex: 1 1 auto;
                text-align: right;
            }

            #product-table-body tr[data-product-id]>td[data-label="Total"] .total-amount {
                flex: 1 1 auto;
                text-align: right;
            }

            #product-table-body tr[data-product-id] input.form-control {
                width: 140px !important;
                max-width: 100%;
                margin-left: auto;
                text-align: right;
            }

            #product-table-body tr[data-product-id]>td:last-child {
                position: absolute;
                top: 12px;
                right: 12px;
                width: auto;
                display: block;
            }

            #product-table-body tr[data-product-id]>td:last-child .delete-set {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 26px;
                height: 26px;
            }

            .package-date-container {
                flex-direction: column;
                min-width: 0 !important;
                gap: 10px !important;
            }

            .package-date-container > div {
                width: 100%;
                text-align: right;
            }

            .package-date-container label {
                text-align: right;
            }
        }
    </style>
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 id="editOrderPageTitle">{{ $editPageTitle }}</h4>
            </div>
            <input type="hidden" id="quotation_status" value="{{ $sales->quotation_status ?? 'sales' }}">
            @php
                $user = auth()->user();
            @endphp
            @php
                $subAdminId = session('selectedSubAdminId');
                $role = Auth::user()->role;
            @endphp
            {{-- <div class="gst-header mb-4" style="display: flex; align-items: center; justify-content: space-between;">
                <div class="d-flex" id="editSalesGstOptions">
                    <label class="custom-radio-label" style="margin-right: 1rem;">
                        <input type="radio" name="gst_option" id="without_gst" value="without_gst"
                            {{ $sales->gst_option === 'without_gst' ? 'checked' : '' }} />
                        Without GST
                    </label>

                    <label class="custom-radio-label">
                        <input type="radio" name="gst_option" id="with_gst" value="with_gst"
                            {{ $sales->gst_option === 'with_gst' ? 'checked' : '' }} />
                        With GST
                    </label>
                </div>
                <a href="{{ route('sales.list', $salesListRouteParams) }}" class="pos-back-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>
            </div> --}}
            <div class="gst-header mb-4" style="display: flex; align-items: center; justify-content: space-between;">
    <div class="d-flex" id="editSalesGstOptions" style="{{ (in_array($resolvedSalesEntryType, ['material', 'package'], true) && !($resolvedSalesEntryType === 'material' && (($sales->party_type ?? 'customer') === 'staff'))) ? '' : 'display: none !important;' }}">
        <label class="custom-radio-label" style="margin-right: 1rem;">
            <input type="radio" name="gst_option" id="without_gst" value="without_gst"
                {{ $resolvedSalesEntryType === 'package' ? '' : ($sales->gst_option === 'without_gst' ? 'checked' : '') }} />
            Without GST
        </label>

        <label class="custom-radio-label">
            <input type="radio" name="gst_option" id="with_gst" value="with_gst"
                {{ $resolvedSalesEntryType === 'package' ? 'checked' : ($sales->gst_option === 'with_gst' ? 'checked' : '') }} />
            With GST
        </label>
    </div>
    <a href="{{ route('sales.list', array_merge($salesListRouteParams, ['entry_type' => $resolvedSalesEntryType])) }}" class="pos-back-btn">
        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>
        </div>




        <div class="card">
            <div class="card-body">
                <div class="row">
                    @php
                        $activePayments = $sales->payments->filter(function ($payment) {
                            return (int) ($payment->isDeleted ?? 0) === 0;
                        });

                        $prefillOrderTotal = max(0, (float) ($sales->total_amount ?? 0));
                        $prefillRemainingAmount = max(0, (float) ($sales->remaining_amount ?? 0));
                        $prefillTotalPaidFromPayments = (float) $activePayments->sum(function ($payment) {
                            return (float) ($payment->payment_amount ?? 0);
                        });
                        $prefillTotalPaid = $prefillTotalPaidFromPayments > 0
                            ? min($prefillOrderTotal, $prefillTotalPaidFromPayments)
                            : max(0, $prefillOrderTotal - $prefillRemainingAmount);
                        $prefillCashAmount = (float) $activePayments->sum(function ($payment) {
                            return (float) ($payment->cash_amount ?? 0);
                        });
                        $prefillOnlineAmount = (float) $activePayments->sum(function ($payment) {
                            $method = strtolower((string) ($payment->payment_method ?? ''));
                            if ($method === 'cash') {
                                return 0;
                            }

                            $upiAmount = (float) ($payment->upi_amount ?? 0);
                            return $upiAmount > 0 ? $upiAmount : (float) ($payment->payment_amount ?? 0);
                        });
                        $prefillBankId = optional($activePayments->first(function ($payment) {
                            return !empty($payment->bank_id);
                        }))->bank_id;

                        $prefillPaymentMethod = strtolower((string) ($sales->payment_method ?? 'pending'));
                        $prefillPaymentMethod = match ($prefillPaymentMethod) {
                            'cash_online', 'cash+bank', 'cash_bank', 'cash + bank', 'cash + online' => 'cash+online',
                            'debit card', 'upi', 'debit', 'scan' => 'online',
                            default => $prefillPaymentMethod,
                        };

                        if ($prefillCashAmount > 0 && $prefillOnlineAmount > 0) {
                            $prefillPaymentMethod = 'cash+online';
                        } elseif ($prefillOnlineAmount > 0 || !empty($prefillBankId)) {
                            $prefillPaymentMethod = 'online';
                        } elseif ($prefillCashAmount > 0) {
                            $prefillPaymentMethod = 'cash';
                        } elseif ($prefillTotalPaid <= 0) {
                            $prefillPaymentMethod = 'pending';
                        }

                        if ($prefillPaymentMethod === 'cash' && $prefillCashAmount <= 0) {
                            $prefillCashAmount = $prefillTotalPaid;
                        }

                        if (in_array($prefillPaymentMethod, ['online', 'debit', 'scan'], true) && $prefillOnlineAmount <= 0) {
                            $prefillOnlineAmount = $prefillTotalPaid;
                        }

                        if ($prefillPaymentMethod === 'cash+online' && $prefillCashAmount <= 0 && $prefillOnlineAmount <= 0) {
                            $prefillOnlineAmount = $prefillTotalPaid;
                        }

                        $recordedPaymentMethod = $prefillPaymentMethod;
                        $prefillPendingAmount = $prefillRemainingAmount > 0
                            ? min($prefillOrderTotal, $prefillRemainingAmount)
                            : max(0, $prefillOrderTotal - $prefillTotalPaid);
                        $prefillPaidType = $prefillPendingAmount > 0 ? '' : 'full';
                        $prefillPaymentStatus = $prefillPendingAmount <= 0 && $prefillTotalPaid > 0
                            ? 'completed'
                            : ($prefillTotalPaid > 0 ? 'partially' : 'pending');
                        $recordedPaymentType = $prefillPaymentStatus === 'completed'
                            ? 'Fully'
                            : ($prefillPaymentStatus === 'partially' ? 'Partially' : 'Pending');
                        $recordedPaymentMethodLabel = match ($recordedPaymentMethod) {
                            'cash+online' => 'Cash + Online',
                            'online' => 'Online',
                            'cash' => 'Cash',
                            default => 'Pending',
                        };
                        $showRecordedPaymentDetails = $prefillPaymentStatus === 'partially' && $prefillTotalPaid > 0;

                        if ($prefillPendingAmount > 0 && $prefillTotalPaid <= 0) {
                            $prefillPaymentMethod = 'pending';
                        }

                        $displayCashAmount = $prefillPendingAmount > 0 ? 0 : $prefillCashAmount;
                        $displayOnlineAmount = $prefillPendingAmount > 0 ? 0 : $prefillOnlineAmount;
                        $prefillPendingDate = !empty($sales->next_pending_date)
                            ? \Carbon\Carbon::parse($sales->next_pending_date)->format('Y-m-d')
                            : '';
                    @endphp
                    <div class="col-lg-3 col-sm-6 col-6 edit-customer-field">
                        <input type="hidden" name="update_selse_id" id="update_selse_id" value="{{ $update_id }}">
                        <input type="hidden" name="entry_type" id="order_entry_type_edit" value="{{ $resolvedSalesEntryType }}">
                        <div class="form-group">
                            <label>Customer</label>
                            <select name="customer_id" id="customer_id" class="form-control select2">
                                <option value="">Select Customer</option>
                                @foreach ($usernames as $user)
                                    <option value="{{ $user->id }}" data-phone="{{ $user->phone }}"
                                        data-username="{{ $user->username }}"
                                        data-address="{{ optional($user->userDetail)->address }}"
                                        {{ $sales->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6 edit-customer-field">
                        <div class="form-group">
                            <label>Customer Number</label>
                            <div class="input-groupicon">
                                <input type="tel" id="customer_phone" class="form-control" placeholder="Customer number"
                                    name="customer_phone" value="{{ $sales->user->phone ?? '' }}"
                                    inputmode="numeric" maxlength="10" pattern="[0-9]{10}">
                                <span class="error_customerphone text-danger"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6 edit-customer-field">
                        <div class="form-group">
                            <label>Customer Username</label>
                            <div class="input-groupicon">
                                <input type="text" id="customer_username" class="form-control"
                                    placeholder="Customer username" name="customer_username"
                                    value="{{ $sales->user->username ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6 edit-customer-field">
                        <div class="form-group">
                            <label>Customer Address</label>
                            <div class="input-groupicon">
                                <input type="text" id="customer_address" class="form-control"
                                    placeholder="Customer address" name="customer_address"
                                    value="{{ optional($sales->user->userDetail)->address ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6 edit-order-date-field">
                        <div class="form-group">
                            <label>Created Date</label>
                            <div class="input-groupicon">
                                <input type="hidden" id="order_date" name="order_date"
                                    value="{{ \Carbon\Carbon::parse($sales->created_at)->format('Y-m-d') }}">
                                <input type="text" class="datetimepicker form-control" id="order_date_display"
                                    value="{{ \Carbon\Carbon::parse($sales->created_at)->format('d/m/Y') }}"
                                    autocomplete="off" placeholder="DD/MM/YYYY">
                                <a class="addonset">
                                    <img src="{{ env('ImagePath') . 'admin/assets/img/icons/calendars.svg' }}" alt="Calendar">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6">
                        <div class="form-group">
                            <label>{{ $orderNumberLabel }}</label>
                            <div class="input-groupicon">
                                <input type="text" id="order_number" class="form-control" placeholder="Order number"
                                    name="order_number" value="{{ $sales->order_number ?? '' }}">
                                <span class="text-danger" id="order_number_error" style="display:none;"></span>
                            </div>
                        </div>
                    </div>
                    @if (auth()->user()->role !== 'staff')
                        <div class="col-lg-3 col-sm-6 col-6" id="editStaffField">
                            <div class="form-group">
                                <label>Staff</label>
                                <select name="staff_id" id="staff_id" class="form-control">
                                    <option value="">Select Staff</option>
                                    @foreach ($staffs as $staff)
                                        <option value="{{ $staff->id }}"
                                            {{ (int) ($sales->staff_id ?? 0) === (int) $staff->id ? 'selected' : '' }}>
                                            {{ $staff->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @else
                        <input type="hidden" id="staff_id" name="staff_id"
                            value="{{ (int) ($sales->staff_id ?? 0) > 0 ? $sales->staff_id : auth()->id() }}">
                    @endif
                    <div class="col-lg-6 col-sm-12 col-12" id="editPackageDateSection" style="display:none;">
                        <div class="form-group">
                            <div id="editPackageDateSectionContent"></div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-sm-12 col-12 ">
                        <div class="form-group ">
                            <label>{{ $productEntityLabel }} Name </label>
                            <div class="material-selection-row">
                                <div class="material-type-col d-none">
                                    <div class="mb-0">
                                        <select id="productTypeFilterEdit" class="form-control form-select ">
                                            @if ($lockedEditProductType === 'all')
                                                <option value="all" selected>All Products</option>
                                            @else
                                                <option value="0" selected>Material</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="material-type-col" id="editPartyTypeSelectorWrap" style="display:none;">
                                    <div class="mb-0 col-12">
                                        <select id="editPartyTypeSelector" class="form-control form-select">
                                            <option value="customer" {{ ($sales->party_type ?? 'customer') !== 'staff' ? 'selected' : '' }}>Select Customer</option>
                                            <option value="staff" {{ ($sales->party_type ?? '') === 'staff' ? 'selected' : '' }}>Select Staff</option>
                                        </select>
                                    </div>
                                </div>
                                @php
                                    $selectedProductIds = old(
                                        'product_id',
                                        $sales->order_items->pluck('product_id')->toArray(),
                                    );
                                    $selectedProductIds = array_map('strval', $selectedProductIds);

                                    $packageLocationOptions = collect($products ?? [])
                                        ->pluck('located_in')
                                        ->filter(fn($value) => filled($value))
                                        ->map(fn($value) => trim((string) $value))
                                        ->filter()
                                        ->unique(fn($value) => strtolower($value))
                                        ->values();

                                    $selectedPackageLocation = old('product_location_filter', '');
                                @endphp
                                <div class="material-type-col" id="productLocationFilterEditWrap" style="display: none;">
                                    <div class="mb-0 col-12">
                                        {{-- <label>Location</label> --}}
                                        <select id="productLocationFilterEdit" class="form-control form-select">
                                            <option value="" {{ $selectedPackageLocation === '' ? 'selected' : '' }}>All Category</option>
                                            @foreach ($packageLocationOptions as $locationOption)
                                                <option value="{{ strtolower($locationOption) }}"
                                                    {{ $selectedPackageLocation === strtolower($locationOption) ? 'selected' : '' }}>
                                                    {{ ucfirst($locationOption) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="material-product-col">
                                    <div class="input-groupicon">
                                        <select name="product_id[]" class="form-control product-select" multiple="multiple" style="width: 100%;">
                                    @php
                                        $user = auth()->user();
                                        $branchIdToUse = $user->role === 'staff' ? $user->branch_id : $user->id;
                                        $settings = \DB::table('settings')->where('branch_id', $branchIdToUse)->first();
                                        $currencySymbol = $settings->currency_symbol ?? '₹';
                                        $currencyPosition = $settings->currency_position ?? 'left';
                                    @endphp

                                    @foreach ($products as $product)
                                        @php
                                            $images = json_decode($product->images ?? '', true);
                                            $imageUrl =
                                                !empty($images) && isset($images[0])
                                                    ? env('ImagePath') . 'storage/' . $images[0]
                                                    : env('ImagePath') . '/admin/assets/img/product/noimage.png';
                                            $priceFormatted = number_format($product->price, 2);
                                            $displayPrice =
                                                $currencyPosition === 'right'
                                                    ? $priceFormatted . ' ' . $currencySymbol
                                                    : $currencySymbol . $priceFormatted;

                                            // Get product GST info
                                            $gstOption = $product->gst_option ?? 'without_gst';
                                            $gstDetails = null;
                                            if ($gstOption === 'with_gst' && $product->product_gst) {
                                                try {
                                                    $gstDetails = json_decode($product->product_gst, true);
                                                } catch (\Exception $e) {
                                                    $gstDetails = null;
                                                }
                                            }
                                        @endphp

                                     @php
                                        $optionSerialRaw = $product->serial_no ?? '';
                                        if (is_array($optionSerialRaw)) {
                                            $optionSerialNo = implode(',', array_filter(array_map('trim', $optionSerialRaw)));
                                        } elseif (is_string($optionSerialRaw) && str_starts_with(trim($optionSerialRaw), '[')) {
                                            $decodedOptionSerial = json_decode($optionSerialRaw, true);
                                            $optionSerialNo = is_array($decodedOptionSerial)
                                                ? implode(',', array_filter(array_map('trim', $decodedOptionSerial)))
                                                : trim($optionSerialRaw);
                                        } else {
                                            $optionSerialNo = trim((string) $optionSerialRaw);
                                        }
                                    @endphp
                                     <option value="{{ $product->id }}" data-image="{{ $imageUrl }}"
    data-price="{{ $product->price }}" data-name="{{ $product->name }}"
    data-unit="{{ $product->unit->unit_name ?? 'N/A' }}"
    data-gst-option="{{ $gstOption }}"
    data-product-gst="{{ $product->product_gst ?? '[]' }}"
    data-is-plan="{{ (int) ($product->is_plan ?? 0) }}"
    data-plan-duration-days="{{ (int) ($product->plan_duration_days ?? 0) }}"
    data-start-date="{{ !empty($product->start_date) ? \Carbon\Carbon::parse($product->start_date)->format('Y-m-d') : '' }}"
    data-end-date="{{ !empty($product->end_date) ? \Carbon\Carbon::parse($product->end_date)->format('Y-m-d') : '' }}"
    data-discount="{{ $product->discount ?? 0 }}"
    data-located-in="{{ strtolower(trim((string) ($product->located_in ?? ''))) }}"
    data-stock="{{ $product->quantity ?? 999999 }}"
    data-serial-no="{{ $optionSerialNo }}"
    {{ in_array((string) $product->id, $selectedProductIds) ? 'selected' : '' }}>
                                            {{ $product->name }} - {{ $displayPrice }}
                                            @if ($gstOption === 'with_gst')
                                                (With GST)
                                            @else
                                                (Without GST)
                                            @endif
                                        </option>
                                    @endforeach
                                        </select>
                                        <div class="addonset">
                                            <img src="{{ env('ImagePath') . 'admin/assets/img/icons/scanner.svg' }}"
                                                alt="img">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ $productEntityLabel }} Name</th>
                                    <th>Unit</th>
                                    <th>QTY</th>
                                    <th class="material-mode-hide-column">Price</th>
                                    <th class="package-date-column-header">Package Date</th>
                                    <th class="material-mode-hide-column">Discount %</th>
                                    <th class="gst-details-column">GST Details</th>
                                    <th class="material-mode-hide-column">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body">
                                @php
                                    $currencySymbol = $settings->currency_symbol ?? '₹';
                                    $currencyPosition = $settings->currency_position ?? 'left';
                                @endphp

                                @forelse ($sales->order_items as $index => $item)
                                    @php
                                        $product = $item->product;
                                        $gstOption = $product->gst_option ?? 'without_gst';

                                        // Get GST details from order_item, not from product
                                        $gstDetails = null;
                                        $productGstTotal = $item->product_gst_total ?? 0;

                                        if (!empty($item->product_gst_details)) {
                                            if (is_array($item->product_gst_details)) {
                                                $gstDetails = $item->product_gst_details;
                                            } else {
                                                try {
                                                    $gstDetails = json_decode($item->product_gst_details, true);
                                                    // Handle double-encoded JSON payloads.
                                                    if (is_string($gstDetails)) {
                                                        $gstDetails = json_decode($gstDetails, true);
                                                    }
                                                } catch (\Exception $e) {
                                                    $gstDetails = null;
                                                }
                                            }
                                        }

                                        // Handle single GST object shape.
                                        if (is_array($gstDetails) && isset($gstDetails['tax_name'])) {
                                            $gstDetails = [$gstDetails];
                                        }

                                        // Fallback to product GST if order_item doesn't have details
if (
    empty($gstDetails) &&
    $gstOption === 'with_gst' &&
    !empty($product->product_gst)
) {
    if (is_array($product->product_gst)) {
        $gstDetails = $product->product_gst;
    } else {
        try {
            $gstDetails = json_decode($product->product_gst, true);
        } catch (\Exception $e) {
            $gstDetails = null;
        }
    }
}

// Calculate base total
$baseTotal = $item->price * $item->quantity;
$finalTotal = $item->total_amount;

// Prepare GST data for data attribute
$gstDataForAttribute = '[]';
                                        if (!empty($gstDetails) && is_array($gstDetails)) {
                                            $gstDataForAttribute = json_encode($gstDetails);
                                        }

$serialNoRaw = $item->serial_no ?? '';
if (is_array($serialNoRaw)) {
    $normalizedRowSerialNo = trim((string) ($serialNoRaw[0] ?? ''));
} elseif (is_string($serialNoRaw) && str_starts_with(trim($serialNoRaw), '[')) {
    $decodedRowSerialNo = json_decode($serialNoRaw, true);
    $normalizedRowSerialNo = is_array($decodedRowSerialNo) ? trim((string) ($decodedRowSerialNo[0] ?? '')) : trim((string) $serialNoRaw);
} else {
    $normalizedRowSerialNo = trim((string) $serialNoRaw);
}
                                    @endphp

<tr data-product-id="{{ $item->product_id }}" data-gst-option="{{ $gstOption }}"
    data-product-gst="{{ $gstDataForAttribute }}"
    data-is-plan="{{ (int) ($item->product->is_plan ?? 0) }}"
    data-plan-duration-days="{{ (int) ($item->product->plan_duration_days ?? 0) }}"
    data-default-price="{{ number_format($item->price, 2, '.', '') }}"
    data-serial-no="{{ e($normalizedRowSerialNo) }}"
    data-start-date="{{ !empty($item->start_date) ? \Carbon\Carbon::parse($item->start_date)->format('Y-m-d') : (!empty($item->product->start_date) ? \Carbon\Carbon::parse($item->product->start_date)->format('Y-m-d') : '') }}"
    data-end-date="{{ !empty($item->end_date) ? \Carbon\Carbon::parse($item->end_date)->format('Y-m-d') : (!empty($item->product->end_date) ? \Carbon\Carbon::parse($item->product->end_date)->format('Y-m-d') : '') }}"
    data-stock="{{ $item->product->quantity ?? 999999 }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td class="">
                                            @php
                                                $images = json_decode($item->product->images ?? '', true);
                                            @endphp
                                            <a class="product-img">
                                                @if (!empty($images) && isset($images[0]))
                                                    <img src="{{ env('ImagePath') . 'storage/' . $images[0] }}"
                                                        alt="product" width="40">
                                                @else
                                                    <img src="{{ env('ImagePath') . '/admin/assets/img/product/noimage.png' }}"
                                                        alt="No image" width="40">
                                                @endif
                                            </a>
                                            <a href="javascript:void(0);">{{ ($item->product->name ?? 'N/A') . ((int) ($item->product->is_plan ?? 0) === 1 && !empty($item->product->plan_duration_days) ? ' (' . (int) $item->product->plan_duration_days . ' days)' : '') }}</a>
                                            <span class="gst-badge {{ $gstOption === 'with_gst' ? 'with' : 'without' }}">
                                                {{ $gstOption === 'with_gst' ? 'With GST' : 'Without GST' }}
                                            </span>
                                        </td>
                                        <td data-label="Unit">
                                            {{ $item->product->unit->unit_name ?? 'N/A' }}
                                        </td>
                                        <td data-label="QTY">
                                            <input type="text" name="quantities[{{ $item->product_id }}]"
                                                class="form-control quantity-input"
                                                value="{{ number_format($item->quantity, 2, '.', '') }}" step="1"
                                                min="0" style="width: 80px;">
                                            @php
                                                $currentSerialNoRaw = $item->serial_no ?? '';
                                                if (is_array($currentSerialNoRaw)) {
                                                    $currentSerialNo = trim((string) ($currentSerialNoRaw[0] ?? ''));
                                                } elseif (is_string($currentSerialNoRaw) && str_starts_with(trim($currentSerialNoRaw), '[')) {
                                                    $decodedSerialNo = json_decode($currentSerialNoRaw, true);
                                                    $currentSerialNo = is_array($decodedSerialNo) ? trim((string) ($decodedSerialNo[0] ?? '')) : trim((string) $currentSerialNoRaw);
                                                } else {
                                                    $currentSerialNo = trim((string) $currentSerialNoRaw);
                                                }

                                                // Determine if this product has serial numbers defined
                                                $productSerialRaw = $item->product->serial_no ?? null;
                                                $productSerialList = [];
                                                if (is_array($productSerialRaw)) {
                                                    $productSerialList = array_filter(array_map('trim', $productSerialRaw));
                                                } elseif (is_string($productSerialRaw) && trim($productSerialRaw) !== '') {
                                                    $decoded = json_decode($productSerialRaw, true);
                                                    $productSerialList = is_array($decoded) ? array_filter(array_map('trim', $decoded)) : [];
                                                }
                                                $productHasSerialNumbers = !empty($productSerialList);
                                            @endphp
                                            <div class="serial-input-wrap mt-2 {{ ($resolvedSalesEntryType === 'material' && $productHasSerialNumbers) ? '' : 'd-none' }}"
                                                 data-has-serials="{{ $productHasSerialNumbers ? '1' : '0' }}">
                                                <label class="mb-1" style="font-size: 11px; font-weight: 600; color: #374151;">Serial No</label>
                                                <select name="serial_nos[{{ $item->product_id }}]"
                                                    class="form-control serial-number-edit-select"
                                                    data-product-id="{{ $item->product_id }}"
                                                    style="width: 50%;">
                                                    <option value="">Select serial number</option>
                                                    @if ($currentSerialNo !== '')
                                                        <option value="{{ e($currentSerialNo) }}" selected>{{ $currentSerialNo }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </td>
                                        <td class="material-mode-hide-column" data-label="Price">
                                            <input type="text" name="prices[{{ $item->product_id }}]"
                                                class="form-control price-input"
                                                value="{{ number_format($item->price, 2, '.', '') }}" min="0"
                                                step="0.01" style="width: 90px;">
                                        </td>
                                        <td class="package-date-column" data-label="Package Date">
                                            @if ((int) ($item->product->is_plan ?? 0) === 1)
                                                <div class="package-date-container">
                                                    <div>
                                                        <label>Start Date</label>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap; min-width: 250px;">
                                                    <div style="flex: 1; min-width: 0;">
                                                        <label style="font-size: 16px;">Start Date</label>
                                                        <input type="text" name="start_dates[{{ $item->product_id }}]"
                                                            class="form-control form-control-sm start-date-input package-date-input package-start-date"
                                                            value="{{ !empty($item->start_date) ? \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') : (!empty($item->product->start_date) ? \Carbon\Carbon::parse($item->product->start_date)->format('d/m/Y') : '') }}"
                                                            placeholder="DD/MM/YYYY">
                                                    </div>
                                                    <div>
                                                        <label>End Date</label>
                                                    <div style="flex: 1; min-width: 0;">
                                                        <label style="font-size: 16px; ">End Date</label>
                                                        <input type="text" name="end_dates[{{ $item->product_id }}]"
                                                            class="form-control form-control-sm end-date-input package-date-input package-end-date"
                                                            value="{{ !empty($item->end_date) ? \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') : (!empty($item->product->end_date) ? \Carbon\Carbon::parse($item->product->end_date)->format('d/m/Y') : '') }}"
                                                            placeholder="DD/MM/YYYY">
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="material-mode-hide-column" data-label="Discount %">
                                            <input type="text" name="discounts[{{ $item->product_id }}]"
                                                class="form-control discount-input"
                                                value="{{ number_format($item->discount_percentage ?? 0, 2, '.', '') }}"
                                                min="0" max="100" step="0.01" style="width: 80px;">
                                        </td>
                                        <td class="gst-details-cell gst-details-column" data-label="GST Details">
                                            @if ($gstDetails && is_array($gstDetails))
                                                <div class="product-gst-details">
                                                    @foreach ($gstDetails as $tax)
                                                        <small>
                                                            {{ $tax['tax_name'] ?? 'GST' }}: {{ $tax['tax_rate'] ?? 0 }}%
                                                            @if (isset($tax['tax_amount']))
                                                                ({{ number_format($tax['tax_amount'], 2) }})
                                                            @endif
                                                        </small>
                                                    @endforeach
                                                    @if ($productGstTotal > 0)
                                                        <small style="font-weight: bold; color: #333;">
                                                            GST Total:
                                                            {{ $currencyPosition === 'right' ? number_format($productGstTotal, 2) . $currencySymbol : $currencySymbol . number_format($productGstTotal, 2) }}
                                                        </small>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">No GST</span>
                                            @endif
                                        </td>
                                        <td class="material-mode-hide-column" data-label="Total">
                                            <span class="total-amount">
                                                <div style="color:#ff9f43;">
                                                    <strong>Sub Total:</strong>
                                                    @if ($currencyPosition === 'right')
                                                        {{ number_format($baseTotal, 2) }}{{ $currencySymbol }}
                                                    @else
                                                        {{ $currencySymbol }}{{ number_format($baseTotal, 2) }}
                                                    @endif
                                                </div>

                                                @if ($gstOption === 'with_gst')
                                                    <div style="color:#007bff;">
                                                        <strong>GST Included:</strong>
                                                        @if ($currencyPosition === 'right')
                                                            {{ number_format($baseTotal + $productGstTotal, 2) }}{{ $currencySymbol }}
                                                        @else
                                                            {{ $currencySymbol }}{{ number_format($baseTotal + $productGstTotal, 2) }}
                                                        @endif
                                                    </div>
                                                @endif

                                                @php
                                                    $discountAmt =
                                                        $item->price *
                                                        $item->quantity *
                                                        (($item->discount_percentage ?? 0) / 100);
                                                @endphp

                                                @if ($discountAmt > 0)
                                                    <div style="color:red;">
                                                        <strong>Discount:</strong> -
                                                        @if ($currencyPosition === 'right')
                                                            {{ number_format($discountAmt, 2) }}{{ $currencySymbol }}
                                                        @else
                                                            {{ $currencySymbol }}{{ number_format($discountAmt, 2) }}
                                                        @endif
                                                    </div>
                                                @endif

                                                <div
                                                    style="font-weight:bold; margin-top:4px; border-top:1px solid #ddd; padding-top:3px;color:green;">
                                                    Final Total:
                                                    @if ($currencyPosition === 'right')
                                                        {{ number_format($item->total_amount, 2) }}{{ $currencySymbol }}
                                                    @else
                                                        {{ $currencySymbol }}{{ number_format($item->total_amount, 2) }}
                                                    @endif
                                                </div>
                                            </span>
                                        </td>
                                        <td data-label="Action">
                                            <a href="javascript:void(0);" class="delete-set">
                                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}"
                                                    alt="svg">
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="no-products-row">
                                        <td colspan="9" class="text-center">No Material selected</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-sm-6 col-12" id="shipping_input_col">
                        <div class="form-group">
                            <label>Shipping</label>
                            <input type="number" class="form-control" name="shipping" id="shipping-input"
                                value="{{ $sales->shipping ?? 0 }}" min="0" step="0.01">
                            <div id="shipping-error" class="text-danger mt-1" style="display:none;"></div>
                        </div>
                    </div>

                    @if ((bool) ($setting->tds_apply ?? false))
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>TDS Percentage (%)</label>
                                <input type="number" class="form-control" name="tds_percentage"
                                    id="tds-percentage-input"
                                    value="{{ number_format((float) ($sales->tds_percentage ?? 0), 2, '.', '') }}"
                                    min="0" max="100" step="0.01">
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>TDS Amount</label>
                                <input type="number" class="form-control" name="tds_amount" id="tds-amount-input"
                                    value="{{ number_format((float) ($sales->tds_amount ?? 0), 2, '.', '') }}"
                                    min="0" step="0.01" readonly>
                            </div>
                        </div>
                    @endif

                    <div class="col-lg-3 col-sm-6 col-6" id="payment_method_col">
                        <div class="form-group">
                            <label>Payment Method</label>
                            <select class="select form-control" name="payment_method" id="payment_method">
                                <option value="pending" {{ $prefillPaymentMethod === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="cash" {{ $prefillPaymentMethod === 'cash' ? 'selected' : '' }}>Cash
                                </option>
                                <option value="online" {{ in_array($prefillPaymentMethod, ['online', 'debit', 'scan'], true) ? 'selected' : '' }}>Online
                                </option>
                                <option value="cash+online" {{ $prefillPaymentMethod === 'cash+online' ? 'selected' : '' }}>
                                    Cash+Online
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-9 col-12" id="payment_inline_fields_col">
                        <div class="row" id="payment_details_row">
                            <div class="col-lg-3 col-sm-6 col-6 " id="paid_type_col">
                                <div class="form-group">
                                    <label>Paid Type</label>
                                    <select class="select form-control" name="paid_type" id="paid_type">
                                        <option value="" {{ $prefillPaidType === '' ? 'selected' : '' }}>Select Paid Type</option>
                                        <option value="full" {{ $prefillPaidType === 'full' ? 'selected' : '' }}>Fully</option>
                                        <option value="partial" {{ $prefillPaidType === 'partial' ? 'selected' : '' }}>Partially</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-12 " id="bank_container">
                                <div class="form-group">
                                    <div class="bank-label-row">
                                        <label for="bank_id" class="mb-0">SelectBank</label>
                                        <button type="button" class="bank-add-btn" id="openAddBankModal">+ Bank</button>
                                    </div>
                                    <select class="form-control" id="bank_id" name="bank_id" style="width: 100%;">
                                        <option value="">Select Bank</option>
                                        @foreach ($banks as $bank)
                                            <option value="{{ $bank->id }}" {{ (int) $prefillBankId === (int) $bank->id ? 'selected' : '' }}>
                                                {{ $bank->bank_name }}{{ $bank->account_number ? ' (' . $bank->account_number . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6 " id="cash_amount_col">
                                <div class="form-group">
                                    <label id="cash_amount_label" for="cash_amount">Cash Amount</label>
                                    <input type="text" class="form-control" id="cash_amount" name="cash_amount"
                                        data-prefill="{{ number_format($prefillCashAmount, 2, '.', '') }}"
                                        value="{{ number_format($displayCashAmount, 2, '.', '') }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6 " id="online_amount_col">
                                <div class="form-group">
                                    <label id="online_amount_label" for="online_amount">Bank Amount</label>
                                    <input type="text" class="form-control" id="online_amount" name="online_amount"
                                        data-prefill="{{ number_format($prefillOnlineAmount, 2, '.', '') }}"
                                        value="{{ number_format($displayOnlineAmount, 2, '.', '') }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6 " id="pending_amount_col">
                                <div class="form-group">
                                    <label for="pending_amount">Pending Amount</label>
                                    <input type="text" class="form-control" id="pending_amount" name="pending_amount"
                                        data-prefill="{{ number_format($prefillPendingAmount, 2, '.', '') }}"
                                        data-paid-total="{{ number_format($prefillTotalPaid, 2, '.', '') }}"
                                        value="{{ number_format($prefillPendingAmount, 2, '.', '') }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6 col-6 d-none" id="payment_status_col">
                        <div class="form-group">
                            <label>Payment Status</label>
                            <select class="select form-control" name="status" id="payment_status">
                                <option value="pending" {{ $prefillPaymentStatus === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="partially" {{ $prefillPaymentStatus === 'partially' ? 'selected' : '' }}>
                                    Partially Paid
                                </option>
                                <option value="completed" {{ $prefillPaymentStatus === 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-6 d-none" id="pending_date_col">
                        <div class="form-group">
                            <label>Pending Date</label>
                            <input type="date" class="form-control" id="pending_date" name="pending_date"
                                value="{{ $prefillPendingDate }}">
                        </div>
                    </div>

                </div>

                @if ($showRecordedPaymentDetails)
                    <div class="row mt-2" id="recorded_payment_details_row">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-3 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label>Recorded Payment Method</label>
                                        <input type="text" class="form-control" value="{{ $recordedPaymentMethodLabel }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label>Recorded Payment Type</label>
                                        <input type="text" class="form-control" value="{{ $recordedPaymentType }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label>Paid Amount</label>
                                        <input type="text" class="form-control"
                                            value="{{ number_format($prefillTotalPaid, 2, '.', '') }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-6">
                                    <div class="form-group">
                                        <label>Remaining Amount</label>
                                        <input type="text" class="form-control"
                                            value="{{ number_format($prefillPendingAmount, 2, '.', '') }}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row ">
                    <div class="col-lg-6 mb-3">
                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks" rows="6" placeholder="Enter any remarks">{{ old('remarks', $sales->remarks ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="col-lg-6 justify-content-end">
                            @php
                                // 1. Calculate Product Subtotal (Gross)
                                $productsSubtotal = $sales->order_items->sum(function ($item) {
                                    return $item->price * $item->quantity;
                                });

                                // Total product-level discounts
                                $totalProductDiscounts = $sales->order_items->sum(function ($item) {
                                    return $item->price * $item->quantity * (($item->discount_percentage ?? 0) / 100);
                                });

                                // Products Net Subtotal (after product discounts but before order discount)
                                $productsNetSubtotal = $productsSubtotal - $totalProductDiscounts;

                                // 2. Order Discount is now removed
                                $discountPercent = 0;
                                $discountAmount = 0;

                                // 3. After Discount (All Product discounts)
                                $productsAfterDiscount = $productsNetSubtotal;

                                // 4. Calculate Labour Subtotal
                                $labourSubtotal = 0;
                                if (isset($sales) && $sales->labour_items) {
                                    $labourSubtotal = $sales->labour_items->sum(function ($item) {
                                        return $item->qty * $item->price;
                                    });
                                }

                                // 5. Calculate Shipping
                                $shippingCost = $sales->shipping ?? 0;

                                // 5.1 Calculate TDS
                                $isTdsEnabled = (bool) ($setting->tds_apply ?? false);
                                $tdsPercentage = $isTdsEnabled ? (float) ($sales->tds_percentage ?? 0) : 0;
                                $storedTdsAmount = (float) ($sales->tds_amount ?? 0);

                                // 6. Calculate Taxes on (Products After Discount) only
                                $taxRates = $TaxRate;
                                $totalTaxAmount = 0;
                                $taxDetails = [];

                                foreach ($taxRates as $tax) {
                                    $taxAmount = ($productsAfterDiscount * $tax->tax_rate) / 100;
                                    $taxDetails[] = [
                                        'name' => $tax->tax_name,
                                        'rate' => $tax->tax_rate,
                                        'amount' => $taxAmount,
                                    ];
                                    $totalTaxAmount += $taxAmount;
                                }

                                // 7. Grand Total
                                $preTdsTotal =
                                    $productsAfterDiscount + $labourSubtotal + $shippingCost + $totalTaxAmount;
                                $tdsAmount = $isTdsEnabled
                                    ? ($storedTdsAmount > 0
                                        ? $storedTdsAmount
                                        : ($preTdsTotal * $tdsPercentage) / 100)
                                    : 0;
                                $grandTotal = $preTdsTotal - $tdsAmount;
                                $roundedGrandTotal = round($grandTotal);
                                $roundOffAmount = $roundedGrandTotal - $grandTotal;
                            @endphp

                            <!-- Labour Items Section -->
                            {{-- @if ($role == 'admin' || $role == 'staff' || $role == 'sub-admin')
                                <div class="col-lg-12 mb-3">
                                    <div class="select-split">
                                        <div class="select-group w-100">
                                            <hr>
                                            <h5 style=" font-weight: 600; font-size: 19px; ">Labour Items</h5>
                                            <div id="labour-items-container">
                                                @if (isset($sales->labour_items) && $sales->labour_items->count() > 0)
                                                    @foreach ($sales->labour_items as $index => $item)
                                                        <div class="row mb-2 labour-item-row">
                                                            <div class="col-lg-5 col-sm-4 col-4">
                                                                <select name="labour_item_id[]"
                                                                    class="form-control select2 select2-labour">
                                                                    <option value="">Select Labour Item</option>
                                                                    @foreach ($labourItems as $lItem)
                                                                        <option value="{{ $lItem->id }}"
                                                                            data-price="{{ $lItem->price }}"
                                                                            {{ $item->labour_item_id == $lItem->id ? 'selected' : '' }}>
                                                                            {{ $lItem->item_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-3 col-sm-3 col-3">
                                                                <input type="text" name="labour_qty[]"
                                                                    class="form-control labour-qty" placeholder="Qty"
                                                                    value="{{ $item->qty }}" min="0">
                                                            </div>
                                                            <div class="col-lg-3 col-sm-3 col-3">
                                                                <input type="text" name="labour_price[]"
                                                                    class="form-control labour-price" placeholder="Price"
                                                                    value="{{ $item->price }}" min="0">
                                                            </div>
                                                            <div class="col-lg-1 col-sm-2 col-2">
                                                                @if ($loop->last)
                                                                    <button type="button"
                                                                        class="btn btn-success add-labour-item">
                                                                        <i class="fas fa-plus"></i>
                                                                    </button>
                                                                @else
                                                                    <button type="button"
                                                                        class="btn btn-danger remove-labour-item">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="row mb-2 labour-item-row">
                                                        <div class="col-lg-5 col-sm-4 col-4">
                                                            <select name="labour_item_id[]"
                                                                class="form-control select2 select2-labour">
                                                                <option value="">Select Labour Item</option>
                                                                @foreach ($labourItems as $lItem)
                                                                    <option value="{{ $lItem->id }}"
                                                                        data-price="{{ $lItem->price }}">
                                                                        {{ $lItem->item_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-3 col-sm-3 col-3">
                                                            <input type="number" name="labour_qty[]"
                                                                class="form-control labour-qty" placeholder="Qty"
                                                                value="1" min="0">
                                                        </div>
                                                        <div class="col-lg-3 col-sm-3 col-3">
                                                            <input type="number" name="labour_price[]"
                                                                class="form-control labour-price" placeholder="Price"
                                                                value="0" min="0">
                                                        </div>
                                                        <div class="col-lg-1 col-sm-2 col-2">
                                                            <button type="button"
                                                                class="btn btn-success add-labour-item">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            <hr>
                                        </div>
                                    </div>
                                </div>
                            @endif --}}
                            <!-- End Labour Items Section -->

                            <div class="total-order w-100 max-widthauto m-auto mb-4">
                                <ul>
                                    <li class="subtotal material-mode-hide-summary">
                                        <h4>Total ({{ $resolvedSalesEntryType === 'package' ? 'Packages' : 'Materials' }})</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="subtotal-display">{{ number_format($productsSubtotal, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="subtotal-display">{{ number_format($productsSubtotal, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="total-gst material-mode-hide-summary" style="display: none;">
                                        <h4>Total GST</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="total-gst-amount">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="total-gst-amount">0.00</span>
                                            @endif
                                        </h5>
                                    </li>
                                    <li class="product-discount material-mode-hide-summary"
                                        @if ($totalProductDiscounts <= 0) style="display:none;" @endif>
                                        <h4>Discounts</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="product-discount-total-display">{{ number_format($totalProductDiscounts, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="product-discount-total-display">{{ number_format($totalProductDiscounts, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <!-- <li class="discount">
                                                    <h4>Discount</h4>
                                                    <h5>
                                                        <span
                                                            id="discount-percent">{{ number_format($discountPercent, 2) }}</span>%
                                                        (
                                                        @if ($setting->currency_position === 'right')
                                                        <span
                                                                                                                    id="discount-amount">{{ number_format($discountAmount, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                                    @else
                                                        {{ $setting->currency_symbol ?? '₹' }}<span
                                                                                                                    id="discount-amount">{{ number_format($discountAmount, 2) }}</span>
                                                        @endif
                                                                                                            )
                                                    </h5>
                                                </li> -->

                                    <li class="after-discount material-mode-hide-summary"
                                        @if ($totalProductDiscounts <= 0) style="display:none;" @endif>
                                        <h4>Sub Total</h4>
                                        <h5 id="after-discount-display">
                                            {{-- @if ($setting->currency_position === 'right')
                                                0.00{{ $setting->currency_symbol ?? '₹' }} +
                                                0.00{{ $setting->currency_symbol ?? '₹' }} -
                                                0.00{{ $setting->currency_symbol ?? '₹' }} =
                                                0.00{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}0.00 +
                                                {{ $setting->currency_symbol ?? '₹' }}0.00 -
                                                {{ $setting->currency_symbol ?? '₹' }}0.00 =
                                                {{ $setting->currency_symbol ?? '₹' }}0.00
                                            @endif --}}
                                        </h5>
                                    </li>



                                    {{-- <div class="tax-section">
                                        @foreach ($TaxRate as $tax)
                                            <li>
                                                <h4>{{ $tax->tax_name }}</h4>
                                                <h5>{{ number_format($tax->tax_rate, 2) }}% (
                                                    @if ($setting->currency_position === 'right')
                                                        <span class="tax-amount"
                                                            data-rate="{{ $tax->tax_rate }}">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                                    @else
                                                        {{ $setting->currency_symbol ?? '₹' }}<span class="tax-amount"
                                                            data-rate="{{ $tax->tax_rate }}">0.00</span>
                                                    @endif
                                                    )
                                                </h5>
                                            </li>
                                        @endforeach
                                    </div> --}}
                                    <li class="labour-cost"
                                        @if ($labourSubtotal <= 0) style="display:none;" @endif>
                                        <h4>Labour Cost</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="labour-cost-display">{{ number_format($labourSubtotal, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="labour-cost-display">{{ number_format($labourSubtotal, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="shipping-cost material-mode-hide-summary"
                                        @if ($shippingCost <= 0) style="display:none;" @endif>
                                        <h4>Shipping Cost</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="shipping-cost-display">{{ number_format($shippingCost, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="shipping-cost-display">{{ number_format($shippingCost, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="tds-summary"
                                        @if (!$isTdsEnabled) style="display:none;" @endif>
                                        <h4>TDS (<span
                                                id="tds-percentage-display">{{ number_format($tdsPercentage, 2) }}</span>%)
                                        </h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="tds-amount-display">-{{ number_format(abs($tdsAmount), 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="tds-amount-display">-{{ number_format(abs($tdsAmount), 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>

                                    <li class="round-off d-none">
                                        <h4>Round Off</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span
                                                    id="round-off-display">{{ number_format($roundOffAmount, 2) }}</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span
                                                    id="round-off-display">{{ number_format($roundOffAmount, 2) }}</span>
                                            @endif
                                        </h5>
                                    </li>
                                    <li class="total" id="edit-sales-grand-total-row">
                                        <h4>Grand Total</h4>
                                        <h5>
                                            @if ($setting->currency_position === 'right')
                                                <span id="grand-total">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                            @else
                                                {{ $setting->currency_symbol ?? '₹' }}<span id="grand-total">0.00</span>
                                            @endif
                                        </h5>
                                    </li>
                                </ul>
                            </div>

                            {{-- <div class="row justify-content-end">
                    <div class="col-lg-6">
                        <div class="total-order w-100 max-widthauto m-auto mb-4">
                            <ul>
                                <li class="subtotal">
                                    <h4>Subtotal</h4>
                                    <h5>
                                        @if ($setting->currency_position === 'right')
                                            <span id="subtotal-display">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                        @else
                                            {{ $setting->currency_symbol ?? '₹' }}<span id="subtotal-display">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <li class="discount">
                                    <h4>Discount</h4>
                                    <h5>
                                        <span id="discount-percent">0.00</span>%
                                        (
                                        @if ($setting->currency_position === 'right')
                                            <span id="discount-amount">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                        @else
                                            {{ $setting->currency_symbol ?? '₹' }}<span id="discount-amount">0.00</span>
                                        @endif
                                        )
                                    </h5>
                                </li>

                                <li class="after-discount">
                                    <h4>After Discount</h4>
                                    <h5>
                                        @if ($setting->currency_position === 'right')
                                            <span
                                                id="after-discount-display">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                        @else
                                            {{ $setting->currency_symbol ?? '₹' }}<span
                                                id="after-discount-display">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <li class="total-gst" style="display: none;">
                                    <h4>Total GST</h4>
                                    <h5>
                                        @if ($setting->currency_position === 'right')
                                            <span id="total-gst-amount">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                        @else
                                            {{ $setting->currency_symbol ?? '₹' }}<span id="total-gst-amount">0.00</span>
                                        @endif
                                    </h5>
                                </li>

                                <li class="total">
                                    <h4>Grand Total</h4>
                                    <h5>
                                        @if ($setting->currency_position === 'right')
                                            <span id="grand-total">0.00</span>{{ $setting->currency_symbol ?? '₹' }}
                                        @else
                                            {{ $setting->currency_symbol ?? '₹' }}<span id="grand-total">0.00</span>
                                        @endif
                                    </h5>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> --}}

                            <div class="col-lg-12 edit-form-actions">
                                <button type="submit" class="btn btn-submit me-2" id="update-order-btn">
                                    <span class="spinner-border spinner-border-sm d-none" role="status"
                                        aria-hidden="true" id="btn-loader"></span>
                                    <span id="btn-text">Update</span>
                                </button>
                                <a href="{{ route('sales.list', array_merge($salesListRouteParams, ['entry_type' => $resolvedSalesEntryType])) }}" class="btn btn-cancel">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="addBankModal" tabindex="-1" aria-labelledby="addBankModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form id="addBankForm">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addBankModalLabel">Add Bank</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">x</button>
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
                                            <input type="text" class="form-control" id="add_account_number" name="account_number">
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
                                    <button type="submit" class="btn text-white" id="saveBankBtn"
                                        style="background-color: #ff9f43;">Save Bank</button>
                                    <button type="button" class="btn btn-secondary btn-cancel"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endsection

            @push('js')
                <script>
                    $(document).ready(function() {
                        const currencySymbol = '{{ $setting->currency_symbol ?? '₹' }}';
                        const currencyPosition = '{{ $setting->currency_position ?? 'left' }}';
                        const isTdsEnabled = @json((bool) ($setting->tds_apply ?? false));
                        const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                        const addBankModalElement = document.getElementById('addBankModal');
                        const addBankModal = addBankModalElement && typeof bootstrap !== 'undefined' ?
                            new bootstrap.Modal(addBankModalElement) :
                            null;

                        function formatNumber(amount, decimals = 2) {
                            return parseFloat(amount).toLocaleString('en-US', {
                                minimumFractionDigits: decimals,
                                maximumFractionDigits: decimals
                            });
                        }

                        function formatCurrency(amount) {
                            const formatted = formatNumber(amount);
                            return currencyPosition === 'right' ?
                                formatted + currencySymbol :
                                currencySymbol + formatted;
                        }

                        function parseMoney(value) {
                            const normalized = String(value ?? '')
                                .replace(/,/g, '')
                                .replace(/[^0-9.-]/g, '')
                                .trim();
                            const parsed = parseFloat(normalized);
                            return Number.isFinite(parsed) ? parsed : 0;
                        }

                        function getGrandTotalValue() {
                            return parseMoney($('#grand-total').first().text());
                        }

                        function normalizePaymentMethod(value) {
                            const normalized = String(value || '').toLowerCase().trim();

                            if (['cash+online', 'cash_online', 'cash + online', 'cash+bank', 'cash_bank', 'cash + bank']
                                .includes(normalized)) {
                                return 'cash+online';
                            }

                            if (['online', 'debit', 'debit card', 'scan', 'upi'].includes(normalized)) {
                                return 'online';
                            }

                            if (normalized === 'cash') {
                                return 'cash';
                            }

                            return 'pending';
                        }

                        function setSelect2Value(selector, value) {
                            const $element = $(selector);
                            if (!$element.length) {
                                return;
                            }

                            $element.find('option').prop('selected', false);
                            $element.find(`option[value="${value}"]`).prop('selected', true);
                            $element.val(value);
                            if ($element.hasClass('select2-hidden-accessible')) {
                                $element.trigger('change.select2');
                                const selectedText = $element.find('option:selected').text();
                                $element.next('.select2-container').find('.select2-selection__rendered').text(selectedText);
                            }
                        }

                        function syncPaidTypeWithStatus() {
                            const status = $('#payment_status').val();
                            if (status === 'pending') {
                                setSelect2Value('#paid_type', '');
                            } else if (status === 'partially') {
                                setSelect2Value('#paid_type', 'partial');
                            } else if (status === 'completed') {
                                setSelect2Value('#paid_type', 'full');
                            }
                        }

                        function syncStatusWithPayment(pendingAmount, paidAmount, grandTotal) {
                            let status = 'pending';

                            if (pendingAmount <= 0 && paidAmount > 0) {
                                status = 'completed';
                            } else if (paidAmount > 0 && paidAmount < grandTotal) {
                                status = 'partially';
                            }

                            setSelect2Value('#payment_status', status);
                        }

                        // function formatPaymentAmountInput(value) {
                        //     const amount = parseMoney(value);
                        //     return amount > 0 ? amount.toFixed(2) : '';
                        // }
                        function formatPaymentAmountInput(value) {
    const amount = parseMoney(value);
    return amount > 0 ? amount.toFixed(2) : '';
}

// Format cash/online fields to 2 decimal places only on blur
$(document).on('blur', '#cash_amount, #online_amount', function() {
    const val = parseMoney($(this).val());
    if (val > 0) {
        $(this).val(val.toFixed(2));
    }
});
$(document).on('blur', '#tds-percentage-input', function() {
    const val = Math.max(0, Math.min(100, parseFloat($(this).val()) || 0));
    $(this).val(val.toFixed(2));
});

                        function normalizeDiscountInputValue(value, finalize = false) {
                            const normalized = String(value ?? '')
                                .replace(/[^0-9.]/g, '')
                                .trim();

                            if (normalized === '') {
                                return '';
                            }

                            const parts = normalized.split('.');
                            let sanitized = parts.length > 2
                                ? `${parts[0]}.${parts.slice(1).join('')}`
                                : normalized;

                            if (sanitized.startsWith('.')) {
                                sanitized = `0${sanitized}`;
                            }

                            const parsed = parseFloat(sanitized);
                            if (!Number.isFinite(parsed)) {
                                return '';
                            }

                            const clamped = Math.max(0, Math.min(100, parsed));

                            if (!finalize) {
                                const hasTrailingDot = sanitized.endsWith('.');
                                const decimalPart = sanitized.includes('.') ? sanitized.split('.')[1] : '';

                                if (hasTrailingDot) {
                                    return `${clamped}.`;
                                }

                                if (decimalPart.length > 2) {
                                    return sanitized.replace(/^(\d+)(\.\d{0,2}).*$/, '$1$2');
                                }

                                return sanitized;
                            }

                            return clamped.toFixed(2);
                        }

                        function isEditMaterialModeEnabled() {
                            return String($('#productTypeFilterEdit').val() || '0') === '0';
                        }

                        function isEditPackageEntryModeEnabled() {
                            return String($('#order_entry_type_edit').val() || '').trim() === 'package';
                        }

                        function isEditMaterialCustomerPricingMode() {
                            if (!isEditMaterialModeEnabled()) {
                                return true;
                            }
                            return String($('#editPartyTypeSelector').val() || 'customer') === 'customer';
                        }

                        function isEditMaterialCustomerSelectedForGst() {
                            if (!isEditMaterialModeEnabled()) {
                                return false;
                            }
                            return String($('#editPartyTypeSelector').val() || 'customer') === 'customer';
                        }

                        let editPackageGstDefaultApplied = false;

                        function getSelectedEditLocationFilter() {
                            return String($('#productLocationFilterEdit').val() || '').trim().toLowerCase();
                        }

                        function applyEditMaterialModeUi() {
                            const isMaterialMode = isEditMaterialModeEnabled();
                            const isMaterialCustomerMode = isMaterialMode && isEditMaterialCustomerPricingMode();
                            const isPackageEntryMode = isEditPackageEntryModeEnabled();
                            const hideShippingForMode = isMaterialMode || isPackageEntryMode;

                            const showGstForMode = isPackageEntryMode || isEditMaterialCustomerSelectedForGst();
                            $('#editSalesGstOptions').toggle(showGstForMode);
                            $('.gst-details-column').toggle(showGstForMode);
                            $('#shipping_input_col').toggle(!hideShippingForMode);
                            $('#payment_method_col').toggle(!isMaterialMode || isMaterialCustomerMode);
                            $('#edit-sales-grand-total-row').toggle(!isMaterialMode || isMaterialCustomerMode);
                            $('#editPartyTypeSelectorWrap').toggle(isMaterialMode);
                            $('#productLocationFilterEditWrap').toggle(!isMaterialMode);
                            const showPricingColumns = isEditMaterialCustomerPricingMode();
                            $('.material-mode-hide-column').toggle(showPricingColumns);
                            $('.material-mode-hide-summary').toggle(showPricingColumns);
                            $('.serial-input-wrap').toggle(isMaterialMode);

                            if (isMaterialMode && !isMaterialCustomerMode) {
                                $('#productLocationFilterEdit').val('');
                                $('#product-table-body tr[data-product-id]').each(function() {
                                    const $row = $(this);
                                    if (Number($row.data('is-plan') || 0) !== 1) {
                                        $row.find('.quantity-input').val('1.00');
                                    }
                                });
                            }

                            if (isMaterialMode && isMaterialCustomerMode) {
                                $('input[name="gst_option"][value="with_gst"]').prop('checked', true);
                            }

                            if (isPackageEntryMode) {
                                $('#shipping-input').val('0');
                                $('.shipping-cost').hide();
                                if (!editPackageGstDefaultApplied) {
                                    $('input[name="gst_option"][value="with_gst"]').prop('checked', true);
                                    editPackageGstDefaultApplied = true;
                                }
                            }

                            if (isMaterialMode && !isMaterialCustomerMode) {
                                $('#payment_status_col, #pending_date_col, #payment_inline_fields_col').hide();
                                hydrateAllEditSerialSelectors();
                            } else {
                                togglePaymentInputLayout();
                            }

                            applyEditPartyTypeUi();
                        }

                        function applyEditPartyTypeUi() {
                            const isMaterialMode = isEditMaterialModeEnabled();
                            const hasStaffField = $('#editStaffField').length > 0;
                            if (!hasStaffField) {
                                $('#editPartyTypeSelectorWrap').toggle(false);
                            }
                            const selectedPartyType = String($('#editPartyTypeSelector').val() || 'customer');
                            const showCustomer = true;
                            const showStaff = isMaterialMode && hasStaffField && selectedPartyType === 'staff';
                            const showGstForPartyType = !isMaterialMode || selectedPartyType === 'customer';

                            $('.edit-customer-field').toggle(showCustomer);
                            $('#editStaffField').toggle(showStaff);
                            $('#editSalesGstOptions').toggle(showGstForPartyType);
                            $('.gst-details-column').toggle(showGstForPartyType);
                        }

                        function togglePaymentInputLayout() {
                            const isQuotation = ($('#quotation_status').val() || '').toLowerCase() === 'quotation';
                            const method = normalizePaymentMethod($('#payment_method').val());
                            const isMaterialMode = isEditMaterialModeEnabled();
                            const canShowPaymentForMode = !isMaterialMode || isEditMaterialCustomerPricingMode();
                            const $paymentColumns = $('#payment_details_row').children();
                            const shouldShowPaymentRow = !isQuotation && canShowPaymentForMode && method !== 'pending';
                            const shouldShowPendingDate = !isQuotation && canShowPaymentForMode && method === 'pending';

                            $('#payment_method_col').toggle(!isQuotation && canShowPaymentForMode);
                            $('#payment_status_col').toggle(canShowPaymentForMode);
                            $('#pending_date_col').toggle(shouldShowPendingDate);
                            $('#payment_inline_fields_col').toggle(shouldShowPaymentRow);
                            $('#paid_type_col').toggle(shouldShowPaymentRow);
                            $('#bank_container').toggle(shouldShowPaymentRow && (method === 'online' || method === 'cash+online'));
                            $('#cash_amount_col').toggle(shouldShowPaymentRow && (method === 'cash' || method === 'cash+online'));
                            $('#online_amount_col').toggle(shouldShowPaymentRow && (method === 'online' || method === 'cash+online'));
                            $('#pending_amount_col').toggle(shouldShowPaymentRow);

                            $('#cash_amount_label').text(method === 'cash' ? 'Payment Amount' : 'Cash Amount');
                            $('#online_amount_label').text(method === 'online' ? 'Payment Amount' : 'Bank Amount');

                            $('#bank_id').prop('disabled', isQuotation || !(method === 'online' || method === 'cash+online'));
                            $('#cash_amount').prop('disabled', isQuotation || !(method === 'cash' || method === 'cash+online'));
                            $('#online_amount').prop('disabled', isQuotation || !(method === 'online' || method === 'cash+online'));
                            $('#pending_amount').prop('disabled', true);
                            $('#paid_type').prop('disabled', !shouldShowPaymentRow);
                            $('#pending_date').prop('disabled', !shouldShowPendingDate);

                            $paymentColumns.removeClass('col-lg col-lg-3 col-lg-4 col-lg-6 col-lg-12 d-none');

                            const visibleColumns = $paymentColumns.filter(':visible');
                            let paymentColumnClass = 'col-lg';

                            if (visibleColumns.length === 1) {
                                paymentColumnClass = 'col-lg-12';
                            } else if (visibleColumns.length === 2) {
                                paymentColumnClass = 'col-lg-6';
                            } else if (visibleColumns.length === 3) {
                                paymentColumnClass = 'col-lg-4';
                            }

                            visibleColumns.addClass(paymentColumnClass);
                        }

                        function calculatePaymentBreakdown() {
                            const isQuotation = ($('#quotation_status').val() || '').toLowerCase() === 'quotation';
                            const isMaterialMode = isEditMaterialModeEnabled();
                            const canShowPaymentForMode = !isMaterialMode || isEditMaterialCustomerPricingMode();
                            const method = normalizePaymentMethod($('#payment_method').val());
                            const paidType = $('#paid_type').val();
                            const grandTotal = getGrandTotalValue();
                            const historicalPaidAmount = Math.min(
                                grandTotal,
                                parseMoney($('#pending_amount').data('paid-total'))
                            );
                            const outstandingAmount = Math.max(0, grandTotal - historicalPaidAmount);
                            const prefillCashAmount = parseMoney($('#cash_amount').data('prefill'));
                            const prefillOnlineAmount = parseMoney($('#online_amount').data('prefill'));
                            let cashAmount = parseMoney($('#cash_amount').val());
                            let onlineAmount = parseMoney($('#online_amount').val());
                            let additionalPaidAmount = 0;
                            let paidAmount = historicalPaidAmount;
                            let pendingAmount = outstandingAmount;

                            if (isQuotation || !canShowPaymentForMode) {
                                cashAmount = 0;
                                onlineAmount = 0;
                                pendingAmount = grandTotal;
                                paidAmount = 0;
                            } else if (outstandingAmount <= 0) {
                                pendingAmount = 0;
                                paidAmount = historicalPaidAmount;

                                if (method === 'cash') {
                                    cashAmount = prefillCashAmount > 0 ? prefillCashAmount : historicalPaidAmount;
                                    onlineAmount = 0;
                                } else if (method === 'online') {
                                    cashAmount = 0;
                                    onlineAmount = prefillOnlineAmount > 0 ? prefillOnlineAmount : historicalPaidAmount;
                                } else if (method === 'cash+online') {
                                    cashAmount = prefillCashAmount;
                                    onlineAmount = prefillOnlineAmount;
                                } else {
                                    cashAmount = prefillCashAmount;
                                    onlineAmount = prefillOnlineAmount;
                                }
                            } else if (method === 'pending' || !paidType) {
                                cashAmount = 0;
                                onlineAmount = 0;
                                pendingAmount = outstandingAmount;
                            } else if (method === 'cash') {
                                onlineAmount = 0;
                                additionalPaidAmount = paidType === 'full'
                                    ? outstandingAmount
                                    : Math.min(cashAmount, outstandingAmount);
                                cashAmount = additionalPaidAmount;
                                pendingAmount = Math.max(outstandingAmount - additionalPaidAmount, 0);
                                paidAmount = Math.min(historicalPaidAmount + additionalPaidAmount, grandTotal);
                            } else if (method === 'online') {
                                cashAmount = 0;
                                additionalPaidAmount = paidType === 'full'
                                    ? outstandingAmount
                                    : Math.min(onlineAmount, outstandingAmount);
                                onlineAmount = additionalPaidAmount;
                                pendingAmount = Math.max(outstandingAmount - additionalPaidAmount, 0);
                                paidAmount = Math.min(historicalPaidAmount + additionalPaidAmount, grandTotal);
                            } else if (method === 'cash+online') {
                                cashAmount = Math.min(cashAmount, outstandingAmount);

                                if (paidType === 'full') {
                                    additionalPaidAmount = outstandingAmount;
                                    onlineAmount = Math.max(outstandingAmount - cashAmount, 0);
                                } else {
                                    onlineAmount = Math.min(onlineAmount, Math.max(outstandingAmount - cashAmount, 0));
                                    additionalPaidAmount = Math.min(cashAmount + onlineAmount, outstandingAmount);
                                }

                                pendingAmount = Math.max(outstandingAmount - additionalPaidAmount, 0);
                                paidAmount = Math.min(historicalPaidAmount + additionalPaidAmount, grandTotal);
                            }

                            $('#cash_amount').val(formatPaymentAmountInput(cashAmount));
                            $('#online_amount').val(formatPaymentAmountInput(onlineAmount));
                            $('#pending_amount').val(pendingAmount.toFixed(2));

                            syncStatusWithPayment(pendingAmount, paidAmount, grandTotal);
                            togglePaymentInputLayout();
                        }

                        function resetAddBankForm() {
                            const form = document.getElementById('addBankForm');
                            if (form) {
                                form.reset();
                            }

                            $('#add_opening_balance').val('0');
                            $('#add_bank_status').val('1');
                            $('#addBankForm .text-danger').text('');
                        }

                        function validateAddBankForm() {
                            const formValues = {
                                bank_name: $('#add_bank_name').val().trim(),
                                account_number: $('#add_account_number').val().trim(),
                                ifsc_code: $('#add_ifsc_code').val().trim(),
                                branch_name: $('#add_branch_name').val().trim(),
                                opening_balance: $('#add_opening_balance').val().trim(),
                                status: $('#add_bank_status').val()
                            };
                            let hasError = false;

                            $('#addBankForm .text-danger').text('');

                            if (!formValues.bank_name) {
                                $('#addBankNameError').text('Bank name is required.');
                                hasError = true;
                            }

                            if (!formValues.account_number) {
                                $('#addAccountNumberError').text('Account number is required.');
                                hasError = true;
                            }

                            if (!formValues.ifsc_code) {
                                $('#addIfscCodeError').text('IFSC code is required.');
                                hasError = true;
                            }

                            if (!formValues.branch_name) {
                                $('#addBranchNameError').text('Branch name is required.');
                                hasError = true;
                            }

                            if (formValues.opening_balance === '') {
                                $('#addOpeningBalanceError').text('Opening balance is required.');
                                hasError = true;
                            } else if (parseMoney(formValues.opening_balance) < 0) {
                                $('#addOpeningBalanceError').text('Opening balance must be 0 or more.');
                                hasError = true;
                            }

                            if (!['0', '1'].includes(formValues.status)) {
                                $('#addBankStatusError').text('Status is required.');
                                hasError = true;
                            }

                            return !hasError;
                        }

                        function upsertBankOption(bank) {
                            if (!bank || !bank.id) {
                                return;
                            }

                            const bankId = String(bank.id);
                            const accountNumber = bank.account_number ? ` (${bank.account_number})` : '';
                            const label = `${bank.bank_name || 'Unnamed Bank'}${accountNumber}`;
                            const $bankSelect = $('#bank_id');
                            let $option = $bankSelect.find(`option[value="${bankId}"]`);

                            if ($option.length) {
                                $option.text(label);
                            } else {
                                $option = $('<option></option>').val(bankId).text(label);
                                $bankSelect.append($option);
                            }

                            setSelect2Value('#bank_id', bankId);
                        }

                        function getOptionData($option, key, fallback = null) {
                            if (!$option || !$option.length) {
                                return fallback;
                            }

                            const dataValue = $option.data(key);
                            if (dataValue !== undefined && dataValue !== null && dataValue !== '') {
                                return dataValue;
                            }

                            const attrValue = $option.attr(`data-${key}`);
                            return attrValue !== undefined && attrValue !== null && attrValue !== '' ? attrValue :
                                fallback;
                        }

                        function normalizeProductPrice(price) {
                            const rawPrice = String(price ?? '').trim();
                            if (rawPrice === '') {
                                return null;
                            }

                            const normalizedPrice = parseMoney(rawPrice);
                            return Number.isFinite(normalizedPrice) ? normalizedPrice : null;
                        }

                        function resolveRowPrice($row) {
                            const isMaterialEntry = String($('#order_entry_type_edit').val() || 'material').trim() === 'material';
                            const isMaterialCustomerMode = isEditMaterialCustomerPricingMode();
                            const $priceInput = $row.find('.price-input');

                            if (isMaterialEntry && !isMaterialCustomerMode) {
                                $priceInput.val('0.00');
                                return 0;
                            }

                            const inputValue = $priceInput.val();
                            const normalizedInputPrice = normalizeProductPrice(inputValue);
                            const productId = String($row.data('product-id') || '').trim();

                            if (normalizedInputPrice !== null && normalizedInputPrice >= 0) {
                                const formattedPrice = normalizedInputPrice.toFixed(2);
                                if (String(inputValue ?? '').trim() !== formattedPrice) {
                                    $priceInput.val(formattedPrice);
                                }
                                return normalizedInputPrice;
                            }

                            const fallbackPrice = normalizeProductPrice($row.attr('data-default-price'));
                            if (fallbackPrice !== null && fallbackPrice >= 0) {
                                $priceInput.val(fallbackPrice.toFixed(2));
                                return fallbackPrice;
                            }

                            if (productId) {
                                const $productOption = $('.product-select').find(`option[value="${productId}"]`);
                                const optionPrice = normalizeProductPrice(getOptionData($productOption, 'price'));
                                if (optionPrice !== null && optionPrice >= 0) {
                                    $row.attr('data-default-price', optionPrice.toFixed(2));
                                    $priceInput.val(optionPrice.toFixed(2));
                                    return optionPrice;
                                }
                            }

                            $priceInput.val('0.00');
                            return 0;
                        }

                        function normalizeEditSerialNo(value) {
                            const normalized = String(value ?? '').trim();
                            return normalized === '' ? null : normalized;
                        }

                        function fetchEditAvailableSerialNumbers(productId) {
                            const orderId = $('#update_selse_id').val();
                            return $.ajax({
                                url: `/api/products/${productId}/available-serials`,
                                type: 'GET',
                                data: {
                                    entry_type: 'material',
                                    order_id: orderId
                                },
                                headers: {
                                    "Authorization": "Bearer " + localStorage.getItem("authToken"),
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                        }

                        function bindEditSerialSelect2($select) {
                            if (!$select || !$select.length) {
                                return;
                            }
                            // Use native select - destroy Select2 if present so placeholder shows properly
                            if ($select.hasClass('select2-hidden-accessible')) {
                                $select.select2('destroy');
                            }
                        }

                        function hydrateEditRowSerialSelector($row) {
                            if (!isEditMaterialModeEnabled()) {
                                return;
                            }

                            if (Number($row.data('is-plan') || 0) === 1) {
                                return;
                            }

                            const productId = String($row.data('product-id') || '').trim();
                            if (!productId) {
                                return;
                            }

                            const $serialWrap = $row.find('.serial-input-wrap');
                            const $serialSelect = $row.find('.serial-number-edit-select');
                            if (!$serialSelect.length) {
                                return;
                            }

                            // Skip API call for products that have no serial numbers defined
                            // (serial wrap is hidden via d-none or data-has-serials="0")
                            const hasSerialsDefined = $serialWrap.data('has-serials') !== '0' && !$serialWrap.hasClass('d-none');
                            if (!hasSerialsDefined) {
                                return;
                            }

                            const currentSerial = normalizeEditSerialNo($row.attr('data-serial-no') || $serialSelect.val());
                            fetchEditAvailableSerialNumbers(productId)
                                .done(function(response) {
                                    let serialNumbers = Array.isArray(response?.serial_numbers) ? response.serial_numbers : [];
                                    serialNumbers = serialNumbers.map(normalizeEditSerialNo).filter((serialNo) => serialNo !== null);

                                    if (currentSerial && !serialNumbers.includes(currentSerial)) {
                                        serialNumbers.unshift(currentSerial);
                                    }

                                    const optionsHtml = ['<option value=\"\">Select serial number</option>'];
                                    serialNumbers.forEach((serialNo) => {
                                        const selected = serialNo === currentSerial ? ' selected' : '';
                                        optionsHtml.push(`<option value=\"${serialNo}\"${selected}>${serialNo}</option>`);
                                    });

                                    $serialSelect.html(optionsHtml.join(''));
                                    if (currentSerial) {
                                        $serialSelect.val(currentSerial);
                                    }
                                    bindEditSerialSelect2($serialSelect);
                                })
                                .fail(function() {
                                    bindEditSerialSelect2($serialSelect);
                                });
                        }

                        function hydrateAllEditSerialSelectors() {
                            if (!isEditMaterialModeEnabled()) {
                                return;
                            }

                            $('#product-table-body tr[data-product-id]').each(function() {
                                hydrateEditRowSerialSelector($(this));
                            });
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

                            if (/^\d{2}\/\d{2}\/\d{4}$/.test(rawValue)) {
                                const [day, month, year] = rawValue.split('/');
                                return `${year}-${month}-${day}`;
                            }

                            const parsed = moment(rawValue, ['DD/MM/YYYY', 'YYYY-MM-DD', moment.ISO_8601], true);
                            return parsed.isValid() ? parsed.format('YYYY-MM-DD') : '';
                        }

                        function formatDateForDisplay(value) {
                            const normalized = normalizeDateInputValue(value);
                            if (!normalized) {
                                return '';
                            }

                            const [year, month, day] = normalized.split('-');
                            return `${day}/${month}/${year}`;
                        }

                        function setEditOrderDate(value) {
                            const apiValue = normalizeDateInputValue(value);
                            $('#order_date').val(apiValue);
                            $('#order_date_display').val(formatDateForDisplay(apiValue));
                        }

                        function getPackageDurationDays(value) {
                            const parsed = parseInt(value, 10);
                            return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
                        }

                        function getDefaultPackageStartDateEdit() {
                            const orderDate = normalizeDateInputValue($('#order_date').val()) || moment().format('YYYY-MM-DD');
                            return moment(orderDate, 'YYYY-MM-DD').add(1, 'day').format('YYYY-MM-DD');
                        }

                        function resolveEditPackageDates(durationDays, startDate = '', endDate = '') {
                            const normalizedStartDate = normalizeDateInputValue(startDate);
                            const normalizedEndDate = normalizeDateInputValue(endDate);
                            const validDurationDays = getPackageDurationDays(durationDays);

                            if (validDurationDays <= 0) {
                                return {
                                    start_date: normalizedStartDate,
                                    end_date: normalizedEndDate
                                };
                            }

                            const resolvedStartDate = normalizedStartDate || getDefaultPackageStartDateEdit();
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
                            if (Number(isPlan) !== 1) {
                                return baseName;
                            }

                            const validDurationDays = getPackageDurationDays(durationDays);
                            if (validDurationDays <= 0) {
                                return baseName;
                            }

                            return `${baseName} (${validDurationDays} days)`;
                        }

                        function initPackageDatePickers($scope = null) {
                            if (typeof $.fn.datetimepicker !== 'function') {
                                return;
                            }

                            const $container = $scope && $scope.length ? $scope : $(document);
                            $container.find('.package-date-input').each(function() {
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

                        function syncEditPackageDateFromInput($input, shouldFormatInput = false) {
                            const productId = String($input.data('product-id') || '').trim();
                            if (!productId) {
                                return;
                            }

                            const $row = $(`#product-table-body tr[data-product-id="${productId}"]`);
                            if (!$row.length) {
                                return;
                            }

                            const rawValue = String($input.val() || '').trim();
                            const normalizedDate = normalizeDateInputValue(rawValue);

                            if (shouldFormatInput) {
                                $input.val(formatDateForDisplay(normalizedDate));
                            }

                            if ($input.hasClass('start-date-input')) {
                                // Keep current row value while user is still typing an incomplete date.
                                if (rawValue === '' || normalizedDate) {
                                    $row.attr('data-start-date', normalizedDate);
                                }

                                const durationDays = getPackageDurationDays($row.attr('data-plan-duration-days'));
                                const resolvedStartDate = normalizeDateInputValue(String($row.attr('data-start-date') || '').trim());

                                if (durationDays > 0 && resolvedStartDate) {
                                    const computedEndDate = moment(resolvedStartDate, 'YYYY-MM-DD').add(durationDays - 1, 'days').format('YYYY-MM-DD');
                                    $row.attr('data-end-date', computedEndDate);
                                    $(`.package-end-date[data-product-id="${productId}"]`).val(formatDateForDisplay(computedEndDate));
                                }
                            } else if (rawValue === '' || normalizedDate) {
                                $row.attr('data-end-date', normalizedDate);
                            }
                        }

                        function fetchProductDetails(productId) {
                            return $.ajax({
                                url: `/api/getProductById/${productId}`,
                                type: 'GET',
                                headers: {
                                    "Authorization": "Bearer " + localStorage.getItem("authToken"),
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                        }

                        // Initialize Select2 with images and GST info
                        function formatProduct(product) {
                            if (!product.id) return product.text;

                            const $option = $(product.element);
                            const image = $option.data('image');
                            const name = $option.data('name');
                            const gstOption = $option.data('gst-option');
                            const productGst = $option.data('product-gst');

                            let gstBadge = '';
                            let gstDetails = '';

                            if (gstOption === 'with_gst' && productGst) {
                                try {
                                    const gstData = JSON.parse(productGst);
                                    if (Array.isArray(gstData) && gstData.length > 0) {
                                        const totalRate = gstData.reduce((sum, tax) => sum + parseFloat(tax.tax_rate || 0), 0);
                                        gstBadge = `<span class="badge bg-success ms-2">GST: ${totalRate}%</span>`;
                                        gstDetails = `<div class="small text-muted">`;
                                        gstData.forEach(tax => {
                                            gstDetails += `${tax.tax_name || 'GST'}: ${tax.tax_rate}%<br>`;
                                        });
                                        gstDetails += `</div>`;
                                    }
                                } catch (e) {
                                    gstBadge = `<span class="badge bg-success ms-2">With GST</span>`;
                                }
                            } else {
                                gstBadge = `<span class="badge bg-secondary ms-2">No GST</span>`;
                            }

                            return $(
                                `<span>
                <img src="${image}" class="img-flag" style="width: 20px; margin-right: 10px;" />
                ${name}
                ${gstBadge}
                ${gstDetails}
            </span>`
                            );
                        }

                        function productTypeMatcher(params, data) {
                            if (!data.id) {
                                return data;
                            }

                            const selectedPlanType = String($('#productTypeFilterEdit').val() || '0');
                            const selectedValues = $('.product-select').val() || [];
                            const optionPlanType = String(getOptionData($(data.element), 'is-plan', '0'));
                            const optionLocation = String(getOptionData($(data.element), 'located-in', '')).trim().toLowerCase();
                            const isAlreadySelected = selectedValues.includes(String(data.id));
                            const selectedLocation = getSelectedEditLocationFilter();

                            if ((selectedPlanType === '0' || selectedPlanType === '1') && optionPlanType !== selectedPlanType && !isAlreadySelected) {
                                return null;
                            }

                            if (selectedPlanType === '1' && selectedLocation && optionLocation !== selectedLocation && !isAlreadySelected) {
                                return null;
                            }

                            const term = $.trim(params.term || '').toLowerCase();
                            if (!term) {
                                return data;
                            }

                            const text = (data.text || '').toLowerCase();
                            return text.indexOf(term) > -1 ? data : null;
                        }

                        function getPlanTypeByProductId(productId) {
                            const $option = $('.product-select').find(`option[value="${productId}"]`);
                            return String(getOptionData($option, 'is-plan', '0'));
                        }

                        function enforceSinglePackageSelection(selectedProducts) {
                            const packageIds = selectedProducts.filter(productId => getPlanTypeByProductId(productId) === '1');
                            if (packageIds.length <= 1) {
                                return selectedProducts;
                            }

                            const latestPackageId = packageIds[packageIds.length - 1];
                            const normalizedProducts = selectedProducts.filter(productId => getPlanTypeByProductId(productId) !== '1');
                            normalizedProducts.push(latestPackageId);
                            return normalizedProducts;
                        }

                        let isApplyingPackageLimit = false;
                        let isApplyingProductTypeFilter = false;

                        function hasPackageRowsInTable() {
                            return $('#product-table-body tr[data-product-id]').filter(function() {
                                return Number($(this).data('is-plan') || 0) === 1;
                            }).length > 0;
                        }

                        function shouldShowPackageDateColumns() {
                            const selectedPlanType = String($('#productTypeFilterEdit').val() || 'all');
                            return selectedPlanType === '1' || hasPackageRowsInTable();
                        }

                        function getProductTableVisibleColumnCount() {
                            return shouldShowPackageDateColumns() ? 10 : 9;
                        }

                        function updateNoProductsRowColspan() {
                            $('#no-products-row td').attr('colspan', getProductTableVisibleColumnCount());
                        }

                        function renumberProductRows() {
                            $('#product-table-body tr[data-product-id]').each(function(index) {
                                $(this).children('td').first().text(index + 1);
                            });
                        }

                        function clearEditSelectedProducts() {
                            $('.product-select').val([]).trigger('change.select2');
                            $('#product-table-body tr[data-product-id]').remove();
                            if (!$('#no-products-row').length) {
                                $('#product-table-body').append(
                                    `<tr id="no-products-row"><td colspan="${getProductTableVisibleColumnCount()}" class="text-center">No products selected</td></tr>`
                                );
                            }
                            updateNoProductsRowColspan();
                            renderEditPackageDateSection();
                        }

                        function normalizeSinglePackageRows() {
                            if (isEditPackageEntryModeEnabled()) {
                                return;
                            }

                            const $packageRows = $('#product-table-body tr[data-product-id]').filter(function() {
                                return Number($(this).data('is-plan') || 0) === 1;
                            });

                            if ($packageRows.length <= 1) {
                                return;
                            }

                            const $rowToKeep = $packageRows.first();
                            const keepProductId = String($rowToKeep.data('product-id') || '');

                            $packageRows.not($rowToKeep).remove();

                            $('.product-select option').prop('selected', false);
                            if (keepProductId) {
                                $('.product-select').val([keepProductId]).trigger('change.select2');
                            }

                            renumberProductRows();
                        }

                        function updatePackageDateColumnVisibility() {
                            $('.package-date-column-header, td.package-date-column').addClass('d-none');
                            updateNoProductsRowColspan();
                        }

                        function renderEditPackageDateSection() {
                            let packageDateHtml = '';

                            $('#product-table-body tr[data-product-id]').each(function() {
                                const $row = $(this);
                                if (Number($row.data('is-plan') || 0) !== 1) {
                                    return;
                                }

                                const productId = String($row.data('product-id') || '');
                                const durationDays = getPackageDurationDays($row.attr('data-plan-duration-days'));
                                const resolvedDates = resolveEditPackageDates(
                                    durationDays,
                                    String($row.attr('data-start-date') || '').trim(),
                                    String($row.attr('data-end-date') || '').trim()
                                );
                                const existingStart = resolvedDates.start_date;
                                const existingEnd = resolvedDates.end_date;

                                $row.attr('data-start-date', existingStart);
                                $row.attr('data-end-date', existingEnd);

                                packageDateHtml += `
                                    <div class="package-date-fields start-end-date-box mb-2">
                                        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; width: 100%;">
                                            <div style="min-width: 0;">
                                                <label style="font-size: 16px; margin-bottom: 3px;">Start Date</label>
                                                <input type="text"
                                                       name="start_dates[${productId}]"
                                                       class="form-control form-control-sm start-date-input package-date-input package-start-date"
                                                       data-product-id="${productId}"
                                                       value="${formatDateForDisplay(existingStart)}"
                                                       placeholder="DD/MM/YYYY">
                                            </div>
                                            <div style="min-width: 0;">
                                                <label style="font-size: 16px; margin-bottom: 3px;">End Date</label>
                                                <input type="text"
                                                       name="end_dates[${productId}]"
                                                       class="form-control form-control-sm end-date-input package-date-input package-end-date"
                                                       data-product-id="${productId}"
                                                       value="${formatDateForDisplay(existingEnd)}"
                                                       placeholder="DD/MM/YYYY">
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });

                            $('#editPackageDateSectionContent').html(packageDateHtml);
                            $('#editPackageDateSection').toggle(packageDateHtml.trim().length > 0);
                            initPackageDatePickers($('#editPackageDateSection'));
                        }

                        function applyProductTypeFilterSelection() {
                            const selectedPlanType = String($('#productTypeFilterEdit').val() || 'all');
                            if (isEditPackageEntryModeEnabled()) {
                                return 0;
                            }

                            if (selectedPlanType !== '0' && selectedPlanType !== '1') {
                                return 0;
                            }

                            const $productSelect = $('.product-select');
                            const selectedProducts = $productSelect.val() || [];
                            const filteredProducts = selectedProducts.filter(productId => getPlanTypeByProductId(productId) === selectedPlanType);
                            const removedCount = selectedProducts.length - filteredProducts.length;

                            if (removedCount > 0) {
                                isApplyingProductTypeFilter = true;
                                $productSelect.val(filteredProducts).trigger('change');
                                isApplyingProductTypeFilter = false;
                            }

                            updatePackageDateColumnVisibility();
                            renderEditPackageDateSection();

                            return removedCount;
                        }

                        $('.product-select').select2({
                            templateResult: formatProduct,
                            templateSelection: formatProduct,
                            matcher: productTypeMatcher,
                            closeOnSelect: false,
                            width: '100%'
                        });

                        $('#productTypeFilterEdit').on('change', function() {
                            $('.product-select').select2('close');

                            if (isEditPackageEntryModeEnabled()) {
                                $('.product-select').trigger('change.select2');
                                applyEditMaterialModeUi();
                                calculateAllTotals();
                                calculatePaymentBreakdown();
                                return;
                            }

                            const removedCount = applyProductTypeFilterSelection();
                            $('.product-select').trigger('change.select2');
                            applyEditMaterialModeUi();
                            calculateAllTotals();
                            calculatePaymentBreakdown();

                            if (removedCount > 0) {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Selection Updated',
                                    text: 'Previously selected items from another type were removed automatically.'
                                });
                            }
                        });

                        $('#productLocationFilterEdit').on('change', function() {
                            $('.product-select').select2('close');
                            $('.product-select').trigger('change.select2');
                        });

                        $('.select2-labour').select2({
                            width: '100%'
                        });

                        // Initialize Customer Select2 with search by name, username, phone
                        $('#customer_id').select2({
                            placeholder: "Select Customer",
                            allowClear: true,
                            matcher: function(params, data) {
                                if ($.trim(params.term) === '') return data;
                                if (typeof data.text === 'undefined') return null;

                                var term     = params.term.toLowerCase();
                                var $option  = $(data.element);
                                var name     = (data.text || '').toLowerCase();
                                var username = ($option.data('username') || '').toLowerCase();
                                var phone    = String($option.data('phone') || '').toLowerCase();

                                if (name.indexOf(term) > -1 || username.indexOf(term) > -1 || phone.indexOf(term) > -1) {
                                    return data;
                                }
                                return null;
                            }
                        });

                        if ($.fn.select2) {
                            $('#payment_method, #payment_status, #paid_type, #bank_id').select2({
                                width: '100%'
                            });
                        }

                        function normalizeCustomerPhone(phone) {
                            return String(phone || '').replace(/\D/g, '').slice(0, 10);
                        }

                        $('#customer_phone').on('input', function() {
                            $(this).val(normalizeCustomerPhone($(this).val()));
                            $('.error_customerphone').text('');
                        });

                        // Handle customer selection change
                        $('#customer_id').on('change', function() {
                            var phone = $(this).find(':selected').data('phone');
                            var username = $(this).find(':selected').data('username');
                            var address = $(this).find(':selected').data('address');
                            $('#customer_phone').val(normalizeCustomerPhone(phone));
                            $('#customer_username').val(username || '');
                            $('#customer_address').val(address || '');
                            $('.error_customerphone').text('');
                        });
                        let previousEditPartyType = String($('#editPartyTypeSelector').val() || 'customer');
                        $('#editPartyTypeSelector').on('change', function() {
                            const currentPartyType = String($(this).val() || 'customer');
                            const switchedCustomerToStaff = previousEditPartyType === 'customer' && currentPartyType === 'staff';
                            if (isEditMaterialModeEnabled() && switchedCustomerToStaff) {
                                clearEditSelectedProducts();
                            }
                            applyEditPartyTypeUi();
                            applyEditMaterialModeUi();
                            calculateAllTotals();
                            previousEditPartyType = currentPartyType;
                        });




                        // Add product to table
                        function addProductToTable(productId, productName, productImage, productPrice, gstOption, productGst,
    existingGstDetails = null, unit = 'N/A', discount = 0, stock = 999999, isPlan = 0, startDate = '', endDate = '', planDurationDays = 0, rawSerialNo = '') {
                            const isMaterialEntry = String($('#order_entry_type_edit').val() || 'material').trim() === 'material';
                            const isMaterialCustomerMode = isEditMaterialCustomerPricingMode();
                            // Determine if this product has serial numbers defined
                            const productHasSerials = isMaterialEntry && (() => {
                                if (!rawSerialNo) return false;
                                const raw = String(rawSerialNo).trim();
                                if (!raw || raw === '[]' || raw === 'null') return false;
                                try {
                                    const parsed = JSON.parse(raw);
                                    return Array.isArray(parsed) ? parsed.filter(s => String(s).trim() !== '').length > 0 : raw !== '';
                                } catch (e) {
                                    return raw !== '';
                                }
                            })();
                            const normalizedInitialPrice = normalizeProductPrice(productPrice);
                            const resolvedPrice = (isMaterialEntry && !isMaterialCustomerMode)
                                ? 0
                                : (normalizedInitialPrice !== null ? normalizedInitialPrice : 0);
                            const rowCount = $('tbody tr[data-product-id]').length + 1;
                            let gstBadge = '';
                            let gstDetailsHtml = '';
                            let gstDetails = [];

                            // Use existing GST details if available (from order_items), otherwise use product GST
                            if (existingGstDetails) {
                                gstDetails = existingGstDetails;
                            } else if (gstOption === 'with_gst' && productGst) {
                                if (typeof productGst === 'string') {
                                    try {
                                        gstDetails = JSON.parse(productGst);
                                    } catch (e) {
                                        gstDetails = [];
                                    }
                                } else if (Array.isArray(productGst)) {
                                    gstDetails = productGst;
                                } else {
                                    gstDetails = [];
                                }
                            }

                            if (gstOption === 'with_gst' && gstDetails.length > 0) {
                                const totalRate = gstDetails.reduce((sum, tax) => sum + parseFloat(tax.tax_rate || 0), 0);
                                gstBadge = `<span class="gst-badge with">With GST (${totalRate}%)</span>`;

                                gstDetailsHtml = '<div class="product-gst-details">';
                                gstDetails.forEach(tax => {
                                    gstDetailsHtml += `<small>${tax.tax_name || 'GST'}: ${tax.tax_rate}%</small>`;
                                });
                                gstDetailsHtml += '</div>';
                            } else {
                                gstBadge = `<span class="gst-badge without">Without GST</span>`;
                                gstDetails = [];
                            }

                            const canEditPackageDates = Number(isPlan) === 1;
                            const resolvedPackageDates = canEditPackageDates
                                ? resolveEditPackageDates(planDurationDays, startDate, endDate)
                                : {
                                    start_date: normalizeDateInputValue(startDate),
                                    end_date: normalizeDateInputValue(endDate)
                                };
                            const normalizedStartDate = resolvedPackageDates.start_date;
                            const normalizedEndDate = resolvedPackageDates.end_date;

                            const isPackageProduct = Number(isPlan) === 1;
                            const quantityInputAttrs = isPackageProduct
                                ? 'value="1" readonly data-fixed-qty="1"'
                                : 'value="1"';

                            const newRow = `
<tr data-product-id="${productId}" data-gst-option="${gstOption}" data-product-gst='${JSON.stringify(gstDetails).replace(/'/g, "&#39;")}' data-stock="${stock || 999999}" data-is-plan="${isPackageProduct ? 1 : 0}" data-plan-duration-days="${getPackageDurationDays(planDurationDays)}" data-default-price="${resolvedPrice.toFixed(2)}" data-serial-no="" data-start-date="${normalizedStartDate}" data-end-date="${normalizedEndDate}">
                <td>${rowCount}</td>
                <td class="">
                    <a class="product-img">
                        <img src="${productImage}" alt="product" width="40">
                    </a>
                    <a href="javascript:void(0);">${getPackageDisplayName(productName, planDurationDays, isPlan)}</a>
                    ${gstBadge}
                </td>
                <td data-label="Unit">${unit}</td>
                <td data-label="QTY">
                    <input type="text"
                           name="quantities[${productId}]"
                           class="form-control quantity-input"
                           ${quantityInputAttrs}
                           step="1"
                           min="0"
                           style="width: 80px;">
                    <div class="serial-input-wrap mt-2 ${productHasSerials ? '' : 'd-none'}" data-has-serials="${productHasSerials ? '1' : '0'}">
                        <label class="mb-1" style="font-size: 11px; font-weight: 600; color: #374151;">Serial No</label>
                        <select name="serial_nos[${productId}]"
                               class="form-control serial-number-edit-select"
                               data-product-id="${productId}"
                               style="width: 100%;">
                            <option value="">Select serial number</option>
                        </select>
                    </div>
                </td>
                <td class="material-mode-hide-column" data-label="Price">
                    <input type="text"
                           name="prices[${productId}]"
                           class="form-control price-input"
                           value="${resolvedPrice.toFixed(2)}"
                           step="0.01"
                           min="0"
                           style="width: 90px;">
                </td>
                <td class="package-date-column" data-label="Package Date">
                    ${canEditPackageDates ? `
                        <div class="package-date-container">
                            <div>
                                <label>Start Date</label>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; min-width: 250px;">
                            <div style="flex: 1; min-width: 0;">
                                <label style="font-size: 16px; margin-bottom: 3px;">Start Date</label>
                                <input type="text"
                                       name="start_dates[${productId}]"
                                       class="form-control form-control-sm start-date-input package-date-input package-start-date"
                                       value="${formatDateForDisplay(normalizedStartDate)}"
                                       placeholder="DD/MM/YYYY">
                            </div>
                            <div>
                                <label>End Date</label>
                            <div style="flex: 1; min-width: 0;">
                                <label style="font-size: 16px; margin-bottom: 3px;">End Date</label>
                                <input type="text"
                                       name="end_dates[${productId}]"
                                       class="form-control form-control-sm end-date-input package-date-input package-end-date"
                                       value="${formatDateForDisplay(normalizedEndDate)}"
                                       placeholder="DD/MM/YYYY">
                            </div>
                        </div>
                    ` : ''}
                </td>
                <td class="material-mode-hide-column" data-label="Discount %">
                    <input type="text"
                           name="discounts[${productId}]"
                           class="form-control discount-input"
                           value="${discount}"
                           step="0.01"
                           min="0"
                           max="100"
                           style="width: 80px;">
                </td>
                <td class="gst-details-cell gst-details-column" data-label="GST Details">
                    ${gstDetailsHtml || '<span class="text-muted">No GST</span>'}
                </td>
                <td class="material-mode-hide-column" data-label="Total">
                    <span class="total-amount">${formatNumber(resolvedPrice)}</span>
                </td>
                <td data-label="Action">
                    <a href="javascript:void(0);" class="delete-set">
                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/delete.svg' }}" alt="svg">
                    </a>
                </td>
            </tr>
        `;

                            $('#no-products-row').remove();
                            $('tbody').append(newRow);
                            if (isPackageProduct) {
                                const $newRow = $('tbody tr[data-product-id="' + productId + '"]');
                                $newRow.find('.quantity-input').val('1');
                                $newRow.data('is-plan', 1);
                            }
                            initPackageDatePickers($('tbody tr[data-product-id="' + productId + '"]'));
                            updatePackageDateColumnVisibility();
                            renderEditPackageDateSection();
                            applyEditMaterialModeUi();

                            // Add event listeners
                            $('tbody tr[data-product-id="' + productId + '"] .quantity-input').on('input', calculateAllTotals);
                            $('tbody tr[data-product-id="' + productId + '"] .price-input').on('input', calculateAllTotals);
                            $('tbody tr[data-product-id="' + productId + '"] .discount-input').on('input', calculateAllTotals);
                            $('tbody tr[data-product-id="' + productId + '"] .delete-set').on('click', function() {
                                $(this).closest('tr').remove();
                                updateProductSelection();
                                toggleNoProductsMessage();
                                updatePackageDateColumnVisibility();
                                renderEditPackageDateSection();
                                calculateAllTotals();
                            });

                            hydrateEditRowSerialSelector($('tbody tr[data-product-id="' + productId + '"]'));
                            calculateAllTotals();
                        }

                        // Update product selection in dropdown
                        function updateProductSelection() {
                            const selectedProducts = $('tbody tr[data-product-id]').map(function() {
                                return $(this).data('product-id').toString();
                            }).get();
                            $('.product-select').val(selectedProducts).trigger('change');
                        }

                        // Toggle "no products" message
                        function toggleNoProductsMessage() {
                            if ($('tbody tr[data-product-id]').length === 0) {
                                $('tbody').append(
                                    `<tr id="no-products-row"><td colspan="${getProductTableVisibleColumnCount()}" class="text-center">No products selected</td></tr>`
                                );
                            }
                        }

                        // Calculate all totals including product-wise GST
                        function calculateAllTotals() {
                            let grossSubtotal = 0;
                            let totalPerItemDiscount = 0;
                            let netSubtotal = 0;
                            let totalGst = 0;
                            const gstOption = $('input[name="gst_option"]:checked').val();
                            const hasGlobalGst = gstOption === 'with_gst';

                            function getRowQuantity($row) {
                                if (Number($row.data('is-plan') || 0) === 1) {
                                    return 1;
                                }

                                return parseFloat($row.find('.quantity-input').val()) || 0;
                            }

                            // Calculate for each product
                            $('tbody tr[data-product-id]').each(function() {
                                const $row = $(this);
                                const quantity = getRowQuantity($row);
                                const price = resolveRowPrice($row);
                                const discountPercent = Math.max(0, Math.min(100, parseFloat($row.find('.discount-input').val()) || 0));
                                const productGstOption = $row.data('gst-option');
                                let productGstData = $row.data('product-gst') || [];

                                // If productGstData is a string, parse it
                                if (typeof productGstData === 'string' && productGstData.trim() !== '') {
                                    try {
                                        productGstData = JSON.parse(productGstData);
                                    } catch (e) {
                                        // console.error('Error parsing GST data', e);
                                        productGstData = [];
                                    }
                                }

                                if (!Array.isArray(productGstData)) {
                                    productGstData = [];
                                }

                                // Base product total (Gross)
                                const baseProductTotal = quantity * price;
                                grossSubtotal += baseProductTotal;

                                // 1. Calculate product GST if applicable (on FULL base price)
                                let productGstAmount = 0;
                                if (hasGlobalGst && productGstOption === 'with_gst' && Array.isArray(productGstData) &&
                                    productGstData.length > 0) {
                                    productGstData.forEach(tax => {
                                        const taxRate = parseFloat(tax.tax_rate || 0) / 100;
                                        productGstAmount += baseProductTotal * taxRate;
                                    });
                                    totalGst += productGstAmount;

                                    // Update GST details display
                                    const $gstCell = $row.find('.gst-details-cell');
                                    let gstHtml = '<div class="product-gst-details">';
                                    productGstData.forEach(tax => {
                                        const taxRate = parseFloat(tax.tax_rate || 0);
                                        const taxAmount = baseProductTotal * (taxRate / 100);
                                        gstHtml +=
                                            `<small>${tax.tax_name || 'GST'}: ${taxRate}% (${formatNumber(taxAmount)})</small>`;
                                    });
                                    gstHtml +=
                                        `<small style="font-weight: bold;">Total GST: ${formatNumber(productGstAmount)}</small>`;
                                    gstHtml += '</div>';
                                    $gstCell.html(gstHtml);
                                } else {
                                    // Update GST details display for non-GST products
                                    const $gstCell = $row.find('.gst-details-cell');
                                    if (hasGlobalGst && productGstOption === 'with_gst') {
                                        $gstCell.html('<span class="text-muted">With GST (0%)</span>');
                                    } else {
                                        $gstCell.html('<span class="text-muted">No GST</span>');
                                    }
                                }

                                const totalWithGst = baseProductTotal + productGstAmount;

                                // 2. Apply per-item discount on (Base + GST)
                                const itemDiscountAmount = totalWithGst * (discountPercent / 100);
                                totalPerItemDiscount += itemDiscountAmount;

                                const rowFinalTotal = totalWithGst - itemDiscountAmount;
                                netSubtotal += rowFinalTotal;

                                // Update row total display (all parts)
                                let rowTotalHtml = `
                                    <div style="color:#ff9f43;">
                                        <strong>Sub Total:</strong> ${formatCurrency(baseProductTotal)}
                                    </div>`;

                                if (productGstOption === 'with_gst') {
                                    rowTotalHtml += `
                                        <div style="color:#007bff;">
                                            <strong>GST Included:</strong> ${formatCurrency(totalWithGst)}
                                        </div>`;
                                }

                                if (itemDiscountAmount > 0) {
                                    rowTotalHtml += `
                                        <div style="color:red;">
                                            <strong>Discount:</strong> -${formatCurrency(itemDiscountAmount)}
                                        </div>`;
                                }

                                rowTotalHtml += `
                                    <div style="font-weight:bold; margin-top:4px; border-top:1px solid #ddd; padding-top:3px;color:green;">
                                        Final Total: ${formatCurrency(rowFinalTotal)}
                                    </div>`;

                                $row.find('.total-amount').html(rowTotalHtml);
                                if (Number($row.data('is-plan') || 0) === 1) {
                                    $row.find('.quantity-input').val('1');
                                }
                            });

                            // Update summary display
                            $('#subtotal-display').text(formatNumber(grossSubtotal));

                            // Total Discounts
                            $('#product-discount-total-display').text(formatNumber(totalPerItemDiscount));
                            const hasDiscounts = totalPerItemDiscount > 0;
                            const isMaterialMode = isEditMaterialModeEnabled();
                            const canShowPricingSummary = !isMaterialMode || isEditMaterialCustomerPricingMode();
                            $('.product-discount, .after-discount').toggle(canShowPricingSummary && hasDiscounts);

                            // After discount (Total with GST - Discount)
                            const afterDiscount = (grossSubtotal + totalGst) - totalPerItemDiscount;
                            const subtotalFormulaText =
                                `${formatCurrency(afterDiscount)}`;
                            $('#after-discount-display').text(subtotalFormulaText);

                            // Calculate labour cost
                            let labourSubtotal = 0;
                            $('.labour-item-row').each(function() {
                                const qty = parseFloat($(this).find('.labour-qty').val()) || 0;
                                const price = parseFloat($(this).find('.labour-price').val()) || 0;
                                labourSubtotal += qty * price;
                            });
                            $('#labour-cost-display').text(formatNumber(labourSubtotal));
                            $('.labour-cost').toggle(labourSubtotal > 0);

                            // Shipping cost
                            const isPackageEntryMode = isEditPackageEntryModeEnabled();
                            let shippingCost = parseFloat($('#shipping-input').val()) || 0;
                            if (isPackageEntryMode) {
                                shippingCost = 0;
                                $('#shipping-input').val('0');
                            }
                            $('#shipping-cost-display').text(formatNumber(shippingCost));
                            $('.shipping-cost').toggle(!isMaterialMode && !isPackageEntryMode && shippingCost > 0);

                            // TDS (applies only when enabled in settings)
                            const tdsPercentageInput = isTdsEnabled ? (parseFloat($('#tds-percentage-input').val()) || 0) : 0;
                            const tdsPercentage = Math.max(0, Math.min(100, tdsPercentageInput));
                            // if (isTdsEnabled) {
                            //     $('#tds-percentage-input').val(tdsPercentage.toFixed(2));
                            // }

                            const preTdsGrandTotal = afterDiscount + labourSubtotal + shippingCost;
                            const tdsAmount = isTdsEnabled ? (preTdsGrandTotal * tdsPercentage) / 100 : 0;

                            if (isTdsEnabled) {
                                $('#tds-percentage-display').text(formatNumber(tdsPercentage));
                                $('#tds-amount-display').text(`-${formatNumber(tdsAmount)}`);
                                $('#tds-amount-input').val(tdsAmount.toFixed(2));
                                $('.tds-summary').show();
                            } else {
                                $('.tds-summary').hide();
                            }

                            // Show/hide GST total
                            const $gstTotalLi = $('.total-gst');
                            if (hasGlobalGst && totalGst > 0) {
                                $gstTotalLi.show();
                                $('#total-gst-amount').text(formatNumber(totalGst));
                            } else {
                                $gstTotalLi.hide();
                            }

                            // Grand Total (After Discount + Labour + Shipping - TDS)
                            const grandTotal = preTdsGrandTotal - tdsAmount;
                            const roundedGrandTotal = Math.round(grandTotal);
                            const roundOffAmount = roundedGrandTotal - grandTotal;
                            $('#round-off-display').text(formatNumber(roundOffAmount));
                            $('#grand-total').text(formatNumber(roundedGrandTotal, 0));
                            calculatePaymentBreakdown();
                        }

                        // Bind events for recalculation
                        // $(document).on('input',
                        //     '.quantity-input, .price-input, .discount-input, #shipping-input, #tds-percentage-input, .labour-qty, .labour-price',
                        //     calculateAllTotals);

// $(document).on('input',
//     '.price-input, .discount-input, #shipping-input, #tds-percentage-input, .labour-qty, .labour-price',
//     calculateAllTotals);
$(document).on('input',
    '.price-input, .discount-input, #shipping-input, .labour-qty, .labour-price',
    calculateAllTotals);

// TDS: only recalculate on blur to avoid overwriting while typing
$(document).on('blur', '#tds-percentage-input', calculateAllTotals);

// While typing TDS: only update the display live, don't reformat the field
$(document).on('input', '#tds-percentage-input', function() {
    const rawVal = parseFloat($(this).val()) || 0;
    const tdsPercentage = Math.max(0, Math.min(100, rawVal));
    const grandTotalBeforeTds = parseFloat($('#grand-total').text().replace(/,/g, '')) || 0;
    const tdsAmount = (grandTotalBeforeTds * tdsPercentage) / 100;
    $('#tds-percentage-display').text(tdsPercentage.toFixed(2));
    $('#tds-amount-display').text(`-${tdsAmount.toFixed(2)}`);
    $('#tds-amount-input').val(tdsAmount.toFixed(2));
});

$(document).on('input', '.discount-input', function() {
    const normalizedDiscount = normalizeDiscountInputValue($(this).val(), false);
    $(this).val(normalizedDiscount);
});

$(document).on('blur', '.discount-input', function() {
    const normalizedDiscount = normalizeDiscountInputValue($(this).val(), true);
    $(this).val(normalizedDiscount === '' ? '0.00' : normalizedDiscount);
    calculateAllTotals();
});

// Quantity input: validate stock then recalculate
$(document).on('input', '.quantity-input', function() {
    const $input = $(this);
    const $row = $input.closest('tr');
    const isPackageRow = String($row.data('is-plan') ?? '0') === '1';
    const stock = parseFloat($row.data('stock'));
    const enteredQty = parseFloat($input.val()) || 0;
    const productName = $row.find('td:nth-child(2) a:last-of-type').text().trim() ||
                        $row.find('td:nth-child(2) a').last().text().trim() || 'this product';

    if (isPackageRow) {
        if ($input.val() !== '1') {
            $input.val('1');
        }
        calculateAllTotals();
        return;
    }

    // Only validate if stock is a real finite number (not 999999 placeholder)
    if (isFinite(stock) && stock < 999999 && enteredQty > stock) {
        Swal.fire({
            title: 'Stock Quantity Exceeded',
            text: `Only ${stock.toFixed(2)} quantity are available for '${productName}'.`,
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#ff9f43'
        }).then(() => {
            $input.val(stock.toFixed(2));
            calculateAllTotals();
        });
        return; // Don't recalculate until user dismisses
    }

    if (enteredQty < 0) {
        $input.val(0);
    }

    calculateAllTotals();
});
                        $(document).on('change', 'input[name="gst_option"], .select2-labour', calculateAllTotals);

                        $(document).on('change', '.select2-labour', function() {
                            const price = $(this).find(':selected').data('price') || 0;
                            $(this).closest('.labour-item-row').find('.labour-price').val(price);
                            calculateAllTotals();
                        });

                        // Labour items dynamic row handling
                        $(document).on('click', '.add-labour-item', function() {
                            const newRow = `
                                <div class="row mb-2 labour-item-row">
                                    <div class="col-lg-5 col-sm-4 col-4">
                                        <select name="labour_item_id[]" class="form-control select2-labour-new">
                                            <option value="">Select Labour Item</option>
                                            @foreach ($labourItems as $lItem)
                                                <option value="{{ $lItem->id }}" data-price="{{ $lItem->price }}">{{ $lItem->item_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-sm-3 col-3">
                                        <input type="number" name="labour_qty[]" class="form-control labour-qty" placeholder="Qty" value="1" min="0">
                                    </div>
                                    <div class="col-lg-3 col-sm-3 col-3">
                                        <input type="number" name="labour_price[]" class="form-control labour-price" placeholder="Price" value="0" min="0">
                                    </div>
                                    <div class="col-lg-1 col-sm-2 col-2">
                                        <button type="button" class="btn btn-success add-labour-item">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            `;

                            // Change current plus button to minus
                            $(this).removeClass('btn-success add-labour-item').addClass('btn-danger remove-labour-item')
                                .html('<i class="fas fa-times"></i>');

                            $('#labour-items-container').append(newRow);

                            // Initialize select2 for the new row
                            $('.select2-labour-new').select2({
                                width: '100%'
                            }).removeClass('select2-labour-new').addClass('select2-labour');
                        });

                        $(document).on('click', '.remove-labour-item', function() {
                            $(this).closest('.labour-item-row').remove();
                            calculateAllTotals();
                        });

                        function updateEditOrderPageTitle() {
                            const isQuotationMode = ($('#quotation_status').val() || '').toLowerCase() === 'quotation';
                            const entryType = String($('#order_entry_type_edit').val() || 'material');
                            const titleText = isQuotationMode ? 'Edit Quotation' : (entryType === 'package' ? 'Edit Subscription' : 'Edit Material Out');
                            $('#editOrderPageTitle').text(titleText);
                            document.title = titleText;
                        }

                        // Handle Quotation Toggle
                        function togglePaymentFields() {
                            updateEditOrderPageTitle();
                            togglePaymentInputLayout();
                            calculatePaymentBreakdown();
                            applyEditMaterialModeUi();
                        }

                        togglePaymentFields(); // Initial call

                        $('#payment_method').on('change', function() {
                            if (normalizePaymentMethod($(this).val()) === 'pending' && !$('#pending_date').val()) {
                                $('#pending_date').val($('#order_date').val() || '');
                            }
                            setSelect2Value('#paid_type', '');
                            $('#cash_amount').val('');
                            $('#online_amount').val('');
                            $('#pending_amount').val(parseMoney($('#pending_amount').data('prefill')).toFixed(2));
                            calculatePaymentBreakdown();
                        });

                        $('#payment_status').on('change', function() {
                            const status = $(this).val();

                            if (status === 'pending') {
                                setSelect2Value('#payment_method', 'pending');
                            } else {
                                syncPaidTypeWithStatus();

                                if (normalizePaymentMethod($('#payment_method').val()) === 'pending') {
                                    setSelect2Value('#payment_method', 'cash');
                                }
                            }

                            calculatePaymentBreakdown();
                        });

                        $('#paid_type').on('change', calculatePaymentBreakdown);
                        // $('#cash_amount, #online_amount').on('input', calculatePaymentBreakdown);

                        // Recalculate pending/status on blur only (so typing isn't interrupted)
$('#cash_amount, #online_amount').on('blur', calculatePaymentBreakdown);

// While typing: only update pending amount display live, don't reformat the field
$('#cash_amount, #online_amount').on('input', function() {
    const method = normalizePaymentMethod($('#payment_method').val());
    const grandTotal = getGrandTotalValue();
    const historicalPaidAmount = Math.min(grandTotal, parseMoney($('#pending_amount').data('paid-total')));
    const outstandingAmount = Math.max(0, grandTotal - historicalPaidAmount);

    let cashAmount = parseMoney($('#cash_amount').val());
    let onlineAmount = parseMoney($('#online_amount').val());
    let additionalPaid = 0;

    if (method === 'cash') {
        additionalPaid = Math.min(cashAmount, outstandingAmount);
    } else if (method === 'online') {
        additionalPaid = Math.min(onlineAmount, outstandingAmount);
    } else if (method === 'cash+online') {
        cashAmount = Math.min(cashAmount, outstandingAmount);
        onlineAmount = Math.min(onlineAmount, Math.max(outstandingAmount - cashAmount, 0));
        additionalPaid = Math.min(cashAmount + onlineAmount, outstandingAmount);
    }

    const pendingAmount = Math.max(outstandingAmount - additionalPaid, 0);
    $('#pending_amount').val(pendingAmount.toFixed(2));
});

                        $('#openAddBankModal').on('click', function() {
                            resetAddBankForm();
                            if (addBankModal) {
                                addBankModal.show();
                            }
                        });

                        $('#addBankForm').on('submit', function(e) {
                            e.preventDefault();

                            if (!validateAddBankForm()) {
                                return;
                            }

                            const authToken = localStorage.getItem("authToken");
                            const formData = new FormData(this);
                            if (selectedSubAdminId) {
                                formData.append('selectedSubAdminId', selectedSubAdminId);
                            }
                            formData.set('bank_name', $('#add_bank_name').val().trim());
                            formData.set('account_number', $('#add_account_number').val().trim());
                            formData.set('ifsc_code', $('#add_ifsc_code').val().trim().toUpperCase());
                            formData.set('branch_name', $('#add_branch_name').val().trim());
                            formData.set('opening_balance', parseMoney($('#add_opening_balance').val()).toFixed(2));

                            const $saveButton = $('#saveBankBtn');
                            $saveButton.prop('disabled', true).text('Saving...');

                            $.ajax({
                                url: '/api/banks',
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                    "Authorization": "Bearer " + authToken
                                },
                                success: function(response) {
                                    upsertBankOption(response.data || null);
                                    if (addBankModal) {
                                        addBankModal.hide();
                                    }

                                    Swal.fire({
                                        title: "Success",
                                        text: response.message || "Bank added successfully.",
                                        icon: "success",
                                        confirmButtonText: "OK",
                                        confirmButtonColor: "#ff9f43"
                                    });
                                },
                                error: function(xhr) {
                                    const errors = xhr.responseJSON?.errors || {};
                                    $('#addBankNameError').text(errors.bank_name ? errors.bank_name[0] : '');
                                    $('#addAccountNumberError').text(errors.account_number ? errors.account_number[0] : '');
                                    $('#addIfscCodeError').text(errors.ifsc_code ? errors.ifsc_code[0] : '');
                                    $('#addBranchNameError').text(errors.branch_name ? errors.branch_name[0] : '');
                                    $('#addOpeningBalanceError').text(errors.opening_balance ? errors.opening_balance[0] : '');
                                    $('#addBankStatusError').text(errors.status ? errors.status[0] : '');

                                    if (!Object.keys(errors).length) {
                                        Swal.fire({
                                            title: "Error",
                                            text: xhr.responseJSON?.message || "Failed to add bank.",
                                            icon: "error",
                                            confirmButtonText: "OK",
                                            confirmButtonColor: "#ff9f43"
                                        });
                                    }
                                },
                                complete: function() {
                                    $saveButton.prop('disabled', false).text('Save Bank');
                                }
                            });
                        });

                        // Handle product selection changes
                        $('.product-select').on('change', function() {
                            let selectedProducts = $(this).val() || [];

                            if (!isApplyingPackageLimit) {
                                const normalizedProducts = enforceSinglePackageSelection(selectedProducts);
                                if (normalizedProducts.length !== selectedProducts.length) {
                                    isApplyingPackageLimit = true;
                                    $(this).val(normalizedProducts).trigger('change');
                                    isApplyingPackageLimit = false;
                                    return;
                                }
                            }

                            if (!isEditPackageEntryModeEnabled() && !isApplyingProductTypeFilter) {
                                const selectedPlanType = String($('#productTypeFilterEdit').val() || 'all');
                                if (selectedPlanType === '0' || selectedPlanType === '1') {
                                    const filteredProducts = selectedProducts.filter(productId => getPlanTypeByProductId(productId) === selectedPlanType);
                                    if (filteredProducts.length !== selectedProducts.length) {
                                        isApplyingProductTypeFilter = true;
                                        $(this).val(filteredProducts).trigger('change');
                                        isApplyingProductTypeFilter = false;
                                        return;
                                    }
                                }
                            }

                            const existingProducts = $('tbody tr[data-product-id]').map(function() {
                                return $(this).data('product-id').toString();
                            }).get();
                            const addProductPromises = [];

                            // Add new products
                            selectedProducts.forEach(productId => {
                                if (!existingProducts.includes(productId)) {
                                    const option = $(this).find('option[value="' + productId + '"]');
                                    const optionName = getOptionData(option, 'name', option.text().trim());
                                    const optionImage = getOptionData(option, 'image', '');
                                    const optionGstOption = getOptionData(option, 'gst-option', 'without_gst');
                                    const optionProductGst = getOptionData(option, 'product-gst', '[]');
                                    const optionUnit = getOptionData(option, 'unit', 'N/A');
                                    const optionDiscount = getOptionData(option, 'discount', 0);
                                    const optionPrice = normalizeProductPrice(getOptionData(option, 'price'));
                                    const optionStartDate = normalizeDateInputValue(getOptionData(option, 'start-date', ''));
                                    const optionEndDate = normalizeDateInputValue(getOptionData(option, 'end-date', ''));
                                    const optionPlanDurationDays = getPackageDurationDays(getOptionData(option, 'plan-duration-days', 0));
                                    const optionSerialNo = getOptionData(option, 'serial-no', '');

                                    if (optionPrice !== null) {
                                     const optionStock = parseFloat(getOptionData(option, 'stock', 999999)) || 999999;
addProductToTable(
    productId,
    optionName,
    optionImage,
    optionPrice,
    optionGstOption,
    optionProductGst,
    null,
    optionUnit,
    optionDiscount,
    optionStock,
    parseInt(getOptionData(option, 'is-plan', 0), 10) || 0,
    optionStartDate,
    optionEndDate,
    optionPlanDurationDays,
    optionSerialNo
);
                                        return;
                                    }

                                    const fallbackRequest = fetchProductDetails(productId)
                                        .done(function(response) {
                                            const product = response.product || {};
                                            const fallbackPrice = normalizeProductPrice(product.price);
                                            const fallbackUnit = product.unit && product.unit.unit_name ?
                                                product.unit
                                                .unit_name : 'N/A';

                                         addProductToTable(
    productId,
    optionName || product.name || option.text().trim(),
    optionImage || product.image || '',
    fallbackPrice !== null ? fallbackPrice : 0,
    optionGstOption || product.gst_option || 'without_gst',
    optionProductGst || product.product_gst || '[]',
    null,
    optionUnit || fallbackUnit,
    optionDiscount,
    parseFloat(product.quantity ?? product.stock ?? 999999) || 999999,
    parseInt(getOptionData(option, 'is-plan', product.is_plan ?? 0), 10) || 0,
    optionStartDate || normalizeDateInputValue(product.start_date),
    optionEndDate || normalizeDateInputValue(product.end_date),
    optionPlanDurationDays || getPackageDurationDays(product.plan_duration_days),
    optionSerialNo || String(product.serial_no ?? '')
);
                                        })
                                        .fail(function() {
                                           addProductToTable(
    productId,
    optionName,
    optionImage,
    0,
    optionGstOption,
    optionProductGst,
    null,
    optionUnit,
    optionDiscount,
    parseFloat(getOptionData(option, 'stock', 999999)) || 999999,
    parseInt(getOptionData(option, 'is-plan', 0), 10) || 0,
    optionStartDate,
    optionEndDate,
    optionPlanDurationDays,
    optionSerialNo
);
                                        });

                                    addProductPromises.push(fallbackRequest);
                                }
                            });

                            // Remove unselected products
                            $('tbody tr[data-product-id]').each(function() {
                                const rowProductId = $(this).data('product-id').toString();
                                if (!selectedProducts.includes(rowProductId)) {
                                    $(this).remove();
                                }
                            });

                            $('tbody tr[data-product-id][data-is-plan="1"]').find('.quantity-input').val('1');

                            toggleNoProductsMessage();
                            updatePackageDateColumnVisibility();
                            renderEditPackageDateSection();
                            if (addProductPromises.length) {
                                $.when.apply($, addProductPromises).always(function() {
                                    hydrateAllEditSerialSelectors();
                                    calculateAllTotals();
                                });
                            } else {
                                hydrateAllEditSerialSelectors();
                                calculateAllTotals();
                            }
                        });

                        initPackageDatePickers($('#product-table-body'));

                        $(document).on('input', '.start-date-input.package-date-input', function() {
                            syncEditPackageDateFromInput($(this), false);
                        });

                        $(document).on('change', '.package-date-input', function() {
                            syncEditPackageDateFromInput($(this), true);
                        });

                        $(document).on('blur', '.package-date-input', function() {
                            syncEditPackageDateFromInput($(this), true);
                        });

                        $(document).on('change', '.serial-number-edit-select', function() {
                            const $select = $(this);
                            const serialNo = normalizeEditSerialNo($select.val());
                            const productId = String($select.data('product-id') || '').trim();
                            const $row = $(`#product-table-body tr[data-product-id="${productId}"]`);

                            if (!$row.length) {
                                return;
                            }

                            if (serialNo) {
                                const duplicateRow = $('#product-table-body tr[data-product-id]').filter(function() {
                                    if ($(this).is($row)) {
                                        return false;
                                    }

                                    const rowSerial = normalizeEditSerialNo($(this).attr('data-serial-no'));
                                    return rowSerial && rowSerial.toLowerCase() === serialNo.toLowerCase();
                                }).first();

                                if (duplicateRow.length) {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Duplicate Serial',
                                        text: 'This serial number is already selected in another row.'
                                    });
                                    $select.val('').trigger('change.select2');
                                    $row.attr('data-serial-no', '');
                                    return;
                                }
                            }

                            $row.attr('data-serial-no', serialNo || '');
                        });

                        // Initialize existing rows with their GST details from order_items
                        $('tbody tr[data-product-id]').each(function() {
                            const $row = $(this);
                            const productId = $row.data('product-id');

                            // Get GST details from the existing data attributes
                            let productGstData = $row.data('product-gst');

                            if (typeof productGstData === 'string' && productGstData.trim() !== '') {
                                try {
                                    const parsedGst = JSON.parse(productGstData);
                                    $row.data('product-gst', parsedGst);
                                } catch (e) {
                                    // console.error('Error parsing GST data:', e);
                                    $row.data('product-gst', []);
                                }
                            } else if (!productGstData) {
                                $row.data('product-gst', []);
                            }

                            // For material + staff mode, reset price to 0.
                            // For material + customer mode, keep DB/submitted price.
                            const isMaterialEntry = String($('#order_entry_type_edit').val() || 'material').trim() === 'material';
                            if (isMaterialEntry && !isEditMaterialCustomerPricingMode()) {
                                $row.find('.price-input').val('0.00');
                                $row.attr('data-default-price', '0.00');
                            }

                            // Add event listeners for existing rows
                            $row.find('.quantity-input').on('input', calculateAllTotals);
                            $row.find('.price-input').on('input', calculateAllTotals);
                            $row.find('.discount-input').on('input', calculateAllTotals);
                            $row.find('.delete-set').on('click', function() {
                                $(this).closest('tr').remove();
                                updateProductSelection();
                                toggleNoProductsMessage();
                                updatePackageDateColumnVisibility();
                                renderEditPackageDateSection();
                                calculateAllTotals();
                            });
                        });

                        if (!isEditPackageEntryModeEnabled()) {
                            normalizeSinglePackageRows();
                        }
                        updatePackageDateColumnVisibility();
                        renderEditPackageDateSection();
                        hydrateAllEditSerialSelectors();
                        calculateAllTotals();



                        const initialQuotationStatus = @json($sales->quotation_status ?? 'sales');

                        function resetUpdateButtonState() {
                            const $btn = $('#update-order-btn');
                            const $loader = $('#btn-loader');
                            const $btnText = $('#btn-text');

                            $btn.prop('disabled', false);
                            $loader.addClass('d-none');
                            $btnText.text('Update Order');
                        }

                        function clearOrderNumberError() {
                            $('#order_number_error').hide().text('');
                        }

                        function showOrderNumberError(message) {
                            $('#order_number_error').text(message).show();
                            $('#order_number').focus();
                        }

                        function handleOrderNumberValidationError(xhr) {
                            const orderNumberError = xhr?.responseJSON?.errors?.order_number?.[0];

                            if (orderNumberError) {
                                showOrderNumberError(orderNumberError);
                                return true;
                            }

                            return false;
                        }

                        function submitOrderUpdate(formData, authToken, successMessage = "Record updated successfully!") {
                            $.ajax({
                                url: `/api/update_sale`,
                                type: "POST",
                                headers: {
                                    "Authorization": "Bearer " + authToken,
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                },
                                data: formData,
                                success: function(response) {
                                    if (response.success) {
                                        Swal.fire({
                                            title: "Success!",
                                            text: successMessage,
                                            icon: "success",
                                            confirmButtonText: "OK",
                                            confirmButtonColor: "#ff9f43"
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = "{{ route('sales.list', $salesListRouteParams) }}";
                                            }
                                        });
                                    } else {
                                        resetUpdateButtonState();

                                        Swal.fire({
                                            title: "Error",
                                            text: response.message,
                                            icon: "error",
                                            confirmButtonText: "OK",
                                            confirmButtonColor: "#ff9f43"
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    resetUpdateButtonState();

                                    if (handleOrderNumberValidationError(xhr)) {
                                        return;
                                    }

                                    let message = 'An error occurred while updating the order';
                                    try {
                                        const res = xhr.responseJSON;
                                        if (res.message) {
                                            message = res.message;
                                        } else if (res.errors) {
                                            message = Object.values(res.errors).join('<br>');
                                        }
                                    } catch (e) {
                                        // console.error('Failed to parse error message:', e);
                                    }

                                    Swal.fire({
                                        title: "Error",
                                        html: message,
                                        icon: "error",
                                        confirmButtonText: "OK",
                                        confirmButtonColor: "#ff9f43"
                                    });
                                }
                            });
                        }

                        function convertQuotationToSale(orderId, authToken) {
                            $.ajax({
                                url: `/api/convert-quotation-to-sale/${orderId}`,
                                type: "POST",
                                headers: {
                                    "Authorization": "Bearer " + authToken,
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    if (response.status === true) {
                                        Swal.fire({
                                            title: "Success!",
                                            text: "Quotation converted to sale and order updated successfully!",
                                            icon: "success",
                                            confirmButtonText: "OK",
                                            confirmButtonColor: "#ff9f43"
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = "{{ route('sales.list', $salesListRouteParams) }}";
                                            }
                                        });
                                    } else {
                                        resetUpdateButtonState();

                                        Swal.fire({
                                            title: "Error",
                                            text: response.message || "Failed to convert quotation.",
                                            icon: "error",
                                            confirmButtonText: "OK",
                                            confirmButtonColor: "#ff9f43"
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    resetUpdateButtonState();

                                    let message = 'Failed to convert quotation.';
                                    try {
                                        const res = xhr.responseJSON;
                                        if (res.message) {
                                            message = res.message;
                                        } else if (res.error) {
                                            message = res.error;
                                        }
                                    } catch (e) {
                                        // console.error('Failed to parse error message:', e);
                                    }

                                    Swal.fire({
                                        title: "Error",
                                        text: message,
                                        icon: "error",
                                        confirmButtonText: "OK",
                                        confirmButtonColor: "#ff9f43"
                                    });
                                }
                            });
                        }

                        function updateQuotationBeforeConvert(formData, authToken) {
                            const updateData = {
                                ...formData,
                                quotation_status: initialQuotationStatus
                            };

                            $.ajax({
                                url: `/api/update_sale`,
                                type: "POST",
                                headers: {
                                    "Authorization": "Bearer " + authToken,
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                },
                                data: updateData,
                                success: function(response) {
                                    if (response.success) {
                                        convertQuotationToSale(formData.update_id, authToken);
                                    } else {
                                        resetUpdateButtonState();

                                        Swal.fire({
                                            title: "Error",
                                            text: response.message,
                                            icon: "error",
                                            confirmButtonText: "OK",
                                            confirmButtonColor: "#ff9f43"
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    resetUpdateButtonState();

                                    if (handleOrderNumberValidationError(xhr)) {
                                        return;
                                    }

                                    let message = 'An error occurred while updating the quotation';
                                    try {
                                        const res = xhr.responseJSON;
                                        if (res.message) {
                                            message = res.message;
                                        } else if (res.errors) {
                                            message = Object.values(res.errors).join('<br>');
                                        }
                                    } catch (e) {
                                        // console.error('Failed to parse error message:', e);
                                    }

                                    Swal.fire({
                                        title: "Error",
                                        html: message,
                                        icon: "error",
                                        confirmButtonText: "OK",
                                        confirmButtonColor: "#ff9f43"
                                    });
                                }
                            });
                        }

                        // Form submission handler
                        $(document).on("click", '#update-order-btn', function(e) {
                            var authToken = localStorage.getItem("authToken");
                            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

                            e.preventDefault();
                            clearOrderNumberError();
                            $('.error_customerphone').text('');

                            setEditOrderDate($('#order_date_display').val());

                            // Collect all form data
                             const formData = {
                                 update_id: $('#update_selse_id').val(),
                                 customer_id: $('#customer_id').val(),
                                 party_type: String($('#editPartyTypeSelector').val() || 'customer'),
                                customer_phone: normalizeCustomerPhone($('#customer_phone').val()),
                                customer_username: $('#customer_username').val(),
                                customer_address: $('#customer_address').val(),
                                entry_type: $('#order_entry_type_edit').val() || 'material',
                                staff_id: $('#staff_id').val() ? parseInt($('#staff_id').val(), 10) : null,
                                order_number: $('#order_number').val(),
                                order_date: normalizeDateInputValue($('#order_date').val()) || moment().format('YYYY-MM-DD'),
                                product_ids: [],
                                quantities: {},
                                prices: {},
                                discounts: {},
                                serial_nos: {},
                                start_dates: {},
                                end_dates: {},
                                discount: 0,
                                grand_total: $('#grand-total').text().replace(/[^0-9.]/g, ''),
                                gst_option: $('input[name="gst_option"]:checked').val(),
                                selectedSubAdminId: selectedSubAdminId || null,
                                remarks: $('#remarks').val(),
                                payment_method: $('#payment_method').val(),
                                status: $('#payment_status').val(),
                                paid_type: $('#paid_type').val(),
                                bank_id: $('#bank_id').val(),
                                cash_amount: $('#cash_amount').val() || 0,
                                online_amount: $('#online_amount').val() || 0,
                                pending_amount: $('#pending_amount').val() || 0,
                                payment_amount: Math.max(
                                    0,
                                    Math.max(
                                        0,
                                        getGrandTotalValue() - parseMoney($('#pending_amount').data('paid-total'))
                                    ) - parseMoney($('#pending_amount').val() || 0)
                                ).toFixed(2),
                                shipping: $('#shipping-input').val(),
                                tds_percentage: $('#tds-percentage-input').val() || 0,
                                tds_amount: $('#tds-amount-input').val() || 0,
                                pending_date: $('#pending_date').val() || null,
                                quotation_status: ($('#quotation_status').val() || 'sales').toLowerCase() === 'quotation' ? 'quotation' : 'sales',
                                labour_item_ids: [],
                                 labour_qtys: [],
                                 labour_prices: []
                             };
                             const selectedPartyType = String(formData.party_type || 'customer');
                              $('#customer_phone').val(formData.customer_phone);

                            // Collect labour items
                            $('.labour-item-row').each(function() {
                                const itemId = $(this).find('select[name="labour_item_id[]"]').val();
                                if (itemId) {
                                    formData.labour_item_ids.push(itemId);
                                    formData.labour_qtys.push($(this).find('.labour-qty').val());
                                    formData.labour_prices.push($(this).find('.labour-price').val());
                                }
                            });

                            // Collect product rows. Rows with qty 0 are removed from the update payload.
                            $('tbody tr[data-product-id]').each(function() {
                                const $row = $(this);
                                const productId = $row.data('product-id');
                                const isPackageRow = Number($row.data('is-plan') || 0) === 1;
                                const quantity = isPackageRow
                                    ? 1
                                    : (parseFloat($row.find('.quantity-input').val()) || 0);

                                if (quantity <= 0) {
                                    return;
                                }

                                formData.product_ids.push(productId.toString());
                                formData.quantities[productId] = isPackageRow ? '1' : $row.find('.quantity-input').val();
                                formData.prices[productId] = resolveRowPrice($row).toFixed(2);
                                formData.discounts[productId] = $row.find('.discount-input').val();
                                const selectedSerialNo = normalizeEditSerialNo($row.find('.serial-number-edit-select').val());
                                // Serial number is optional - submit null if not selected
                                formData.serial_nos[productId] = selectedSerialNo || null;
                                $row.attr('data-serial-no', selectedSerialNo || '');

                                // For package entries, start/end date inputs live in #editPackageDateSection
                                // (outside the table row), so look there first, then fall back to the row.
                                const $headerStartInput = $('#editPackageDateSection .start-date-input[data-product-id="' + productId + '"]');
                                const $headerEndInput   = $('#editPackageDateSection .end-date-input[data-product-id="' + productId + '"]');

                                const startVal = $headerStartInput.length
                                    ? $headerStartInput.val()
                                    : $row.find('.start-date-input').val();
                                const endVal = $headerEndInput.length
                                    ? $headerEndInput.val()
                                    : $row.find('.end-date-input').val();

                                formData.start_dates[productId] = normalizeDateInputValue(startVal) || null;
                                formData.end_dates[productId]   = normalizeDateInputValue(endVal)   || null;
                            });

                            // Validate
                            if (!formData.customer_id) {
                                Swal.fire({
                                    title: "Error",
                                    text: "Please select a customer",
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#ff9f43"
                                });
                                return;
                            }

                            if (formData.customer_phone && !/^\d{10}$/.test(formData.customer_phone)) {
                                $('.error_customerphone').text('Enter a valid 10-digit phone number');
                                return;
                            }

                            if (!formData.product_ids || formData.product_ids.length === 0) {
                                Swal.fire({
                                    title: "Error",
                                    text: "Please select at least one product",
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#ff9f43"
                                });
                                return;
                            }

                            const normalizedPaymentMethod = normalizePaymentMethod(formData.payment_method);
                            const paymentAmount = parseMoney(formData.payment_amount);
                            const cashAmount = parseMoney(formData.cash_amount);
                            const onlineAmount = parseMoney(formData.online_amount);
                            const historicalPaidAmount = Math.min(
                                getGrandTotalValue(),
                                parseMoney($('#pending_amount').data('paid-total'))
                            );
                            const outstandingAmount = Math.max(0, getGrandTotalValue() - historicalPaidAmount);
                            const isAttemptingNewPayment =
                                formData.quotation_status !== 'quotation' &&
                                normalizedPaymentMethod !== 'pending' &&
                                (
                                    paymentAmount > 0 ||
                                    cashAmount > 0 ||
                                    onlineAmount > 0 ||
                                    !!formData.paid_type ||
                                    !!formData.bank_id
                                );
                             if (formData.quotation_status !== 'quotation' && normalizedPaymentMethod === 'pending' && !formData.pending_date) {
                                 if (selectedPartyType === 'staff') {
                                     formData.pending_date = formData.order_date || $('#order_date').val() || moment().format('YYYY-MM-DD');
                                     $('#pending_date').val(formData.pending_date);
                                 } else {
                                     Swal.fire({
                                         title: "Error",
                                         text: "Please select pending date for pending payment.",
                                         icon: "error",
                                         confirmButtonText: "OK",
                                         confirmButtonColor: "#ff9f43"
                                     });
                                     return;
                                 }
                             }

                            if (normalizedPaymentMethod !== 'pending') {
                                formData.pending_date = null;
                            }

                            if (formData.quotation_status !== 'quotation' && ['online', 'cash+online'].includes(normalizedPaymentMethod) && !formData.bank_id) {
                                Swal.fire({
                                    title: "Error",
                                    text: "Please select a bank for bank payment.",
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#ff9f43"
                                });
                                return;
                            }

                            if (
                                isAttemptingNewPayment &&
                                outstandingAmount > 0 &&
                                paymentAmount <= 0
                            ) {
                                Swal.fire({
                                    title: "Error",
                                    text: "Please enter a valid payment amount.",
                                    icon: "error",
                                    confirmButtonText: "OK",
                                    confirmButtonColor: "#ff9f43"
                                });
                                return;
                            }

                            // Show loader and disable button
                            const $btn = $('#update-order-btn');
                            const $loader = $('#btn-loader');
                            const $btnText = $('#btn-text');

                            $btn.prop('disabled', true);
                            $loader.removeClass('d-none');
                            $btnText.text('Updating...');

                            const isConvertingToSale = initialQuotationStatus === 'quotation' &&
                                formData.quotation_status === 'sales';

                            if (isConvertingToSale) {
                                Swal.fire({
                                    title: "Convert To Sale?",
                                    text: "This quotation will be converted to a sale. Do you want to continue?",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonText: "Yes, Convert",
                                    cancelButtonText: "Cancel",
                                    confirmButtonColor: "#ff9f43",
                                    cancelButtonColor: "#6c757d"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        updateQuotationBeforeConvert(formData, authToken);
                                    } else {
                                        resetUpdateButtonState();
                                    }
                                });
                                return;
                            }

                            submitOrderUpdate(formData, authToken);
                        });

                        // Initial calculation
                        calculateAllTotals();

                        // Initialize customer phone on page load
                        const selectedCustomer = $('#customer_id').find(':selected');
                        if (selectedCustomer.length) {
                            $('#customer_phone').val(normalizeCustomerPhone(selectedCustomer.data('phone')));
                            $('#customer_username').val(selectedCustomer.data('username') || '');
                            $('#customer_address').val(selectedCustomer.data('address') || '');
                        }

                        $('#order_number').on('input', function() {
                            clearOrderNumberError();
                        });

                        calculatePaymentBreakdown();

                        // Initialize Created Date picker
                        const $orderDateDisplay = $('#order_date_display');
                        if ($orderDateDisplay.length && typeof $orderDateDisplay.datetimepicker === 'function') {
                            $orderDateDisplay.val(formatDateForDisplay($('#order_date').val()));
                            $orderDateDisplay.datetimepicker({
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

                            $orderDateDisplay.on('dp.change', function(e) {
                                const formattedDate = e.date
                                    ? e.date.format('YYYY-MM-DD')
                                    : normalizeDateInputValue($(this).val());
                                setEditOrderDate(formattedDate);
                            });

                            $orderDateDisplay.on('blur', function() {
                                setEditOrderDate($(this).val());
                            });
                        }
                    });
                </script>
            @endpush
