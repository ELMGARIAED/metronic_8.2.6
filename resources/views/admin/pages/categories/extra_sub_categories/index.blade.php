@extends('admin.layout.master')
@section('pageTitle')
    {{admin('Extra Sub Categories Management')}}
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
        <a href="{{route('admin.categories.index')}}" class="menu-link">
            <span class="menu-title">{{admin('Categories Management')}}</span>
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
        <a href="{{route('admin.sub_categories.index',$category_id)}}" class="menu-link">
            <span class="menu-title">{{admin('Sub Categories Management')}}</span>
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
        <a href="{{route('admin.extra_sub_categories.index',[$category_id,$sub_category_id])}}" class="menu-link">
            <span class="menu-title">{{admin('Extra Sub Categories Management')}}</span>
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
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
											<span class="card-icon">
                                                  <i class="ki-duotone ki-tag fs-2x text-primary">
                                                     <span class="path1"></span>
                                                     <span class="path2"></span>
                                                     <span class="path3"></span>
                                                 </i>
											</span>
                            <h3 class="card-label">{{admin('Extra Sub Categories')}}</h3>
                        </div>
                        <!--begin::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-table-toolbar="base">
                                <!--begin::Filter-->
                                @if (auth()->user()->hasPermission('filter_extra_sub_categories'))
                                    @include('admin.filters.pages.categories.extra_sub_categories.index')
                                @endif
                                <!--end::Filter-->
                                <!--begin::Export-->
                                <!--begin::Menu wrapper-->
                                @if (auth()->user()->hasPermission('export_extra_sub_categories'))
                                    @include('admin.partials.exports')
                                @endif
                                <!--end::Dropdown wrapper-->
                                <!--begin::Add Record-->
                                @if (auth()->user()->hasPermission('add_extra_sub_categories'))
                                    <a href="{{route('admin.extra_sub_categories.create',[$category_id,$sub_category_id])}}"
                                       class="btn btn-primary">
                                        <i class="ki-duotone ki-plus fs-2"></i>{{admin('New Record')}}</a>
                                @endif
                                <!--end::Add Record-->
                                <!--end::Toolbar-->
                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body wrapper-->
                        <div style="display: block; width: 100%;">
                            <!--begin::Card body-->
                            <div class="card-body">
                                <!--begin::Table-->
                                <div class="table-responsive">
                                    <table id="kt_table" class="table table-striped table-row-bordered gy-5 gs-7">
                                        <thead>
                                        <tr class="fw-semibold fs-6 text-gray-800">
                                            <th>#</th>
                                            <th>{{admin('Name')}}</th>
                                            <th>{{admin('Sub Category')}}</th>
                                            <th>{{admin('Image')}}</th>
                                            <th>{{admin('Status')}}</th>
                                            <th class="text-end min-w-100px">{{admin('Actions')}}</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                                <!--end::Table-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card body wrapper-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        @endsection
@section('scripts')
    <script src="{{ asset('/adminAssets/plugins/custom/datatables/datatables.bundle.js') }}"
                    type="text/javascript"></script>
    @include('admin.js.pages.categories.extra_sub_categories.add')
@endsection
