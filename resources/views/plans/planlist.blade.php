@extends('layout.app')

@section('title', 'Package')

@section('content')
    <style>
        @media (min-width: 769px) {

            table.datanew thead th,
            table.datanew tbody td {
                display: table-cell !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(2) {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .collapse .card-body .mt-2 {
                display: flex;
                flex-direction: row;
                justify-content: flex-start;
                align-items: center;
                gap: 15px;
                flex-wrap: wrap;
            }

            .collapse .card-body .mt-2 a {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 44px;
                min-height: 44px;
                padding: 8px;
                background-color: #f8f9fa;
                border-radius: 6px;
                transition: background-color 0.2s;
            }

            .collapse .card-body .mt-2 a:hover,
            .collapse .card-body .mt-2 a:active {
                background-color: #e9ecef;
            }

            .collapse .card-body .mt-2 img {
                width: 25px;
                height: 25px;
            }

            .toggle-details {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
            }

            .toggle-details i {
                font-size: 24px;
            }

            table.datanew thead th:nth-child(n+3),
            table.datanew tbody td:nth-child(n+3) {
                display: none !important;
            }

            table.datanew thead th.details-column,
            table.datanew tbody td:nth-child(2) {
                display: table-cell !important;
                text-align: center;
                vertical-align: middle;
                width: 50px;
            }

            table.datanew tbody td:first-child {
                max-width: calc(100vw - 100px) !important;
            }

            .plan-name {
                display: inline-block !important;
                max-width: 100% !important;
                font-size: 14px !important;
                word-break: break-word !important;
                white-space: normal !important;
                line-height: 1.3 !important;
            }
        }

        .dataTables_filter,
        .dataTables_length,
        .dataTables_info,
        .dataTables_paginate {
            display: none !important;
        }

        .dataTables_wrapper .row:first-child {
            display: none !important;
        }

        .dataTables_wrapper {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .pagination .page-item .page-link {
            background-color: #5d6d7e;
            color: #fff;
            border: none;
            margin: 0 3px;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: bold;
        }

        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            background-color: #fff;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }

        .pagination .page-item:first-child .page-link:hover,
        .pagination .page-item:last-child .page-link:hover {
            background-color: #f8f9fa;
            color: #495057;
            border-color: #dee2e6;
        }

        .pagination .page-item.active .page-link {
            background-color: #ff9f43 !important;
            color: #fff;
        }

        .pagination .page-item .page-link:hover {
            background-color: #4a5766;
            color: #fff;
        }

        .pagination .page-item.active .page-link:hover {
            background-color: #e68a35 !important;
        }

        .pagination .page-item.disabled .page-link {
            background-color: #fff !important;
            color: #dee2e6 !important;
            border: 1px solid #dee2e6 !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
        }

        .search-input input {
            padding-left: 35px !important;
            border-radius: 5px;
        }

        .search-input {
            position: relative;
            display: flex;
            align-items: center;
        }

        .btn-searchset {
            position: absolute;
            left: 10px;
            z-index: 10;
            padding: 0;
            top: 7px !important;
        }

        @media (max-width: 767.98px) {
            .table-top .search-set,
            .search-set {
                display: flex;
                justify-content: flex-start !important;
                width: 100%;
            }

            .table-top .search-input,
            .search-input {
                margin-left: 0 !important;
                width: 100%;
            }

            .pagination-controls {
                gap: 12px;
            }

            .pagination-controls>div,
            .pagination-controls nav {
                width: 100%;
                justify-content: center !important;
            }

            .pagination-controls nav .pagination {
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="content">
        <div class="page-header ">
            <div class="page-title">
                <h4>Packages</h4>
                {{-- <h6>Manage weekly / monthly / quarterly packages</h6> --}}
            </div>
            <div class="page-btn">
                <a href="{{ route('plans.add') }}" class="btn btn-added">
                    + Add Package
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-2">
                    <div class="search-set d-flex justify-content-md-start justify-content-start w-100">
                        <div class="search-path"></div>
                        <div class="search-input">
                            <a class="btn btn-searchset">
                                <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}"
                                    alt="img">
                            </a>
                            <input type="text" id="search-input" class="form-control" placeholder="Search...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table datanew">
                        <thead>
                            <tr>
                                <th>Package</th>
                                <th class="details-column">Details</th>
                                <th>Duration</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="planRows">
                        </tbody>
                    </table>
                </div>

                <div
                    class="pagination-controls d-flex flex-column flex-md-row justify-content-between align-items-center mt-3">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-3 mb-md-0">
                        <span style="font-size: 14px; color: #555;">Show per page :</span>
                        <select id="per-page-select" class="form-select form-select-sm"
                            style="width: auto; border: 1px solid #ddd;">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span style="font-size: 14px; color: #555;">
                            <span id="pagination-from">0</span> - <span id="pagination-to">0</span> of <span
                                id="pagination-total">0</span> items
                        </span>
                    </div>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0" id="pagination-numbers"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            const IMAGE_PATH = "{{ rtrim(env('ImagePath', '/'), '/') }}";
            const NO_IMAGE = "{{ env('ImagePath') . 'admin/assets/img/product/noimage.png' }}";
            const authToken = localStorage.getItem("authToken");
            const rawSelectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            const selectedSubAdminId = rawSelectedSubAdminId && rawSelectedSubAdminId !== 'null' && rawSelectedSubAdminId !== 'undefined'
                ? rawSelectedSubAdminId
                : null;
            let currentPage = 1;
            let lastPage = 1;
            let perPage = 10;
            let searchQuery = '';

            const table = $('.datanew').DataTable({
                destroy: true,
                bFilter: false,
                paging: false,
                info: false,
                searching: false,
                dom: 't',
                ordering: false
            });

            function getActionButtons(planId) {
                return `
                    <a class="me-3" href="/edit-plan/${planId}">
                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/edit.svg' }}" alt="Edit">
                    </a>
                    <a class="me-3 delete-plan" data-id="${planId}" href="javascript:void(0);">
                        <img src="{{ env('ImagePath') . '/admin/assets/img/icons/delete.svg' }}" alt="Delete">
                    </a>
                `;
            }

            function getStatusLabel(status) {
                const safeStatus = status ?? 'active';
                const badgeClass = safeStatus.toLowerCase() === 'active' ? 'bg-lightgreen' : 'bg-lightred';
                return `<span class="badges ${badgeClass}">${safeStatus}</span>`;
            }

            function formatPlanDate(dateValue) {
                if (!dateValue) return '-';

                const date = new Date(dateValue);
                if (Number.isNaN(date.getTime())) {
                    return dateValue;
                }

                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();

                return `${day}-${month}-${year}`;
            }

            function resolvePlanImage(plan) {
                if (!plan || !plan.images) return NO_IMAGE;

                try {
                    const images = typeof plan.images === 'string' ? JSON.parse(plan.images) : plan.images;
                    if (Array.isArray(images) && images.length > 0) {
                        return `${IMAGE_PATH}/storage/${images[0]}`;
                    }
                } catch (e) {
                    if (typeof plan.images === 'string' && plan.images.trim() !== '') {
                        return `${IMAGE_PATH}/storage/${plan.images}`;
                    }
                }

                return NO_IMAGE;
            }

            function updatePaginationUI(pagination) {
                $('#pagination-from').text(pagination.from || 0);
                $('#pagination-to').text(pagination.to || 0);
                $('#pagination-total').text(pagination.total || 0);

                let paginationHtml = `
                    <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="javascript:void(0);" data-page="${pagination.current_page - 1}">Previous</a>
                    </li>
                `;

                const visiblePageCount = 2;
                let startPage = Math.floor((pagination.current_page - 1) / visiblePageCount) * visiblePageCount + 1;
                let endPage = Math.min(pagination.last_page, startPage + visiblePageCount - 1);

                if (startPage > 1) {
                    paginationHtml += `
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0);" data-page="${startPage - 1}" data-action="prev-group">..</a>
                        </li>
                    `;
                }

                for (let i = startPage; i <= endPage; i++) {
                    paginationHtml += `
                        <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0);" data-page="${i}">${i}</a>
                        </li>
                    `;
                }

                if (endPage < pagination.last_page) {
                    if (endPage < pagination.last_page - 1) {
                        paginationHtml += `
                            <li class="page-item disabled">
                                <a class="page-link" href="javascript:void(0);">..</a>
                            </li>
                        `;
                    }

                    paginationHtml += `
                        <li class="page-item">
                            <a class="page-link" href="javascript:void(0);" data-page="${pagination.last_page}">${pagination.last_page}</a>
                        </li>
                    `;
                }

                paginationHtml += `
                    <li class="page-item ${pagination.current_page === pagination.last_page || pagination.last_page === 0 ? 'disabled' : ''}">
                        <a class="page-link" href="javascript:void(0);" data-page="${pagination.current_page + 1}">Next</a>
                    </li>
                `;

                $('#pagination-numbers').html(paginationHtml);
                $('.pagination-controls').show();
            }

            function renderEmptyState(message) {
                table.clear().draw();
                $('.datanew tbody').html(`
                    <tr>
                        <td colspan="8" class="text-center">${message}</td>
                    </tr>
                `);
                $('#pagination-from').text(0);
                $('#pagination-to').text(0);
                $('#pagination-total').text(0);
                $('#pagination-numbers').html('');
            }

            function fetchPlans(page = 1) {
                let url = `/api/plans?page=${page}&per_page=${perPage}`;

                if (selectedSubAdminId) {
                    url += `&selectedSubAdminId=${encodeURIComponent(selectedSubAdminId)}`;
                }

                if (searchQuery) {
                    url += `&search=${encodeURIComponent(searchQuery)}`;
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        if (response.status && Array.isArray(response.data)) {
                            const pagination = response.pagination || {
                                current_page: 1,
                                last_page: 1,
                                per_page: perPage,
                                total: response.data.length,
                                from: response.data.length ? 1 : 0,
                                to: response.data.length
                            };

                            currentPage = pagination.current_page;
                            lastPage = pagination.last_page;
                            updatePaginationUI(pagination);

                            const rows = [];
                            response.data.forEach(plan => {
                                const duration = plan.plan_duration_days ? (plan.plan_duration_days + ' days') : '-';
                                const startDate = formatPlanDate(plan.start_date);
                                const endDate = formatPlanDate(plan.end_date);
                                const price = Number(plan.price || 0).toFixed(2);
                                const statusLabel = getStatusLabel(plan.status);
                                const planImage = resolvePlanImage(plan);
                                const detailsToggle = `
                                    <a href="#details-${plan.id}" class="toggle-details" data-bs-toggle="collapse">
                                        <i class="fas fa-plus-circle" style="color: #ff9f43;"></i>
                                    </a>
                                `;

                                rows.push([
                                    `<div>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <img src="${planImage}" alt="package" style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #eee;">
                                            <span class="plan-name">${plan.name ?? ''}</span>
                                        </div>
                                        <div class="collapse mt-2 d-lg-none" id="details-${plan.id}">
                                            <div class="card card-body p-2 bg-light border">
                                                <p class="mb-1"><strong>Duration:</strong> ${duration}</p>
                                                <p class="mb-1"><strong>Start Date:</strong> ${startDate}</p>
                                                <p class="mb-1"><strong>End Date:</strong> ${endDate}</p>
                                                <p class="mb-1"><strong>Price:</strong> ${price}</p>
                                                <p class="mb-1"><strong>Status:</strong> ${plan.status ?? 'active'}</p>
                                                <div class="mt-2">
                                                    ${getActionButtons(plan.id)}
                                                </div>
                                            </div>
                                        </div>
                                    </div>`,
                                    detailsToggle,
                                    duration,
                                    startDate,
                                    endDate,
                                    price,
                                    statusLabel,
                                    getActionButtons(plan.id)
                                ]);
                            });

                            table.clear();
                            if (rows.length) {
                                table.rows.add(rows).draw();
                            } else {
                                renderEmptyState('No plans found');
                            }
                        } else {
                            renderEmptyState('No plans found');
                        }
                    },
                    error: function() {
                        renderEmptyState('Unable to load plans');
                    }
                });
            }

            $('#search-input').on('keyup', function() {
                searchQuery = $(this).val().trim();
                fetchPlans(1);
            });

            $('#per-page-select').on('change', function() {
                perPage = $(this).val();
                fetchPlans(1);
            });

            $(document).on('click', '#pagination-numbers .page-link', function(e) {
                e.preventDefault();
                let page = $(this).data('page');
                let action = $(this).data('action');

                if (action === 'prev-group') {
                    let prevStartPage = Math.max(1, page - 2);
                    if (prevStartPage >= 1 && prevStartPage <= lastPage) {
                        fetchPlans(prevStartPage);
                    }
                    return;
                }

                if (page && page !== currentPage && page >= 1 && page <= lastPage) {
                    fetchPlans(page);
                }
            });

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

            $(document).on('click', '.delete-plan', function() {
                const planId = $(this).data('id');

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#ff9f43",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: `/api/plans/delete/${planId}`,
                        type: "POST",
                        headers: {
                            "Authorization": "Bearer " + authToken,
                        },
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.message || "Plan deleted successfully",
                                    icon: "success",
                                    confirmButtonColor: "#ff9f43",
                                    confirmButtonText: "OK"
                                }).then(() => {
                                    fetchPlans(currentPage);
                                });
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: response.message || "Unable to delete plan",
                                    icon: "error",
                                    confirmButtonColor: "#ff9f43",
                                    confirmButtonText: "OK"
                                });
                            }
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON?.message || "Something went wrong!";
                            Swal.fire({
                                title: "Error!",
                                text: message,
                                icon: "error",
                                confirmButtonColor: "#ff9f43",
                                confirmButtonText: "OK"
                            });
                        }
                    });
                });
            });

            fetchPlans(1);
        });
    </script>
@endpush
