@php
    $settings = \App\Models\GeneralSetting::query()->first();
@endphp
        <!DOCTYPE html>
<html lang="{{\Illuminate\Support\Facades\App::getlocale()}}" direction="{{direction()}}" dir="{{direction()}}"
      style="direction: {{direction()}}">
<head>
    <title>{{admin('Reset Password')}}</title>
    <meta charset="utf-8"/>
    <meta name="description" content="Reset Password page"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="shortcut icon" href="{{ asset('/adminAssets/media/logos/favicon.ico') }}"/>
    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700"/>
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('/adminAssets/plugins/global/plugins.bundle.'.direction('.').'css') }}" rel="stylesheet"
          type="text/css"/>
    <link href="{{ asset('/adminAssets/css/style.bundle.'.direction('.').'css') }}" rel="stylesheet" type="text/css"/>
    <!--end::Global Stylesheets Bundle-->
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="app-blank">
<!--begin::Theme mode setup on page load-->
<script>
    const defaultThemeMode = "light";
    let themeMode;
    if (document.documentElement) {
        if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
            themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
        } else {
            if (localStorage.getItem("data-bs-theme") !== null) {
                themeMode = localStorage.getItem("data-bs-theme");
            } else {
                themeMode = defaultThemeMode;
            }
        }
        if (themeMode === "system") {
            themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-bs-theme", themeMode);
    }</script>
<!--end::Theme mode setup on page load-->
<!--begin::Root-->
<div class="d-flex flex-column flex-root" id="kt_app_root">
    <!--begin::Authentication - Sign-in -->
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">
        <!--begin::Logo-->
        <a href="#" class="d-block d-lg-none mx-auto py-20">
            <img alt="Logo" src="{{ asset('/adminAssets/media/logos/default.svg') }}" class="theme-light-show h-25px"/>
            <img alt="Logo" src="{{ asset('/adminAssets/media/logos/default-dark.svg') }}"
                 class="theme-dark-show h-25px"/>
        </a>
        <!--end::Logo-->
        <!--begin::Aside-->
        <div class="d-flex flex-column flex-column-fluid flex-center w-lg-50 p-10">
            <!--begin::Wrapper-->
            <div class="d-flex justify-content-between flex-column-fluid flex-column w-100 mw-450px">
                <!--begin::Header-->
                <div class="d-flex flex-stack py-2" style="margin:0 auto;">
                    <!--begin::Back link-->
                    <div class="me-2">
                        <a href="{{route('admin.login')}}" class="btn btn-icon bg-light rounded-circle">
                            <i class="ki-duotone ki-black-left fs-2 text-gray-800"></i>
                        </a>
                    </div>
                    <!--end::Back link-->
                    <!--begin::Sign Up link-->
                    <div class="m-0">
                        <span class="text-gray-500 fw-bold fs-5 me-2">{{admin('Already a member ?')}}</span>
                        <a href="{{route('admin.login')}}" class="link-primary fw-bold fs-5" >{{admin('login')}}</a>
                    </div>
                    <!--end::Sign Up link=-->
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="py-20">
                    <!--begin::Form-->
                    <form class="form w-100" novalidate="novalidate" id="kt_reset_form">
                        {{ csrf_field() }}
                        <!--begin::Body-->
                        <div class="card-body">

                            <!--begin::Heading-->
                            <div class="text-start mb-10">
                                <!--begin::Title-->
                                <h1 class="text-gray-900 mb-3 fs-3x">{{admin('Reset Password')}}</h1>
                                <!--end::Title-->
                                <!--begin::Text-->
                                <div class="text-gray-500 fw-semibold fs-6">{{admin('Enter code was sent to you and new password.')}}
                                </div>
                                <!--end::Link-->
                            </div>
                            <!--begin::Heading-->
                            <input class="form-control hidden"
                                   type="hidden" name="id" value="{{$id}}"/>
                            <!--begin::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::token-->
                                <input type="text" placeholder="{{admin('code')}}" name="token" id="token"
                                       autocomplete="off" class="form-control form-control-solid"/>
                                <!--end::token-->
                            </div>
                            <!--end::Input group=-->
                            <!--begin::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::Password-->
                                <input  type="password" name="password" id="password" placeholder="{{admin('Password')}}"
                                       autocomplete="off" class="form-control form-control-solid"/>
                                <!--end::Password-->
                            </div>
                            <!--end::Input group=-->
                            <!--begin::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::Password-->
                                <input type="password" name="confirm_password" id="confirm_password" placeholder="{{admin('Confirm Password')}}"
                                        autocomplete="off" class="form-control form-control-solid"/>
                                <!--end::Password-->
                            </div>
                            <!--end::Input group=-->
                            <!--begin::Actions-->
                            <div class="d-flex flex-stack">
                                <!--begin::Submit-->
                                <button id="kt_reset_submit" class="btn btn-primary me-2 flex-shrink-0">
                                    <!--begin::Indicator label-->
                                    <span class="indicator-label">{{admin('Submit')}}</span>
                                    <!--end::Indicator label-->
                                    <!--begin::Indicator progress-->
                                    <span class="indicator-progress">
												<span>{{admin('Please wait')}}...</span>
												<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
											</span>
                                    <!--end::Indicator progress-->
                                </button>
                                <!--end::Submit-->
                                <!--begin::Social-->
                                <div class="d-flex align-items-center">
                                    <div class="text-gray-500 fw-semibold fs-6 me-3 me-md-6" ></div>
                                    <!--begin::Symbol-->
                                    <a  class="symbol symbol-circle symbol-45px w-45px bg-light me-3">
                                        {{\Carbon\Carbon::now()->year}}&nbsp;&copy;&nbsp;{{$settings->name}}
                                    </a>
                                    <!--end::Symbol-->
                                </div>
                                <!--end::Social-->
                            </div>
                            <!--end::Actions-->
                        </div>
                        <!--begin::Body-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Body-->
                <!--begin::Footer-->
                <div class="m-0">
                    <!--begin::Toggle-->
                    <button class="btn btn-flex btn-link rotate" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-start" data-kt-menu-offset="0px, 0px">
                        <img data-kt-element="current-lang-flag" class="w-25px h-25px rounded-circle me-3"
                             src="{{\Illuminate\Support\Facades\App::getLocale() === 'ar'? asset('/adminAssets/media/flags/saudi-arabia.svg'): asset('/adminAssets/media/flags/united-states.svg')}}"
                             alt=""/>
                        <span data-kt-element="current-lang-name"
                              class="me-2">{{\Illuminate\Support\Facades\App::getLocale() === 'ar'?admin('Arabic'):admin('English')}}</span>
                        <i class="ki-duotone ki-down fs-2 text-muted rotate-180 m-0"></i>
                    </button>
                    <!--end::Toggle-->
                    <!--begin::Menu-->
                    <div
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-4"
                            data-kt-menu="true" id="kt_auth_lang_menu">
                        <!--begin::Menu item-->
                        <div class="menu-item px-3">
                            <a href="{{ url('/locale/en') }}" class="menu-link d-flex px-5" data-kt-lang="English">
										<span class="symbol symbol-20px me-4">
											<img data-kt-element="lang-flag" class="rounded-1"
                                                 src="{{asset('/adminAssets/media/flags/united-states.svg')}}" alt=""/>
										</span>
                                <span data-kt-element="lang-name">{{admin('English')}}</span>
                            </a>
                        </div>
                        <!--end::Menu item-->
                        <!--begin::Menu item-->
                        <div class="menu-item px-3">
                            <a href="{{ url('/locale/ar') }}" class="menu-link d-flex px-5" data-kt-lang="Spanish">
										<span class="symbol symbol-20px me-4">
											<img data-kt-element="lang-flag" class="rounded-1"
                                                 src="{{asset('/adminAssets/media/flags/saudi-arabia.svg')}}" alt=""/>
										</span>
                                <span data-kt-element="lang-name">{{admin('Arabic')}}</span>
                            </a>
                        </div>
                        <!--end::Menu item-->

                    </div>
                    <!--end::Menu-->
                </div>
                <!--end::Footer-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Aside-->
        <!--begin::Body-->
        <div
                class="d-none d-lg-flex flex-lg-row-fluid w-50 bgi-size-cover bgi-position-y-center bgi-position-x-start bgi-no-repeat"
                style="background-image: url({{asset('/adminAssets/media/auth/bg9-dark.jpg')}})"></div>
        <!--begin::Body-->
    </div>
    <!--end::Authentication - Sign-in-->
