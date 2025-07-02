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
        <div class="mb-5">
            <label
                class="form-label fs-6 fw-semibold">{{admin('User')}}</label>
            <select name="user_id" id="user_id"
                    aria-label="{{admin('Choose')}}"
                    data-control="select2"
                    data-placeholder="{{admin('Choose')}}"
                    class="form-select form-select-solid fw-bold form-select-lg"
                    data-kt-select2="true"
                    data-allow-clear="true"
                    data-kt-table-filter="user_id"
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
            <label class="form-label fs-6 fw-semibold">{{admin('Type')}}</label>
            <select name="type" id="type" aria-label="{{admin('Choose')}}"
                    data-control="select2" data-placeholder="{{admin('Choose')}}"
                    class="form-select form-select-solid fw-bold form-select-lg"
                    data-kt-select2="true"
                    data-allow-clear="true" data-kt-table-filter="type"
            >
                <option></option>
                <option value="add">{{admin('Add')}}</option>
                <option value="edit">{{admin('Edit')}}</option>
                <option value="delete">{{admin('Delete')}}</option>
                <option value="activate">{{admin('Activate')}}</option>
                <option value="disable">{{admin('Disable')}}</option>
                <option value="accept">{{admin('Accept')}}</option>
                <option value="reject">{{admin('Reject')}}</option>
                <option value="reply">{{admin('Reply')}}</option>
            </select>
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-5">
            <label
                class="form-label fs-6 fw-semibold">{{admin('Model')}}</label>
            <select name="model_type" id="model_type"
                    aria-label="{{admin('Choose')}}"
                    data-control="select2"
                    data-placeholder="{{admin('Choose')}}"
                    class="form-select form-select-solid fw-bold form-select-lg"
                    data-kt-select2="true"
                    data-allow-clear="true"
                    data-kt-table-filter="model_type"
            >
                <option></option>
            </select>
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label class="form-label fs-6 fw-semibold">{{admin('Title')}}</label>
            <input type="text" class="form-control form-control-solid w-250px ps-12"
                   placeholder="{{admin('Title')}}"
                   data-kt-table-filter="title" name="title" id="title">
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="mb-10">
            <label
                class="form-label fs-6 fw-semibold">{{admin('Start Date')}}</label>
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
