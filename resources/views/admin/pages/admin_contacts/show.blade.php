@extends('admin.layout.master')
@section('pageTitle')
    {{$data->subject}}
@endsection
@section('styles')
    <link href="{{asset('/adminAssets/plugins/custom/datatables/datatables.bundle.'.direction('.').'css')}}"
          rel="stylesheet" type="text/css"/>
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
        <a href="{{route('admin.admin_contacts.index')}}" class="menu-link">
            <span class="menu-title">{{admin('Admin Contacts Management')}}</span>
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
        <a href="{{route('admin.admin_contacts.show',$data->id)}}" class="menu-link">
            <span class="menu-title">{{$data->subject}}</span>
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
                <div class="card">
                    <div class="card-body">
                        <!--begin::Layout-->
                        <div class="d-flex flex-column flex-xl-row p-7">
                            <!--begin::Content-->
                            <div class="flex-lg-row-fluid me-xl-15 mb-20 mb-xl-0">
                                <!--begin::Ticket view-->
                                <div class="mb-0">
                                    <!--begin::Heading-->
                                    <div class="d-flex align-items-center mb-12">
                                        <!--begin::Icon-->
                                        <i class="ki-duotone ki-file-added fs-4qx text-success ms-n2 me-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <!--end::Icon-->
                                        <!--begin::Content-->
                                        <div class="d-flex flex-column">
                                            <!--begin::Title-->
                                            <h1 class="text-gray-800 fw-semibold">{{$data->subject}}</h1>
                                            <!--end::Title-->
                                            <!--begin::Info-->
                                            <div class="">
                                                <!--begin::Label-->
                                                <span class="fw-semibold text-muted me-6">{{admin('Email')}}:
																	<a href="#" class="text-muted text-hover-primary">{{$data->email}}</a></span>
                                                <!--end::Label-->
                                                <!--begin::Label-->
                                                <span class="fw-semibold text-muted">{{admin('Creation Date')}}:
																	<span class="fw-bold text-gray-600 me-1"> </span>{{$data->created_at}}</span>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Info-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Heading-->
                                    <!--begin::Details-->
                                    <div class="mb-15">
                                        <!--begin::Description-->
                                        <div class="mb-15 fs-5 fw-normal text-gray-800">
                                            <!--begin::Text-->
                                            <div class="mb-10">{!! htmlspecialchars_decode($data->content) !!}</div>
                                            <!--end::Text-->

                                        </div>
                                        <!--end::Description-->
{{--                                        <!--begin::Input group-->--}}
{{--                                        <div class="mb-0">--}}
{{--                                            <textarea class="form-control form-control-solid placeholder-gray-600 fw-bold fs-4 ps-9 pt-7" rows="6" name="message" placeholder="Share Your Knowledge"></textarea>--}}
{{--                                            <!--begin::Submit-->--}}
{{--                                            <button type="submit" class="btn btn-primary mt-n20 mb-20 position-relative float-end me-7">Send</button>--}}
{{--                                            <!--end::Submit-->--}}
{{--                                        </div>--}}
{{--                                        <!--end::Input group-->--}}
                                    </div>
                                    <!--end::Details-->

                                </div>
                                <!--end::Ticket view-->
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--end::Layout-->
                    </div>
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
    </div>
@endsection
@section('scripts')

@endsection
