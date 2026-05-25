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
                                    <!-- <small class="text-muted">Latitude and longitude will auto-update from this address.</small> -->
                                    <small id="coordinateLookupStatus" class="d-block mt-1 text-muted"></small>
                                </div>
                            </div>


                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Logo</label>
                                    <div class="image-upload">
                                        <input type="file" id="logo" accept="image/*">
                                        <div class="image-uploads">
                                            <img src="{{ env('ImagePath') . 'admin/assets/img/icons/upload.svg' }}"
                                                alt="img">
                                            <h4>Drag and drop a file to upload</h4>
                                        </div>
                                    </div>
                                    <img id="logo_preview" src="" alt="Logo Preview"
                                        style="display:none; max-width: 100px; margin-top: 10px;">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Shop Favicon</label>
                                    <div class="image-upload">
                                        <input type="file" id="favicon" accept="image/*">
                                        <div class="image-uploads">
                                            <img src="{{ env('ImagePath') . 'admin/assets/img/icons/upload.svg' }}"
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
                                            <img src="{{ env('ImagePath') . 'admin/assets/img/icons/upload.svg' }}"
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
                                        placeholder="Auto-fetched" readonly>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-6">
                                <div class="form-group">
                                    <label>Office Longitude</label>
                                    <input type="text" id="office_longitude" class="form-control"
                                        placeholder="Auto-fetched" readonly>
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
                                    <input type="time" id="working_hours" class="form-control" placeholder="e.g. 8">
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
                                    <label>Grace Period<span class="manitory">*</span></label>
                                    <input type="time" id="grace_period" class="form-control" placeholder="e.g. 10">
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

                        // Sunday Off
                        if (settings.sunday_off === "yes") {
                            $("#sunday_yes").prop("checked", true);
                        } else {
                            $("#sunday_no").prop("checked", true);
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
                    .removeClass("text-muted text-success text-danger")
                    .addClass(`text-${type}`)
                    .text(message || "");
            }

            function fillCoordinateFields(coordinates) {
                $officeLatitudeField.val(coordinates && coordinates.latitude !== null && coordinates.latitude !== undefined ? coordinates.latitude : '');
                $officeLongitudeField.val(coordinates && coordinates.longitude !== null && coordinates.longitude !== undefined ? coordinates.longitude : '');
            }

            // =========================================================
            // FREE GEOCODING — ArcGIS + Nominatim + Photon (No API key needed)
            // =========================================================
            // ArcGIS (Esri) provides Google Maps-level pinpoint building
            // accuracy for Indian addresses — 100% free, no key required.
            // Nominatim & Photon serve as fallbacks.
            // =========================================================

            /**
             * Extract a 6-digit Indian pincode from a raw address string.
             */
            function extractPincode(raw) {
                const m = raw.match(/\b(\d{6})\b/);
                return m ? m[1] : '';
            }

            /**
             * Parse an Indian address into building, city, pincode and build
             * an optimised search query like: "Riddhi Arcade, Bardoli, 394601, India"
             */
            function extractTargetQuery(rawAddress) {
                const raw = rawAddress.trim();
                const pin = extractPincode(raw);
                const parts = raw.split(',').map(function(p) { return p.trim(); }).filter(Boolean);

                // Building Name = first text before comma (skip pure numbers like flat/shop no.)
                let building = parts.length > 0 ? parts[0] : '';
                if (/^\d[\d\s\/\-]*$/.test(building) && parts.length > 1) {
                    building = parts[1].trim();
                }
                // Clean building: remove leading numbers/floor info
                building = building.replace(/^\d+[,\s]*/, '').trim();

                // Clean all parts: remove pincode, trailing dashes/hyphens, pure numbers
                const cleanParts = parts.map(function(p) {
                    return p.replace(/[-–]?\s*\d{6}\b/, '').replace(/[-–]+\s*$/, '').trim();
                }).filter(function(p) {
                    return p && !/^\d[\d\s\/\-]*$/.test(p); // Remove pure number parts
                });

                // City = typically 2nd-to-last clean part (after removing state)
                let city = '';
                if (cleanParts.length >= 3) {
                    city = cleanParts[cleanParts.length - 2];
                } else if (cleanParts.length >= 2) {
                    city = cleanParts[cleanParts.length - 1];
                }

                // Build query: Building + City + Pincode + India
                let qParts = [];
                if (building) qParts.push(building);
                if (city && city !== building) qParts.push(city);
                if (pin) qParts.push(pin);
                qParts.push('India');
                return qParts.join(', ');
            }

            // =============================================================
            //  API FUNCTIONS — all 100% free, no API keys needed
            // =============================================================

            /** API 1: ArcGIS (Esri) — Google Maps level accuracy, free, no key */
            function searchArcGIS(q) {
                return fetch('https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/findAddressCandidates?' +
                    new URLSearchParams({ singleLine: q, f: 'json', maxLocations: '1' }))
                .then(function(res) { return res.ok ? res.json() : null; })
                .then(function(data) {
                    if (data && data.candidates && data.candidates.length > 0 && data.candidates[0].score >= 80) {
                        var c = data.candidates[0];
                        return {
                            lat: parseFloat(c.location.y).toFixed(7),
                            lon: parseFloat(c.location.x).toFixed(7),
                            name: c.address,
                            via: 'ArcGIS',
                            score: c.score
                        };
                    }
                    return null;
                })
                .catch(function() { return null; });
            }

            /** API 2: Nominatim — area-level accuracy, free, no key */
            function searchNominatim(q) {
                return fetch('https://nominatim.openstreetmap.org/search?' +
                    new URLSearchParams({ q: q, format: 'json', limit: '1', addressdetails: '0' }),
                    { headers: { 'Accept-Language': 'en' } })
                .then(function(res) { return res.ok ? res.json() : null; })
                .then(function(data) {
                    if (data && data.length > 0) {
                        return {
                            lat: parseFloat(data[0].lat).toFixed(7),
                            lon: parseFloat(data[0].lon).toFixed(7),
                            name: data[0].display_name,
                            via: 'Nominatim'
                        };
                    }
                    return null;
                })
                .catch(function() { return null; });
            }

            /** API 3: Photon (Komoot) — building-level when available, free, no key */
            function searchPhoton(q) {
                return fetch('https://photon.komoot.io/api/?' +
                    new URLSearchParams({ q: q, limit: '1', lang: 'en' }))
                .then(function(res) { return res.ok ? res.json() : null; })
                .then(function(data) {
                    if (data && data.features && data.features.length > 0) {
                        var props = data.features[0].properties;
                        var coords = data.features[0].geometry.coordinates;
                        var nameParts = [];
                        if (props.name) nameParts.push(props.name);
                        if (props.city) nameParts.push(props.city);
                        if (props.state) nameParts.push(props.state);
                        return {
                            lat: parseFloat(coords[1]).toFixed(7),
                            lon: parseFloat(coords[0]).toFixed(7),
                            name: nameParts.join(', ') || 'Location found',
                            via: 'Photon'
                        };
                    }
                    return null;
                })
                .catch(function() { return null; });
            }

            // =============================================================
            //  MULTI-API FALLBACK WATERFALL
            // =============================================================

            /**
             * Geocode using multiple free APIs in this priority:
             *
             *  1. ArcGIS  (target query)  — building-level accuracy ✅
             *  2. ArcGIS  (raw address)   — building-level accuracy ✅
             *  3. Nominatim (target query) — area-level fallback
             *  4. Photon  (target query)   — area-level fallback
             *  5. Nominatim (city+pin)     — last resort
             *
             * Returns { result: { lat, lon, name, via }, label } or null.
             */
            function geocodeWithFallback(rawAddress) {
                var targetQuery = extractTargetQuery(rawAddress);
                var raw = rawAddress.trim();

                // Area-level fallback query
                var pin = extractPincode(raw);
                var parts = raw.split(',').map(function(p) { return p.trim(); }).filter(Boolean);
                var cleanParts = parts.map(function(p) {
                    return p.replace(/[-–]?\s*\d{6}\b/, '').replace(/[-–]+\s*$/, '').trim();
                }).filter(function(p) { return p && !/^\d[\d\s\/\-]*$/.test(p); });
                var city = cleanParts.length >= 3 ? cleanParts[cleanParts.length - 2]
                         : cleanParts.length >= 2 ? cleanParts[cleanParts.length - 1]
                         : cleanParts[0] || '';
                var cityPinQuery = [city, pin, 'India'].filter(Boolean).join(', ');

                console.log('[Geocoder] Target query:', targetQuery);
                console.log('[Geocoder] Raw address:', raw);
                console.log('[Geocoder] City+Pin fallback:', cityPinQuery);

                return searchArcGIS(targetQuery)
                    .then(function(res) {
                        if (res) { console.log('[Geocoder] ✅ ArcGIS(target) hit:', res.lat, res.lon, 'score:', res.score); }
                        return res || searchArcGIS(raw);
                    })
                    .then(function(res) {
                        if (res && !res.score) { console.log('[Geocoder] ✅ ArcGIS(raw) hit:', res.lat, res.lon); }
                        return res || searchNominatim(targetQuery);
                    })
                    .then(function(res) { return res || searchPhoton(targetQuery); })
                    .then(function(res) { return res || searchNominatim(cityPinQuery); })
                    .then(function(res) { return res || searchPhoton(cityPinQuery); })
                    .then(function(found) {
                        if (found) {
                            console.log('[Geocoder] Final result via', found.via, ':', found.lat, found.lon);
                        }
                        return found ? { result: found, label: found.via } : null;
                    });
            }

            // =========================================================
            // SHOP ADDRESS — free Nominatim geocoding
            // =========================================================

            /**
             * Geocode the Shop Address field via Nominatim (no API key).
             * Returns a jQuery Deferred so $.when() on form-submit still works.
             */
            function lookupCoordinatesForAddress(forceLookup = false) {
                const address  = ($addressField.val() || '').trim();
                const deferred = $.Deferred();

                if (!address) {
                    fillCoordinateFields();
                    setCoordinateStatus('Enter an address to fetch coordinates.');
                    lastGeocodedAddress = '';
                    return deferred.resolve().promise();
                }

                if (!forceLookup && address === lastGeocodedAddress &&
                    $officeLatitudeField.val() && $officeLongitudeField.val()) {
                    setCoordinateStatus('✓ Coordinates are up to date.', 'success');
                    return deferred.resolve().promise();
                }

                setCoordinateStatus('Searching address on OpenStreetMap…');

                geocodeWithFallback(address)
                    .then(function(found) {
                        if (found) {
                            const lat = parseFloat(found.result.lat).toFixed(7);
                            const lon = parseFloat(found.result.lon).toFixed(7);
                            fillCoordinateFields({ latitude: lat, longitude: lon });
                            lastGeocodedAddress = address;
                            const via = found.label === 'full address'
                                ? '' : ' (via ' + found.label + ')';
                            setCoordinateStatus('✓ Location found' + via + ': ' +
                                (found.result.name || '').substring(0, 65), 'success');
                        } else {
                            fillCoordinateFields();
                            setCoordinateStatus('⚠ Address not found. Try entering the city and pincode only.', 'danger');
                        }
                        deferred.resolve();
                    })
                    .catch(function(err) {
                        console.error('[Nominatim] Shop address error:', err);
                        fillCoordinateFields();
                        setCoordinateStatus('⚠ Could not reach geocoding service. Check your internet.', 'danger');
                        deferred.resolve();
                    });

                return deferred.promise();
            }


            loadGeneralSettings(); // Load on page load

            $addressField.on('input', function() {
                setCoordinateStatus('Address changed — coordinates will refresh shortly…');
                if (geocodeDebounceTimer) clearTimeout(geocodeDebounceTimer);
                geocodeDebounceTimer = setTimeout(function() {
                    lookupCoordinatesForAddress(true);
                }, 800);
            });

            $addressField.on('blur', function() {
                if (geocodeDebounceTimer) clearTimeout(geocodeDebounceTimer);
                lookupCoordinatesForAddress(true);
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

                $.when(lookupCoordinatesForAddress(true)).always(function() {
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
                formData.append("grace_period", $("#grace_period").val());
                formData.append("lunch_break", $("#lunch_break").val());
                formData.append("open_time", $("#open_time").val());
                formData.append("close_time", $("#close_time").val());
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
