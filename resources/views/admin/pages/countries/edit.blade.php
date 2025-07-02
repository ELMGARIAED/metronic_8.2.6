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
            <a href="{{route('admin.countries.index')}}" class="menu-link">
                <span class="menu-title">{{admin('Countries Management')}}</span>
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
            <a href="{{route('admin.countries.edit',$data->id)}}" class="menu-link">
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
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Native Name')}}</span>
                                            <div class="input-group mb-5">
                                                <input type="text"
                                                       class="form-control form-control-lg form-control-solid"
                                                       name="native_name"
                                                       value="{{$data->native_name}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Country Code')}}</span>
                                            <div class="input-group mb-5">
                                                <input type="text"
                                                       class="form-control form-control-lg form-control-solid"
                                                       name="iso_code"
                                                       value="{{$data->iso_code}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <label
                                                class="fs-6 fw-semibold form-label mt-3">{{admin('Flag')}}</label>
                                            <div class="input-group mb-5">
                                                <!--begin::Image input-->
                                                <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{default_image()}}')">
                                                    <!--begin::Preview existing avatar-->
                                                    <div class="image-input-wrapper w-125px h-125px" style="background-image: url('{{$data->flag_image??default_image()}}')"></div>
                                                    <!--end::Preview existing avatar-->
                                                    <!--begin::Label-->
                                                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="{{admin('Change photo')}}">
                                                        <i class="ki-duotone ki-pencil fs-7">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        <!--begin::Inputs-->
                                                        <input type="file" name="flag_image" accept=".png, .jpg, .jpeg" />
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

                                    <div class="form form-group row">
                                        <div class="col-lg-6 fv-row">
                                            <span
                                                class="fs-6 fw-semibold form-label mt-3 required">{{admin('Continent')}}</span>
                                            <div class="input-group mb-5">
                                                <select name="continent_id" id="continent_id" aria-label="{{admin('Choose')}}" data-control="select2" data-placeholder="{{admin('Choose')}}" class="form-select form-select-solid form-select-lg">
                                                    <option value="{{$data->continent_id}}"
                                                            selected="selected">{{$data->continent_id}}
                                                        - {{$data->continent->name}}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form form-group row">
                                        <!--begin::Repeater-->
                                        <div id="kt_repeater">
                                            <!--begin::Form group-->
                                            <div class="form-group mt-5">
                                                <a href="javascript:;" data-repeater-create class="btn btn-light-primary">
                                                    <i class="ki-duotone ki-plus fs-3"></i>
                                                    {{admin('New Record')}}
                                                </a>
                                            </div>
                                            <!--end::Form group-->
                                            <!--begin::Form group-->
                                            <div class="form-group">
                                                <div id="oldPhoneCodes">
                                                </div>
                                                <div data-repeater-list="codes">
                                                    <div data-repeater-item>
                                                        <div class="form-group row">
                                                            <div class="col-md-3">
                                                                <label class="form-label">{{admin('Phone Code')}}</label>
                                                                <input type="text" name="code" class="form-control mb-2 mb-md-0" placeholder="965" />
                                                            </div>
                                                            <div class="col-md-4">
                                                                <a href="javascript:;" data-repeater-delete class="btn btn-sm btn-light-danger mt-3 mt-md-8">
                                                                    <i class="ki-duotone ki-trash fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                                                    {{admin('Delete')}}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::Form group-->
                                        </div>
                                        <!--end::Repeater-->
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
        <script src="{{ asset('/adminAssets/plugins/custom/formrepeater/formrepeater.bundle.js') }}" type="text/javascript"></script>
        @include('admin.js.pages.countries.edit')
    @endsection
