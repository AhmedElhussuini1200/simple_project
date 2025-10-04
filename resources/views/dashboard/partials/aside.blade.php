<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar flex-column flex-shrink-0" data-kt-drawer="true"
    data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
    data-kt-drawer-width="auto" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Wrapper-->
    <div class="hover-scroll-overlay-y me-lg-4 mb-5" data-kt-sticky="true" data-kt-sticky-name="app-sidebar-menu-sticky"
        data-kt-sticky-offset="{default: false, xl: '400px'}" data-kt-sticky-release="#kt_app_stats"
        data-kt-sticky-width="auto" data-kt-sticky-left="auto" data-kt-sticky-top="100px"
        data-kt-sticky-animation="false" data-kt-sticky-zindex="95" data-kt-scroll="true"
        data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
        data-kt-scroll-dependencies="#kt_app_header, #kt_app_footer" data-kt-scroll-wrappers="#kt_app_sidebar_nav"
        data-kt-scroll-offset="0px">
        <!--begin::Nav-->

        <ul class="nav flex-column w-lg-100" id="kt_app_sidebar_nav">
            <!--begin::Nav item - Home-->
            <li class="nav-item mb-2">
                <a class="nav-link btn btn-icon btn-active-info btn-color-gray-600 " data-bs-toggle="tab"
                    href="/dashboard" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Home') }}"  aria-selected="true" role="tab">
                    <i class="ki-outline ki-home-2 fs-2"></i>
                </a>
            </li>
            <!--end::Nav item-->

{{-- aria-selected="true" role="tab" class="nav-link btn btn-icon btn-active-info btn-color-gray-600 active"--}}
            @can('view_contracts')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.contracts.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.contracts.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" aria-selected="true" role="tab"
                        title="{{ __('Contracts') }}">
                        <i class="ki-outline ki-document fs-2"></i>
                    </a>
                </li>
            @endcan
            <!--end::Nav item-->


            <!--begin::Nav item - Contract Types-->
            @can('view_contract_types')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.contract_types.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.contract_types.index') }}" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="{{ __('Contract Types') }}"  aria-selected="true" role="tab">
                        <i class="ki-outline ki-note fs-2"></i>
                    </a>
                </li>
            @endcan
            <!--end::Nav item-->
            <!--begin::Nav item - Contract Types-->
            @can('view_status')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.status.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.status.index') }}" data-bs-toggle="tooltip" data-bs-placement="right"
                        title="{{ __('All Status') }}"  aria-selected="true" role="tab">
                        <i class="ki-outline ki-status fs-2"></i>
                    </a>
                </li>
            @endcan
            <!--end::Nav item-->

            @can('view_unites')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.unites.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.unites.index') }}" data-bs-toggle="tooltip" data-bs-placement="right"
                        title="{{ __('All Unites') }}"  aria-selected="true" role="tab" data-bs-toggle="tab">
                        <i class="ki-outline ki-thermometer  fs-2"></i>
                    </a>
                </li>
            @endcan

            @can('view_license_types')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.license_types.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.license_types.index') }}" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="{{ __('All License Types') }}"  aria-selected="true" role="tab" data-bs-toggle="tab">
                        <i class="ki-outline ki-tablet-book  fs-2"></i>
                    </a>
                </li>
            @endcan
{{-- dashboard.priorities.show --}}
             @can('view_priorities')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.priorities.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.priorities.index') }}" data-bs-toggle="tooltip" data-bs-placement="right"
                        title="{{ __('All priorities') }}"  aria-selected="true" role="tab" data-bs-toggle="tab">
                        <i class="ki-outline ki-delivery-time  fs-2"></i>
                    </a>
                </li>
            @endcan
            {{-- dashboard/categories/<a class="nav-link d-flex align-items-center btn btn-icon
   {{ request()->routeIs('dashboard.contracts*') ? 'btn-active-success text-success' : 'btn-color-gray-600' }}"
   href="{{ route('dashboard.contracts.index') }} ">
   <i class="ki-outline ki-document fs-2" if (! function_exists('isActiveRoute')) {
    function isActiveRoute($patterns, $class = 'active')
    {
        foreach ((array) $patterns as $pattern) {
            if (request()->routeIs($pattern)) {
                return $class;
            }
        }
        return '';
    }
}
></i>
</a>


            --}}
             @can('view_categories')
                <li class="nav-item mb-2 {{ isActiveRoute('dashboard.categories.*','here show') }}">
                    <a class="nav-link d-flex align-items-center btn btn-icon btn-active-info btn-color-gray-600 "
                        href="{{ route('dashboard.categories.index') }}" data-bs-toggle="tooltip" data-bs-placement="right"
                        title="{{ __('All categories') }}" data-bs-toggle="tab">
                        <i class="ki-outline ki-category   fs-2"></i>
                    </a>
                </li>
            @endcan




        </ul>



        <!--end::Tabs-->
    </div>
    <!--end::Nav-->
</div>
<!--end::Sidebar-->
