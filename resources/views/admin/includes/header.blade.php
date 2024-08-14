<div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1"
     id="kt_app_header_wrapper">
    <!--begin::Menu wrapper-->
    <div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true"
         data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}"
         data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end"
         data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true"
         data-kt-swapper-mode="{default: 'append', lg: 'prepend'}"
         data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
        <!--begin::Menu-->
        <div
            class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0"
            id="kt_app_header_menu" data-kt-menu="true">
            @yield('header_links')
        </div>
        <!--end::Menu-->
    </div>
    <!--end::Menu wrapper-->
    <!--begin::Navbar-->
    <div class="app-navbar flex-shrink-0">
        <!--begin::Notifications-->
        <div class="app-navbar-item ms-1 ms-md-4">
            <!--begin::Menu- wrapper-->
            <div
                class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px"
                data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
                data-kt-menu-placement="bottom-end" id="kt_menu_item_wow">
                <i class="ki-duotone ki-notification-status fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                </i>
            </div>
            <!--begin::Menu-->
            <div class="menu menu-sub menu-sub-dropdown menu-column w-350px w-lg-375px"
                 data-kt-menu="true" id="kt_menu_notifications">
                <!--begin::Heading-->
                <div class="d-flex flex-column bgi-no-repeat rounded-top"
                     style="background-image:url('{{ asset('/adminAssets/media/misc/menu-header-bg.jpg') }}')">
                    <!--begin::Title-->
                    <h3 class="text-white fw-semibold px-9 mt-10 mb-6">{{admin('Notifications')}}
                        <span class="fs-8 opacity-75 ps-3">24 {{admin('New Notifications')}}</span></h3>
                    <!--end::Title-->
                    <!--begin::Tabs-->
                    <ul class="nav nav-line-tabs nav-line-tabs-2x nav-stretch fw-semibold px-9">
                        <li class="nav-item">
                            <a class="nav-link text-white opacity-75 opacity-state-100 pb-4 active"
                               data-bs-toggle="tab" href="#kt_topbar_notifications_1"></a>
                        </li>
                    </ul>
                    <!--end::Tabs-->
                </div>
                <!--end::Heading-->
                <!--begin::Tab content-->
                <div class="tab-content">
                    <!--begin::Tab panel-->
                    <div class="tab-pane fade show active" id="kt_topbar_notifications_1" role="tabpanel">
                        <!--begin::Items-->
                        <div class="scroll-y mh-325px my-5 px-8">
                            <!--begin::Item-->
                            <div class="d-flex flex-stack py-4">
                                <!--begin::Section-->
                                <div class="d-flex align-items-center">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-35px me-4">
																<span class="symbol-label bg-light-primary">
																	<i class="ki-duotone ki-abstract-28 fs-2 text-primary">
																		<span class="path1"></span>
																		<span class="path2"></span>
																	</i>
																</span>
                                    </div>
                                    <!--end::Symbol-->
                                    <!--begin::Title-->
                                    <div class="mb-0 me-2">
                                        <a href="#"
                                           class="fs-6 text-gray-800 text-hover-primary fw-bold">Project
                                            Alice</a>
                                        <div class="text-gray-500 fs-7">Phase 1 development</div>
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Section-->
                                <!--begin::Label-->
                                <span class="badge badge-light fs-8">1 hr</span>
                                <!--end::Label-->
                            </div>
                            <!--end::Item-->
                        </div>
                        <!--end::Items-->
                        <!--begin::View more-->
                        <div class="py-3 text-center border-top">
                            <a href="#"
                               class="btn btn-color-gray-600 btn-active-color-primary">{{admin('Show All')}}
                                <i class="ki-duotone ki-arrow-right fs-5">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i></a>
                        </div>
                        <!--end::View more-->
                    </div>
                    <!--end::Tab panel-->
                </div>
                <!--end::Tab content-->
            </div>
            <!--end::Menu-->
            <!--end::Menu wrapper-->
        </div>
        <!--end::Notifications-->
        <!--begin::All Settings-->
        @if (auth()->user()->hasPermission('show_general_settings') || auth()->user()->hasPermission('show_currencies') || auth()->user()->hasPermission('show_faqs') || auth()->user()->hasPermission('show_walkthroughs'))
            <div class="app-navbar-item ms-1 ms-md-4">
                <!--begin::Menu wrapper-->
                <div
                    class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px"
                    data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-element-11 fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                    </i>
                </div>
                <!--begin::My apps-->
                <div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px"
                     data-kt-menu="true">
                    <!--begin::Card-->
                    <div class="card">
                        <!--begin::Card body-->
                        <div class="card-body py-5">
                            <!--begin::Scroll-->
                            <div class="mh-450px scroll-y me-n5 pe-5">
                                <!--begin::Row-->
                                <div class="row g-2">
                                    <!--begin::Col-->
                                    @if (auth()->user()->hasPermission('show_general_settings'))
                                        <div class="col-4">
                                            <a href="{{route('admin.settings.general.edit')}}"
                                               class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3">
                                                <i class="ki-duotone ki-setting-2 fs-2x text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="fw-semibold">{{admin('General Settings')}}</span>
                                            </a>
                                        </div>
                                    @endif
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    @if (auth()->user()->hasPermission('show_currencies'))
                                    <div class="col-4">
                                        <a href="{{route('admin.settings.currencies.index')}}"
                                           class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3">
                                            <i class="ki-duotone ki-dollar fs-2x text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            <span class="fw-semibold">{{admin('Currencies')}}</span>
                                        </a>
                                    </div>
                                    @endif
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    @if (auth()->user()->hasPermission('show_faqs'))
                                    <div class="col-4">
                                        <a href="{{route('admin.settings.faqs.index')}}"
                                           class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3">
                                            <i class="ki-duotone ki-question fs-2x text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            <span class="fw-semibold">{{admin('FAQ')}}</span>
                                        </a>
                                    </div>
                                    @endif
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    @if (auth()->user()->hasPermission('show_walkthroughs'))
                                    <div class="col-4">
                                        <a href="{{route('admin.settings.walkthroughs.index')}}"
                                           class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3">
                                            <i class="ki-duotone ki-courier-express fs-2x text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                                <span class="path6"></span>
                                                <span class="path7"></span>
                                            </i>
                                            <span class="fw-semibold">{{admin('Walkthroughs')}}</span>
                                        </a>
                                    </div>
                                    @endif
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Scroll-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::My apps-->
                <!--end::Menu wrapper-->
            </div>
        @endif
        <!--end::All Settings-->
        <!--begin::Theme mode-->
        <div class="app-navbar-item ms-1 ms-md-4">
            <!--begin::Menu toggle-->
            <a href="#"
               class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px"
               data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-attach="parent"
               data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-night-day theme-light-show fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                    <span class="path5"></span>
                    <span class="path6"></span>
                    <span class="path7"></span>
                    <span class="path8"></span>
                    <span class="path9"></span>
                    <span class="path10"></span>
                </i>
                <i class="ki-duotone ki-moon theme-dark-show fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </a>
            <!--begin::Menu toggle-->
            <!--begin::Menu-->
            <div
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px"
                data-kt-menu="true" data-kt-element="theme-mode-menu">
                <!--begin::Menu item-->
                <div class="menu-item px-3 my-0">
                    <a href="#" class="menu-link px-3 py-2" data-kt-element="mode"
                       data-kt-value="light">
                <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-duotone ki-night-day fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                        <span class="path5"></span>
                        <span class="path6"></span>
                        <span class="path7"></span>
                        <span class="path8"></span>
                        <span class="path9"></span>
                        <span class="path10"></span>
                    </i>
                </span>
                        <span class="menu-title">{{admin('Light')}}</span>
                    </a>
                </div>
                <!--end::Menu item-->
                <!--begin::Menu item-->
                <div class="menu-item px-3 my-0">
                    <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
                <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-duotone ki-moon fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
                        <span class="menu-title">{{admin('Dark')}}</span>
                    </a>
                </div>
                <!--end::Menu item-->
                <!--begin::Menu item-->
                <div class="menu-item px-3 my-0">
                    <a href="#" class="menu-link px-3 py-2" data-kt-element="mode"
                       data-kt-value="system">
                <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-duotone ki-screen fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                    </i>
                </span>
                        <span class="menu-title">{{admin('System')}}</span>
                    </a>
                </div>
                <!--end::Menu item-->
            </div>
            <!--end::Menu-->
        </div>
        <!--end::Theme mode-->
        <!--begin::User menu-->
        <div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
            <!--begin::Menu wrapper-->
            <div class="cursor-pointer symbol symbol-35px"
                 data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
                 data-kt-menu-placement="bottom-end">
                <img src="{{Auth::user()->profile_image}}" class="rounded-3" alt="user"/>
            </div>
            <!--begin::User account menu-->
            <div
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
                data-kt-menu="true">
                <!--begin::Menu item-->
                <div class="menu-item px-3">
                    <div class="menu-content d-flex align-items-center px-3">
                        <!--begin::Avatar-->
                        <div class="symbol symbol-50px me-5">
                            <img alt="Logo" src="{{Auth::user()->profile_image}}"/>
                        </div>
                        <!--end::Avatar-->
                        <!--begin::Username-->
                        <div class="d-flex flex-column">
                            <div class="fw-bold d-flex align-items-center fs-5">{{Auth::user()->full_name}}
                                <span
                                    class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">{{Auth::user()->role->name}}</span>
                            </div>
                            <a href="#"
                               class="fw-semibold text-muted text-hover-primary fs-7">{{Auth::user()->email}}</a>
                        </div>
                        <!--end::Username-->
                    </div>
                </div>
                <!--end::Menu item-->
                <!--begin::Menu separator-->
                <div class="separator my-2"></div>
                <!--end::Menu separator-->
                <!--begin::Menu item-->
                <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                     data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
                    <a href="#" class="menu-link px-5">
                <span class="menu-title position-relative">{{admin('Language')}}
                <span
                    class="fs-8 rounded bg-light px-3 py-2 position-absolute translate-middle-y top-50 end-0">{{\Illuminate\Support\Facades\App::getLocale() === 'ar'?admin('Arabic'):admin('English')}}
                <img class="w-15px h-15px rounded-1 ms-2"
                     src="{{\Illuminate\Support\Facades\App::getLocale() === 'ar'? asset('/adminAssets/media/flags/saudi-arabia.svg'): asset('/adminAssets/media/flags/united-states.svg')}}"
                     alt=""/></span></span>
                    </a>
                    <!--begin::Menu sub-->
                    <div class="menu-sub menu-sub-dropdown w-175px py-4">
                        <!--begin::Menu item-->
                        <div class="menu-item px-3">
                            <a href="{{ url('/locale/en') }}"
                               class="menu-link d-flex px-5 {{\Illuminate\Support\Facades\App::getLocale() === 'en'?'active':''}}">
                    <span class="symbol symbol-20px me-4">
                        <img class="rounded-1"
                             src="{{asset('/adminAssets/media/flags/united-states.svg')}}"
                             alt=""/>
                    </span>{{admin('English')}}</a>
                        </div>
                        <!--end::Menu item-->
                        <!--begin::Menu item-->
                        <div class="menu-item px-3">
                            <a href="{{ url('/locale/ar') }}"
                               class="menu-link d-flex px-5 {{\Illuminate\Support\Facades\App::getLocale() === 'ar'?'active':''}}">
                    <span class="symbol symbol-20px me-4">
                        <img class="rounded-1"
                             src="{{asset('/adminAssets/media/flags/saudi-arabia.svg')}}"
                             alt=""/>
                    </span>{{admin('Arabic')}}</a>
                        </div>
                        <!--end::Menu item-->
                    </div>
                    <!--end::Menu sub-->
                </div>
                <!--end::Menu item-->
                <!--begin::Menu item-->
                @if (auth()->user()->hasPermission('show_profile'))
                    <div class="menu-item px-5 my-1">
                        <a href="{{route('admin.profile.edit',Auth::user()->id)}}"
                           class="menu-link px-5">{{admin('Account settings')}}</a>
                    </div>
                @endif
                <!--end::Menu item-->
                <!--begin::Menu item-->
                <div class="menu-item px-5">
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST"
                          style="display: none;">
                        {{ csrf_field() }}
                    </form>
                    <a href="{{ route('admin.logout') }}"
                       class="menu-link px-5" onclick="event.preventDefault();
                 document.getElementById('logout-form').submit();">{{admin('Logout')}}</a>
                </div>
                <!--end::Menu item-->
            </div>
            <!--end::User account menu-->
            <!--end::Menu wrapper-->
        </div>
        <!--end::User menu-->
        <!--begin::Header menu toggle-->
        <div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
            <div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px"
                 id="kt_app_header_menu_toggle">
                <i class="ki-duotone ki-element-4 fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </div>
        </div>
        <!--end::Header menu toggle-->
        <!--begin::Aside toggle-->
        <!--end::Header menu toggle-->
    </div>
    <!--end::Navbar-->
</div>
