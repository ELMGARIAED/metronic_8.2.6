<script>
    $(document).ready(function () {
        // TinyMCE configuration
        var tinymceOptions = {
            selector: "textarea",
            height: 480,
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave(); // Ensure the content is saved to the textarea
                });
            }
        };

        // Apply dark mode if needed
        if (KTThemeMode.getMode() === "dark") {
            tinymceOptions["skin"] = "oxide-dark";
            tinymceOptions["content_css"] = "dark";
        }

        // Initialize TinyMCE editors
        tinymce.init(tinymceOptions);
    });

    // Manually update textarea values with TinyMCE content before form submission
    document.getElementById('edit_form').addEventListener('submit', function(event) {
        // Trigger save to ensure the latest content is saved in the textarea
        tinymce.triggerSave();
    });

    const KTEdit = function () {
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

                        ar_title: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Arabic Title is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('Arabic Title at least must be 2 digits')}}"
                                }
                            }
                        },

                        en_title: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('English Title is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('English Title at least must be 2 digits')}}"
                                }
                            }
                        },

                        ar_description: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('Arabic Description is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('Arabic Description at least must be 2 digits')}}"
                                }
                            }
                        },

                        en_description: {
                            validators: {
                                notEmpty: {
                                    message: "{{admin('English Description is required')}}"
                                },
                                stringLength: {
                                    min: 2,
                                    message: "{{admin('English Description at least must be 2 digits')}}"
                                }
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
            $('#edit_submit').on('click', function (e) {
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
                            url: "{{ route('admin.settings.walkthroughs.update') }}",
                            data: new FormData($("#edit_form")[0]),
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
                    $(location).attr('href', '{{route('admin.settings.walkthroughs.index')}}');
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
                form = document.querySelector('#edit_form');
                submitButton = document.querySelector('#edit_submit');
                handleEditForm();
            }
        };
    }();

    // On document ready
    KTUtil.onDOMContentLoaded(function () {
        KTEdit.init();
    });
</script>
