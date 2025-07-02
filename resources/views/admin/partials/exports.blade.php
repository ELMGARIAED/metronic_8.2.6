<div id="kt_datatable_export">
    <!--begin::Export dropdown-->
    <button type="button" class="btn btn-light-primary me-3"
            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
            data-bs-target="#kt_datatable_export_menu">
        <i class="ki-duotone ki-exit-down fs-2"><span class="path1"></span><span
                class="path2"></span></i>
        {{admin('Export')}}
    </button>
    <!--begin::Menu-->
    <div id="kt_datatable_export_menu"
         class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
         data-kt-menu="true">
        <!--begin::Menu item-->
        <div class="menu-item px-3">
            <a href="#" class="menu-link px-3" data-kt-export="print">
                {{admin('Print')}}
            </a>
        </div>
        <!--end::Menu item-->
        <!--begin::Menu item-->
        <div class="menu-item px-3">
            <a href="#" class="menu-link px-3" data-kt-export="copy">
                {{admin('Copy')}}
            </a>
        </div>
        <!--end::Menu item-->
        <!--begin::Menu item-->
        <div class="menu-item px-3">
            <a href="#" class="menu-link px-3" data-kt-export="excel">
                {{admin('Excel')}}
            </a>
        </div>
        <!--end::Menu item-->
        <!--begin::Menu item-->
        {{--                                        <div class="menu-item px-3">--}}
        {{--                                            <a href="#" class="menu-link px-3" data-kt-export="csv">--}}
        {{--                                                {{admin('CSV')}}--}}
        {{--                                            </a>--}}
        {{--                                        </div>--}}
        <!--end::Menu item-->
        <!--begin::Menu item-->
        {{--                                        <div class="menu-item px-3">--}}
        {{--                                            <a href="#" class="menu-link px-3" data-kt-export="pdf">--}}
        {{--                                                {{admin('PDF')}}--}}
        {{--                                            </a>--}}
        {{--                                        </div>--}}
        <!--end::Menu item-->
    </div>
    <!--end::Menu-->
    <!--end::Export dropdown-->
</div>
<div id="kt_datatable_buttons" class="d-none"></div>
