<!DOCTYPE html>
<html lang="{{\Illuminate\Support\Facades\App::getlocale()}}" direction="{{direction()}}" dir="{{direction()}}"
      style="direction: {{direction()}}">
<!--begin::Head-->
<head>
    <title>{{admin('Forget Password')}}</title>
    <meta charset="utf-8"/>
    <meta name="description" content="404"/>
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
<body id="kt_body" class="app-blank bgi-size-cover bgi-position-center bgi-no-repeat">
<!--begin::Theme mode setup on page load-->
<script>var defaultThemeMode = "light";
    var themeMode;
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
    <!--begin::Page bg image-->
    <style>body {
            background-image: url('{{ asset('/adminAssets/media/auth/bg9-dark.jpg') }}');
        }

        [data-bs-theme="dark"] body {
            background-image: url('{{ asset('/adminAssets/media/auth/bg9-dark.jpg') }}');
        }</style>
    <!--end::Page bg image-->
    <!--begin::Authentication - Signup Welcome Message -->
    <div class="d-flex flex-column flex-center flex-column-fluid">
        <!--begin::Content-->
        <div class="d-flex flex-column flex-center text-center p-10">
            <!--begin::Wrapper-->
            <div class="card card-flush w-lg-650px py-5">
                <div class="card-body py-15 py-lg-20">
                    <!--begin::Title-->
                    <h1 class="fw-bolder fs-2hx text-gray-900 mb-4">{{ admin('Welcome')}} {{ $data->full_name }}</h1>
                    <!--end::Title-->
                    <!--begin::Text-->
                    <div class="fw-semibold fs-6 text-gray-500 mb-7"> {{admin('It looks like you lost your password')}}</div>
                    <!--end::Text-->
                    <br><br>
                    <!--begin::Text-->
                    <div class="fw-semibold fs-6 text-gray-500 mb-7"> {{admin('Your verification code is :')}}</div>
                    <!--end::Text-->
                    <h1 class="fw-bolder fs-2hx text-gray-900 mb-4">{{ $data->passwordResetToken->token }}</h1>
                    <!--begin::Illustration-->
                    <div class="mb-3">
                        <img src="{{ asset('/adminAssets/media/auth/please-verify-your-email.png') }}" class="mw-100 mh-300px theme-light-show" alt=""/>
                        <img src="{{ asset('/adminAssets/media/auth/please-verify-your-email-dark.png') }}" class="mw-100 mh-300px theme-dark-show" alt=""/>
                    </div>
                    <!--end::Illustration-->
                </div>
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Authentication - Signup Welcome Message-->
</div>
<!--end::Root-->
<!--begin::Javascript-->
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="{{ asset('/adminAssets/plugins/global/plugins.bundle.js') }}" type="text/javascript"></script>
<script src="{{ asset('/adminAssets/js/scripts.bundle.js') }}" type="text/javascript"></script>
<!--end::Global Javascript Bundle-->
<!--end::Javascript-->
</body>
<!--end::Body-->
</html>
