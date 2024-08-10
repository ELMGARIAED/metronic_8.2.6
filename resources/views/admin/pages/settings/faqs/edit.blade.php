@extends('admin.layout.master')
@section('pageTitle')
    {{admin('Edit')}}
@endsection
@section('styles')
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
            <a href="{{route('admin.settings.faqs.index')}}" class="menu-link">
                <span class="menu-title">{{admin('FAQ Management')}}</span>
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
            <a href="{{route('admin.settings.faqs.edit',$data->id)}}" class="menu-link">
                <span class="menu-title">{{$data->name}}</span>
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
                    <!--begin::Basic info-->
                    <div class="card mb-5 mb-xl-10">
                        <!--begin::Card header-->
                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                             data-bs-target="#kt_account_profile_details" aria-expanded="true"
                             aria-controls="kt_account_profile_details">
                            <!--begin::Card title-->
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">{{$data->name}}</h3>
                            </div>
                            <!--end::Card title-->
                        </div>
                        <!--begin::Card header-->
                        <!--begin::Content-->
                        <div id="kt_account_settings_profile_details" class="collapse show">
                            <!--begin::Form-->
                            <form id="edit_form" class="form">
                                <input class="form-control hidden"
                                       type="hidden" name="id" value="{{$data->id}}"/>
                                <!--begin::Card body-->
                                <div class="card-body border-top p-9">
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Arabic Name')}}</span>
                                            <div class="input-group mb-5">
                                                <input type="text"
                                                       class="form-control form-control-lg form-control-solid"
                                                       name="ar_name"
                                                       value="{{$data->ar_name}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('English Name')}}</span>
                                            <div class="input-group mb-5">
                                                <input type="text"
                                                       class="form-control form-control-lg form-control-solid"
                                                       name="en_name"
                                                       value="{{$data->en_name}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Arabic Content')}}</span>
                                            <div class="input-group mb-5">
                                            <textarea class="form-control form-control-lg form-control-solid"
                                                      id="ar_value" name="ar_value"
                                                      rows="10" cols="150">{{$data->ar_value}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('English Content')}}</span>
                                            <div class="input-group mb-5">
                                            <textarea class="form-control form-control-lg form-control-solid"
                                                      id="en_value" name="en_value"
                                                      rows="10" cols="150">{{$data->en_value}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Status')}}</span>
                                            <div class="input-group mb-5">
                                                <div class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox"  name="status" <?= $data->status == 'active' ? 'checked' : ''?> />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Card body-->
                                <!--begin::Actions-->
                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                    <button type="submit" class="btn btn-primary" id="edit_submit"
                                            style="margin:0 auto;">
                                        <!--begin::Indicator label-->
                                        <span class="indicator-label">{{admin('Save')}}</span>
                                        <!--end::Indicator label-->
                                        <!--begin::Indicator progress-->
                                        <span class="indicator-progress">
												<span>{{admin('Please wait')}}...</span>
												<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
											</span>
                                        <!--end::Indicator progress-->
                                    </button>
                                </div>
                                <!--end::Actions-->
                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Basic info-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>

    @endsection
    @section('scripts')
        <script src="{{ asset('/adminAssets/plugins/custom/tinymce/tinymce.bundle.js') }}" type="text/javascript"></script>
        <script>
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
            $(document).ready(function () {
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
                                ar_value: {
                                    validators: {
                                        notEmpty: {
                                            message: "{{admin('Arabic Content is required')}}"
                                        },
                                        stringLength: {
                                            min: 2,
                                            message: "{{admin('Arabic Content at least must be 2 digits')}}"
                                        }
                                    }
                                },
                                en_value: {
                                    validators: {
                                        notEmpty: {
                                            message: "{{admin('English Content is required')}}"
                                        },
                                        stringLength: {
                                            min: 2,
                                            message: "{{admin('English Content at least must be 2 digits')}}"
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
                                    url: "{{ route('admin.settings.faqs.update') }}",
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
                            $(location).attr('href', '{{route('admin.settings.faqs.index')}}');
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
    @endsection
