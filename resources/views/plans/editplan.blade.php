@extends('layout.app')

@section('title', 'Edit Package')

@section('content')
    <div class="content">
        <div class="page-header ">
            <div class="page-title">
                <h4>Edit Package</h4>
            </div>
            <div class="back-button">
                <a href="{{ route('plans.list') }}" class="btn back-button btn-added">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
                </br>
                <span class="success_submit text-danger"></span>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="planForm">
                    <input type="hidden" id="plan_id" value="{{ $view_id }}">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Package Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="name">
                                <span class="error_name text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Duration (days)</label>
                                <input type="number" class="form-control" name="plan_duration_days" id="plan_duration_days" min="1" step="1">
                                <span class="error_plan_duration_days text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Price <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="price" id="price" min="0" step="0.01">
                                <span class="error_price text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Located In</label>
                                <select class="select form-control" name="located_in" id="located_in">
                                    <option value="">Select Location</option>
                                    <option value="village">Village</option>
                                    <option value="city">City</option>
                                </select>
                                <span class="error_located_in text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="text" class="form-control" name="start_date" id="start_date" placeholder="dd/mm/yyyy" autocomplete="off">
                                <span class="error_start_date text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>End Date</label>
                                <input type="text" class="form-control" name="end_date" id="end_date" placeholder="dd/mm/yyyy" autocomplete="off">
                                <span class="error_end_date text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>GST Option</label>
                                <select class="select form-control" name="gst_option" id="gst_option">
                                    <option value="without_gst">Without GST</option>
                                    <option value="with_gst">With GST</option>
                                </select>
                                <span class="error_gst_option text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6" id="gst_dropdown_container" style="display:none;">
                            <div class="form-group">
                                <label>Plan GST</label>
                                <select class="select form-control" name="product_gst[]" id="product_gst" multiple>
                                    <option value="">Choose GST Rate</option>
                                </select>
                                <span class="error_product_gst text-danger"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="form-group">
                                <label>Package Image</label>
                                <div class="image-upload">
                                    <input type="file" name="images[]" id="images" accept="image/*" multiple>
                                    <div class="image-uploads">
                                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/upload.svg' }}"
                                            alt="img">
                                        <h4 style="font-size: 13px;">Drag and drop a file to upload</h4>
                                    </div>
                                </div>
                                <div class="image-preview" style="margin-top: 10px;"></div>
                                <span class="error_images text-danger"></span>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <button type="button" class="btn btn-submit me-2" id="updatePlanBtn">Update</button>
                            <a href="{{ route('plans.list') }}" class="btn btn-cancel">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            const IMAGE_PATH = "{{ rtrim(env('ImagePath', '/'), '/') }}";
            const authToken = localStorage.getItem("authToken");
            const rawSelectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            const selectedSubAdminId = rawSelectedSubAdminId && rawSelectedSubAdminId !== 'null' && rawSelectedSubAdminId !== 'undefined'
                ? rawSelectedSubAdminId
                : '';
            const planId = $("#plan_id").val();
            const $durationInput = $("#plan_duration_days");
            const $startDateInput = $("#start_date");
            const $endDateInput = $("#end_date");

            function parsePlanDate(value) {
                if (!value) return null;
                const parsed = moment(value, ['DD/MM/YYYY', 'YYYY-MM-DD', moment.ISO_8601], true);
                return parsed.isValid() ? parsed : null;
            }

            function formatDateForDisplay(value) {
                const parsed = parsePlanDate(value);
                return parsed ? parsed.format('DD/MM/YYYY') : '';
            }

            function formatDateForApi(value) {
                const parsed = parsePlanDate(value);
                return parsed ? parsed.format('YYYY-MM-DD') : '';
            }

            function setDateInputValue($input, dateValue) {
                const formatted = formatDateForDisplay(dateValue);
                if (!formatted) {
                    $input.val('');
                    if ($input.data('DateTimePicker')) {
                        $input.data('DateTimePicker').clear();
                    }
                    return;
                }

                const parsedDate = parsePlanDate(formatted);
                if ($input.data('DateTimePicker') && parsedDate) {
                    $input.data('DateTimePicker').date(parsedDate);
                }
                $input.val(formatted);
            }

            function initializePlanDatePickers() {
                if (typeof $.fn.datetimepicker !== 'function') {
                    return;
                }

                const pickerOptions = {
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
                };

                [$startDateInput, $endDateInput].forEach(($input) => {
                    if (!$input.data('DateTimePicker')) {
                        $input.datetimepicker(pickerOptions);
                    }

                    const currentDate = parsePlanDate($input.val());
                    if (currentDate) {
                        $input.data('DateTimePicker').date(currentDate);
                        $input.val(currentDate.format('DD/MM/YYYY'));
                    }

                    $input.on('dp.change', function(e) {
                        if (e.date) {
                            $(this).val(e.date.format('DD/MM/YYYY'));
                        }
                        $(this).trigger('change');
                    });
                });
            }

            function setStartAndEndDateFromDuration() {
                const duration = parseInt($durationInput.val(), 10);
                if (!Number.isFinite(duration) || duration <= 0) {
                    setDateInputValue($endDateInput, '');
                    return;
                }

                let startDate = parsePlanDate($startDateInput.val());
                if (!startDate) {
                    startDate = moment();
                    setDateInputValue($startDateInput, startDate);
                }

                const endDate = startDate.clone().add(duration, 'days');
                setDateInputValue($endDateInput, endDate);
            }

            $durationInput.on('input change', setStartAndEndDateFromDuration);
            $startDateInput.on('change', function() {
                if ($durationInput.val()) {
                    setStartAndEndDateFromDuration();
                }
            });

            function parsePlanImages(images) {
                if (!images) return [];
                if (Array.isArray(images)) return images;
                try {
                    const parsed = JSON.parse(images);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return typeof images === 'string' ? [images] : [];
                }
            }

            function renderExistingImages(images) {
                const previewDiv = $('.image-preview');
                previewDiv.empty();

                if (!Array.isArray(images) || !images.length) {
                    return;
                }

                images.forEach((img) => {
                    previewDiv.append(`
                        <div class="image-container" style="position: relative; display: inline-block; margin-right: 5px;">
                            <img src="${IMAGE_PATH}/storage/${img}" alt="Package image"
                                style="max-width: 100px; max-height: 100px; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0,0,0,0.1);">
                            <button type="button" class="remove-image" data-id="${planId}" data-image="${img}"
                                style="position:absolute;top:0;right:0;background:red;color:white;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:14px;">&times;</button>
                        </div>
                    `);
                });
            }

            $('#images').on('change', function(event) {
                const files = Array.from(event.target.files || []);
                const previewDiv = $('.image-preview');
                const errorSpan = $('.error_images');
                const validFiles = files.filter(file => file.type.startsWith('image/'));

                previewDiv.empty();
                errorSpan.text('');

                if (validFiles.length !== files.length) {
                    errorSpan.text('Only image files are allowed.');
                    $(this).val('');
                    return;
                }

                validFiles.forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageContainer = $(`
                            <div style="position: relative; display: inline-block; margin-right: 5px;">
                                <img src="${e.target.result}" alt="Preview"
                                    style="max-width: 100px; max-height: 100px; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0,0,0,0.1);">
                                <button type="button"
                                    style="position:absolute;top:0;right:0;background:red;color:white;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:14px;">&times;</button>
                            </div>
                        `);

                        imageContainer.find('button').on('click', function() {
                            imageContainer.remove();
                        });

                        previewDiv.append(imageContainer);
                    };
                    reader.readAsDataURL(file);
                });
            });

            $(document).on("click", ".remove-image", function(e) {
                e.preventDefault();
                const imageName = $(this).data("image");
                const imageContainer = $(this).closest('.image-container');

                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you really want to delete this image?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "Cancel",
                    confirmButtonColor: "#ff9f43",
                    cancelButtonColor: "#6c757d"
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "/api/remove-product-image",
                        type: "POST",
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        data: {
                            product_id: planId,
                            image: imageName,
                            _token: $('meta[name="csrf-token"]').attr("content")
                        },
                        success: function(response) {
                            if (response.success) {
                                imageContainer.remove();
                            } else {
                                Swal.fire("Error", response.message || "Error removing image.", "error");
                            }
                        },
                        error: function() {
                            Swal.fire("Error", "Something went wrong.", "error");
                        }
                    });
                });
            });

            function loadTaxes(selectedIds) {
                $.ajax({
                    url: `/api/tax-rates?branch_id=${encodeURIComponent(selectedSubAdminId)}`,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        const taxes = response.data || response.taxRates || response || [];
                        let select = $("#product_gst");
                        select.empty();
                        if (Array.isArray(taxes)) {
                            taxes.forEach(tax => {
                                select.append(`<option value="${tax.id}">${tax.tax_name} (${tax.tax_rate}%)</option>`);
                            });
                        }
                        if (Array.isArray(selectedIds) && selectedIds.length) {
                            select.val(selectedIds).trigger('change');
                        }
                    }
                });
            }

            function parsePlanTaxIds(productGst) {
                if (!productGst) return [];
                try {
                    const parsed = typeof productGst === 'string' ? JSON.parse(productGst) : productGst;
                    if (!Array.isArray(parsed)) return [];
                    return parsed.map(x => x.tax_id).filter(Boolean);
                } catch (e) {
                    return [];
                }
            }

            function loadPlan() {
                $.ajax({
                    url: `/api/plans/${planId}`,
                    type: "GET",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (!response.status) return;
                        const plan = response.data;
                        $("#name").val(plan.name || '');
                        $("#plan_duration_days").val(plan.plan_duration_days || '');
                        $("#price").val(plan.price || '');
                        $("#located_in").val(plan.located_in || '').trigger('change');
                        setDateInputValue($startDateInput, plan.start_date || '');
                        setDateInputValue($endDateInput, plan.end_date || '');
                        $("#gst_option").val(plan.gst_option || 'without_gst').trigger('change');
                        renderExistingImages(parsePlanImages(plan.images));
                        loadTaxes(parsePlanTaxIds(plan.product_gst));
                    }
                });
            }

            $('#gst_option').on('change', function() {
                if ($(this).val() === 'with_gst') {
                    $('#gst_dropdown_container').show();
                } else {
                    $('#gst_dropdown_container').hide();
                    $('#product_gst').val([]).trigger('change');
                }
            }).trigger('change');

            $("#updatePlanBtn").on("click", function() {
                const $btn = $(this);
                const originalText = $btn.text();
                $btn.prop('disabled', true).text('Saving...');

                const formData = new FormData($('#planForm')[0]);
                if (selectedSubAdminId) {
                    formData.append("branch_id", selectedSubAdminId);
                }

                if ($('#gst_option').val() !== 'with_gst') {
                    formData.delete('product_gst[]');
                }

                const startDateForApi = formatDateForApi($startDateInput.val());
                const endDateForApi = formatDateForApi($endDateInput.val());
                if (startDateForApi) {
                    formData.set('start_date', startDateForApi);
                } else {
                    formData.delete('start_date');
                }
                if (endDateForApi) {
                    formData.set('end_date', endDateForApi);
                } else {
                    formData.delete('end_date');
                }

                $('.error_name, .error_plan_duration_days, .error_price, .error_located_in, .error_start_date, .error_end_date, .error_gst_option, .error_product_gst, .error_images').text('');

                $.ajax({
                    url: `/api/plans/${planId}`,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        $btn.prop('disabled', false).text(originalText);
                        if (response.status) {
                            Swal.fire({
                                title: "Success",
                                text: response.message || "Plan updated successfully",
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#ff9f43"
                            }).then(() => window.location.href = "{{ route('plans.list') }}");
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).text(originalText);
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors || {};
                            Object.keys(errors).forEach(key => {
                                const errKey = key.split('.')[0];
                                $('.error_' + errKey).text(errors[key][0]);
                            });
                        }
                    }
                });
            });

            $(".select").select2({ tags: true });
            initializePlanDatePickers();
            loadPlan();
        });
    </script>
@endpush
