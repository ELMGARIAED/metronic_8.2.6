@extends('admin.layout.master')
@section('pageTitle')
    {{admin('Admin Users Management')}}
@endsection
@section('styles')
    <link href="{{asset('/adminAssets/plugins/custom/datatables/datatables.bundle.'.direction('.').'css')}}"
          rel="stylesheet" type="text/css"/>
@endsection
@section('header_links')
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
         class="menu-item menu-here-bg menu-lg-down-accordion me-0 me-lg-2">
        <!--begin:Menu link-->
        <a href="{{route('admin.home')}}" class="menu-link">
            <span class="menu-title">{{admin('Home')}}</span>
            <span class="menu-arrow d-lg-none"></span>
        </a>
        <!--end:Menu link-->

    </div>
    <!--end:Menu item-->
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
         class="menu-item menu-here-bg menu-lg-down-accordion me-0 me-lg-2">
        <!--begin:Menu link-->
        <span class="bullet bg-gray-500 w-5px h-2px"></span>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
    <!--begin:Menu item-->
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
         class="menu-item menu-here-bg menu-lg-down-accordion me-0 me-lg-2">
        <!--begin:Menu link-->
        <a href="{{route('admin.users.admins.index')}}" class="menu-link">
            <span class="menu-title">{{admin('Admin Users Management')}}</span>
            <span class="menu-arrow d-lg-none"></span>
        </a>
        <!--end:Menu link-->
    </div>
    <!--end:Menu item-->
