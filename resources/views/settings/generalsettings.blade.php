@extends('layout.app')

@section('title', 'Shop Settings')

@section('content')
    <style>
        @media screen and (max-width: 768px) {
            .form-group {
                margin-bottom: 15px !important;
            }

            .image-upload input[type=file] {
                height: 115px !important;
            }
        }
    </style>

    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Shop & Company Settings</h4>
            </div>
            <div class="page-btn">
                <a href="{{ route('auth.profile') }}" class="btn btn-added">View Profile</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="shop-tab" data-bs-toggle="tab" data-bs-target="#shop-settings"
                            type="button" role="tab" aria-controls="shop-settings" aria-selected="true">
                            🏪 Shop Settings
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="rules-tab" data-bs-toggle="tab" data-bs-target="#company-rules"
                            type="button" role="tab" aria-controls="company-rules" aria-selected="false">
                            🏢 Company Rules
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content mt-4" id="settingsTabsContent">
                    <!-- ================= SHOP SETTINGS TAB ================= -->
                    <div class="tab-pane fade show active" id="shop-settings" role="tabpanel" aria-labelledby="shop-tab">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Name<span class="manitory">*</span></label>
                                    <input type="text" id="shop_name" placeholder="Enter Title">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Email<span class="manitory">*</span></label>
                                    <input type="text" id="email" placeholder="Enter email">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Phone<span class="manitory">*</span></label>
                                    <input type="text" id="phone" placeholder="Enter Phone">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>State Code</label>
                                    <input type="text" id="state_code" placeholder="Enter State Code">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>GST Number</label>
                                    <input type="text" id="gst_num" placeholder="Enter GST Number">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>CIN Number</label>
                                    <input type="text" id="cin_number" placeholder="Enter CIN Number">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Bank Name<span class="manitory">*</span></label>
                                    <input type="text" id="bank_name" placeholder="Enter Bank Name">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Branch<span class="manitory">*</span></label>
                                    <input type="text" id="branch" placeholder="Enter Branch">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>A/C No.<span class="manitory">*</span></label>
                                    <input type="number" id="ac_no" class="form-control" placeholder="Enter A/C No.">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>IFSC Code<span class="manitory">*</span></label>
                                    <input type="text" id="ifsc_code" placeholder="Enter IFSC Code">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>PAN Card Number</label>
                                    <input type="text" id="pan_card" placeholder="Enter PAN Card Number">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>UPI Details</label>
                                    <textarea type="text" id="upi_details" placeholder="Enter UPI Details" class="form-control"></textarea>
                                </div>
                            </div>



                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Currency Symbol <span class="manitory">*</span></label>
                                    <select id="currency_symbol" class="form-select">
                                        <option value="₹" selected>₹ (Indian Rupee)</option>
                                        <option value="$">$ (US Dollar)</option>
                                        <option value="€">€ (Euro)</option>
                                        <option value="£">£ (British Pound)</option>
                                        <option value="¥">¥ (Japanese Yen)</option>
                                        <option value="₩">₩ (South Korean Won)</option>
                                        <option value="₽">₽ (Russian Ruble)</option>
                                        <option value="₺">₺ (Turkish Lira)</option>
                                        <option value="₫">₫ (Vietnamese Dong)</option>
                                        <option value="฿">฿ (Thai Baht)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label for="currency_position" class="form-label">
                                        Currency Symbol Position
                                    </label>
                                    <select class="form-select" id="currency_position" name="currency_position" required>
                                        <option value="left">Left (e.g. ₹100 or $100)</option>
                                        <option value="right">Right (e.g. 100₹ or 100$)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Low Stock Warning Quantity</label>
                                    <input type="number" id="low_stock" class="form-control"
                                        placeholder="Enter Low Stock Warning Quantity">
                                    <small id="lowStockError" class="text-danger d-none">Low Stock Quantity cannot be
                                        negative.</small>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Shop Address<span class="manitory">*</span></label>
                                    <textarea id="address" placeholder="Enter Address" rows="3" class="form-control"></textarea>
                                    <div class="d-flex justify-content-between align-items-start mt-1">
                                        <small id="coordinateLookupStatus" class="text-muted" style="line-height:1.2;"></small>
                                        <button type="button" class="btn btn-sm btn-primary ms-2 flex-shrink-0" id="btnFetchCoordinates" style="padding: 2px 8px; font-size: 11px;">Get GPS from Address</button>
                                    </div>
                                </div>
                            </div>


                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Logo</label>
                                    <div class="image-upload">
                                        <input type="file" id="logo" accept="image/*">
                                        <div class="image-uploads">
                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/upload.svg' }}"
                                                alt="img">
                                            <h4>Drag and drop a file to upload</h4>
                                        </div>
                                    </div>
                                    <img id="logo_preview" src="" alt="Logo Preview"
                                        style="display:none; max-width: 100px; margin-top: 10px;">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6 d-none">
                                <div class="form-group">
                                    <label>Shop Favicon</label>
                                    <div class="image-upload">
                                        <input type="file" id="favicon" accept="image/*">
                                        <div class="image-uploads">
                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/upload.svg' }}"
                                                alt="img">
                                            <h4>Drag and drop a file to upload</h4>
                                        </div>
                                    </div>
                                    <img id="favicon_preview" src="" alt="Favicon Preview"
                                        style="display:none; max-width: 50px; margin-top: 10px;">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop QR Code Image</label>
                                    <div class="image-upload">
                                        <input type="file" id="qr_code" accept="image/*">
                                        <div class="image-uploads">
                                            <img src="{{ env('ImagePath') . '/admin/assets/img/icons/upload.svg' }}"
                                                alt="img">
                                            <h4>Drag and drop a file to upload</h4>
                                        </div>
                                    </div>
                                    <img id="qr_preview" src="" alt="QR Preview"
                                        style="display:none; max-width: 50px; margin-top: 10px;">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Invoice Size</label>
                                    <select id="invoice_size" name="invoice_size" class="form-select">
                                        <option value="small"
                                            {{ old('invoice_size', $setting->invoice_size ?? 'big') == 'small' ? 'selected' : '' }}>
                                            Small Size Invoice</option>
                                        <option value="big"
                                            {{ old('invoice_size', $setting->invoice_size ?? 'big') == 'big' ? 'selected' : '' }}>
                                            Big Size Invoice</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Send Mail</label>
                                    <select id="send_mail" name="send_mail" class="form-select">
                                        <option value="1">On</option>
                                        <option value="0">Off</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Financial Year</label>
                                    <select id="financial_year" name="financial_year" class="form-select">
                                        <option value="1">On</option>
                                        <option value="0">Off</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>TDS Apply</label>
                                    <select id="tds_apply" name="tds_apply" class="form-select">
                                        <option value="1">On</option>
                                        <option value="0">Off</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Office Latitude</label>
                                    <input type="text" id="office_latitude" class="form-control"
                                        placeholder="Enter Latitude">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Office Longitude</label>
                                    <input type="text" id="office_longitude" class="form-control"
                                        placeholder="Enter Longitude">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Radius (m)</label>
                                    <input type="number" id="office_radius" class="form-control"
                                        placeholder="e.g. 200" min="0">
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <a href="javascript:void(0);" class="btn btn-submit me-2"
                                    id="btn-setting-submit">Submit</a>
                            </div>
                        </div>
                    </div>

                    <!-- ================= COMPANY RULES TAB ================= -->
                    <div class="tab-pane fade" id="company-rules" role="tabpanel" aria-labelledby="rules-tab">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Working Hours (per day)<span class="manitory">*</span></label>
                                    <input type="text" id="working_hours" class="form-control" placeholder="HH:MM" maxlength="5">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Sunday Off?</label>
                                    <div class="d-flex align-items-center gap-3 mt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sunday_off"
                                                id="sunday_yes" value="yes">
                                            <label class="form-check-label" for="sunday_yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sunday_off"
                                                id="sunday_no" value="no" checked>
                                            <label class="form-check-label" for="sunday_no">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Saturday Off?</label>
                                    <div class="d-flex align-items-center gap-3 mt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="saturday_off"
                                                id="saturday_yes" value="yes">
                                            <label class="form-check-label" for="saturday_yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="saturday_off"
                                                id="saturday_no" value="no" checked>
                                            <label class="form-check-label" for="saturday_no">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Grace Period<span class="manitory">*</span></label>
                                    <input type="text" id="grace_period" class="form-control" placeholder="HH:MM" maxlength="5">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Lunch Break</label>
                                    <input type="number" id="lunch_break" class="form-control" placeholder="Enter minutes">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Overtime After (hours)</label>
                                    <input type="number" step="0.5" id="overtime_after_hours" class="form-control" placeholder="e.g. 9">
                                    <small class="text-muted">Hours after which overtime starts (e.g. 9 for 8h shift + 1h grace)</small>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Company Open Time<span class="manitory">*</span></label>
                                    <input type="time" id="open_time" class="form-control">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Company Close Time<span class="manitory">*</span></label>
                                    <input type="time" id="close_time" class="form-control">
                                </div>
                            </div>

                            <div class="col-lg-12 mt-4">
                                <h5>Security Settings</h5>
                                <hr>
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <div class="form-group">
                                    <label>Location Check on Login</label>
                                    <div class="d-flex align-items-center gap-3 mt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="location_check_enabled"
                                                id="location_check_on" value="1">
                                            <label class="form-check-label" for="location_check_on">ON (Check GPS location)</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="location_check_enabled"
                                                id="location_check_off" value="0" checked>
                                            <label class="form-check-label" for="location_check_off">OFF (Allow anywhere)</label>
                                        </div>
                                    </div>
                                    <small class="text-muted">If ON, staff must be within the radius of their assigned office location to log in and clock in.</small>
                                </div>
                            </div>

                            <!-- <div class="col-lg-12 mt-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>Attendance Login Addresses</h5>
                                    <button type="button" class="btn btn-primary btn-sm" id="addAttendanceLocationBtn">+ Add Location</button>
                                </div>
                                <hr>
                                <div id="attendanceLocationsContainer">
                                   Dynamic rows will be added here
                                </div>
                            </div> -->

                            <div class="col-lg-12 mt-3">
                                <a href="javascript:void(0);" class="btn btn-submit me-2" id="saveCompanyRules">Save
                                    Rules</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            const ImagePath = "{{ env('ImagePath') }}";
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            const $generalSettingsBtn = $("#btn-setting-submit");
            const $addressField = $("#address");
            const $officeLatitudeField = $("#office_latitude");
            const $officeLongitudeField = $("#office_longitude");
            const $coordinateLookupStatus = $("#coordinateLookupStatus");
            const generalSettingsBtnDefaultHtml = $generalSettingsBtn.html();
            let lastGeocodedAddress = "";
            let geocodeRequest = null;
            let geocodeDebounceTimer = null;

            function toggleGeneralSettingsBtnLoading(isLoading) {
                if (isLoading) {
                    $generalSettingsBtn
                        .addClass("disabled")
                        .attr("aria-disabled", "true")
                        .html(
                            '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Saving...'
                        );
                } else {
                    $generalSettingsBtn
                        .removeClass("disabled")
                        .removeAttr("aria-disabled")
                        .html(generalSettingsBtnDefaultHtml);
                }
            }

            // Auto-format for Working Hours & Grace Period as HH:MM
            $('#working_hours, #grace_period').on('input', function() {
                let val = $(this).val().replace(/[^0-9]/g, '');
                if (val.length > 2) {
                    val = val.substring(0, 2) + ':' + val.substring(2, 4);
                }
                $(this).val(val);
            });

            let url = "{{ route('general-settings.show') }}";
            if (selectedSubAdminId) {
                url += "?selectedSubAdminId=" + selectedSubAdminId;
            }

            function loadGeneralSettings() {
                $.ajax({
                    url: url,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        const settings = response.settings;

                        // 🏢 Company Rules
                        $("#working_hours").val(settings.working_hours ? settings.working_hours
                            .substring(0, 5) : '');
                        $("#grace_period").val(settings.grace_period ? settings.grace_period.substring(
                            0, 5) : '');
                        $("#lunch_break").val(settings.lunch_break ?? '');
                        $("#open_time").val(settings.open_time ? settings.open_time.substring(0, 5) :
                            '');
                        $("#close_time").val(settings.close_time ? settings.close_time.substring(0, 5) :
                            '');
                        $("#overtime_after_hours").val(settings.overtime_after_hours ?? '');

                        // Sunday Off
                        if (settings.sunday_off === "yes") {
                            $("#sunday_yes").prop("checked", true);
                        } else {
                            $("#sunday_no").prop("checked", true);
                        }

                        // Saturday Off
                        if (settings.saturday_off === "yes") {
                            $("#saturday_yes").prop("checked", true);
                        } else {
                            $("#saturday_no").prop("checked", true);
                        }

                        // Location Check Enabled
                        if (settings.location_check_enabled) {
                            $("#location_check_on").prop("checked", true);
                        } else {
                            $("#location_check_off").prop("checked", true);
                        }

                        // Attendance Locations
                        const locationsContainer = $("#attendanceLocationsContainer");
                        locationsContainer.empty();
                        if (response.attendanceLocations && response.attendanceLocations.length > 0) {
                            response.attendanceLocations.forEach(loc => {
                                addAttendanceLocationRow(loc);
                            });
                        }

                        // 🏦 General Info (already working)
                        $("#low_stock").val(settings.low_stock);
                        $("#shop_name").val(settings.name);
                        $("#gst_num").val(settings.gst_num);
                        $("#cin_number").val(settings.cin_number);
                        $("#email").val(settings.email);
                        $("#phone").val(settings.phone);
                        $("#state_code").val(settings.state_code);
                        $addressField.val(settings.address);
                        $officeLatitudeField.val(settings.office_latitude ?? '');
                        $officeLongitudeField.val(settings.office_longitude ?? '');
                        $("#office_radius").val(settings.office_radius ?? '200');
                        lastGeocodedAddress = (settings.address || '').trim();
                        $("#bank_name").val(settings.bank_name);
                        $("#branch").val(settings.branch);
                        $("#ac_no").val(settings.ac_no);
                        $("#ifsc_code").val(settings.ifsc_code);
                        $("#pan_card").val(settings.pan_card);
                        $("#upi_details").val(settings.upi_details);
                        $("#invoice_size").val(settings.invoice_size || 'big');
                        $("#send_mail").val(
                            settings.send_mail === null || settings.send_mail === undefined
                            ? '1'
                            : String(Number(settings.send_mail))
                        );
                        $("#financial_year").val(
                            settings.financial_year === null || settings.financial_year === undefined
                            ? '1'
                            : String(Number(settings.financial_year))
                        );
                        $("#tds_apply").val(
                            settings.tds_apply === null || settings.tds_apply === undefined
                            ? '1'
                            : String(Number(settings.tds_apply))
                        );

                        if (settings.currency_position) {
                            $("#currency_position").val(settings.currency_position).trigger("change");
                        }
                        $("#currency_symbol").val(settings.currency_symbol);

                        // Logos and Images
                        if (settings.logo) {
                            $("#logo_preview").attr("src", ImagePath + '/storage/' + settings.logo)
                                .show();
                        }
                        if (settings.favicon) {
                            $("#favicon_preview").attr("src", ImagePath + '/storage/' + settings
                                .favicon).show();
                        }
                        if (settings.qr_code) {
                            $("#qr_preview").attr("src", ImagePath + '/storage/' + settings.qr_code)
                                .show();
                        }
                    }
                });
            }

            function setCoordinateStatus(message, type = "muted") {
                $coordinateLookupStatus
                    .removeClass("text-muted text-success text-danger text-warning")
                    .addClass(`text-${type}`)
                    .text(message || "");
            }

            function fillCoordinateFields(coordinates) {
                $officeLatitudeField.val(coordinates && coordinates.latitude !== null && coordinates.latitude !== undefined ? coordinates.latitude : '');
                $officeLongitudeField.val(coordinates && coordinates.longitude !== null && coordinates.longitude !== undefined ? coordinates.longitude : '');
            }

            // =================================================================
            // GEOCODING ENGINE — Nominatim Only (Free, No Key)
            // Searches Building Name + Area + City + Pincode via Nominatim.
            // =================================================================

            // ── Address Parser ────────────────────────────────────────────────
            // Noise prefixes to skip when finding building name
            // e.g. "Ground Floor, Ascon Plaza, ..." → skip "Ground Floor", pick "Ascon Plaza"
            var FLOOR_PREFIXES = [
                /^ground\s*floor/i, /^first\s*floor/i, /^second\s*floor/i,
                /^third\s*floor/i, /^\d+(st|nd|rd|th)\s*floor/i,
                /^floor\s*\d+/i, /^gf[\s,]/i, /^ff[\s,]/i,
                /^shop\s*(no\.?|#?)/i, /^flat\s*(no\.?|#?)/i,
                /^unit\s*(no\.?|#?)/i, /^office\s*(no\.?|#?)/i,
                /^room\s*(no\.?|#?)/i, /^plot\s*(no\.?|#?)/i,
                /^door\s*(no\.?|#?)/i, /^house\s*(no\.?|#?)/i,
                /^\d+\/\d+/, /^[A-Z]?\d+$/, /^\d+[-–]\d+/
            ];

            function isNoisePart(str) {
                var s = str.trim();
                if (/^[A-Za-z]?\d+$/.test(s)) return true;
                for (var i = 0; i < FLOOR_PREFIXES.length; i++) {
                    if (FLOOR_PREFIXES[i].test(s)) return true;
                }
                return false;
            }

            function extractAddressParts(rawAddress) {
                const raw = rawAddress.trim();
                const parts = raw.split(',').map(function(p) { return p.trim(); }).filter(Boolean);

                const pinMatch = raw.match(/\b(\d{6})\b/);
                const pincode = pinMatch ? pinMatch[1] : '';

                let buildingName = '';
                for (var pi = 0; pi < Math.min(parts.length, 4); pi++) {
                    var candidate = parts[pi].replace(/^[A-Za-z]?\/?\d+[,\s]*/, '').trim();
                    if (!isNoisePart(parts[pi]) && candidate.length > 2 && !/^\d/.test(candidate)) {
                        buildingName = candidate;
                        break;
                    }
                }
                if (!buildingName) buildingName = parts[0] || '';

                const cleanParts = parts.map(function(p) {
                    return p.replace(/[-–]?\s*\d{6}\b/, '').replace(/[-–]+\s*$/, '').trim();
                }).filter(function(p) {
                    return p && !isNoisePart(p) && !/^\d[\d\s\/\-]*$/.test(p);
                });

                const indianStates = ['gujarat','maharashtra','rajasthan','madhya pradesh',
                    'uttar pradesh','karnataka','tamil nadu','telangana','andhra pradesh',
                    'west bengal','kerala','punjab','haryana','bihar','odisha','jharkhand',
                    'chhattisgarh','assam','goa','himachal pradesh','uttarakhand',
                    'jammu and kashmir','manipur','meghalaya','mizoram','nagaland',
                    'sikkim','tripura','arunachal pradesh','delhi'];
                let state = '', stateIdx = -1;
                for (let i = cleanParts.length - 1; i >= 0; i--) {
                    if (indianStates.indexOf(cleanParts[i].toLowerCase()) !== -1) {
                        state = cleanParts[i]; stateIdx = i; break;
                    }
                }

                let city = '';
                if (stateIdx > 0) city = cleanParts[stateIdx - 1];
                else if (cleanParts.length >= 2) city = cleanParts[cleanParts.length - 1];

                const noiseWords = ['behind','near','nr.','opp','opposite','beside',
                    'school','road','lane','nagar','society','gam','behind','above','below'];
                let area = '';
                const cityIdx = city ? cleanParts.indexOf(city) : -1;
                if (cityIdx > 0) {
                    for (let i = cityIdx - 1; i >= 0; i--) {
                        const c = cleanParts[i].toLowerCase();
                        if (c !== buildingName.toLowerCase() &&
                            !noiseWords.some(function(w){ return c.indexOf(w) !== -1; })) {
                            area = cleanParts[i]; break;
                        }
                    }
                }

                console.log('[Geocoder] Parsed → Building:', buildingName, '| Area:', area, '| City:', city, '| State:', state, '| Pin:', pincode);
                return { buildingName: buildingName, area: area, city: city, state: state, pincode: pincode };
            }

            // ── Location validator ────────────────────────────────────────────
            function isInCorrectLocation(resultCity, resultState, resultCounty, addrParts) {
                const wantCity  = (addrParts.city  || '').toLowerCase();
                const wantState = (addrParts.state || '').toLowerCase();
                const rCity   = (resultCity   || '').toLowerCase();
                const rState  = (resultState  || '').toLowerCase();
                const rCounty = (resultCounty || '').toLowerCase();
                if (wantCity && rCity  && (rCity.indexOf(wantCity)  !== -1 || wantCity.indexOf(rCity)  !== -1)) return true;
                if (wantCity && rCounty && rCounty.indexOf(wantCity) !== -1) return true;
                if (wantState && rState && (rState.indexOf(wantState) !== -1 || wantState.indexOf(rState) !== -1)) return true;
                return false;
            }

            // ── Building name validator ───────────────────────────────────────
            function nameContainsBuilding(resultName, buildingName) {
                if (!resultName || !buildingName) return false;
                return resultName.toLowerCase().trim().indexOf(buildingName.toLowerCase().trim()) !== -1;
            }

            // =================================================================
            // GEOCODING ENGINE — Nominatim (Pincode-First, India-Restricted)
            // =================================================================

            // Extract pincode (6 digits) from address string
            function extractPincode(address) {
                var m = address.match(/\b(\d{6})\b/);
                return m ? m[1] : '';
            }

            // Extract all comma-separated tokens as candidate keywords
            function extractKeywords(address) {
                return address.split(',').map(function(p) { return p.trim(); }).filter(Boolean);
            }

            // Score a Nominatim result by how many address keywords appear in display_name
            function scoreResult(result, keywords) {
                var name = (result.display_name || '').toLowerCase();
                var score = 0;
                keywords.forEach(function(kw) {
                    if (kw.length > 2 && name.indexOf(kw.toLowerCase()) !== -1) score++;
                });
                // Pincode match is highest priority
                var addr = result.address || {};
                var pc = addr.postcode || '';
                keywords.forEach(function(kw) {
                    if (/^\d{6}$/.test(kw) && pc === kw) score += 10;
                });
                return score;
            }

            // =================================================================
            // LOCAL BUILDING CACHE — for buildings NOT in OpenStreetMap
            // Add known building names here (lowercase key) with exact coords.
            // =================================================================
            var LOCAL_BUILDING_CACHE = {
                'ascon plaza': {
                    lat: '21.1930357',
                    lon: '72.7961940',
                    name: 'Ascon Plaza, Anand Mahal Road, Adajan, Surat, Gujarat 395009',
                    attemptStr: 'Local Cache'
                }
                // Add more buildings here as needed:
                // 'your building name': { lat: '...', lon: '...', name: '...' },
            };

            // Check local cache by building name (case-insensitive)
            function checkLocalCache(buildingName) {
                if (!buildingName) return null;
                return LOCAL_BUILDING_CACHE[buildingName.toLowerCase().trim()] || null;
            }

            // Fetch Nominatim and return the best-scored result
            function nominatimFetch(q, keywords) {
                var url = 'https://nominatim.openstreetmap.org/search?'
                    + 'q=' + encodeURIComponent(q)
                    + '&format=json&addressdetails=1&countrycodes=in&limit=10&accept-language=en';
                console.log('[Geocoder] Querying:', q);
                return fetch(url, { headers: { 'User-Agent': 'omsai-erp/1.0' } })
                    .then(function(r) { return r.ok ? r.json() : []; })
                    .then(function(data) {
                        if (!data || !data.length) return null;
                        // Sort by score descending
                        var sorted = data.slice().sort(function(a, b) {
                            return scoreResult(b, keywords) - scoreResult(a, keywords);
                        });
                        var best = sorted[0];
                        return {
                            lat: parseFloat(best.lat).toFixed(7),
                            lon: parseFloat(best.lon).toFixed(7),
                            name: best.display_name.substring(0, 100),
                            matchType: 'building',
                            attemptStr: 'Auto'
                        };
                    })
                    .catch(function() { return null; });
            }

            // Extract building name from comma-separated address.
            // Skips noise tokens like "204", "1st Floor", "Shop No" etc.
            function extractBuildingName(address) {
                var SKIP = [
                    /^(shop|office|flat|unit|room|plot|door|house|floor|gf|ff)\b/i,
                    /^\d+(st|nd|rd|th)?\s*(floor|fl)?\.?$/i,
                    /^[a-z]?\d+$/i,
                    /^\d+[-–\/]\d+$/i
                ];
                var parts = address.split(',').map(function(p){ return p.trim(); }).filter(Boolean);
                for (var i = 0; i < parts.length; i++) {
                    var p = parts[i].replace(/^\d+[,\s]*/, '').trim(); // strip leading house num
                    var skip = false;
                    for (var s = 0; s < SKIP.length; s++) {
                        if (SKIP[s].test(parts[i]) || SKIP[s].test(p)) { skip = true; break; }
                    }
                    if (!skip && p.length > 3 && !/^\d/.test(p)) return p;
                }
                return '';
            }

            // Extract city: last meaningful word before pincode / state
            function extractCity(address) {
                var parts = address.split(',').map(function(p){ return p.trim().replace(/[-–]\s*\d{6}/, '').trim(); }).filter(Boolean);
                var states = ['gujarat','maharashtra','rajasthan','karnataka','tamil nadu','andhra pradesh',
                    'telangana','uttar pradesh','madhya pradesh','west bengal','kerala','punjab','haryana',
                    'bihar','odisha','goa','delhi','assam','himachal pradesh','uttarakhand'];
                for (var i = parts.length - 1; i >= 0; i--) {
                    var lower = parts[i].toLowerCase();
                    if (/^\d{6}$/.test(parts[i])) continue;
                    if (states.indexOf(lower) !== -1) continue;
                    if (/^india$/i.test(parts[i])) continue;
                    if (parts[i].length > 2) return parts[i];
                }
                return '';
            }

            // Main geocode entry: Pincode-first waterfall
            function geocodeAddress(addrParts, fullAddress) {
                var keywords = extractKeywords(fullAddress);
                var pincode  = extractPincode(fullAddress);
                var building = extractBuildingName(fullAddress);
                var city     = extractCity(fullAddress);

                // Build a clean short query using last 3 meaningful address parts
                // e.g. "Adajan Gam, Adajan, Surat, Gujarat 395009" → "Adajan, Surat, Gujarat 395009"
                var cleanParts = fullAddress
                    .split(',')
                    .map(function(p) { return p.trim(); })
                    .filter(function(p) {
                        if (!p || p.length < 2) return false;
                        // Remove noise: "nr.", "behind", "opp", "near", "A/5001", "#xxx" style parts
                        if (/^(nr\.?|near|behind|opp\.?|opposite|above|below|beside|b\/h|b-h)\b/i.test(p)) return false;
                        if (/^[A-Za-z]?\/?[0-9]+/.test(p) && p.length < 8) return false; // plot/flat numbers
                        return true;
                    });

                // Take last 4 clean parts (locality, city, state, pincode area)
                var shortQuery = cleanParts.slice(-4).join(', ');

                console.log('[Geocoder] Building:', building, '| City:', city, '| Pin:', pincode, '| ShortQ:', shortQuery);

                // Attempt 1: Pincode only — most reliable for India (returns exact postal area)
                var p1 = pincode
                    ? nominatimFetch(pincode + ', India', [pincode])
                    : Promise.resolve(null);

                // Attempt 2: Short clean query (last 4 clean parts)
                var p2 = function() {
                    return shortQuery
                        ? nominatimFetch(shortQuery, keywords)
                        : Promise.resolve(null);
                };

                // Attempt 3: Building name + city + pincode
                var p3 = function() {
                    return (building && city && pincode)
                        ? nominatimFetch(building + ', ' + city + ', ' + pincode + ', India', keywords)
                        : Promise.resolve(null);
                };

                // Attempt 4: Building name + city
                var p4 = function() {
                    return (building && city)
                        ? nominatimFetch(building + ', ' + city + ', India', keywords)
                        : Promise.resolve(null);
                };

                // Attempt 5: Full address as-is (last resort)
                var p5 = function() {
                    return nominatimFetch(fullAddress, keywords);
                };

                return p1.then(function(r) {
                    if (r) { r.attemptStr = 'Pincode'; return r; }
                    return p2();
                }).then(function(r) {
                    if (r) { r.attemptStr = r.attemptStr || 'Area+City'; return r; }
                    return p3();
                }).then(function(r) {
                    if (r) { r.attemptStr = r.attemptStr || 'Building+City+Pin'; return r; }
                    return p4();
                }).then(function(r) {
                    if (r) { r.attemptStr = r.attemptStr || 'Building+City'; return r; }
                    console.log('[Geocoder] All short queries failed. Trying full address...');
                    return p5();
                }).then(function(r) {
                    if (r) r.attemptStr = r.attemptStr || 'Full Address';
                    return r;
                });
            }

            // =================================================================
            // PHOTON API — Open-source, better POI/building coverage than Nominatim
            // Hosted by Komoot, free, no key required.
            // =================================================================
            function photonFetch(q, keywords) {
                // Photon bbox for India to restrict results
                var url = 'https://photon.komoot.io/api/?q=' + encodeURIComponent(q)
                    + '&limit=5&lang=en&bbox=68.0,8.0,97.5,37.6';
                console.log('[Photon] Querying:', q);
                return fetch(url, { headers: { 'User-Agent': 'omsai-erp/1.0' } })
                    .then(function(r) { return r.ok ? r.json() : {}; })
                    .then(function(data) {
                        var features = (data && data.features) ? data.features : [];
                        if (!features.length) return null;
                        // Score each feature
                        var scored = features.map(function(f) {
                            var props = f.properties || {};
                            var display = [props.name, props.street, props.city, props.state, props.postcode]
                                .filter(Boolean).join(', ');
                            return { feature: f, display: display, score: scoreResult({ display_name: display, address: { postcode: props.postcode || '' } }, keywords) };
                        }).sort(function(a, b) { return b.score - a.score; });
                        var best = scored[0];
                        var coords = best.feature.geometry.coordinates; // [lon, lat]
                        return {
                            lat: parseFloat(coords[1]).toFixed(7),
                            lon: parseFloat(coords[0]).toFixed(7),
                            name: best.display.substring(0, 100),
                            attemptStr: 'Photon'
                        };
                    })
                    .catch(function() { return null; });
            }

            // =================================================================
            // ACCURACY HELPER — Haversine distance between two lat/lon points
            // Returns distance in metres.
            // =================================================================
            function haversineMeters(lat1, lon1, lat2, lon2) {
                const R = 6371000; // Earth radius in metres
                const toRad = function(d) { return d * Math.PI / 180; };
                const dLat = toRad(lat2 - lat1);
                const dLon = toRad(lon2 - lon1);
                const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                          Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                          Math.sin(dLon/2) * Math.sin(dLon/2);
                return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            }

            // =================================================================
            // MAIN ENTRY — called on address change (800ms debounce)
            // Waterfall: Overpass (OSM) → Photon → Nominatim
            // Shows: which API matched + ✅/❌ accuracy indicator vs 500m threshold
            // =================================================================
            function lookupCoordinatesForAddress(forceLookup = false) {
                const address = ($addressField.val() || '').trim();
                const deferred = $.Deferred();

                if (!address) {
                    fillCoordinateFields();
                    setCoordinateStatus('Enter a shop address to fetch GPS coordinates.');
                    lastGeocodedAddress = '';
                    return deferred.resolve().promise();
                }

                if (!forceLookup && address === lastGeocodedAddress &&
                    $officeLatitudeField.val() && $officeLongitudeField.val()) {
                    setCoordinateStatus('✓ Coordinates are up to date.', 'success');
                    return deferred.resolve().promise();
                }

                setCoordinateStatus('🔍 Searching via Nominatim…');

                const addrParts = extractAddressParts(address);

                geocodeAddress(addrParts, address)
                    .then(function(result) {
                        if (result) {
                            const foundLat = parseFloat(result.lat);
                            const foundLon = parseFloat(result.lon);
                            fillCoordinateFields({ latitude: result.lat, longitude: result.lon });
                            lastGeocodedAddress = address;

                            const attemptBadge = result.attemptStr ? ' (' + result.attemptStr + ')' : '';

                            if (result.matchType === 'building') {
                                setCoordinateStatus(
                                    '✅ Exact building found via Nominatim' + attemptBadge + ': ' + result.name,
                                    'success'
                                );
                            } else {
                                setCoordinateStatus(
                                    '⚠️ Area match only — building not found' + attemptBadge + ': ' + result.name,
                                    'warning'
                                );
                            }
                        } else {
                            fillCoordinateFields();
                            
                            // Check if it's likely a rate limit or actual not found
                            setCoordinateStatus('❌ Not found by Nominatim. Try simplifying the address or checking your internet connection.', 'danger');
                        }
                        deferred.resolve();
                    })
                    .catch(function(err) {
                        console.error('[Geocoder] Fatal error:', err);
                        fillCoordinateFields();
                        setCoordinateStatus('❌ Geocoding failed (Too Many Requests / Blocked). Please wait a moment and try again.', 'danger');
                        deferred.resolve();
                    });

                return deferred.promise();
            }


            // Store original lat/lon after loading so accuracy comparison works
            function loadGeneralSettings_withOriginalCoords() {
                loadGeneralSettings();
                // Give AJAX time to populate, then snapshot the loaded coords
                setTimeout(function() {
                    var lat = parseFloat($officeLatitudeField.val());
                    var lon = parseFloat($officeLongitudeField.val());
                    if (lat && lon) {
                        $officeLatitudeField.data('original-lat', lat);
                        $officeLongitudeField.data('original-lon', lon);
                    }
                }, 1500);
            }

            loadGeneralSettings_withOriginalCoords(); // Load on page load


            // Manual address geocoding via button
            $('#btnFetchCoordinates').on('click', function() {
                var address = $addressField.val().trim();
                if (!address) {
                    setCoordinateStatus('Please enter an address first.', 'danger');
                    return;
                }

                var $btn = $(this);
                $btn.prop('disabled', true).text('Searching…');
                setCoordinateStatus('🔍 Searching…');

                var keywords = address.split(',').map(function(p){ return p.trim(); }).filter(Boolean);
                var pincode  = (address.match(/\b(\d{6})\b/) || [])[1] || '';
                var building = extractBuildingName(address);

                function applyResult(result) {
                    if (!result) {
                        setCoordinateStatus('❌ Address not found. Try entering the PIN code only (e.g. 395009).', 'danger');
                        return;
                    }
                    $officeLatitudeField.val(result.lat);
                    $officeLongitudeField.val(result.lon);

                    var displayLower = (result.name || '').toLowerCase();
                    var pincodeOk  = !pincode || displayLower.indexOf(pincode) !== -1;
                    var keywordHit = keywords.some(function(kw) {
                        return kw.length > 3 && displayLower.indexOf(kw.toLowerCase()) !== -1;
                    });
                    var via = result.attemptStr ? ' [via ' + result.attemptStr + ']' : '';

                    if (!pincodeOk && !keywordHit) {
                        setCoordinateStatus('⚠️ Possible mismatch — verify manually: ' + result.name + via, 'warning');
                    } else {
                        setCoordinateStatus('✅ Found' + via + ': ' + result.name, 'success');
                    }
                }

                // Step 1: Check local building cache first (exact match, no internet needed)
                var cached = checkLocalCache(building);
                if (cached) {
                    console.log('[Geocoder] Local cache hit:', building);
                    applyResult(cached);
                    $btn.prop('disabled', false).text('Get GPS from Address');
                    return;
                }

                // Step 2: Try Photon API (better building/POI coverage)
                var photonQuery = building ? (building + ', ' + (extractCity(address) || 'India')) : address;
                photonFetch(photonQuery, keywords)
                    .then(function(result) {
                        if (result) return result;
                        // Step 3: Fall back to Nominatim waterfall
                        console.log('[Geocoder] Photon failed, trying Nominatim waterfall...');
                        return geocodeAddress({}, address);
                    })
                    .then(function(result) {
                        applyResult(result);
                    })
                    .catch(function() {
                        setCoordinateStatus('❌ Network error. Check your internet connection.', 'danger');
                    })
                    .finally(function() {
                        $btn.prop('disabled', false).text('Get GPS from Address');
                    });
            });
            // Show Image Preview
            function previewImage(input, previewId) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(previewId).attr('src', e.target.result).show();
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            $('#logo').change(function()    { previewImage(this, '#logo_preview'); });
            $('#favicon').change(function() { previewImage(this, '#favicon_preview'); });
            $('#qr_code').change(function() { previewImage(this, '#qr_preview'); });

            // ================== ATTENDANCE LOCATIONS LOGIC ==================
            let locationRowId = 0;

            function addAttendanceLocationRow(data = {}) {
                locationRowId++;
                const rowId   = `loc_row_${locationRowId}`;
                const idValue = data.id            || '';
                const label   = data.label         || '';
                const address = data.address       || '';
                const lat     = data.latitude      || '';
                const lon     = data.longitude     || '';
                const radius  = data.radius_meters || 200;

                const rowHtml = `
                    <div class="row align-items-end mb-3 p-3 border rounded attendance-loc-row" id="${rowId}">
                        <input type="hidden" class="loc-id" value="${idValue}">
                        <div class="col-lg-2 col-md-4 mb-2">
                            <label>Label <span class="manitory">*</span></label>
                            <input type="text" class="form-control loc-label" placeholder="e.g. Branch 1" value="${label}">
                        </div>
                        <div class="col-lg-3 col-md-8 mb-2">
                            <label>Address</label>
                            <input type="text" class="form-control loc-address" placeholder="Full address" value="${address}">
                            <small class="loc-geo-status d-block mt-1 text-muted"></small>
                        </div>
                        <div class="col-lg-2 col-md-4 mb-2">
                            <label>Latitude</label>
                            <input type="text" class="form-control loc-lat" placeholder="Auto-filled" value="${lat}" readonly>
                        </div>
                        <div class="col-lg-2 col-md-4 mb-2">
                            <label>Longitude</label>
                            <input type="text" class="form-control loc-lon" placeholder="Auto-filled" value="${lon}" readonly>
                        </div>
                        <div class="col-lg-2 col-md-2 mb-2">
                            <label>Radius (m)</label>
                            <input type="number" class="form-control loc-radius" value="${radius}">
                        </div>
                        <div class="col-lg-1 col-md-2 mb-2 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-loc-btn"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                `;
                $('#attendanceLocationsContainer').append(rowHtml);
            }

            $('#addAttendanceLocationBtn').on('click', function() { addAttendanceLocationRow(); });

            $(document).on('click', '.remove-loc-btn', function() {
                $(this).closest('.attendance-loc-row').remove();
            });

            // =========================================================
            // ATTENDANCE ROWS — Nominatim geocoding, per-row debounce
            // =========================================================

            const locGeoTimers = new WeakMap();

            /**
             * Geocode one attendance row's address via Nominatim (free, no key).
             * @param {jQuery} $row
             */
            function geocodeAttendanceRow($row) {
                const address = $row.find('.loc-address').val().trim();
                const $lat    = $row.find('.loc-lat');
                const $lon    = $row.find('.loc-lon');
                const $status = $row.find('.loc-geo-status');

                if (!address) {
                    $lat.val('');
                    $lon.val('');
                    $status.removeClass('text-success text-danger')
                           .addClass('text-muted').text('');
                    return;
                }

                $status.removeClass('text-success text-danger')
                       .addClass('text-muted')
                       .html('<span class="spinner-border spinner-border-sm me-1" style="width:.75rem;height:.75rem;"></span>Searching address…');

                geocodeWithFallback(address)
                    .then(function(found) {
                        if (found) {
                            $lat.val(parseFloat(found.result.lat).toFixed(7));
                            $lon.val(parseFloat(found.result.lon).toFixed(7));
                            const via     = found.label === 'full address' ? '' : ' (via ' + found.label + ')';
                            const preview = (found.result.name || '').substring(0, 55);
                            $status.removeClass('text-muted text-danger')
                                   .addClass('text-success')
                                   .text('✓ ' + preview + ((found.result.name || '').length > 55 ? '…' : '') + via);
                        } else {
                            $lat.val('');
                            $lon.val('');
                            $status.removeClass('text-muted text-success')
                                   .addClass('text-danger')
                                   .text('⚠ Address not found. Try entering city and pincode only.');
                        }
                    })
                    .catch(function(err) {
                        $lat.val('');
                        $lon.val('');
                        $status.removeClass('text-muted text-success')
                               .addClass('text-danger')
                               .text('⚠ Could not reach geocoding service.');
                        console.error('[Nominatim] Attendance row error:', err);
                    });
            }



            // Event delegation — works for both existing and dynamically added rows
            $(document).on('input', '.loc-address', function() {
                const $input = $(this);
                const $row   = $input.closest('.attendance-loc-row');
                const $status = $row.find('.loc-geo-status');

                // Immediately show "waiting" feedback
                $status.removeClass('text-success text-danger')
                       .addClass('text-muted')
                       .text('Waiting for you to stop typing…');

                // Clear any pending timer for this row
                const existingTimer = locGeoTimers.get($row[0]);
                if (existingTimer) clearTimeout(existingTimer);

                // Set a new 800 ms debounce timer
                const newTimer = setTimeout(function() {
                    geocodeAttendanceRow($row);
                }, 800);

                locGeoTimers.set($row[0], newTimer);
            });

            // Also geocode on blur so pasting an address and tabbing away triggers it immediately
            $(document).on('blur', '.loc-address', function() {
                const $row = $(this).closest('.attendance-loc-row');
                // Cancel pending debounce and run immediately
                const existingTimer = locGeoTimers.get($row[0]);
                if (existingTimer) clearTimeout(existingTimer);
                geocodeAttendanceRow($row);
            });

            // Update General Settings
            $("#btn-setting-submit").on("click", function(e) {
                e.preventDefault(); // prevent form submission if there are errors

                let lowStock = parseFloat($('#low_stock').val()) || 0;

                if (lowStock < 0) {
                    // console.log('asd');

                    $("#lowStockError").removeClass("d-none"); // show error
                    $('#low_stock').val(0); // reset to 0
                    return false;
                } else {
                    $("#lowStockError").addClass("d-none"); // hide error
                }

                $(".text-danger").remove(); // clear previous errors

                let hasError = false;
                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                const fields = [{
                        id: "low_stock",
                        name: "Low Stock Warning Quantity"
                    },
                    {
                        id: "shop_name",
                        name: "Shop Name"
                    },
                    {
                        id: "email",
                        name: "Email"
                    },
                    {
                        id: "phone",
                        name: "Phone"
                    },
                    {
                        id: "address",
                        name: "Address"
                    },
                    // { id: "bank_name", name: "Bank Name" },
                    // { id: "branch", name: "Branch" },
                    // { id: "ac_no", name: "A/C No." },
                    // { id: "ifsc_code", name: "IFSC Code" },
                    {
                        id: "currency_position",
                        name: "Currency Position"
                    },
                    {
                        id: "currency_symbol",
                        name: "Currency Symbol"
                    },
                ];

                // Validate each required field
                fields.forEach(field => {
                    const value = $("#" + field.id).val();
                    if (!value) {
                        $("#" + field.id)
                            .after(`<div class="text-danger mt-1">${field.name} is required</div>`);
                        hasError = true;
                    }
                });



                // Check if logo and favicon are selected (optional: remove this if not mandatory)
                let logo = $("#logo")[0].files[0];
                let favicon = $("#favicon")[0].files[0];
                let qr_code = $("#qr_code")[0].files[0];

                if (hasError) return; // stop submission if errors found

                toggleGeneralSettingsBtnLoading(true);

                $.when(lookupCoordinatesForAddress(false)).always(function() {
                    // Prepare FormData
                    let formData = new FormData();
                    formData.append("low_stock", $("#low_stock").val());
                    formData.append("shop_name", $("#shop_name").val());
                    formData.append("gst_num", $("#gst_num").val());
                    formData.append("cin_number", $("#cin_number").val());
                    formData.append("email", $("#email").val());
                    formData.append("phone", $("#phone").val());
                    formData.append("state_code", $("#state_code").val());
                    formData.append("address", $addressField.val());
                    formData.append("office_latitude", $officeLatitudeField.val());
                    formData.append("office_longitude", $officeLongitudeField.val());
                    formData.append("office_radius", $("#office_radius").val());
                    formData.append("bank_name", $("#bank_name").val());
                    formData.append("branch", $("#branch").val());
                    formData.append("ac_no", $("#ac_no").val());
                    formData.append("ifsc_code", $("#ifsc_code").val());
                    formData.append("pan_card", $("#pan_card").val());
                    formData.append("upi_details", $("#upi_details").val());
                    formData.append("currency_position", $("#currency_position").val());
                    formData.append("currency_symbol", $("#currency_symbol").val());
                    formData.append("selectedSubAdminId", selectedSubAdminId);
                    if (logo) formData.append("logo", logo);
                    if (favicon) formData.append("favicon", favicon);
                    if (qr_code) formData.append("qr_code", qr_code);
                    formData.append("_token", "{{ csrf_token() }}");
                    formData.append("invoice_size", $("#invoice_size").val());
                    formData.append("send_mail", $("#send_mail").val());
                    formData.append("financial_year", $("#financial_year").val());
                    formData.append("tds_apply", $("#tds_apply").val());

                    // Send AJAX
                    $.ajax({
                        url: "{{ route('general-settings.update') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            "Authorization": "Bearer " + authToken
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#ff9f43",
                            }).then(() => {
                                window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            const msg = xhr.responseJSON?.message || "Could not connect to the server. Please ensure the local server is running.";
                            Swal.fire("Error!", msg, "error");
                        },
                        complete: function() {
                            toggleGeneralSettingsBtnLoading(false);
                        }
                    });
                });
            });

            // ================== COMPANY RULES SAVE ==================
            $("#saveCompanyRules").on("click", function(e) {
                e.preventDefault();

                const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
                const authToken = localStorage.getItem("authToken");

                // Clear previous validation errors
                $(".text-danger").remove();

                let formData = new FormData();
                formData.append("working_hours", $("#working_hours").val());
                formData.append("sunday_off", $("input[name='sunday_off']:checked").val());
                formData.append("saturday_off", $("input[name='saturday_off']:checked").val());
                formData.append("grace_period", $("#grace_period").val());
                formData.append("lunch_break", $("#lunch_break").val());
                formData.append("open_time", $("#open_time").val());
                formData.append("close_time", $("#close_time").val());
                formData.append("overtime_after_hours", $("#overtime_after_hours").val());
                formData.append("location_check_enabled", $("input[name='location_check_enabled']:checked").val());

                // Gather attendance locations
                let attendanceLocations = [];
                $(".attendance-loc-row").each(function() {
                    const label = $(this).find(".loc-label").val().trim();
                    if (label !== "") {
                        attendanceLocations.push({
                            id: $(this).find(".loc-id").val(),
                            label: label,
                            address: $(this).find(".loc-address").val().trim(),
                            latitude: $(this).find(".loc-lat").val().trim(),
                            longitude: $(this).find(".loc-lon").val().trim(),
                            radius_meters: $(this).find(".loc-radius").val() || 200
                        });
                    }
                });
                formData.append("attendance_locations", JSON.stringify(attendanceLocations));

                formData.append("selectedSubAdminId", selectedSubAdminId);
                formData.append("_token", "{{ csrf_token() }}");

                $.ajax({
                    url: "{{ route('general-company-settings.update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#ff9f43",
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            // Display validation messages below each input
                            $.each(errors, function(key, value) {
                                const field = $("#" + key);
                                if (field.length) {
                                    field
                                        .closest(".form-group")
                                        .append('<div class="text-danger mt-1">' +
                                            value[0] + "</div>");
                                }
                            });
                        } else {
                            const msg = xhr.responseJSON?.message || "Could not connect to the server. Please ensure the local server is running.";
                            Swal.fire("Error!", msg, "error");
                        }
                    },
                });
            });
        });
    </script>
@endpush
