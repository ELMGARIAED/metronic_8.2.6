@php
    $settings = \App\Models\GeneralSetting::query()->first();
    $locale = app()->getLocale();
    $dir = direction();
    $dir_css = direction('.');
@endphp
    <!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" style="direction: {{ $dir }}">
<head>
    <meta charset="utf-8" />
    <title>{{admin('Reset Password')}}</title>
    <meta name="description" content="Reset Password page"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset('adminAssets/media/logos/favicon.ico') }}" />
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" rel="stylesheet" />
    <link href="{{ asset('adminAssets/plugins/global/plugins.bundle.' . $dir_css . 'css') }}" rel="stylesheet" />
    <link href="{{ asset('adminAssets/css/style.bundle.' . $dir_css . 'css') }}" rel="stylesheet" />
</head>
<body id="kt_body" class="app-blank">

<!-- Theme Mode Setup -->
<script>
    (() => {
        const defaultMode = 'light';
        let mode = document.documentElement?.getAttribute('data-bs-theme-mode') ||
            localStorage.getItem('data-bs-theme') || defaultMode;

        if (mode === 'system') {
            mode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        document.documentElement.setAttribute('data-bs-theme', mode);
    })();
</script>

<div class="d-flex flex-column flex-root" id="kt_app_root">
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">
        <!-- Logo for mobile -->
        <a href="#" class="d-block d-lg-none mx-auto py-20">
            <img src="{{ asset('adminAssets/media/logos/default.svg') }}" class="theme-light-show h-25px" alt="Logo" />
            <img src="{{ asset('adminAssets/media/logos/default-dark.svg') }}" class="theme-dark-show h-25px" alt="Logo" />
        </a>

        <!-- Aside -->
        <div class="d-flex flex-column flex-center w-lg-50 p-10">
            <div class="d-flex justify-content-between flex-column-fluid flex-column w-100 mw-450px">
                <!-- Header -->
                <div class="d-flex flex-stack py-2 text-center mx-auto">
                    <!--begin::Back link-->
                    <a href="{{ route('admin.login') }}" class="btn btn-icon bg-light rounded-circle me-2">
                        <i class="ki-duotone ki-black-left fs-2 text-gray-800"></i>
                    </a>
                    <!--end::Back link-->

                    <!--begin::Login prompt-->
                    <div class="text-end">
                        <span class="text-gray-500 fw-bold fs-5 me-2">{{ admin('Already a member ?') }}</span>
                        <a href="{{ route('admin.login') }}" class="link-primary fw-bold fs-5">
                            {{ admin('login') }}
                        </a>
                    </div>
                    <!--end::Login prompt-->
                </div>

                <!-- Form -->
                <form class="form w-100" id="kt_reset_form" novalidate>
                    @csrf
                    <div class="card-body">
                        <div class="mb-10 text-start">
                            <h1 class="text-gray-900 mb-3 fs-3x">{{admin('Reset Password')}}</h1>
                            <div class="text-gray-500 fw-semibold fs-6">
                                {{admin('Enter code was sent to you and new password.')}}
                            </div>
                        </div>
                        <input class="form-control hidden" type="hidden" name="id" value="{{$id}}"/>
                        <div class="fv-row mb-8">
                            <input type="text" placeholder="{{admin('code')}}" name="token" id="token"
                                   autocomplete="off" class="form-control form-control-solid"/>
                        </div>
                        <div class="fv-row mb-8">
                            <input  type="password" name="password" id="password" placeholder="{{admin('Password')}}"
                                    autocomplete="off" class="form-control form-control-solid"/>
                        </div>
                        <div class="fv-row mb-8">
                            <input type="password" name="confirm_password" id="confirm_password" placeholder="{{admin('Confirm Password')}}"
                                   autocomplete="off" class="form-control form-control-solid"/>
                        </div>

                        <div class="d-flex flex-stack">
                            <button id="kt_reset_submit" class="btn btn-primary">
                                <span class="indicator-label">{{ admin('Submit') }}</span>
                                <span class="indicator-progress">
                                    {{ admin('Please wait') }}...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                            <div class="d-flex align-items-center text-muted fs-6">
                                &copy; {{ now()->year }} {{ $settings->name }}
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Footer: Language Switcher -->
                <div class="mt-10">
                    <button class="btn btn-flex btn-link rotate" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-start">
                        <img src="{{ asset('adminAssets/media/flags/' . ($locale === 'ar' ? 'saudi-arabia.svg' : 'united-states.svg')) }}"
                             class="w-25px h-25px rounded-circle me-3" alt="Flag" />
                        <span class="me-2">{{ $locale === 'ar' ? admin('Arabic') : admin('English') }}</span>
                        <i class="ki-duotone ki-down fs-2 text-muted rotate-180 m-0"></i>
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-200px py-4" data-kt-menu="true" id="kt_auth_lang_menu">
                        @foreach([['code' => 'en', 'name' => admin('English'), 'flag' => 'united-states.svg'],
                                  ['code' => 'ar', 'name' => admin('Arabic'), 'flag' => 'saudi-arabia.svg']] as $lang)
                            <div class="menu-item px-3">
                                <a href="{{ url('locale/' . $lang['code']) }}" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('adminAssets/media/flags/' . $lang['flag']) }}" alt="{{ $lang['name'] }}" />
                                    </span>
                                    <span>{{ $lang['name'] }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Background image -->
        <div class="d-none d-lg-flex flex-lg-row-fluid w-50 bgi-size-cover"
             style="background-image: url({{ asset('adminAssets/media/auth/bg9-dark.jpg') }})">
        </div>
    </div>
</div>

<!-- JS -->
<script src="{{ asset('adminAssets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('adminAssets/js/scripts.bundle.js') }}"></script>
@include('admin.js.auth.reset')
</body>
</html>
