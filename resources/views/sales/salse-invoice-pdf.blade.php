<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice PDF</title>
    <style>
        @page {
            size: A4;
            margin: 4mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #000;
            background: #fff;
        }

        .sheet {
            /* border: 1px solid #000; */
            padding: 3px;
            box-sizing: border-box;
            min-height: 200mm;
            position: relative;
        }

        .watermark {
            position: absolute;
            top: 45%;
            left: 50%;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            transform: translate(-50%, -50%);
        }

        .watermark img {
            height: 140px;
            width: auto;
            max-width: none;
            max-height: none;
            opacity: 0.10;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            margin: 0;
        }

        .content {
            position: relative;
            z-index: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            table-layout: fixed;
        }

        td, th {
            border: 1px solid #000;
            padding: 3px 4px;
            vertical-align: top;
            word-wrap: break-word;
            border-color: #000;
            border-style: solid;
        }

        .stacked-table {
            margin-top: 0;
        }

        .stacked-table tr:first-child > td,
        .stacked-table tr:first-child > th {
            border-top: none;
        }

        .no-border,
        .no-border td,
        .no-border th {
            border: none !important;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-middle {
            vertical-align: middle;
        }

        .fw-bold {
            font-weight: bold;
        }

        .title {
            font-size: 11px;
            font-weight: bold;
            line-height: 1.1;
        }

        .tiny {
            font-size: 10px;
        }

        .small {
            font-size: 10px;
        }

        .normal {
            font-size: 10px;
        }

        .logo {
            max-width: 95px;
            max-height: 40px;
            display: block;
            margin: 3px auto 0;
        }

        .header-box td {
            height: 92px;
        }

        .party-box td {
            height: 68px;
        }

        .title-box {
            text-align: center;
            vertical-align: top;
            padding-top: 1px;
        }

        .title-box .title {
            font-size: 10px;
            letter-spacing: 0.2px;
        }

        .meta-cell {
            padding: 0;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .meta-table tr:first-child td {
            border-top: none;
        }

        .meta-table td:first-child {
            border-left: none;
        }

        .meta-table td:last-child {
            border-right: none;
        }

        .meta-cell table td {
            height: 24px;
            padding: 3px 5px;
        }

        .meta-logo {
            max-width: 54px;
            max-height: 24px;
            display: block;
            margin: 2px auto 0;
        }

        .header-left-cell {
            padding: 0;
        }

        .header-left-inner td {
            border: none;
            padding: 2px 3px;
            vertical-align: top;
        }

        .header-left-title {
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            line-height: 1.1;
            margin: 0 0 2px 0;
        }

        .header-logo-wrap {
            text-align: center;
            padding-top: 2px;
        }

        .header-logo-wrap img {
            max-width: 95px;
            max-height: 36px;
            display: inline-block;
        }

        .meta-top-row td {
            height: 20px;
            vertical-align: middle;
        }

        .meta-main-row td {
            height: 28px;
            vertical-align: top;
        }

        .meta-terms-row td {
            height: 18px;
            vertical-align: top;
        }

        .meta-terms-label {
            border-left: none !important;
            border-right: none !important;
        }

        .meta-terms-value {
            border-left: none !important;
            border-right: none !important;
        }

        .meta-terms-row.no-bottom-border td {
            border-bottom: none;
        }

        .meta-spacer-row td {
            border: none;
            height: 26px;
        }

        .meta-logo-cell {
            text-align: center;
            vertical-align: middle;
            padding: 0;
        }

        .meta-group-label {
            display: block;
            font-weight: bold;
            margin-bottom: 2px;
            white-space: nowrap;
        }

        .meta-group-value {
            display: block;
            font-weight: bold;
        }

        .meta-value-cell {
            font-weight: bold;
            text-align: left;
            vertical-align: middle;
        }

        .meta-label-cell {
            white-space: nowrap;
            vertical-align: middle;
        }

        .item-body td {
            border-top: none;
            border-bottom: none;
        }

        .item-body-last td {
            border-bottom: 1px solid #000;
        }

        .item-head th {
            font-size: 10px;
            font-weight: bold;
            text-align: center;
            line-height: 1.1;
            padding-top: 2px;
            padding-bottom: 2px;
        }

        .item-row td {
            height: 20px;
        }

        .description-cell {
            white-space: pre-line;

        }

        .description-primary {
            font-weight: bold;
        }

        .description-secondary {
            display: block;
            margin-top: 2px;
            font-size: 10px;
        }

        .filler-row td {
            height: 20px;
        }

        .totals-strip td {
            font-size: 10px;
            font-weight: bold;
            padding-top: 2px;
            padding-bottom: 2px;
        }

        .title-cell {
            text-align: center;
            vertical-align: top;
            padding-top: 1px;
        }

        .sign-area {
            height: 55px;
        }

        .footer-note {
            text-align: center;
            font-size: 9px;
            border: 1px solid #000;
            border-top: none;
            padding: 2px 0;
        }

        .qr-img {
            max-width: 95px;
            max-height: 95px;
        }

        .details-box {
            border: 1px solid #000;
            padding: 4px 5px;
            margin-bottom: 4px;
        }

        .details-box:last-child {
            margin-bottom: 0;
        }

        .details-label {
            display: block;
            font-weight: bold;
            /* margin-bottom: 2px; */
        }

        .details-separator {
            border-top: 1px solid #000;
            margin: 4px -4px 0;
            padding: 4px 4px 0;
        }

    </style>
</head>
<body>
@php
    $customerName = trim((string) ($customer['name'] ?? 'walk-in-customer'));
    $customerUsername = trim((string) ($customer['username'] ?? ''));
    $isQuotation = ($sales->quotation_status ?? '') === 'quotation';
    $entryType = strtolower((string) ($sales->entry_type ?? ''));
    $hasPackageItemsForHeader = collect($orderItems ?? [])->contains(function ($item) {
        return (int) ($item->product->is_plan ?? 0) === 1;
    });
    $hasMaterialItemsForHeader = collect($orderItems ?? [])->contains(function ($item) {
        return (int) ($item->product->is_plan ?? 0) !== 1;
    });
    $isPackageView = $entryType === 'package' || ($hasPackageItemsForHeader && !$hasMaterialItemsForHeader);

    $documentHeading = $isQuotation ? 'QUOTATION' : ($isPackageView ? 'SUBSCRIPTION INVOICE' : 'TAX INVOICE');
    $numberLabel = $isQuotation ? 'Quotation No.' : ($isPackageView ? 'Subscription No.' : 'Invoice No.');
    $dateLabel = $isQuotation ? 'Quotation Date' : ($isPackageView ? 'Subscription Date' : 'Dated');

    $logoBase64 = null;
    if (isset($setting->logo) && file_exists(storage_path('app/public/' . $setting->logo))) {
        $logoPath = storage_path('app/public/' . $setting->logo);
        $logoBase64 = 'data:' . mime_content_type($logoPath) . ';base64,' . base64_encode(file_get_contents($logoPath));
    }

    $qrBase64 = null;
    if (isset($setting->qr_code) && file_exists(storage_path('app/public/' . $setting->qr_code))) {
        $qrPath = storage_path('app/public/' . $setting->qr_code);
        $qrBase64 = 'data:' . mime_content_type($qrPath) . ';base64,' . base64_encode(file_get_contents($qrPath));
    }

    $subTotal = 0;
    $totalDiscount = 0;
    $totalGstAmount = 0;
    $labourTotal = 0;
    $shippingCharge = (float) ($sales->shipping ?? 0);

    foreach ($orderItems as $item) {
        $subTotal += ((float) ($item->price ?? 0) * (float) ($item->quantity ?? 0));
        $totalDiscount += (float) ($item->discount_amount ?? 0);
        $totalGstAmount += (float) ($item->product_gst_total ?? 0);
    }

    if (!empty($labourItems)) {
        foreach ($labourItems as $labour) {
            $labourTotal += ((float) ($labour->price ?? 0) * (float) ($labour->qty ?? 0));
        }
    }

    $afterDiscount = $subTotal + $totalGstAmount - $totalDiscount;
    $calculatedGrandTotal = $afterDiscount + $labourTotal + $shippingCharge + $totalGstAmount;
    $grandTotal = isset($sales->total_amount) ? (float) $sales->total_amount : $calculatedGrandTotal;

    $paidAmountValue = (float) ($paidAmount ?? 0);
    $upiDetails = trim((string) ($setting->upi_details ?? ''));

    if (!function_exists('formatInvoiceCurrencyExact')) {
        function formatInvoiceCurrencyExact($amount, $setting)
        {
            $num = number_format((float) $amount, 2, '.', '');
            if (($setting->currency_position ?? 'left') === 'right') {
                return $num . ($setting->currency_symbol ?? '₹');
            }
            return ($setting->currency_symbol ?? '₹') . $num;
        }
    }

    if (!function_exists('invoiceWordsExact')) {
        function invoiceWordsExact($number)
        {
            $dictionary = [
                0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five',
                6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten', 11 => 'eleven',
                12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen',
                17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
                40 => 'forty', 50 => 'fifty', 60 => 'sixty', 70 => 'seventy', 80 => 'eighty', 90 => 'ninety',
            ];

            if ($number < 21) {
                return $dictionary[$number];
            }
            if ($number < 100) {
                $tens = ((int) ($number / 10)) * 10;
                $units = $number % 10;
                return $dictionary[$tens] . ($units ? ' ' . $dictionary[$units] : '');
            }
            if ($number < 1000) {
                $hundreds = (int) ($number / 100);
                $remainder = $number % 100;
                return $dictionary[$hundreds] . ' hundred' . ($remainder ? ' and ' . invoiceWordsExact($remainder) : '');
            }
            $units = [10000000 => 'crore', 100000 => 'lakh', 1000 => 'thousand'];
            foreach ($units as $value => $label) {
                if ($number >= $value) {
                    $count = (int) ($number / $value);
                    $remainder = $number % $value;
                    return invoiceWordsExact($count) . ' ' . $label . ($remainder ? ' and ' . invoiceWordsExact($remainder) : '');
                }
            }
            return '';
        }
    }

    if (!function_exists('formatPlanDurationLabel')) {
        function formatPlanDurationLabel($durationDays)
        {
            $days = (int) $durationDays;
            if ($days <= 0) {
                return '';
            }

            if ($days % 365 === 0) {
                $years = (int) ($days / 365);
                return $years . ' ' . ($years === 1 ? 'Year' : 'Years');
            }

            if ($days % 30 === 0) {
                $months = (int) ($days / 30);
                return $months . ' ' . ($months === 1 ? 'Month' : 'Months') ;
            }

            if ($days % 7 === 0) {
                $weeks = (int) ($days / 7);
                return $weeks . ' ' . ($weeks === 1 ? 'Week' : 'Weeks');
            }

            return $days . ' Days';
        }
    }

    $amountInWords = strtoupper(invoiceWordsExact((int) round($grandTotal))) . ' ONLY';

    $taxSummary = [];
    foreach ($orderItems as $item) {
        $hsn = $item->product->hsn_sac_code ?? $item->product->hsn_code ?? $item->product->hsn ?? 'N/A';
        $taxable = ((float) ($item->price ?? 0) * (float) ($item->quantity ?? 0));
        if (!isset($taxSummary[$hsn])) {
            $taxSummary[$hsn] = [
                'taxable' => 0,
                'cgst_rate' => 0,
                'cgst_amount' => 0,
                'sgst_rate' => 0,
                'sgst_amount' => 0,
                'igst_rate' => 0,
                'igst_amount' => 0,
                'total_tax' => 0,
            ];
        }

        $taxSummary[$hsn]['taxable'] += $taxable;
        $taxSummary[$hsn]['total_tax'] += (float) ($item->product_gst_total ?? 0);

        $rowGstDetails = $item->product_gst_details;
        if (is_string($rowGstDetails)) {
            $rowGstDetails = json_decode($rowGstDetails, true);
            if (is_string($rowGstDetails)) {
                $rowGstDetails = json_decode($rowGstDetails, true);
            }
        }
        if (is_array($rowGstDetails) && isset($rowGstDetails['tax_name'])) {
            $rowGstDetails = [$rowGstDetails];
        }

        if (is_array($rowGstDetails)) {
            foreach ($rowGstDetails as $tax) {
                $taxName = strtoupper((string) ($tax['tax_name'] ?? ''));
                $taxRate = (float) ($tax['tax_rate'] ?? 0);
                $taxAmount = (float) ($tax['tax_amount'] ?? 0);

                if (str_contains($taxName, 'CGST')) {
                    $taxSummary[$hsn]['cgst_rate'] = $taxRate;
                    $taxSummary[$hsn]['cgst_amount'] += $taxAmount;
                } elseif (str_contains($taxName, 'SGST')) {
                    $taxSummary[$hsn]['sgst_rate'] = $taxRate;
                    $taxSummary[$hsn]['sgst_amount'] += $taxAmount;
                } elseif (str_contains($taxName, 'IGST')) {
                    $taxSummary[$hsn]['igst_rate'] = $taxRate;
                    $taxSummary[$hsn]['igst_amount'] += $taxAmount;
                }
            }
        }
    }

    $displayRows = [];
    foreach ($orderItems as $item) {
        $productName = trim((string) ($item->product->name ?? 'Product'));
        $isPlanItem = (int) ($item->product->is_plan ?? 0) === 1;
        $durationLabel = $isPlanItem ? formatPlanDurationLabel($item->product->plan_duration_days ?? 0) : '';
        $descriptionPrimary = $durationLabel !== '' ? $productName . ' ' . $durationLabel : $productName;
        $description = '<span class="description-primary">' . e($descriptionPrimary) . '</span>';

        if (!empty($item->start_date) || !empty($item->end_date)) {
            $description .= '<span class="description-secondary">' .
                e((!empty($item->start_date) ? date('d-m-Y', strtotime($item->start_date)) : '-') .
                (!empty($item->end_date) ? ' to ' . date('d-m-Y', strtotime($item->end_date)) : '')) .
                '</span>';
        }

        $serialNo = trim((string) ($item->serial_no ?? ''));
        if (!$isPackageView && $serialNo !== '') {
            $description .= '<span class="description-secondary"><strong>Serial No:</strong> ' . e($serialNo) . '</span>';
        }

        $displayRows[] = [
            'type' => 'item',
            'sr' => count($displayRows) + 1,
            'description' => $description,
            'hsn' => $item->product->hsn_sac_code ?? $item->product->hsn_code ?? $item->product->hsn ?? '',
            'qty' => $item->quantity ?? 0,
            'rate' => (float) ($item->price ?? 0),
            'discount' => (float) ($item->discount_amount ?? 0),
            'discount_percentage' => (float) ($item->discount_percentage ?? 0),
            'amount' => ((float) ($item->price ?? 0) * (float) ($item->quantity ?? 0)),
            'serial_no' => $serialNo,
        ];

        $rowGstDetails = $item->product_gst_details;
        if (is_string($rowGstDetails)) {
            $rowGstDetails = json_decode($rowGstDetails, true);
            if (is_string($rowGstDetails)) {
                $rowGstDetails = json_decode($rowGstDetails, true);
            }
        }
        if (is_array($rowGstDetails) && isset($rowGstDetails['tax_name'])) {
            $rowGstDetails = [$rowGstDetails];
        }

        if (is_array($rowGstDetails)) {
            foreach ($rowGstDetails as $tax) {
                $displayRows[] = [
                    'type' => 'tax',
                    'sr' => '',
                    'description' => e(strtoupper(($tax['tax_name'] ?? 'GST') . ' @' . ((float) ($tax['tax_rate'] ?? 0)) . '%')),
                    'hsn' => '',
                    'qty' => '',
                    'rate' => '',
                    'discount' => '',
                    'discount_percentage' => '',
                    'amount' => (float) ($tax['tax_amount'] ?? 0),
                    'serial_no' => '',
                ];
            }
        }
    }

    $maxRows = 11;
    $fillerCount = max(0, $maxRows - count($displayRows));
    $showRateAmountColumns = collect($orderItems ?? [])->contains(function ($item) {
        $rate = (float) ($item->price ?? 0);
        $amount = $rate * (float) ($item->quantity ?? 0);
        return $rate > 0 || $amount > 0;
    });
    $showDiscountColumn = strtolower((string) ($sales->party_type ?? '')) === 'customer'
        && strtolower((string) ($sales->entry_type ?? '')) === 'material'
        && (float) $totalDiscount > 0;
    $showTaxSection = (float) $totalGstAmount > 0;
@endphp

<div class="sheet">
    @if($logoBase64)
        <div class="watermark">
            <img src="{{ $logoBase64 }}" alt="Watermark">
        </div>
    @endif

    <p style="text-align: center; font-size: 14px;">TAX INVOICE</p>
    <div class="content">
        <table class="header-box">
            <tr>
                <td style="width:44%;" class="header-left-cell">
                    <table class="header-left-inner" style="border: none;">
                        <tr style="border:none;">
                            <td style="width:50%;">
                                <div class="fw-bold normal">{{ $setting->name ?? '' }}</div>
                                <div class="small">{{ $setting->address ?? '' }}</div>
                                @if(!empty($setting->state_code))
                                    <div class="small">State Name: Gujarat</div>
                                    <div class="small">PAN: {{ $setting->pan_card ?? '' }}</div>
                                @endif
                                @if(!empty($setting->gst_num))
                                    <div class="small">GSTIN/UIN: {{ $setting->gst_num }}</div>
                                @endif
                                @if(!empty($setting->cin_number))
                                    <div class="small">CIN: {{ $setting->cin_number }}</div>
                                @endif
                                @if(!empty($setting->email))
                                    <div class="small">E-Mail: {{ $setting->email }}</div>
                                @endif
                            </td>
                            <td style="width:20%;" class="title-cell">
                                @if($logoBase64)
                                    <div class="header-logo-wrap">
                                        <img src="{{ $logoBase64 }}" alt="Logo">
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width:44%;" class="meta-cell">
                    <table class="meta-table ">
                        <tr class="meta-main-row">
                            <td style="width:31%;" class="tiny">
                                <span class="meta-group-label">{{ $numberLabel }}</span>
                                <span class="meta-group-value">{{ $sales->order_number ?? '-' }}</span>
                            </td>
                            <td style="width:43%;" class="tiny">
                                <span class="meta-group-label">{{ $dateLabel }}</span>
                                <span class="meta-group-value">{{ !empty($sales->created_at) ? date('d-m-Y', strtotime($sales->created_at)) : '-' }}</span>
                            </td>
                            <td style="width:26%;" class="meta-logo-cell">
                                @if($logoBase64)
                                    <img class="meta-logo" src="{{ $logoBase64 }}" alt="Mark">
                                @endif
                            </td>
                        </tr>
                        <tr class="meta-terms-row no-bottom-border">
                            <td class="fw-bold tiny meta-terms-label">Terms of Delivery</td>
                            <td colspan="2" class="tiny meta-terms-value">{{ $sales->payment_terms ?? '' }}</td>
                        </tr>
                        @if(!empty(trim((string) ($sales->remarks ?? ''))))
                            <tr class="meta-terms-row no-bottom-border">
                                <td class="fw-bold tiny meta-terms-label">Remarks</td>
                                <td colspan="2" class="tiny meta-terms-value">{{ $sales->remarks }}</td>
                            </tr>
                        @endif
                        <tr class="meta-spacer-row">
                            <td colspan="3">&nbsp;</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="party-box stacked-table">
            <tr>
                <td style="width:50%;">
                    <div class="small">Buyer (Billed To):</div>
                    <div class="fw-bold small">{{ strtoupper($customerName !== '' ? $customerName : 'WALK-IN-CUSTOMER') }}</div>
                    @if(!empty($customer['address']))
                        <div class="small">{{ $customer['address'] }}</div>
                    @endif
                    @if(!empty($customer['state_code']))
                        <div class="small">State: {{ $customer['state_code'] }}</div>
                    @endif
                    @if(!empty($customer['gst_number']))
                        <div class="small">GST: {{ $customer['gst_number'] }}</div>
                    @endif
                    @if(!empty($customer['phone']))
                        <div class="small">Mobile: {{ $customer['phone'] }}</div>
                    @endif
                    @if(!empty($customerUsername) && strtolower($customerUsername) !== strtolower($customerName))
                        <div class="small">Username: {{ $customerUsername }}</div>
                    @endif
                    
                </td>
                <td style="width:50%;">
                    <div class="small">Installation Address:</div>
                    <div class="fw-bold small">{{ strtoupper($customerName !== '' ? $customerName : ($setting->name ?? '')) }}</div>
                    @if(!empty($customer['address']))
                        <div class="small">{{ $customer['address'] }}</div>
                    @elseif(!empty($setting->address))
                        <div class="small">{{ $setting->address }}</div>
                    @endif
                </td>
            </tr>
        </table>

        <table class="stacked-table">
            <thead class="item-head">
                <tr>
                    <th style="width:8%;">Sr No.</th>
                    <th style="width:{{ $showRateAmountColumns ? ($showDiscountColumn ? '40%' : '44%') : '70%' }};">Description of Goods</th>
                    <th style="width:13%;">HSN/SAC</th>
                    <th style="width:{{ $showRateAmountColumns ? ($showDiscountColumn ? '9%' : '10%') : '9%' }};">Quantity</th>
                    @if($showRateAmountColumns)
                        <th style="width:{{ $showDiscountColumn ? '10%' : '11%' }};">Rate</th>
                        @if($showDiscountColumn)
                            <th style="width:10%;">Discount</th>
                        @endif
                        <th style="width:{{ $showDiscountColumn ? '10%' : '15%' }};">Amount</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($displayRows as $row)
                    <tr class="item-row item-body @if($fillerCount === 0 && $loop->last) item-body-last @endif">
                        <td class="text-center tiny">{{ $row['sr'] }}</td>
                        <td class="description-cell tiny @if($row['type'] === 'tax') text-right @endif">{!! $row['description'] !!}</td>
                        <td class="text-center tiny">{{ $row['hsn'] }}</td>
                        <td class="text-center tiny">{{ $row['qty'] }}</td>
                        @if($showRateAmountColumns)
                            <td class="text-right tiny">
                                @if($row['rate'] !== '')
                                    {{ number_format((float) $row['rate'], 2, '.', '') }}
                                @endif
                            </td>
                            @if($showDiscountColumn)
                                <td class="text-right tiny">
                                    @if($row['discount'] !== '')
                                        {{ formatInvoiceCurrencyExact((float) $row['discount'], $setting) }}
                                        @if((float) ($row['discount_percentage'] ?? 0) > 0)
                                            <br><span style="font-size:9px;">({{ number_format((float) $row['discount_percentage'], 2, '.', '') }}%)</span>
                                        @endif
                                    @endif
                                </td>
                            @endif
                            <td class="text-right tiny">
                                {{ number_format((float) $row['amount'], 2, '.', '') }}
                            </td>
                        @endif
                    </tr>
                @endforeach

                @for($i = 0; $i < $fillerCount; $i++)
                    <tr class="filler-row item-body @if($i === $fillerCount - 1) item-body-last @endif">
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        @if($showRateAmountColumns)
                            <td>&nbsp;</td>
                            @if($showDiscountColumn)
                                <td>&nbsp;</td>
                            @endif
                            <td>&nbsp;</td>
                        @endif
                    </tr>
                @endfor
            </tbody>
        </table>

        @if($showRateAmountColumns)
            <table class="totals-strip stacked-table">
                <tr>
                    <td style="width:70%; border-right:none;">&nbsp;</td>
                    <td style="width:15%; border-left:none;" class="text-right">Total Chargeable</td>
                    <td style="width:15%;" class="text-right">{{ formatInvoiceCurrencyExact($grandTotal, $setting) }}</td>
                </tr>
            </table>

            <table class="stacked-table">
                <tr>
                    <td style="width:85%;">
                        <div class="tiny fw-bold">Amount Chargeable(In Words):</div>
                        <div class="tiny fw-bold">{{ $amountInWords }}</div>
                    </td>
                    <td style="width:15%;" class="text-right">
                        <div class="tiny fw-bold">E. &amp; O.E</div>
                    </td>
                </tr>
            </table>
        @endif

        @if($showTaxSection)
            <table class="stacked-table">
                <thead>
                    <tr>
                        <th rowspan="2" style="width:18%;" class="tiny">HSN/SAC</th>
                        <th rowspan="2" style="width:16%;" class="tiny text-right">Taxable Value</th>
                        <th colspan="2" style="width:24%;" class="tiny">Central Tax</th>
                        <th colspan="2" style="width:24%;" class="tiny">State Tax</th>
                        <th rowspan="2" style="width:18%;" class="tiny text-right">Total Tax Amount</th>
                    </tr>
                    <tr>
                        <th class="tiny text-right">Rate</th>
                        <th class="tiny text-right">Amount</th>
                        <th class="tiny text-right">Rate</th>
                        <th class="tiny text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($taxSummary as $hsn => $taxRow)
                        <tr>
                            <td class="tiny text-center">{{ $hsn }}</td>
                            <td class="text-right tiny">{{ number_format((float) $taxRow['taxable'], 2, '.', '') }}</td>
                            <td class="text-right tiny">{{ $taxRow['cgst_rate'] > 0 ? number_format((float) $taxRow['cgst_rate'], 2, '.', '') . '%' : '-' }}</td>
                            <td class="text-right tiny">{{ number_format((float) $taxRow['cgst_amount'], 2, '.', '') }}</td>
                            <td class="text-right tiny">{{ $taxRow['sgst_rate'] > 0 ? number_format((float) $taxRow['sgst_rate'], 2, '.', '') . '%' : '-' }}</td>
                            <td class="text-right tiny">{{ number_format((float) $taxRow['sgst_amount'], 2, '.', '') }}</td>
                            <td class="text-right tiny">{{ number_format((float) $taxRow['total_tax'], 2, '.', '') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center tiny">No tax data available</td>
                        </tr>
                    @endforelse
                    <tr>
                        <td class="text-right tiny fw-bold">Total Tax</td>
                        <td class="text-right tiny fw-bold">{{ number_format((float) $subTotal, 2, '.', '') }}</td>
                        <td class="text-center tiny fw-bold">-</td>
                        <td class="text-right tiny fw-bold">{{ number_format((float) (collect($taxSummary)->sum('cgst_amount')), 2, '.', '') }}</td>
                        <td class="text-center tiny fw-bold">-</td>
                        <td class="text-right tiny fw-bold">{{ number_format((float) (collect($taxSummary)->sum('sgst_amount')), 2, '.', '') }}</td>
                        <td class="text-right tiny fw-bold">{{ number_format((float) $totalGstAmount, 2, '.', '') }}</td>
                    </tr>
                </tbody>
            </table>

            <table class="stacked-table">
                <tr>
                    <td>
                        <div class="tiny fw-bold">Tax Amount (in Words): {{ $amountInWords }}</div>
                    </td>
                </tr>
            </table>
        @endif

        <table class="stacked-table">
            <tr>
                @if($showTaxSection)
                    <td style="width:44%;">
                        <div class="">
                            <span class="tiny details-label">Company's Bank Details:</span>
                            <div class="tiny">Bank Name: {{ $setting->bank_name ?? 'N/A' }}</div>
                            <div class="tiny">A/c No.: {{ $setting->ac_no ?? 'N/A' }}</div>
                            <div class="tiny">Branch: {{ $setting->branch ?? 'N/A' }}</div>
                            <div class="tiny">IFSC Code: {{ $setting->ifsc_code ?? 'N/A' }}</div>
                        </div>
                        <div class="details-separator">
                            <span class="tiny details-label">UPI Details:</span>
                            <div class="tiny details-preline">
                                @if($upiDetails !== '')
                                    {!! nl2br(e($upiDetails)) !!}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="width:24%;" class="text-center text-middle">
                        @if($qrBase64)
                            <img class="qr-img" src="{{ $qrBase64 }}" alt="QR Code">
                        @endif
                    </td>
                @endif
                <td style="width:{{ $showTaxSection ? '32%' : '100%' }};" class="text-center">
                    <div class="tiny fw-bold">For {{ strtoupper($setting->name ?? 'COMPANY') }}</div>
                    <div class="sign-area"></div>
                    <div class="tiny fw-bold">Authorised Signatory</div>
                </td>
            </tr>
        </table>

        <div class="footer-note">This is a Computer Generated Invoice</div>
    </div>
</div>
</body>
</html>
