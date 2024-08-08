@extends('admin.layout.master')
@section('pageTitle')
    {{admin('General Settings')}}
@endsection
@section('styles')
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
        <a href="{{route('admin.settings.general.edit')}}" class="menu-link">
            <span class="menu-title">{{admin('General Settings')}}</span>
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
                <div class="card card-flush">
                    <form id="edit_form" class="form">
                        <input class="form-control hidden"
                               type="hidden" name="id" value="{{$data->id}}"/>
                        <!--begin::Card body-->
                        <div class="card-body">
                            <!--begin:::Tabs-->
                            <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-transparent fs-4 fw-semibold mb-15">
                                <!--begin:::Tab item-->
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary d-flex align-items-center pb-5 active"
                                       data-bs-toggle="tab" href="#kt_settings_general">
                                        <i class="ki-duotone ki-home fs-2 me-2"></i>{{admin('General')}}</a>
                                </li>
                                <!--end:::Tab item-->
                                <!--begin:::Tab item-->
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary d-flex align-items-center pb-5"
                                       data-bs-toggle="tab" href="#kt_contact">
                                        <i class="ki-duotone ki-rocket fs-2 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>{{admin('Contact')}}</a>
                                </li>
                                <!--end:::Tab item-->
                                <!--begin:::Tab item-->
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary d-flex align-items-center pb-5"
                                       data-bs-toggle="tab" href="#kt_social_media">
                                        <i class="ki-duotone ki-social-media fs-2 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>{{admin('Social')}}</a>
                                </li>
                                <!--end:::Tab item-->
                                <!--begin:::Tab item-->
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary d-flex align-items-center pb-5"
                                       data-bs-toggle="tab" href="#kt_others">
                                        <i class="ki-duotone ki-cloud fs-2 me-2">
                                        </i>{{admin('Others')}}</a>
                                </li>
                                <!--end:::Tab item-->
                            </ul>
                            <!--end:::Tabs-->
                            <!--begin:::Tab content-->
                            <div class="tab-content" id="myTabContent">
                                <!--begin:::Tab pane-->
                                <div class="tab-pane fade show active" id="kt_settings_general" role="tabpanel">
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Arabic Name')}}</span>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="ar_name"
                                                       value="{{$data->ar_name}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('English Name')}}</span>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="en_name"
                                                       value="{{$data->en_name}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Company Arabic Name')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="ar_company_name"
                                                       value="{{$data->ar_company_name}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Company English Name')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="en_company_name"
                                                       value="{{$data->en_company_name}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Arabic Description')}}</label>
                                            <div class="input-group mb-5">
                                                <textarea class="form-control form-control-lg form-control-solid" name="ar_description" rows="8"
                                                          cols="150">{{$data->ar_description}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('English Description')}}</label>
                                            <div class="input-group mb-5">
                                                <textarea class="form-control form-control-lg form-control-solid" name="en_description" rows="8"
                                                          cols="150">{{$data->en_description}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end:::Tab pane-->
                                <!--begin:::Tab pane-->
                                <div class="tab-pane fade" id="kt_contact" role="tabpanel">
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label class="fs-6 fw-semibold form-label mt-3">{{admin('Email')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" name="email" class="form-control form-control-lg form-control-solid" placeholder="{{admin('Email')}}" value="{{$data->email}}" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <label class="fs-6 fw-semibold form-label mt-3">{{admin('Fax')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="fax"
                                                       value="{{$data->fax}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Mobile')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="mobile"
                                                       value="{{$data->mobile}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Telephone')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="telephone"
                                                       value="{{$data->telephone}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Arabic Address')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="ar_address"
                                                       value="{{$data->ar_address}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('English Address')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="en_address"
                                                       value="{{$data->en_address}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end:::Tab pane-->
                                <!--begin:::Tab pane-->
                                <div class="tab-pane fade" id="kt_social_media" role="tabpanel">
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('WhatsApp')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="whatsapp"
                                                       value="{{$data->whatsapp}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Viber')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="viber"
                                                       value="{{$data->viber}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Facebook')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="facebook"
                                                       value="{{$data->facebook}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Twitter')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="twitter"
                                                       value="{{$data->twitter}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Instagram')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="instagram"
                                                       value="{{$data->instagram}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('SnapChat')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="snapchat"
                                                       value="{{$data->snapchat}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('LinkedIn')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="linkedin"
                                                       value="{{$data->linkedin}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Google')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control form-control-lg form-control-solid" name="google"
                                                       value="{{$data->google}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end:::Tab pane-->
                                <!--begin:::Tab pane-->
                                <div class="tab-pane fade" id="kt_others" role="tabpanel">
                                    <div class="form-group row">

                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('App Commission')}}</label>
                                            <div class="input-group mb-5">
                                                <input type="number" class="form-control form-control-lg form-control-solid" min="0" step="0.01"
                                                       name="application_commission" value="{{$data->application_commission}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                             <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('App Logo')}}</label>
                                            <div class="input-group mb-5">
                                                <!--begin::Image input-->
                                                <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{default_image()}}')">
                                                    <!--begin::Preview existing avatar-->
                                                    <div class="image-input-wrapper w-125px h-125px" style="background-image: url('{{$data->app_logo??default_image()}}')"></div>
                                                    <!--end::Preview existing avatar-->
                                                    <!--begin::Label-->
                                                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="{{admin('Change photo')}}">
                                                        <i class="ki-duotone ki-pencil fs-7">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        <!--begin::Inputs-->
                                                        <input type="file" name="app_logo" accept=".png, .jpg, .jpeg" />
                                                        <input type="hidden" name="avatar_remove" />
                                                        <!--end::Inputs-->
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Cancel-->
                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="{{admin('Cancel photo')}}">
																	<i class="ki-duotone ki-cross fs-2">
																		<span class="path1"></span>
																		<span class="path2"></span>
																	</i>
																</span>
                                                    <!--end::Cancel-->
                                                    <!--begin::Remove-->
                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="{{admin('Remove photo')}}">
																	<i class="ki-duotone ki-cross fs-2">
																		<span class="path1"></span>
																		<span class="path2"></span>
																	</i>
																</span>
                                                    <!--end::Remove-->
                                                </div>
                                                <!--end::Image input-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end:::Tab pane-->
                            </div>
                            <!--end:::Tab content-->
                        </div>
                        <!--end::Card body-->
                        <!--begin::Actions-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button type="submit" class="btn btn-primary" id="edit_submit" style="margin:0 auto;">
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
                </div>
                <!--end::Card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>

