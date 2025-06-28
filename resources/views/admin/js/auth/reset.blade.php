<script>
    const KTReset = function () {
        // Elements
        let form;
        let submitButton;

        const handleResetForm = function () {
            let validation;

            // Init form validation rules
            validation = FormValidation.formValidation(
                form,
                {
                    fields: {
                        token: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Code is required')}}"
                                },
                            }
                        },

                        password: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Password is required')}}"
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
                                        return document.getElementById('kt_reset_form').querySelector('[name="password"]').value;
                                    },
                                    message: "{{admin('Confirm Password must be equal to password')}}"
                                }
                            }
                        }
                    },
                    plugins: {
                        trigger: new FormValidation.plugins.Trigger(),
                        bootstrap: new FormValidation.plugins.Bootstrap5({ rowSelector: '.fv-row' })
                    }
                }
            );

            // Handle form submission
            $('#kt_reset_submit').on('click', function (e) {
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
                            url: "{{ route('admin.doReset') }}",
                            data: new FormData($("#kt_reset_form")[0]),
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
                    $(location).attr('href', e['url']);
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
                form = document.querySelector('#kt_reset_form');
                submitButton = document.querySelector('#kt_reset_submit');
                handleResetForm();
            }
        };
    }();

    // On document ready
    KTUtil.onDOMContentLoaded(function () {
        KTReset.init();
    });
</script>
