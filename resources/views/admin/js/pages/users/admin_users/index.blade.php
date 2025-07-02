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
                order: [[0, 'desc']],
                createdRow: function (row, data, dataIndex) {
                    // Always add the `dt-hasChild` class to mark rows as expandable
                    $(row).addClass('dt-hasChild');

                    // Initially expand the row
                    $(row).addClass('dtr-expanded');
                    $(row).find('td:first-child').trigger('click'); // Open the accordion programmatically
                },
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
