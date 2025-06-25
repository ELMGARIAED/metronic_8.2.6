<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true"
     data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}"
     data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start"
     data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
        <!--begin::Logo image-->
        <a href="{{route('admin.home')}}">
            <img alt="Logo" src="{{asset('adminAssets/media/logos/default-dark.svg')}}"
                 class="h-25px app-sidebar-logo-default"/>
            <img alt="Logo" src="{{asset('adminAssets/media/logos/default-small.svg')}}"
                 class="h-20px app-sidebar-logo-minimize"/>
        </a>
        <!--end::Logo image-->
        <!--begin::Sidebar toggle-->
        <!--begin::Minimized sidebar setup-->
        <div id="kt_app_sidebar_toggle"
             class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate"
             data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
             data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-duotone ki-black-left-line fs-3 rotate-180">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
        <!--end::Sidebar toggle-->
    </div>
    <!--end::Logo-->
    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <!--begin::Menu wrapper-->
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
            <!--begin::Scroll wrapper-->
            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true"
                 data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                 data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                 data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px"
                 data-kt-scroll-save-state="true">
                <!--begin::Menu-->
                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6"
                     id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
                    <!--begin:Menu item-->
                    <div data-kt-menu-trigger="click" class="menu-item here show menu-accordion">
                        <!--begin:Menu link-->
                        <a class="menu-link" href="{{route('admin.home')}}">
                        <span class="menu-link {{ Request::is('admin') || Request::is('admin/home') ? 'active' : '' }}">
												<span class="menu-icon">
													<i class="ki-duotone ki-element-11 fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
														<span class="path4"></span>
													</i>
												</span>
                                    <span class="menu-title">{{admin('Home')}}</span>
											</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">{{admin('Menu')}}</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @if (auth()->user()->hasPermission('show_countries'))
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ Request::segment(2) === 'countries' || Request::segment(2) === 'cities' ? 'active' : '' }}"
                               href="{{route('admin.countries.index')}}">
															<span class="menu-icon">
													<i class="ki-duotone ki-flag fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
													</i>
												</span>
                                <span class="menu-title">{{admin('Countries Management')}}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endif
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @if (auth()->user()->hasPermission('show_categories'))
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ Request::segment(2) === 'categories' || Request::segment(2) === 'sub_categories'|| Request::segment(2) === 'extra_sub_categories' ? 'active' : '' }}"
                               href="{{route('admin.categories.index')}}">
															<span class="menu-icon">
													<i class="ki-duotone ki-tag fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</span>
                                <span class="menu-title">{{admin('Categories Management')}}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endif
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @if (auth()->user()->hasPermission('show_admin_contacts'))
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <!--begin:Menu link-->
                            <a class="menu-link {{ Request::segment(2) === 'admin_contacts' ? 'active' : '' }}"
                               href="{{route('admin.admin_contacts.index')}}">
															<span class="menu-icon">
													<i class="ki-duotone ki-phone fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
													</i>
												</span>
                                <span class="menu-title">{{admin('Admin Contacts Management')}}</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endif
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @if (auth()->user()->hasPermission('show_pages'))
                        <div data-kt-menu-trigger="click"
                             class="menu-item menu-accordion {{ Request::segment(3) === 'pages' ? 'hover show' : '' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link {{ Request::segment(3) === 'pages' ? 'active' : '' }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-triangle fs-2">
                                                        <span class="path1"></span>
                                                         <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
												</span>
												<span class="menu-title">{{admin('Static Pages')}}</span>
												<span class="menu-arrow"></span>
											</span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion">
                                @php  $pages = \App\Models\Page::query()->get();@endphp
                                @forelse($pages as $page)
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="menu-link" href="{{route('admin.settings.pages.edit',$page->id)}}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
                                            <span class="menu-title">{{$page->name}}</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @empty
                                @endforelse

                            </div>
                            <!--end:Menu sub-->
                        </div>
                    @endif
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @if (auth()->user()->hasPermission('show_permissions') || auth()->user()->hasPermission('show_roles') || auth()->user()->hasPermission('show_admin_users') || auth()->user()->hasPermission('show_members'))
                        <div data-kt-menu-trigger="click"
                             class="menu-item menu-accordion {{ Request::segment(2) === 'users' ? 'hover show' : '' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link {{ Request::segment(2) === 'users' ? 'active' : '' }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-address-book fs-2">
                                                        <span class="path1"></span>
                                                         <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
												</span>
												<span class="menu-title">{{admin('Users Management')}}</span>
												<span class="menu-arrow"></span>
											</span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion">
                                <!--begin:Menu item-->
                                @if (auth()->user()->hasPermission('show_permissions'))
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="menu-link" href="{{route('admin.users.permissions.index')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                            <span class="menu-title">{{admin('Permissions')}}</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                @endif
                                <!--end:Menu item-->
                                <!--begin:Menu item-->
                                @if (auth()->user()->hasPermission('show_roles'))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link" href="{{route('admin.users.roles.index')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                        <span class="menu-title">{{admin('Roles')}}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                                @endif
                                <!--end:Menu item-->
                                <!--begin:Menu item-->
                                @if (auth()->user()->hasPermission('show_admin_users'))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link" href="{{route('admin.users.admins.index')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                        <span class="menu-title">{{admin('Admin Users')}}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                                @endif
                                <!--end:Menu item-->
                                <!--begin:Menu item-->
                                @if (auth()->user()->hasPermission('show_members'))
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link" href="{{route('admin.users.members.index')}}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                                        <span class="menu-title">{{admin('Members')}}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                                @endif
                                <!--end:Menu item-->
                            </div>
                            <!--end:Menu sub-->
                        </div>
                    @endif
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @if (auth()->user()->hasPermission('show_logs') || auth()->user()->hasPermission('show_login_logs'))
                        <div data-kt-menu-trigger="click"
                             class="menu-item menu-accordion {{ Request::segment(2) === 'logs' ? 'hover show' : '' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link {{ Request::segment(2) === 'logs' ? 'active' : '' }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-technology fs-2">
														 <span class="path1"></span>
                                                         <span class="path2"></span>
                                                         <span class="path3"></span>
                                                         <span class="path4"></span>
                                                         <span class="path5"></span>
                                                         <span class="path6"></span>
                                                         <span class="path7"></span>
                                                         <span class="path8"></span>
                                                         <span class="path9"></span>
													</i>
												</span>
												<span class="menu-title">{{admin('Logs Management')}}</span>
												<span class="menu-arrow"></span>
											</span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion">
                                <!--begin:Menu item-->
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link" href="{{route('admin.logs.index')}}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
                                        <span class="menu-title">{{admin('Logs')}}</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                                <!--end:Menu item-->
                                @if (auth()->user()->hasPermission('show_login_logs'))
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="menu-link" href="{{route('admin.logs.logins')}}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
                                            <span class="menu-title">{{admin('Login Logs')}}</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endif
                            </div>
                            <!--end:Menu sub-->
                        </div>
                    @endif
                    <!--end:Menu item-->
                </div>
                <!--end::Menu-->
            </div>
            <!--end::Scroll wrapper-->
        </div>
        <!--end::Menu wrapper-->
    </div>
    <!--end::sidebar menu-->
</div>