@endsection
@section('scripts')
    <script>
        const KTEdit = function () {
            // Elements
            let form;
            let submitButton;
            const handleEditForm = function () {
                let validation;

                // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                validation = FormValidation.formValidation(
                    form,
                    {
                        fields: {
                            email: {
                                validators: {
                                    emailAddress: {
                                        message: "{{admin('Email is not correct')}}"
                                    }
                                }
                            },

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
                $('#edit_submit').on('click', function (e) {
                    e.preventDefault();
                    validation.validate().then(function (status) {
                        if (status === 'Valid') {
                            // Show loading indication
                            submitButton.setAttribute('data-kt-indicator', 'on');
                            // Disable button to avoid multiple click
                            submitButton.disabled = true;
                            if (status === 'Valid') {
                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });
                                $.ajax({
                                    url: "{{ route('admin.settings.general.update') }}",
                                    data: new FormData($("#edit_form")[0]),
                                    dataType: 'json',
                                    async: true,
                                    type: 'POST',
                                    processData: false,
                                    contentType: false,
                                    success: function (e) {
                                        if (e['result'] === 'ok') {
                                            toastr.options = {
                                                "closeButton": true,
                                                "debug": false,
                                                "newestOnTop": true,
                                                "progressBar": true,
                                                "positionClass": "toast-top-right",
                                                "preventDuplicates": false,
                                                "onclick": null,
                                                "showDuration": "300",
                                                "hideDuration": "1000",
                                                "timeOut": "5000",
                                                "extendedTimeOut": "1000",
                                                "showEasing": "swing",
                                                "hideEasing": "linear",
                                                "showMethod": "fadeIn",
                                                "hideMethod": "fadeOut"
                                            };
                                            toastr.success(e['message']);
                                            setTimeout(function () {
                                                $(location).attr('href', '{{route('admin.settings.general.edit')}}');
                                            }, 1500);
                                        } else {
                                            toastr.options = {
                                                "closeButton": true,
                                                "debug": false,
                                                "newestOnTop": true,
                                                "progressBar": true,
                                                "positionClass": "toast-top-right",
                                                "preventDuplicates": false,
                                                "onclick": null,
                                                "showDuration": "300",
                                                "hideDuration": "1000",
                                                "timeOut": "5000",
                                                "extendedTimeOut": "1000",
                                                "showEasing": "swing",
                                                "hideEasing": "linear",
                                                "showMethod": "fadeIn",
                                                "hideMethod": "fadeOut"
                                            };
                                            toastr.error(e['message']);
                                            submitButton.removeAttribute('data-kt-indicator');
                                            submitButton.disabled = false;
                                        }
                                    },
                                    error: function (e) {
                                        toastr.options = {
                                            "closeButton": true,
                                            "debug": false,
                                            "newestOnTop": true,
                                            "progressBar": true,
                                            "positionClass": "toast-top-right",
                                            "preventDuplicates": false,
                                            "onclick": null,
                                            "showDuration": "300",
                                            "hideDuration": "1000",
                                            "timeOut": "5000",
                                            "extendedTimeOut": "1000",
                                            "showEasing": "swing",
                                            "hideEasing": "linear",
                                            "showMethod": "fadeIn",
                                            "hideMethod": "fadeOut"
                                        };
                                        const error = e.responseJSON['errors'];
                                        $.each(error, function (i, member) {
                                            for (i in member) {
                                                toastr.error(member[i]);
                                            }
                                        });
                                        submitButton.removeAttribute('data-kt-indicator');
                                        submitButton.disabled = false;
                                    }
                                });
                            } else {
                                toastr.options = {
                                    "closeButton": true,
                                    "debug": false,
                                    "newestOnTop": true,
                                    "progressBar": true,
                                    "positionClass": "toast-top-right",
                                    "preventDuplicates": false,
                                    "onclick": null,
                                    "showDuration": "300",
                                    "hideDuration": "1000",
                                    "timeOut": "5000",
                                    "extendedTimeOut": "1000",
                                    "showEasing": "swing",
                                    "hideEasing": "linear",
                                    "showMethod": "fadeIn",
                                    "hideMethod": "fadeOut"
                                };
                                toastr.error('{{admin('Please, Insert All Required Items Correctly')}}');
                                submitButton.removeAttribute('data-kt-indicator');
                                submitButton.disabled = false;
                            }

                        } else {
                            toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": true,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            };
                            toastr.error('{{admin('Please, Insert All Required Items Correctly')}}');
                            submitButton.removeAttribute('data-kt-indicator');
                            submitButton.disabled = false;
                        }
                    });
                });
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
