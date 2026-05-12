@extends('layout.app')

@section('title', 'Import Material')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Import Materials</h4>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- <div class="requiredfield">
                <h4>Field must be in CSV format</h4>
            </div> -->
            <div class="page-header">
                <div class="requiredfield">
                    <h4>Upload Product File (CSV, TXT, Excel)</h4>
                </div>
                <div class="page-btn">
                    <div class="d-flex gap-2 flex-wrap justify-content-end">
                        <a href="{{ route('product.import.sample', ['format' => 'csv']) }}" class="btn btn-submit">Sample CSV</a>
                        <a href="{{ route('product.import.sample', ['format' => 'txt']) }}" class="btn btn-submit">Sample TXT</a>
                        <a href="{{ route('product.import.sample', ['format' => 'xlsx']) }}" class="btn btn-submit">Sample Excel</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column: Upload & Download -->
                <div class="col-lg-6 col-sm-12">
                    <div class="row">

                        <div class="col-lg-12">
                            <div class="form-group">
                                <!-- <label> Upload CSV File</label> -->
                                <div class="image-upload">
                                    <input type="file" name="import_file" id="import_file" accept=".csv,.txt,.xls,.xlsx">
                                    <div class="image-uploads">
                                        <img src="{{ env('ImagePath').'admin/assets/img/icons/upload.svg'}}" alt="upload icon">
                                        <h4 class="upload-message">Drag and drop a file to upload</h4>
                                    </div>
                                </div>
                                <small class="text-muted">Allowed formats: .csv, .txt, .xls, .xlsx</small>
                            </div>
                        </div>
                        <!-- Submit & Cancel -->
                        <div class="col-lg-12 text-end">
                            <div class="form-group mb-3">
                                <a href="javascript:void(0);" class="btn btn-submit submit me-2">Submit</a>
                                <a href="{{ route('product.list') }}" class="btn btn-cancel">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Product Field Details -->
                <div class="col-lg-6 col-sm-12">
                    <div class="row">
                        <!-- Required Fields -->
                        <div class="col-lg-12">
                            <div class="productdetails productdetailnew mb-3">
                                <ul class="product-bar">
                                    <li>
                                        <h4>Material Name</h4>
                                        <h6 class="manitorygreen">This Field is required</h6>
                                    </li>
                                    <li>
                                        <h4>Category</h4>
                                        <h6 class="manitorygreen">This Field is required</h6>
                                    </li>
                                    <li>
                                        <h4>HSN Code</h4>
                                        <h6 class="manitorygreen">This Field is required</h6>
                                    </li>
                                    <li>
                                        <h4>Material Price</h4>
                                        <h6 class="manitorygreen">This Field is required</h6>
                                    </li>
                                    <li>
                                        <h4>Materials Quantity</h4>
                                        <h6 class="manitorygreen">This Field is required</h6>
                                    </li>
                                     <li>
                                        <h4>Unit</h4>
                                        <h6 class="manitorygreen">This Field is required</h6>
                                    </li>
                                    <li>
                                        <h4>Materials Status</h4>
                                        <h6 class="manitorygreen">This Field is required<br>active or inactive</h6>
                                    </li>
                                    <li>
                                        <h4>Materials Availability</h4>
                                        <h6 class="manitoryblue">Optional<br>in_stock or out_stock (auto if blank)</h6>
                                    </li>
                                    <li>
                                        <h4>GST Option / Product GST</h4>
                                        <h6 class="manitoryblue">Optional<br>with_gst or without_gst (GST required if with_gst)</h6>
                                    </li>
                                    <li>
                                        <h4>Barcode</h4>
                                        <h6 class="manitoryblue">Field optional (must be unique)</h6>
                                    </li>
                                    <li>
                                        <h4>Description</h4>
                                        <h6 class="manitoryblue">Field optional</h6>
                                    </li>
                                    {{-- <li>
                                        <h4>Brand</h4>
                                        <h6 class="manitoryblue">Field optional</h6>
                                    </li> --}}
                                </ul>
                            </div>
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
        $(document).on('click', '.submit', function(e) {
            e.preventDefault();

            var authToken = localStorage.getItem("authToken");
            var selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            var import_file = $('#import_file')[0].files[0];

            if (!import_file) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please select a file to import.',
                    confirmButtonColor: '#ff9f43',
                    confirmButtonText: 'OK'
                });
                return;
            }

            var allowedExtensions = ['csv', 'txt', 'xls', 'xlsx'];
            var fileExtension = import_file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: 'Only CSV, TXT, XLS and XLSX files are allowed.',
                    confirmButtonColor: '#ff9f43',
                    confirmButtonText: 'OK'
                });
                return;
            }

            var formData = new FormData();
            formData.append("import_file", import_file);
            if (selectedSubAdminId) {
                formData.append("sub_admin_id", selectedSubAdminId);
            }

            $.ajax({
                url: "/api/importProducts",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    "Authorization": "Bearer " + authToken,
                },
                success: function(response) {
                    if (response.status) {
                        let messageParts = [];

                        messageParts.push(`<strong>${response.message}</strong>`);
                        messageParts.push(`Inserted: <strong>${response.inserted_count || 0}</strong>`);
                        messageParts.push(`Updated: <strong>${response.updated_count || 0}</strong>`);
                        messageParts.push(`Skipped: <strong>${response.skipped_count || 0}</strong>`);

                        if (response.errors && response.errors.length > 0) {
                            let errorHtml = response.errors.map(err => `• ${err}`).join('<br>');
                            if (response.error_count > response.errors.length) {
                                errorHtml += `<br>...and ${response.error_count - response.errors.length} more error(s).`;
                            }
                            messageParts.push(`<div class="text-start"><strong>Row Errors:</strong><br>${errorHtml}</div>`);
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Import Summary',
                            html: messageParts.join('<br><br>'),
                            confirmButtonColor: '#ff9f43',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = "{{ route('product.list') }}";
                        });

                    } else {
                        let message = response.message;
                        if (response.errors && response.errors.length > 0) {
                            message += `<br><br>${response.errors.map(err => `• ${err}`).join('<br>')}`;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Import Failed',
                            html: message,
                            confirmButtonColor: '#ff9f43',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let response = xhr.responseJSON || {};
                        let errorList = response.message ? response.message + "\n" : "";

                        if (Array.isArray(response.errors) && response.errors.length > 0) {
                            errorList += response.errors.join("\n");
                        } else if (response.errors && typeof response.errors === 'object') {
                            $.each(response.errors, function(key, value) {
                                errorList += (Array.isArray(value) ? value[0] : value) + "\n";
                            });
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList || 'Validation failed.',
                            confirmButtonColor: '#ff9f43',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred.',
                            confirmButtonColor: '#ff9f43',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            });
        });
    });
</script>
<script>
    document.getElementById('import_file').addEventListener('change', function() {
        const fileName = this.files[0]?.name;
        const messageDiv = document.querySelector('.upload-message');
        if (fileName) {
            messageDiv.textContent = fileName;
        } else {
            messageDiv.textContent = 'Drag and drop a file to upload';
        }
    });
</script>

@endpush