@endsection
@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
											<span class="card-icon">
                                                <i class="ki-duotone ki-address-book fs-2x text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
											</span>
                            <h3 class="card-label">{{admin('Admin Users')}}</h3>
                        </div>
                        <!--begin::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-table-toolbar="base">
                                <!--begin::Filter-->
                                @if (auth()->user()->hasPermission('filter_admin_users'))
                                    <button type="button" class="btn btn-light-primary me-3"
                                            data-kt-menu-trigger="click"
                                            data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>{{admin('Filter')}}</button>
                                    <!--begin::Menu 1-->
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                                        <!--begin::Header-->
                                        <div class="px-7 py-5">
                                            <div class="fs-5 text-gray-900 fw-bold">{{admin('Filter Options')}}</div>
                                        </div>
                                        <!--end::Header-->
                                        <!--begin::Separator-->
                                        <div class="separator border-gray-200"></div>
                                        <!--end::Separator-->
                                        <!--begin::Content-->
                                        <div class="px-7 py-5 filter_options" data-kt-table-filter="form">
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('ID')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('ID')}}"
                                                       data-kt-table-filter="id" name="id" id="id">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('First name')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('First name')}}"
                                                       data-kt-table-filter="first_name" name="first_name"
                                                       id="first_name">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Last name')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('Last name')}}"
                                                       data-kt-table-filter="last_name" name="last_name" id="last_name">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Email')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('Email')}}"
                                                       data-kt-table-filter="email" name="email" id="email">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Mobile')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('Mobile')}}"
                                                       data-kt-table-filter="mobile" name="mobile" id="mobile">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Status')}}</label>
                                                <select name="status" id="status" aria-label="{{admin('Choose')}}"
                                                        data-control="select2" data-placeholder="{{admin('Choose')}}"
                                                        class="form-select form-select-solid fw-bold form-select-lg"
                                                        data-kt-select2="true"
                                                        data-allow-clear="true" data-kt-table-filter="status"
                                                        >
                                                    <option></option>
                                                    <option value="active">{{admin('active')}}</option>
                                                    <option value="inactive">{{admin('inactive')}}</option>
                                                </select>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Role')}}</label>
                                                <select name="role_id" id="role_id" aria-label="{{admin('Choose')}}"
                                                        data-control="select2" data-placeholder="{{admin('Choose')}}"
                                                        class="form-select form-select-solid fw-bold form-select-lg"
                                                        data-kt-select2="true"
                                                        data-allow-clear="true" data-kt-table-filter="status"
                                                        >
                                                    <option></option>
                                                </select>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Country')}}</label>
                                                <select name="country_id" id="country_id"
                                                        aria-label="{{admin('Choose')}}"
                                                        data-control="select2" data-placeholder="{{admin('Choose')}}"
                                                        class="form-select form-select-solid fw-bold form-select-lg"
                                                        data-kt-select2="true"
                                                        data-allow-clear="true" data-kt-table-filter="status"
                                                        >
                                                    <option></option>
                                                </select>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('Start Date')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('Start Date')}}"
                                                       data-kt-table-filter="start_date" name="start_date"
                                                       id="start_date"
                                                       value="">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="mb-10">
                                                <label class="form-label fs-6 fw-semibold">{{admin('End Date')}}</label>
                                                <input type="text" class="form-control form-control-solid w-250px ps-12"
                                                       placeholder="{{admin('End Date')}}"
                                                       data-kt-table-filter="end_date" name="end_date" id="end_date"
                                                       value="">
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Actions-->
                                            <div class="d-flex justify-content-end">
                                                <button type="reset"
                                                        class="btn btn-light btn-active-light-primary fw-semibold me-2 px-6"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-table-filter="reset">{{admin('Reset')}}
                                                </button>
                                                <button type="submit" class="btn btn-primary fw-semibold px-6"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-table-filter="filter">{{admin('Apply')}}
                                                </button>
                                            </div>
                                            <!--end::Actions-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Menu 1-->
                                @endif
                                <!--end::Filter-->
                                <!--begin::Export-->
                                <!--begin::Menu wrapper-->
                                @if (auth()->user()->hasPermission('export_admin_users'))
                                    <div id="kt_datatable_export">
                                        <!--begin::Export dropdown-->
                                        <button type="button" class="btn btn-light-primary me-3"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                                data-bs-target="#kt_datatable_export_menu">
                                            <i class="ki-duotone ki-exit-down fs-2"><span class="path1"></span><span
                                                        class="path2"></span></i>
                                            {{admin('Export')}}
                                        </button>
                                        <!--begin::Menu-->
                                        <div id="kt_datatable_export_menu"
                                             class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                             data-kt-menu="true">
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="print">
                                                    {{admin('Print')}}
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="copy">
                                                    {{admin('Copy')}}
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="excel">
                                                    {{admin('Excel')}}
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            {{--                                        <div class="menu-item px-3">--}}
                                            {{--                                            <a href="#" class="menu-link px-3" data-kt-export="csv">--}}
                                            {{--                                                {{admin('CSV')}}--}}
                                            {{--                                            </a>--}}
                                            {{--                                        </div>--}}
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            {{--                                        <div class="menu-item px-3">--}}
                                            {{--                                            <a href="#" class="menu-link px-3" data-kt-export="pdf">--}}
                                            {{--                                                {{admin('PDF')}}--}}
                                            {{--                                            </a>--}}
                                            {{--                                        </div>--}}
                                            <!--end::Menu item-->
                                        </div>
                                        <!--end::Menu-->
                                        <!--end::Export dropdown-->
                                    </div>
                                    <div id="kt_datatable_buttons" class="d-none"></div>
                                @endif
                                <!--end::Dropdown wrapper-->
                                <!--begin::Add Record-->
                                @if (auth()->user()->hasPermission('add_admin_users'))
                                    <a href="{{route('admin.users.admins.create')}}" class="btn btn-primary">
                                        <i class="ki-duotone ki-plus fs-2"></i>{{admin('New Record')}}</a>
                                @endif
                                <!--end::Add Record-->
                                <!--end::Toolbar-->
                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body wrapper-->
                        <div style="display: block; width: 100%;">
                            <!--begin::Card body-->
                            <div class="card-body">
                                <!--begin::Table-->
                                <div class="table-responsive">
                                    <table id="kt_table" class="table table-striped table-row-bordered gy-5 gs-7">
                                        <thead>
                                        <tr class="fw-semibold fs-6 text-gray-800">
                                            <th>#</th>
                                            <th>{{admin('Name')}}</th>
                                            <th>{{admin('Country')}}</th>
                                            <th>{{admin('Creation Date')}}</th>
                                            <th>{{admin('Status')}}</th>
                                            <th class="text-end min-w-100px">{{admin('Actions')}}</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                                <!--end::Table-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card body wrapper-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        @endsection
        @section('scripts')
            <script src="{{ asset('/adminAssets/plugins/custom/datatables/datatables.bundle.js') }}"
                    type="text/javascript"></script>
            <script>
                $(document).ready(function () {
                    const optionFormat = (item) => {
                        if (!item.id) {
                            return item.text;
                        }

                        var span = document.createElement('span');
                        var template = '';

                        var flagImage = item.flagImage ?? item.element.getAttribute('data-kt-select2-country');
                        template += '<img src="' + flagImage + '" class="rounded-circle h-20px me-2" alt="image"/>';
                        template += item.text;

                        span.innerHTML = template;

                        return $(span);
                    }
                    $("#start_date").flatpickr();
                    $("#end_date").flatpickr();

                    $('#country_id').select2({
                        placeholder: "{{admin('Choose')}}",
                        dropdownParent: $('#country_id').closest('.menu-sub-dropdown'),
                        minimumResultsForSearch: 0,
                        templateSelection: optionFormat,
                        templateResult: optionFormat
                    });
                    $('#role_id').select2({
                        placeholder: "{{admin('Choose')}}",
                        allowClear: true,
                        dropdownParent: $('#role_id').closest('.menu-sub-dropdown'),
                    });
                    $('#status').select2({
                        placeholder: "{{admin('Choose')}}",
                        allowClear: true,
                        dropdownParent: $('#status').closest('.menu-sub-dropdown'),
                    });
                    feedAdminRoles();
                    feedCountries();

                    function feedAdminRoles(myData) {
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $('#role_id').select2({
                            placeholder: '{{admin('Choose')}}',
                            allowClear: true,
                            dropdownParent: $('#role_id').closest('.menu-sub-dropdown'),
                            ajax: {
                                url: '{{route('admin.loadAdminRoles')}}',
                                dataType: 'json',
                                delay: 250,
                                cache: false,
                                data: function (params) {
                                    return {
                                        myData: myData,
                                        search: params.term,
                                        page: params.page || 1
                                    };
                                },
                                processResults: function (data) {
                                    data.page = data.page || 1;
                                    return {
                                        results: data.items.map(function (item) {
                                            return {
                                                id: item.id,
                                                text: item.id + " - " + item.name,
                                            }
                                        }),
                                        pagination: {
                                            more: data.pagination
                                        }
                                    };
                                },

                            },
                        });
                    }

                    function feedCountries(myData) {
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $('#country_id').select2({
                            placeholder: '{{admin('Choose')}}',
                            allowClear: true,
                            dropdownParent: $('#country_id').closest('.menu-sub-dropdown'),
                            minimumResultsForSearch: 0,
                            templateSelection: optionFormat,
                            templateResult: optionFormat,
                            ajax: {
                                url: '{{route('admin.loadCountries')}}',
                                dataType: 'json',
                                delay: 250,
                                cache: false,
                                data: function (params) {
                                    return {
                                        myData: myData,
                                        search: params.term,
                                        page: params.page || 1
                                    };
                                },
                                processResults: function (data) {
                                    data.page = data.page || 1;
                                    return {
                                        results: data.items.map(function (item) {
                                            return {
                                                id: item.id,
                                                text: item.id + " - " + item.name,
                                                'data-kt-select2-country': item.flag_image, // Ensure this attribute is correctly set
                                                flagImage: item.flag_image, // Ensure this attribute is correctly set
                                            }
                                        }),
                                        pagination: {
                                            more: data.pagination
                                        }
                                    };
                                },

                            },
                        });
                    }
                });
                "use strict";
                // Class definition
                const KTDatatablesServerSide = function () {
                    // Shared variables
                    let table;
                    let dt;

                    // Private functions
                    const initDatatable = function () {
                        dt = $("#kt_table").DataTable({
                            searchDelay: 500,
                            responsive: true,
                            autoWidth: false,
                            searching: false,
                            processing: false,
                            serverSide: true,
                            "language": {
                                "url": "{{App::getLocale() === 'ar' ? asset("/adminAssets/json/arabic.json"):''}}"
                            },
                            ajax: {
                                url: "{{route('admin.users.admins.load')}}",
                                data: function (d) {
                                    d.id = $("#id").val();
                                    d.first_name = $("#first_name").val();
                                    d.last_name = $("#last_name").val();
                                    d.email = $("#email").val();
                                    d.mobile = $("#mobile").val();
                                    d.start_date = $("#start_date").val();
                                    d.end_date = $("#end_date").val();
                                    d.role_id = $("#role_id").val();
                                    d.country_id = $("#country_id").val();
                                },
                            },
                            columns: [
                                {data: 'id', "className": "text-center"},
                                {data: 'email', "className": "text-center", orderable: false,},
                                {data: 'country_name', "className": "text-center", orderable: false,},
                                {data: 'created_at', "className": "text-center"},
                                {data: 'status', "className": "text-center"},
                                {
                                    data: 'actions',
                                    "className": "text-center",
                                    responsivePriority: -1,
                                    orderable: false,
                                },
                            ],
                            columnDefs: [
                                {
                                    targets: -1,
                                    render: function (data, type, full, meta) {
                                        var x = '<a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">{{admin('Actions')}}';
                                        x = x + '<i class="ki-duotone ki-down fs-5 m-0"></i></a>';
                                        x = x + '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                                        // edit
                                        @if (auth()->user()->hasPermission('edit_admin_users'))
                                        x = x + '<div class="menu-item px-3">';
                                        x = x + '<a href="/admin/users/admins/edit/' + full.id + '" class="menu-link px-3">{{admin('Edit')}}</a>';
                                        x = x + '</div>';
                                        @endif
                                        // delete
                                        @if (auth()->user()->hasPermission('delete_admin_users'))
                                        x = x + '<div class="menu-item px-3">';
                                        x = x + '<a href="#" data-kt-table-filter="delete_row" class="menu-link px-3">{{admin('Delete')}}</a>';
                                        x = x + '</div>';
                                        @endif
                                        if (full.status === 'active') {
                                            // disable
                                            @if (auth()->user()->hasPermission('disable_admin_users'))
                                            x = x + '<div class="menu-item px-3">';
                                            x = x + '<a href="#" data-kt-table-filter="disable_row" class="menu-link px-3">{{admin('Disable')}}</a>';
                                            x = x + '</div>';
                                            @endif
                                        } else {
                                            // active
                                            @if (auth()->user()->hasPermission('activate_admin_users'))
                                            x = x + '<div class="menu-item px-3">';
                                            x = x + '<a href="#" data-kt-table-filter="active_row" class="menu-link px-3">{{admin('Activate')}}</a>';
                                            x = x + '</div>';
                                            @endif
                                        }
                                        x = x + '</div>';
                                        return x;

                                    },
                                },
                                {
                                    targets: -2,
                                    render: function (data, type, full, meta) {
                                        var status = {
                                            active: {'title': "{{admin('active')}}", 'class': 'badge-light-success'},
                                            inactive: {
                                                'title': "{{admin('inactive')}}",
                                                'class': 'badge-light-warning'
                                            },
                                        };
                                        if (typeof status[data] === 'undefined') {
                                            return data;
                                        }
                                        return '<div class="badge ' + status[data].class + '">' + status[data].title + '</div>';
                                    },
                                },
                                {
                                    targets: 1,
                                    render: function (data, type, full, meta) {
                                        return '<div class="symbol symbol-circle symbol-50px overflow-hidden me-3">' +
                                            '<div class="symbol-label">' +
                                            '<img src="' + full.profile_image + '" alt="' + full.full_name + '" class="w-50" onclick="showMediaInModal(\'' + full.profile_image + '\')"/>' +
                                            '</div>' +
                                            '</div>' +
                                            '<div class="d-flex flex-column">' + full.full_name +
                                            '<span>' + full.email + '</span>' +
                                            '<span>' + full.full_mobile_number + '</span>' +
                                            '</div>';

                                    },
                                },
                            ],
                        });
                        table = dt.$;
                        dt.on('draw', function () {
                            handleDeleteRows();
                            handleDisableRows();
                            handleActivateRows();
                            KTMenu.createInstances();
                        });
                    };
                    // Hook export buttons
                    const exportButtons = () => {
                        const documentTitle = '{{admin('Admin Users')}}';
                        const buttons = new $.fn.dataTable.Buttons(dt, {
                            buttons: [
                                {
                                    extend: 'print',
                                    title: documentTitle,
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4]
                                    }
                                },
                                {
                                    extend: 'copyHtml5',
                                    title: documentTitle,
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4]
                                    }
                                },
                                {
                                    extend: 'excelHtml5',
                                    title: documentTitle,
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4]
                                    }
                                },
                                {
                                    extend: 'csvHtml5',
                                    title: documentTitle,
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4]
                                    }
                                },
                                {
                                    extend: 'pdfHtml5',
                                    title: documentTitle,
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4]
                                    }
                                }
                            ]
                        }).container().appendTo($('#kt_datatable_buttons'));

                        // Hook dropdown menu click event to datatable export buttons
                        const exportButtons = document.querySelectorAll('#kt_datatable_export_menu [data-kt-export]');
                        exportButtons.forEach(exportButton => {
                            exportButton.addEventListener('click', e => {
                                e.preventDefault();
                                // Get clicked export value
                                const exportValue = e.target.getAttribute('data-kt-export');
                                const target = document.querySelector('.dt-buttons .buttons-' + exportValue);
                                // Trigger click event on hidden datatable export buttons
                                target.click();
                            });
                        });
                    };

                    const handleFilterDatatable = function () {
                        // Select filter options
                        const filterForm = document.querySelector('[data-kt-table-filter="form"]');
                        const filterButton = filterForm.querySelector('[data-kt-table-filter="filter"]');
                        const resetButton = filterForm.querySelector('[data-kt-table-filter="reset"]');
                        const selectOptions = filterForm.querySelectorAll('select');
                        // Filter datatable on submit
                        filterButton.addEventListener('click', function () {
                            const data = function (d) {
                                d.id = $("#id").val();
                                d.first_name = $("#first_name").val();
                                d.last_name = $("#last_name").val();
                                d.email = $("#email").val();
                                d.mobile = $("#mobile").val();
                                d.start_date = $("#start_date").val();
                                d.end_date = $("#end_date").val();
                                d.role_id = $("#role_id").val();
                                d.country_id = $("#country_id").val();
                            };
                            dt.search(data).draw();
                        });
                        // Reset datatable
                        resetButton.addEventListener('click', function () {
                            selectOptions.forEach((item, index) => {
                                $(item).val(null).trigger('change');
                            });
                            filterForm.querySelector('[data-kt-table-filter="id"]').value = null;
                            filterForm.querySelector('[data-kt-table-filter="first_name"]').value = null;
                            filterForm.querySelector('[data-kt-table-filter="last_name"]').value = null;
                            filterForm.querySelector('[data-kt-table-filter="email"]').value = null;
                            filterForm.querySelector('[data-kt-table-filter="mobile"]').value = null;
                            filterForm.querySelector('[data-kt-table-filter="start_date"]').value = null;
                            filterForm.querySelector('[data-kt-table-filter="end_date"]').value = null;
                            dt.search('').draw();
                        });
                    }

                    // Delete item
                    const handleDeleteRows = () => {
                        // Select all delete buttons
                        const deleteButtons = document.querySelectorAll('[data-kt-table-filter="delete_row"]');

                        deleteButtons.forEach(d => {
                            // Delete button on click
                            d.addEventListener('click', function (e) {
                                e.preventDefault();
                                // Select parent row
                                const parent = e.target.closest('tr');

                                // Get customer name
                                const id = parent.querySelectorAll('td')[0].innerText;

                                Swal.fire({
                                    title: "{{admin('Are you sure !!')}}",
                                    text: "{{admin('Are you want to delete this item ??')}}",
                                    icon: "error",
                                    showCancelButton: true,
                                    confirmButtonText: "{{admin('Sure')}}",
                                    cancelButtonText: "{{admin('Cancel')}}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-danger",
                                        cancelButton: "btn fw-bold btn-active-light-primary"
                                    }
                                }).then(function (result) {
                                    if (result.value === true) {
                                        swal.close();
                                        removeTableRow(id, swal);
                                    }
                                });
                            })
                        });
                    }

                    // Disable item
                    const handleDisableRows = () => {
                        // Select all delete buttons
                        const deleteButtons = document.querySelectorAll('[data-kt-table-filter="disable_row"]');

                        deleteButtons.forEach(d => {
                            // Delete button on click
                            d.addEventListener('click', function (e) {
                                e.preventDefault();
                                // Select parent row
                                const parent = e.target.closest('tr');

                                // Get customer name
                                const id = parent.querySelectorAll('td')[0].innerText;

                                Swal.fire({
                                    title: "{{admin('Are you sure !!')}}",
                                    text: "{{admin('Are you want to disable this item ??')}}",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonText: "{{admin('Sure')}}",
                                    cancelButtonText: "{{admin('Cancel')}}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-danger",
                                        cancelButton: "btn fw-bold btn-active-light-primary"
                                    }
                                }).then(function (result) {
                                    if (result.value === true) {
                                        swal.close();
                                        disableTableRow(id, swal);
                                    }
                                });
                            })
                        });
                    }

                    // Activate item
                    const handleActivateRows = () => {
                        // Select all delete buttons
                        const deleteButtons = document.querySelectorAll('[data-kt-table-filter="active_row"]');

                        deleteButtons.forEach(d => {
                            // Delete button on click
                            d.addEventListener('click', function (e) {
                                e.preventDefault();

                                // Select parent row
                                const parent = e.target.closest('tr');

                                // Get customer name
                                const id = parent.querySelectorAll('td')[0].innerText;

                                Swal.fire({
                                    title: "{{admin('Are you sure !!')}}",
                                    text: "{{admin('Are you want to activate this item ??')}}",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonText: "{{admin('Sure')}}",
                                    cancelButtonText: "{{admin('Cancel')}}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-danger",
                                        cancelButton: "btn fw-bold btn-active-light-primary"
                                    }
                                }).then(function (result) {
                                    if (result.value === true) {
                                        swal.close();
                                        activateTableRow(id, swal);
                                    }
                                });
                            })
                        });
                    }

                    // Public methods
                    return {
                        init: function () {
                            initDatatable();
                            exportButtons();
                            handleFilterDatatable();
                            handleDeleteRows();
                            handleDisableRows();
                            handleActivateRows();
                        }
                    }
                }();

                // On document ready
                KTUtil.onDOMContentLoaded(function () {
                    KTDatatablesServerSide.init();
                });

                function removeTableRow(id, swal) {
                    var table = $('#kt_table').DataTable();
                    $.ajax({
                        url: "{{route('admin.users.admins.destroy')}}",
                        type: "post",
                        data: {
                            id: id,
                            _token: '{{csrf_token()}}'
                        },
                        success: function () {
                            swal.fire("{{admin('Success Operation.')}}", "{{admin('Delete is happened.')}}", "success");
                            table.ajax.reload(null, false);
                        },
                        error: function (err) {
                            swal.fire("{{admin('Wrong Operation !')}}", "{{admin('Delete is not happened !')}}", "error");
                            table.ajax.reload(null, false);
                        }
                    });
                }

                function disableTableRow(id, swal) {
                    var table = $('#kt_table').DataTable();
                    $.ajax({
                        url: "{{route('admin.users.admins.disable')}}",
                        type: "post",
                        data: {
                            id: id,
                            _token: '{{csrf_token()}}'
                        },
                        success: function () {
                            swal.fire("{{admin('Success Operation.')}}", "{{admin('Disable is happened.')}}", "success");
                            table.ajax.reload(null, false);

                        },
                        error: function (err) {
                            swal.fire("{{admin('Wrong Operation !')}}", "{{admin('Disable is not happened !')}}", "error");
                            table.ajax.reload(null, false);
                        }
                    });
                }

                function activateTableRow(id, swal) {
                    var table = $('#kt_table').DataTable();
                    $.ajax({
                        url: "{{route('admin.users.admins.activate')}}",
                        type: "post",
                        data: {
                            id: id,
                            _token: '{{csrf_token()}}'
                        },
                        success: function () {
                            swal.fire("{{admin('Success Operation.')}}", "{{admin('Activate is happened.')}}", "success");
                            table.ajax.reload(null, false);

                        },
                        error: function (err) {
                            swal.fire("{{admin('Wrong Operation !')}}", "{{admin('Activate is not happened !')}}", "error");
                            table.ajax.reload(null, false);
                        }
                    });
                }
            </script>
@endsection
