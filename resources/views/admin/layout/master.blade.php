@php
    $locale = app()->getLocale();
    $dir = direction();
    $dir_css = direction('.');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" direction="{{ $dir }}" dir="{{ $dir }}" style="direction: {{ $dir }}">
<!--begin::Head-->
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ admin('Dashboard') }} | @yield('pageTitle')</title>
    <link rel="shortcut icon" href="{{ asset('/adminAssets/media/logos/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />

    <!-- Arabic font -->
    @if ($locale === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Cairo', serif !important; }
            .select2-container--open { z-index: 999999 !important; }
        </style>
    @endif

    <!-- Global Styles -->
    <link href="{{ asset('/adminAssets/plugins/global/plugins.bundle.' . $dir_css . 'css') }}" rel="stylesheet" />
    <link href="{{ asset('/adminAssets/css/style.bundle.' . $dir_css . 'css') }}" rel="stylesheet" />

    <!-- Page Styles -->
    @yield('styles')
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
      data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
      data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
      data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
<!--begin::Theme mode setup on page load-->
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
<!--end::Theme mode setup on page load-->
<!--begin::App-->
<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <!--begin::Page-->
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        <!--begin::Header-->
        <div id="kt_app_header" class="app-header" data-kt-sticky="true"
             data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize"
             data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="false">
            <!--begin::Header container-->
            <div class="app-container container-fluid d-flex align-items-stretch justify-content-between"
                 id="kt_app_header_container">
                @include('admin.includes.mobileHeader')
                <!--begin::Header wrapper-->
                @include('admin.includes.header')
                <!--end::Header wrapper-->
            </div>
            <!--end::Header container-->
        </div>
        <!--end::Header-->
        <!--begin::Wrapper-->
        <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
            <!--begin::Sidebar-->
            @include('admin.includes.aside')
            <!--end::Sidebar-->
            <!--begin::Main-->
            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                <!--begin::Content wrapper-->
                @yield('content')
                <!--end::Content wrapper-->
                <!--begin::Footer-->
                @include('admin.includes.footer')
                <!--end::Footer-->
            </div>
            <!--end:::Main-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--end::Page-->
</div>
<!--end::App-->
<!--begin::Drawers-->
@yield('drawers')
<!--end::Drawers-->
@include('admin.includes.main_modal')
<!--begin::Scrolltop-->
<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
    <i class="ki-duotone ki-arrow-up">
        <span class="path1"></span>
        <span class="path2"></span>
    </i>
</div>
<!--end::Scrolltop-->
<!--begin::Modals-->
@yield('modals')
<!--end::Modals-->
<!--begin::Javascript-->
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="{{ asset('/adminAssets/plugins/global/plugins.bundle.js') }}" type="text/javascript"></script>
<script src="{{ asset('/adminAssets/js/scripts.bundle.js') }}" type="text/javascript"></script>
<!--end::Global Javascript Bundle-->
@yield('scripts')
@include('admin.includes.main_modal_script')
<!--end::Javascript-->
</body>
<!--end::Body-->
</html>
