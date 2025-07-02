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
        $('#country_id').select2({
            placeholder: "{{admin('Choose')}}",
            minimumResultsForSearch: 0,
            templateSelection: optionFormat,
            templateResult: optionFormat
        });
        $('#phone_code_id').select2({
            placeholder: "{{admin('Choose')}}"
        });
        $('#currency_id').select2({
            placeholder: "{{admin('Choose')}}"
        });
        $('#main_language').select2({
            placeholder: "{{admin('Choose')}}"
        });
        $('#role_id').select2({
            placeholder: "{{admin('Choose')}}"
        });
        feedAdminRoles();
        feedCurrencies();
        feedCountries();
        $("#country_id").on("change", function (e) {
            e.preventDefault();
            $("#phone_code_id").val([]).trigger("change.select2");
            feedPhoneCodes($(this).val());
        });

        function feedAdminRoles(myData) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#role_id').select2({
                placeholder: '{{admin('Choose')}}',
                allowClear: true,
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

        function feedCurrencies(myData) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#currency_id').select2({
                placeholder: '{{admin('Choose')}}',
                allowClear: true,
                ajax: {
                    url: '{{route('admin.loadCurrencies')}}',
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
                                    text: item.id + " - " + item.iso,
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
                minimumResultsForSearch: 0,
                templateSelection: optionFormat,
                templateResult: optionFormat,
                allowClear: true,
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

        function feedPhoneCodes(myData) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#phone_code_id').select2({
                placeholder: '{{admin('Choose')}}',
                allowClear: true,
                ajax: {
                    url: '{{route('admin.loadPhoneCodes')}}',
                    dataType: 'json',
                    delay: 250,
                    cache: false,
                    data: function (params) {
                        return {
                            myData: myData,
                            country_id: myData,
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
                                    text: item.id + " - " + item.code,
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
                        email: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Email is required')}}"
                                },
                                emailAddress: {
                                    message: "{{admin('Email is not correct')}}"
                                }
                            }
                        },

                        first_name: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('First Name is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('First Name at least must be 2 digits')}}"
                                }
                            }
                        },

                        last_name: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Last Name is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('Last Name at least must be 2 digits')}}"
                                }
                            }
                        },

                        main_language: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Language is required')}}"
                                },
                            }
                        },

                        currency_id: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Currency is required')}}"
                                },
                            }
                        },

                        country_id: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Country is required')}}"
                                },
                            }
                        },

                        phone_code_id: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Phone Code is required')}}"
                                },
                            }
                        },

                        mobile: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Mobile is required')}}"
                                },
                                stringLength: {
                                    min: 6,
                                    max: 11,
                                    message: "{{admin('Mobile must be between 6 & 11 digits')}}"
                                },
                            }
                        },

                        password: {
                            validators: {
                                notEmpty: {
                                    message: '{{admin('Password is required')}}'
                                },
                                stringLength: {
                                    min: 6,
                                    message: "{{admin('Password at least must be 6 digits')}}"
                                },
                            }
                        },

                        confirm_password: {
                            validators: {
                                stringLength: {
                                    min: 6,
                                    message: "{{admin('Confirm password at least must be 6 digits')}}"
                                },
                                identical: {
                                    compare: function () {
                                        return document.getElementById('edit_form').querySelector('[name="password"]').value;
                                    },
                                    message: "{{admin('Confirm Password must be equal to password')}}"
                                }
                            }
                        }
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
                            url: "{{ route('admin.users.admins.store') }}",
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
                    $(location).attr('href', '{{route('admin.users.admins.index')}}');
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
            toastr.success(message, { /* toastr options */});
        }

        // Show error message
        function showErrorMessage(message) {
            toastr.error(message, { /* toastr options */});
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
