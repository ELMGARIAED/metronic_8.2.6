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
            <label class="form-label fs-6 fw-semibold">{{admin('First name')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('First name')}}"
                   data-kt-table-filter="first_name" name="first_name"
                   id="first_name">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Last name')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Last name')}}"
                   data-kt-table-filter="last_name" name="last_name" id="last_name">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Email')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Email')}}"
                   data-kt-table-filter="email" name="email" id="email">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Mobile')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Mobile')}}"
                   data-kt-table-filter="mobile" name="mobile" id="mobile">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Status')}}</label>
            <select name="status" id="status" aria-label="{{admin('Choose')}}"
                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                    class="form-select form-select-solid fw-bold form-select-lg"
                    data-kt-select2="true"
                    data-allow-clear="true" data-kt-table-filter="status"
            >
                <option></option>
                <option value="active">{{admin('active')}}</option>
                <option value="inactive">{{admin('inactive')}}</option>
            </select>
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Role')}}</label>
            <select name="role_id" id="role_id" aria-label="{{admin('Choose')}}"
                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                    class="form-select form-select-solid fw-bold form-select-lg"
                    data-kt-select2="true"
                    data-allow-clear="true" data-kt-table-filter="status"
            >
                <option></option>
            </select>
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Country')}}</label>
            <select name="country_id" id="country_id"
                    aria-label="{{admin('Choose')}}"
                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                    class="form-select form-select-solid fw-bold form-select-lg"
                    data-kt-select2="true"
                    data-allow-clear="true" data-kt-table-filter="status"
            >
                <option></option>
            </select>
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Start Date')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Start Date')}}"
                   data-kt-table-filter="start_date" name="start_date"
                   id="start_date"
                   value="">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('End Date')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('End Date')}}"
                   data-kt-table-filter="end_date" name="end_date" id="end_date"
                   value="">
        </div>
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
