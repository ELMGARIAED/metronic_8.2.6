<button type="button" class="btn btn-light-primary me-3"
        data-kt-menu-trigger="click"
        data-kt-menu-placement="bottom-end">
    <i class="ki-duotone ki-filter fs-2">
        <span class="path1"></span>
        <span class="path2"></span>
    </i>{{admin('Filter')}}</button>
<!--begin::Menu 1-->
<div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
    <!--begin::Header-->
    <div class="px-7 py-5">
        <div class="fs-5 text-gray-900 fw-bold">{{admin('Filter Options')}}</div>
    </div>
    <!--end::Header-->
    <!--begin::Separator-->
    <div class="separator border-gray-200"></div>
    <!--end::Separator-->
    <!--begin::Content-->
    <div class="px-7 py-5 filter_options" data-kt-table-filter="form">
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('ID')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('ID')}}"
                   data-kt-table-filter="id" name="id" id="id">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Tag')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Tag')}}"
                   data-kt-table-filter="tag" name="tag" id="tag">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Key')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Key')}}"
                   data-kt-table-filter="key" name="key" id="key">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Name')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Name')}}"
                   data-kt-table-filter="name" name="name" id="name">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        {{--                                        <div class="mb-10">--}}
        {{--                                            <label class="form-label fs-6 fw-semibold">{{admin('Status')}}</label>--}}
        {{--                                            <select name="status" id="status" aria-label="{{admin('Choose')}}"--}}
        {{--                                                    data-control="select2" data-placeholder="{{admin('Choose')}}"--}}
        {{--                                                    class="form-select form-select-solid fw-bold form-select-lg"--}}
        {{--                                                    data-kt-select2="true"--}}
        {{--                                                    data-allow-clear="true" data-kt-table-filter="status"--}}
        {{--                                                    >--}}
        {{--                                                <option></option>--}}
        {{--                                                <option value="active">{{admin('active')}}</option>--}}
        {{--                                                <option value="inactive">{{admin('inactive')}}</option>--}}
        {{--                                            </select>--}}
        {{--                                        </div>--}}
        <!--end::Input group-->

        <!--begin::Actions-->
        <div class="d-flex justify-content-end">
            <button type="reset"
                    class="btn btn-light btn-active-light-primary fw-semibold me-2 px-6"
                    data-kt-menu-dismiss="true"
                    data-kt-table-filter="reset">{{admin('Reset')}}
            </button>
            <button type="submit" class="btn btn-primary fw-semibold px-6"
                    data-kt-menu-dismiss="true"
                    data-kt-table-filter="filter">{{admin('Apply')}}
            </button>
        </div>
        <!--end::Actions-->
    </div>
    <!--end::Content-->
</div>
<!--end::Menu 1-->
