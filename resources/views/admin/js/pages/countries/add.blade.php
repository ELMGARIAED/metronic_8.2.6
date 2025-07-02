<script>
    $('#kt_repeater').repeater({
        initEmpty: false,
        defaultValues: {
            'text-input': ''
        },
        show: function () {
            $(this).slideDown();
        },
        hide: function (deleteElement) {
            swal.fire({
                title: "{{admin('Are you sure !!')}}",
                text: "{{admin('Are you want to delete this item ??')}}",
                icon: "error",
                showCancelButton: true,
                confirmButtonText: "{{admin('Sure')}}",
                cancelButtonText: "{{admin('Cancel')}}",

            }).then(function (result) {
                if (result.value === true) {
                    swal.close();
                    $(this).slideUp(deleteElement);
                    swal.fire("{{admin('Success Operation.')}}", "{{admin('Delete is happened.')}}", "success");
                }
            })
        }
    });
    $(document).ready(function () {
        $('#continent_id').select2({
            placeholder: "{{admin('Choose')}}"
        });
        feedContinents();
        $("#continent_id").on("change", function (e) {
            e.preventDefault();
        });

        function feedContinents(myData) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#continent_id').select2({
                placeholder: '{{admin('Choose')}}',
                allowClear: true,
                ajax: {
                    url:  '{{route('admin.loadContinents')}}',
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
    });

    const KTAdd = function () {
        // Elements
        let form;
        let submitButton;

        const handleEditForm = function () {
            let validation;

            // Init form validation rules
            validation = FormValidation.formValidation(
                form,
                {
                    fields: {

                        ar_name: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Arabic Name is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('Arabic Name at least must be 2 digits')}}"
                                }
                            }
                        },

                        en_name: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('English Name is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('English Name at least must be 2 digits')}}"
                                }
                            }
                        },

                        native_name: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Native Name is required')}}"
                                },
                            }
                        },

                        continent_id: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Continent is required')}}"
                                },
                            }
                        },

                        iso_code: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Country Code is required')}}"
                                },
                            }
                        },

                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap5({
                            rowSelector: '.fv-row',
                            eleInvalidClass: '',  // comment to enable invalid state icons
                            eleValidClass: '' // comment to enable valid state icons
                        })
                    }
                }
            );

            // Handle form submission
            $('#add_submit').on('click', function (e) {
                e.preventDefault();
                validation.validate().then(function (status) {
                    if (status === 'Valid') {
                        // Show loading indication
                        submitButton.setAttribute('data-kt-indicator', 'on');
                        // Disable button to avoid multiple clicks
                        submitButton.disabled = true;

                        // Perform the form submission
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.ajax({
                            url: "{{ route('admin.countries.store') }}",
                            data: new FormData($("#add_form")[0]),
                            dataType: 'json',
                            async: true,
                            type: 'POST',
                            processData: false,
                            contentType: false,
                            success: function (e) {
                                handleFormSuccess(e);
                            },
                            error: function (e) {
                                handleFormError(e);
                            }
                        });

                    } else {
                        showValidationError();
                    }
                });
            });
        }

        // Handle successful form submission
        function handleFormSuccess(e) {
            if (e['result'] === 'ok') {
                showSuccessMessage(e['message']);
                setTimeout(function () {
                    $(location).attr('href', '{{route('admin.countries.index')}}');
                }, 1500);
            } else {
                showErrorMessage(e['message']);
                resetSubmitButton();
            }
        }

        // Handle form submission error
        function handleFormError(e) {
            const error = e.responseJSON['errors'];
            $.each(error, function (i, member) {
                for (i in member) {
                    showErrorMessage(member[i]);
                }
            });
            resetSubmitButton();
        }

        // Show success message
        function showSuccessMessage(message) {
            toastr.success(message, { /* toastr options */ });
        }

        // Show error message
        function showErrorMessage(message) {
            toastr.error(message, { /* toastr options */ });
        }

        // Show validation error message
        function showValidationError() {
            toastr.error('{{admin('Please, Insert All Required Items Correctly')}}');
            resetSubmitButton();
        }

        // Reset submit button
        function resetSubmitButton() {
            submitButton.removeAttribute('data-kt-indicator');
            submitButton.disabled = false;
        }

        // Public functions
        return {
            // Initialization
            init: function () {
                form = document.querySelector('#add_form');
                submitButton = document.querySelector('#add_submit');
                handleEditForm();
            }
        };
    }();

    // On document ready
    KTUtil.onDOMContentLoaded(function () {
        KTAdd.init();
    });
</script>
