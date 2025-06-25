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
            <a href="{{route('admin.users.admins.index')}}" class="menu-link">
                <span class="menu-title">{{admin('Admin Users Management')}}</span>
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
            <a href="{{route('admin.users.admins.edit',$data->id)}}" class="menu-link">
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
                                <h3 class="fw-bold m-0">{{$data->full_name}}</h3>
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
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label fw-semibold fs-6">{{admin('Profile Image')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8">
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-outline" data-kt-image-input="true"
                                                 style="background-image: url('{{default_image()}}')">
                                                <!--begin::Preview existing avatar-->
                                                <div class="image-input-wrapper w-125px h-125px"
                                                     style="background-image: url('{{$data->profile_image??default_image()}}')"></div>
                                                <!--end::Preview existing avatar-->
                                                <!--begin::Label-->
                                                <label
                                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                    title="{{admin('Change photo')}}">
                                                    <i class="ki-duotone ki-pencil fs-7">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    <!--begin::Inputs-->
                                                    <input type="file" name="profile_image" accept=".png, .jpg, .jpeg"/>
                                                    <input type="hidden" name="avatar_remove"/>
                                                    <!--end::Inputs-->
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Cancel-->
                                                <span
                                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                    title="{{admin('Cancel photo')}}">
																	<i class="ki-duotone ki-cross fs-2">
																		<span class="path1"></span>
																		<span class="path2"></span>
																	</i>
																</span>
                                                <!--end::Cancel-->
                                                <!--begin::Remove-->
                                                <span
                                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                    title="{{admin('Remove photo')}}">
																	<i class="ki-duotone ki-cross fs-2">
																		<span class="path1"></span>
																		<span class="path2"></span>
																	</i>
																</span>
                                                <!--end::Remove-->
                                            </div>
                                            <!--end::Image input-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Name')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8">
                                            <!--begin::Row-->
                                            <div class="row">
                                                <!--begin::Col-->
                                                <div class="col-lg-6 fv-row">
                                                    <input type="text" name="first_name"
                                                           class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                           placeholder="{{admin('First name')}}"
                                                           value="{{$data->first_name}}"/>
                                                </div>
                                                <!--end::Col-->
                                                <!--begin::Col-->
                                                <div class="col-lg-6 fv-row">
                                                    <input type="text" name="last_name"
                                                           class="form-control form-control-lg form-control-solid"
                                                           placeholder="{{admin('Last name')}}"
                                                           value="{{$data->last_name}}"/>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Row-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Email')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="email"
                                                   class="form-control form-control-lg form-control-solid"
                                                   placeholder="{{admin('Email')}}" value="{{$data->email}}"/>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Language')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <!--begin::Input-->
                                            <select name="main_language" id="main_language"
                                                    aria-label="{{admin('Choose')}}" data-control="select2"
                                                    data-placeholder="{{admin('Choose')}}"
                                                    class="form-select form-select-solid form-select-lg">
                                                <option
                                                    value="en" <?= $data->main_language == 'en' ? 'selected' : '' ?>>{{admin('English')}}</option>
                                                <option
                                                    value="ar" <?= $data->main_language == 'ar' ? 'selected' : '' ?>>{{admin('Arabic')}}</option>
                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Role')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <!--begin::Input-->
                                            <select name="role_id" id="role_id" aria-label="{{admin('Choose')}}"
                                                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                                                    class="form-select form-select-solid form-select-lg">
                                                <option value="{{$data->role_id}}"
                                                        selected="selected">{{$data->role_id}}
                                                    - {{$data->role->name}}</option>
                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Currency')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <!--begin::Input-->
                                            <select name="currency_id" id="currency_id" aria-label="{{admin('Choose')}}"
                                                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                                                    class="form-select form-select-solid form-select-lg">
                                                <option value="{{$data->currency_id}}"
                                                        selected="selected">{{$data->currency_id}}
                                                    - {{$data->currency->iso}}</option>
                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Country')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <!--begin::Input-->
                                            <select name="country_id" id="country_id" aria-label="{{admin('Choose')}}"
                                                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                                                    class="form-select form-select-solid form-select-lg">
                                                <option value="{{$data->country_id}}"
                                                        data-kt-select2-country="{{$data->country->flag_image}}"
                                                        selected="selected">{{$data->country_id}}
                                                    - {{$data->country->name}}</option>
                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label required fw-semibold fs-6">{{admin('Phone Code')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <!--begin::Input-->
                                            <select name="phone_code_id" id="phone_code_id"
                                                    aria-label="{{admin('Choose')}}" data-control="select2"
                                                    data-placeholder="{{admin('Choose')}}"
                                                    class="form-select form-select-solid form-select-lg">
                                                <option value="{{$data->phone_code_id}}"
                                                        selected="selected">{{$data->phone_code_id}}
                                                    - {{$data->phone_code->code}}</option>
                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label fw-semibold fs-6 required">{{admin('Mobile')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="mobile"
                                                   class="form-control form-control-lg form-control-solid"
                                                   placeholder="{{admin('Mobile')}}" value="{{$data->mobile}}"/>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label fw-semibold fs-6">{{admin('Password')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="password" name="password" id="password"
                                                   class="form-control form-control-lg form-control-solid"
                                                   placeholder="{{admin('Password')}}" value=""/>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label fw-semibold fs-6">{{admin('Confirm Password')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="password" name="confirm_password" id="confirm_password"
                                                   class="form-control form-control-lg form-control-solid"
                                                   placeholder="{{admin('Confirm Password')}}" value=""/>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label
                                            class="col-lg-4 col-form-label fw-semibold fs-6 required">{{admin('Status')}}</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <div class="form-check form-switch form-check-custom form-check-solid">
                                                <input class="form-check-input" type="checkbox"  name="status"  <?= $data->status == 'active' ? 'checked' : ''?> />
                                            </div>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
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
        <script>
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
            $(document).ready(function () {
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
                                    url: "{{ route('admin.users.admins.update') }}",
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
