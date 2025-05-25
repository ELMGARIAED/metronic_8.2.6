<!DOCTYPE html>
<html lang="{{\Illuminate\Support\Facades\App::getlocale()}}" direction="{{direction()}}" dir="{{direction()}}"
      style="direction: {{direction()}}">
<!--begin::Head-->
<head>
    <title>{{admin('Dashboard')}} | @yield('pageTitle')</title>
    <meta charset="utf-8"/>
{{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('/adminAssets/media/logos/favicon.ico') }}"/>
    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700"/>
    <!--end::Fonts-->
    <!--begin::Vendor Stylesheets(used for this page only)-->
    @yield('styles')
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('/adminAssets/plugins/global/plugins.bundle.'.direction('.').'css') }}" rel="stylesheet"
          type="text/css"/>
    <link href="{{ asset('/adminAssets/css/style.bundle.'.direction('.').'css') }}" rel="stylesheet"
          type="text/css"/>
    <!--end::Global Stylesheets Bundle-->
    @if(\Illuminate\Support\Facades\App::getLocale() === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Cairo';
            }
            .select2-container--open {
                z-index: 999999 !important;
            }
        </style>
    @endif
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
      data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
      data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
      data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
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
<!--begin::Image Modal-->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="width: 100%;height: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">{{admin('File Preview')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center" style="min-height: 400px;">
                <img id="modal-image" src="" alt="" style="display: none; max-width: 100%; max-height: 100%;">
                <video id="modal-video" controls style="display: none; max-width: 100%; max-height: 100%;"></video>
            </div>
        </div>
    </div>
</div>
<!--end::Image Modal-->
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
<script>
    function showMediaInModal(mediaSrc) {
        const modalImage = document.getElementById('modal-image');
        const modalVideo = document.getElementById('modal-video');

        // Hide both elements initially
        modalImage.style.display = 'none';
        modalVideo.style.display = 'none';

        // Determine if the mediaSrc is an image or video based on the file extension
        var fileExtension = mediaSrc.split('.').pop().toLowerCase();
        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        const videoExtensions = ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv'];
        // check if fileExtension contain query string , then remove it
        const queryStringIndex = fileExtension.indexOf('?');
        if (queryStringIndex !== -1) {
            fileExtension = fileExtension.substring(0, queryStringIndex);
        }

        if (imageExtensions.includes(fileExtension)) {
            // It's an image
            modalImage.src = mediaSrc;
            modalImage.style.display = 'block'; // Show the image
        } else if (videoExtensions.includes(fileExtension)) {
            // It's a video
            modalVideo.src = mediaSrc;
            modalVideo.style.display = 'block'; // Show the video
        } else {
        }

        // Show the modal
        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
        imageModal.show();
    }
</script>
<!--end::Javascript-->
</body>
<!--end::Body-->
</html>
