<script>
    const KTForget = function () {
        // Elements
        let form;
        let submitButton;

        const handleForgetForm = function () {
            let validation;

            // Init form validation rules
            validation = FormValidation.formValidation(
                form,
                {
                    fields: {
                        'email': {
                            validators: {
                                regexp: {
                                    regexp: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                                    message: '{{admin('Email is not correct')}}',
                                },
                                notEmpty: {
                                    message: '{{admin('Email is required')}}'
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
            $('#kt_forget_submit').on('click', function (e) {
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
                            url: "{{ route('admin.doForget') }}",
                            data: new FormData($("#kt_forget_form")[0]),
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
                form = document.querySelector('#kt_forget_form');
                submitButton = document.querySelector('#kt_forget_submit');
                handleForgetForm();
            }
        };
    }();

    // On document ready
    KTUtil.onDOMContentLoaded(function () {
        KTForget.init();
    });
</script>