</div>
<!--end::Root-->
<!--begin::Javascript-->
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="{{ asset('/adminAssets/plugins/global/plugins.bundle.js') }}" type="text/javascript"></script>
<script src="{{ asset('/adminAssets/js/scripts.bundle.js') }}" type="text/javascript"></script>
<!--end::Global Javascript Bundle-->
<!--begin::Custom Javascript(used for this page only)-->
<script>
    const KTSignInGeneral = function () {


        // Elements
        let form;
        let submitButton;
        const handleSignInForm = function() {
            let validation;

            // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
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
                        bootstrap: new FormValidation.plugins.Bootstrap5({
                            rowSelector: '.fv-row',
                            eleInvalidClass: '',  // comment to enable invalid state icons
                            eleValidClass: '' // comment to enable valid state icons
                        })
                    }
                }
            );
            $('#kt_reset_submit').on('click', function (e) {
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
                                url: "{{ route('admin.doReset') }}",
                                data: new FormData($("#kt_reset_form")[0]),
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
                                            $(location).attr('href', e['url']);
                                        }, 1500);
                                    }
                                    else {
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
                        }
                        else {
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
                form = document.querySelector('#kt_reset_form');
                submitButton = document.querySelector('#kt_reset_submit');
                handleSignInForm();
            }
        };
    }();

    // On document ready
    KTUtil.onDOMContentLoaded(function () {
        KTSignInGeneral.init();
    });

</script>
<!--end::Custom Javascript-->
<!--end::Javascript-->
</body>
<!--end::Body-->
</html>
