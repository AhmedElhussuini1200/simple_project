@extends('dashboard.partials.master')
{{-- @section('content')
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content pt-4">
        <!--begin::Row-->
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <!--begin::Col-->
            <div class="col-xl-5">
                <!--begin::Row-->
                <div class="row g-5 g-xl-10">
                    <!--begin::Col-->
                    <div class="col-md-6 col-xl-6 mb-5 mb-xl-10">
                        <!--begin::Card widget 8-->
                        <div class="card overflow-hidden h-md-50 mb-5 mb-xl-10">
                            <!--begin::Card body-->
                            <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
                                <!--begin::Statistics-->
                                <div class="mb-4 px-9">
                                    <!--begin::Info-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Value-->
                                        <span class="fs-2hx fw-bold text-gray-800 me-2 lh-1" dir="ltr"><img alt="riyal"
                                                src="{{ asset('placeholder_images/riyal_logo.svg') }}"
                                                class="w-20px h-20px ms-1 me-1" />{{ $deliveredTotalMissions }}</span>
                                        <!--end::Value-->
                                        <!--begin::Label-->
                                        <span
                                            class="badge badge-light-{{ $deliveredTrendMissionDeliveries == 'up' ? 'success' : ($deliveredTrendMissionDeliveries == 'down' ? 'danger' : 'muted') }} fs-base">
                                            <i
                                                class="ki-outline fs-5 {{ $deliveredTrendMissionDeliveries == 'up' ? 'text-success ki-arrow-up' : ($deliveredTrendMissionDeliveries == 'down' ? 'text-danger ki-arrow-down' : 'text-muted ki-arrow-up-down') }} ms-n1"></i>{{ $deliveredCalculateMissionDeliveriesPercentage }}%</span>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Info-->
                                    <!--begin::Description-->
                                    <span
                                        class="fs-6 fw-semibold text-gray-500">{{ __("Delivered Missions This Month") }}</span>
                                    <!--end::Description-->
                                </div>
                                <!--end::Statistics-->
                                <!--begin::Chart-->
                                <div id="kt_card_widget_deliveried_chart" class="min-h-auto" style="height: 125px"></div>
                                <!--end::Chart-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card widget 8-->
                        <!--begin::Card widget 5-->
                        {{-- <div class="card card-flush h-md-50 mb-xl-10">
                            <!--begin::Header-->
                            <div class="card-header pt-5">
                                <!--begin::Title-->
                                <div class="card-title d-flex flex-column">
                                    <!--begin::Info-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Amount-->
                                        <span class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">1,836</span>
                                        <!--end::Amount-->
                                        <!--begin::Badge-->
                                        <span class="badge badge-light-danger fs-base">
                                            <i class="ki-outline ki-arrow-down fs-5 text-danger ms-n1"></i>2.2%</span>
                                        <!--end::Badge-->
                                    </div>
                                    <!--end::Info-->
                                    <!--begin::Subtitle-->
                                    <span class="text-gray-500 pt-1 fw-semibold fs-6">Total Sales</span>
                                    <!--end::Subtitle-->
                                </div>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex align-items-end pt-0">
                                <!--begin::Progress-->
                                <div class="d-flex align-items-center flex-column mt-3 w-100">
                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                        <span class="fw-bolder fs-6 text-gray-900">1,048 to Goal</span>
                                        <span class="fw-bold fs-6 text-gray-500">62%</span>
                                    </div>
                                    <div class="h-8px mx-3 w-100 bg-light-success rounded">
                                        <div class="bg-success rounded h-8px" role="progressbar" style="width: 62%;"
                                            aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <!--end::Progress-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <div class="card card-flush h-md-50 mb-xl-10">
                            <!--begin::Header-->
                            <div class="card-header pt-5">
                                <!--begin::Title-->
                                <div class="card-title d-flex flex-column">
                                    <!--begin::Amount-->
                                    <span class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2" dir="ltr"><img alt="riyal"
                                            src="{{ asset('placeholder_images/riyal_logo.svg') }}"
                                            class="w-25px h-25px ms-1 me-1" />{{ $totalProviderCommission }}</span>
                                    <!--end::Amount-->
                                    <!--begin::Subtitle-->
                                    <span
                                        class="text-gray-500 pt-1 fw-semibold fs-6">{{ __("Total Provider Commission") . ' - ' . now()->translatedFormat('F')}}</span>
                                    <!--end::Subtitle-->
                                </div>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex flex-column justify-content-end pe-0">
                                <!--begin::Title-->
                                <span class="fs-6 fw-bolder text-gray-800 d-block mb-2">{{ __("Earned from") }}</span>
                                <!--end::Title-->
                                <!--begin::Users group-->
                                <div class="symbol-group symbol-hover flex-nowrap">
                                    @foreach ($providerUniqueUsers as $user)
                                        <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip"
                                            title="{{ $user?->first_name }}">
                                            @if (!empty($user->image))
                                                <img alt="Pic" src="{{ $user->full_image_path }}" />
                                            @else
                                                @php
                                                    $bgColors = ['bg-warning', 'bg-primary', 'bg-danger', 'bg-success', 'bg-info'];
                                                    $color    = $bgColors[$loop->index % count($bgColors)];

                                                    $sourceName = $user?->first_name ;
                                                    $initial    = mb_substr($sourceName, 0, 1, 'UTF-8');
                                                    $isArabic   = preg_match('/\p{Arabic}/u', $initial);
                                                @endphp
                                                <span class="symbol-label {{ $color }} text-inverse fw-bold" style="color: white">
                                                    {{ $initial }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                    @if ($providerRemainingCount > 0)
                                        <a href="#" class="symbol symbol-35px symbol-circle" data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_view_users">
                                            <span
                                                class="symbol-label bg-light text-gray-400 fs-8 fw-bold">+{{ $providerRemainingCount }}</span>
                                        </a>
                                    @endif
                                </div>
                                <!--end::Users group-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card widget 5-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-6 col-xl-6 mb-5 mb-xl-10">
                        <!--begin::Card widget 9-->
                        <div class="card overflow-hidden h-md-50 mb-5 mb-xl-10">
                            <!--begin::Card body-->
                            <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
                                <!--begin::Statistics-->
                                <div class="mb-4 px-9">
                                    <!--begin::Statistics-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Value-->
                                        <span class="fs-2hx fw-bold text-gray-800 me-2 lh-1">{{ $totalMissions }}</span>
                                        <!--end::Value-->
                                        <!--begin::Label-->
                                        <span
                                            class="badge badge-light-{{ $trendMissionDeliveries == 'up' ? 'success' : ($trendMissionDeliveries == 'down' ? 'danger' : 'muted') }} fs-base">
                                            <i
                                                class="ki-outline fs-5 {{ $trendMissionDeliveries == 'up' ? 'text-success ki-arrow-up' : ($trendMissionDeliveries == 'down' ? 'text-danger ki-arrow-down' : 'text-muted ki-arrow-up-down') }} ms-n1"></i>{{ $calculateMissionDeliveriesPercentage }}%</span>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Statistics-->
                                    <!--begin::Description-->
                                    <span
                                        class="fs-6 fw-semibold text-gray-500">{{ __('In-Progress Missions This Month') }}</span>
                                    <!--end::Description-->
                                </div>
                                <!--end::Statistics-->
                                <!--begin::Chart-->
                                <div id="kt_card_widget_in_progress_chart" class="min-h-auto" style="height: 125px"></div>
                                <!--end::Chart-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card widget 9-->
                        <!--begin::Card widget 7-->
                        <div class="card card-flush h-md-50 mb-xl-10">
                            <!--begin::Header-->
                            <div class="card-header pt-5">
                                <!--begin::Title-->
                                <div class="card-title d-flex flex-column">
                                    <!--begin::Amount-->
                                    <span class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2" dir="ltr"><img alt="riyal"
                                            src="{{ asset('placeholder_images/riyal_logo.svg') }}"
                                            class="w-25px h-25px ms-1 me-1" />{{ $totalOwnerCommission }}</span>
                                    <!--end::Amount-->
                                    <!--begin::Subtitle-->
                                    <span
                                        class="text-gray-500 pt-1 fw-semibold fs-6">{{ __("Total Owner Commission") . ' - ' . now()->translatedFormat('F')}}</span>
                                    <!--end::Subtitle-->
                                </div>
                                <!--end::Title-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Card body-->
                            <div class="card-body d-flex flex-column justify-content-end pe-0">
                                <!--begin::Title-->
                                <span class="fs-6 fw-bolder text-gray-800 d-block mb-2">{{ __("Earned from") }}</span>
                                <!--end::Title-->
                                <!--begin::Users group-->
                                <div class="symbol-group symbol-hover flex-nowrap">
                                    @foreach ($uniqueUsers as $user)
                                        <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip"
                                            title="{{ $user?->full_name }}">
                                            @if (!empty($user->image))
                                                <img alt="Pic" src="{{ $user->full_image_path }}" />
                                            @else
                                                @php
                                                    $bgColors = ['bg-warning', 'bg-primary', 'bg-danger', 'bg-success', 'bg-info'];
                                                    $color    = $bgColors[$loop->index % count($bgColors)];

                                                    $sourceName = $user?->first_name;
                                                    $initial    = mb_substr($sourceName, 0, 1, 'UTF-8');
                                                    $isArabic   = preg_match('/\p{Arabic}/u', $initial);
                                                @endphp
                                                <span class="symbol-label {{ $color }} text-inverse fw-bold" style="color: white">
                                                    {{ $initial }}
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                    @if ($remainingCount > 0)
                                        <a href="#" class="symbol symbol-35px symbol-circle" data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_view_users">
                                            <span
                                                class="symbol-label bg-light text-gray-400 fs-8 fw-bold">+{{ $remainingCount }}</span>
                                        </a>
                                    @endif
                                </div>
                                <!--end::Users group-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card widget 7-->
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-xl-7">
                <!--begin::Table Widget 3-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Card header-->
                    <div class="card-header py-7">
                        <!--begin::Tabs-->
                        <div class="card-title pt-3 mb-0 gap-4 gap-lg-10 gap-xl-15 nav nav-tabs border-bottom-0"
                            data-kt-table-widget-3="tabs_nav">
                            <!--begin::Tab item-->
                            <div class="fs-4 fw-bold pb-3 border-bottom border-3 border-primary cursor-pointer"
                                data-kt-table-widget-3="tab" data-kt-table-widget-3-value="Show All">{{ __("All Mission") }}
                                <span id="all"></span>
                            </div>
                            <!--end::Tab item-->
                            <!--begin::Tab item-->
                            <div class="fs-4 fw-bold text-muted pb-3 cursor-pointer" data-kt-table-widget-3="tab"
                                data-kt-table-widget-3-value="Pending">{{ __("In Progress") }} <span id="pending"></span>
                            </div>
                            <!--end::Tab item-->
                            <!--begin::Tab item-->
                            <div class="fs-4 fw-bold text-muted pb-3 cursor-pointer" data-kt-table-widget-3="tab"
                                data-kt-table-widget-3-value="Completed">{{ __("Completed") }}
                                <span id="completed"></span>
                            </div>
                            <!--end::Tab item-->
                            <!--begin::Tab item-->
                            <div class="fs-4 fw-bold text-muted pb-3 cursor-pointer" data-kt-table-widget-3="tab"
                                data-kt-table-widget-3-value="Arbitration">
                                {{ __("Arbitration") }} <span id="arbitration"></span>
                            </div>
                            <!--end::Tab item-->
                        </div>
                        <!--end::Tabs-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Daterangepicker(defined in src/js/layout/app.js)-->
                            <div data-missions-daterangepicker="true" data-missions-daterangepicker-opens="left"
                                class="btn btn-sm btn-light d-flex align-items-center px-4">
                                <!--begin::Display range-->
                                <div class="text-gray-600 fw-bold">{{ __("Loading date range...") }}
                                </div>
                                <!--end::Display range-->
                                <i class="ki-outline ki-calendar-8 text-gray-500 lh-0 fs-2 ms-2 me-0">
                                </i>
                            </div>
                            <!--end::Daterangepicker-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-1">
                        <!--begin::Seprator-->
                        <div class="separator separator-dashed my-5"></div>
                        <!--end::Seprator-->
                        <!--begin::Table-->
                        <div class="tab-section" data-tab-content="Show All"> <!-- All missions table -->
                            <table id="kt_widget_table_3" class="table table-row-dashed align-middle fs-6 gy-4 my-0 pb-3"
                                data-kt-table-widget-3="all">
                                <thead class="d-none">
                                    <tr>
                                        <th>{{ __("Mission") }}</th>
                                        <th>{{ __("Status") }}</th>
                                        <th>{{ __("Team") }}</th>
                                        <th>{{ __("Date") }}</th>
                                        <th>{{ __("Action") }}</th>
                                    </tr>
                                </thead>
                                <tbody id="all">

                                </tbody>
                            </table>
                        </div>
                        <div class="tab-section d-none" data-tab-content="Pending"> <!-- Pending table -->
                            <table id="kt_widget_table_3" class="table table-row-dashed align-middle fs-6 gy-4 my-0 pb-3"
                                data-kt-table-widget-3="Pending">
                                <thead class="d-none">
                                    <tr>
                                        <th>{{ __("Mission") }}</th>
                                        <th>{{ __("Status") }}</th>
                                        <th>{{ __("Team") }}</th>
                                        <th>{{ __("Date") }}</th>
                                        <th>{{ __("Action") }}</th>
                                    </tr>
                                </thead>
                                <tbody id="Pending">

                                </tbody>
                            </table>
                        </div>
                        <div class="tab-section d-none" data-tab-content="Completed"> <!-- Completed table -->
                            <table id="kt_widget_table_3" class="table table-row-dashed align-middle fs-6 gy-4 my-0 pb-3"
                                data-kt-table-widget-3="Completed">
                                <thead class="d-none">
                                    <tr>
                                        <th>{{ __("Mission") }}</th>
                                        <th>{{ __("Status") }}</th>
                                        <th>{{ __("Team") }}</th>
                                        <th>{{ __("Date") }}</th>
                                        <th>{{ __("Action") }}</th>
                                    </tr>
                                </thead>
                                <tbody id="Completed">

                                </tbody>
                            </table>
                        </div>
                        <div class="tab-section d-none" data-tab-content="Arbitration"> <!-- Arbitration table -->
                            <table id="kt_widget_table_3" class="table table-row-dashed align-middle fs-6 gy-4 my-0 pb-3"
                                data-kt-table-widget-3="Arbitration">
                                <thead class="d-none">
                                    <tr>
                                        <th>{{ __("Mission") }}</th>
                                        <th>{{ __("Status") }}</th>
                                        <th>{{ __("Team") }}</th>
                                        <th>{{ __("Date") }}</th>
                                        <th>{{ __("Action") }}</th>
                                    </tr>
                                </thead>
                                <tbody id="Arbitration">

                                </tbody>
                            </table>
                        </div>

                        <div id="missions-body" class="h-100"></div>

                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Table Widget 3-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10">
            <!--begin::Col-->
            <div class="col-xl-4 mb-5 mb-xl-10">
                <!--begin::Card widget 16-->
                <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-center border-0 h-md-100 mb-5 mb-xl-10"
                    style="background-color: #080655">
                    <!--begin::Header-->
                    <div class="card-header pt-5">
                        <!--begin::Title-->
                        <div class="card-title d-flex flex-column">
                            <!--begin::Amount-->
                            <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ $activeMissionsBasedStatus }}</span>
                            <!--end::Amount-->
                            <!--begin::Subtitle-->
                            <span class="text-white opacity-50 pt-1 fw-semibold fs-6">{{ __("Active Missions") }}</span>
                            <!--end::Subtitle-->
                        </div>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Card body-->
                    <div class="card-body d-flex align-items-end pt-0">
                        <!--begin::Progress-->
                        <div class="d-flex align-items-center flex-column mt-3 w-100">
                            <div
                                class="d-flex justify-content-between fw-bold fs-6 text-white opacity-50 w-100 mt-auto mb-2">
                                <span>{{ $pendingMissions . " " . __("Pending") }}</span>
                                <span>{{ $pendingPercentageMissions }}%</span>
                            </div>
                            <div class="h-8px mx-3 w-100 bg-light-danger rounded">
                                <div class="bg-danger rounded h-8px" role="progressbar"
                                    style="width: {{ $pendingPercentageMissions }}%;"
                                    aria-valuenow="{{ $pendingPercentageMissions }}" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        <!--end::Progress-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card widget 16-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-xl-4 mb-5 mb-xl-10">
                <!--begin::Card widget 17-->
                <div class="card card-flush h-md-100 mb-5 mb-xl-10">
                    <!--begin::Header-->
                    <div class="card-header pt-5">
                        <!--begin::Title-->
                        <div class="card-title d-flex flex-column">
                            <!--begin::Info-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Title-->
                                <span class="fs-2hx fw-bold text-gray-800 me-2 lh-1 ls-n2">{{ $totalUsers }}</span>
                                <!--end::Title-->
                                <!--begin::Label-->
                                <span
                                    class="badge badge-light-{{ $usersTrendStatus == 'up' ? 'success' : ($usersTrendStatus == 'down' ? 'danger' : 'muted') }} fs-base">
                                    <i
                                        class="ki-outline fs-5 {{ $usersTrendStatus == 'up' ? 'text-success ki-arrow-up' : ($usersTrendStatus == 'down' ? 'text-danger ki-arrow-down' : 'text-muted ki-arrow-up-down') }} ms-n1"></i>{{ $calculatePercentageStatus }}%</span>
                                <!--end::Label-->
                            </div>
                            <!--end::Info-->
                            <!--begin::Subtitle-->
                            <span
                                class="text-gray-500 pt-1 fw-semibold fs-6">{{ __("User Verification Status") . ' - ' . now()->translatedFormat('F') }}</span>
                            <!--end::Subtitle-->
                        </div>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-2 pb-4 d-flex flex-wrap align-items-center">
                        <!--begin::Chart-->
                        <div class="d-flex flex-center me-5 pt-2">
                            <div id="kt_card_widget_users_approved_chart" style="min-width: 70px; min-height: 70px"
                                data-kt-size="70" data-kt-line="11" data-approved="{{ $approvedPercent }}"
                                data-not-approved="{{ $notApprovedPercent }}"></div>
                        </div>
                        <!--end::Chart-->
                        <!--begin::Labels-->
                        <div class="d-flex flex-column content-justify-center flex-row-fluid">
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-success me-3"></div>
                                <!--end::Bullet-->
                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">{{ __("Approved Users") }}</div>
                                <!--end::Label-->
                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">{{ $totalUsersAproved }}</div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-3">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-danger me-3"></div>
                                <!--end::Bullet-->
                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">{{ __("Not Approved Users") }}</div>
                                <!--end::Label-->
                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">{{ $totalUsersNotAproved }}</div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->

                        </div>
                        <!--end::Labels-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card widget 17-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-xl-4 mb-5 mb-xl-10">
                <!--begin::Slider Widget 2-->
                <div id="kt_sliders_widget_2_slider"
                    class="card card-flush carousel carousel-custom carousel-stretch slide h-xl-100" data-bs-ride="carousel"
                    data-bs-interval="5500">
                    <!--begin::Header-->
                    <div class="card-header pt-5">
                        <!--begin::Title-->
                        <h4 class="card-title d-flex align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">{{ __("Monthly Activities by Field") }}</span>
                            <span class="text-gray-500 mt-1 fw-bold fs-7">{{ $countFields . ' ' . __('fields') }}</span>
                        </h4>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Carousel Indicators-->
                            <ol
                                class="p-0 m-0 carousel-indicators carousel-indicators-bullet carousel-indicators-active-success">
                                @foreach($topFields as $index => $field)
                                    <li data-bs-target="#kt_sliders_widget_2_slider" data-bs-slide-to="{{ $index }}"
                                        class="{{ $index === 0 ? 'active' : '' }} ms-1">
                                    </li>
                                @endforeach
                            </ol>
                            <!--end::Carousel Indicators-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body py-6">
                        <!--begin::Carousel-->
                        <div class="carousel-inner">
                            @forelse ($topFields as $field)
                                <!--begin::Item-->
                                <div class="carousel-item {{ $loop->first ? 'active show' : '' }}">
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center mb-9">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-70px symbol-circle me-5">
                                            <img src="{{ $field->full_image_path }}" alt="">
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Info-->
                                        <div class="m-0">
                                            <!--begin::Subtitle-->
                                            <h4 class="fw-bold text-gray-800 mb-3">{{ $field->name }}</h4>
                                            <!--end::Subtitle-->
                                            <!--begin::Items-->
                                            <div class="d-flex d-grid gap-5">
                                                <!--begin::Item-->
                                                <div class="d-flex flex-column flex-shrink-0 me-4">
                                                    <!--begin::Section-->
                                                    <span class="d-flex align-items-center fs-7 fw-bold text-gray-500 mb-2">
                                                        <i
                                                            class="ki-outline ki-right-square fs-6 text-gray-600 me-2"></i>{{ number_format($field->user_count, 0, '.', ',') . ' ' . __('Users') }}
                                                    </span>
                                                    <!--end::Section-->
                                                    <!--begin::Section-->
                                                    <span class="d-flex align-items-center text-gray-500 fw-bold fs-7">
                                                        <i
                                                            class="ki-outline ki-right-square fs-6 text-gray-600 me-2"></i>{{ number_format($field->mission_count_delivered, 0, '.', ',') . ' ' . __('Missions Delivered') }}</span>
                                                    <!--end::Section-->
                                                </div>
                                                <!--end::Item-->
                                                <!--begin::Item-->
                                                <div class="d-flex flex-column flex-shrink-0">
                                                    <!--begin::Section-->
                                                    <span class="d-flex align-items-center fs-7 fw-bold text-gray-500 mb-2">
                                                        <i
                                                            class="ki-outline ki-right-square fs-6 text-gray-600 me-2"></i>{{ number_format($field->mission_count, 0, '.', ',') . ' ' . __('Missions') }}
                                                    </span>
                                                    <!--end::Section-->
                                                    <!--begin::Section-->
                                                    <span class="d-flex align-items-center text-gray-500 fw-bold fs-7">
                                                        <i
                                                            class="ki-outline ki-right-square fs-6 text-gray-600 me-2"></i>{{ number_format($field->mission_count_cancelled, 0, '.', ',') . ' ' . __('Missions Canceled') }}</span>
                                                    <!--end::Section-->
                                                </div>
                                                <!--end::Item-->
                                            </div>
                                            <!--end::Items-->
                                        </div>
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Item-->

                            @empty
                                <div class="carousel-item active show">
                                    <div class="text-center">
                                        <span class="text-muted fs-6">{{ __("No activities found for this month") }}</span>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <!--end::Carousel-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Slider Widget 2-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10">
            <!--begin::Col-->
            <div class="col-xxl-4 mb-5 mb-xl-10">
                <!--begin::Chart widget 27-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header py-7">
                        <!--begin::Statistics-->
                        <div class="m-0">
                            <!--begin::Heading-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Title-->
                                <span
                                    class="fs-2hx fw-bold text-gray-800 me-2 lh-1 ls-n2">{{ $currentMonthcountUsers }}</span>
                                <!--end::Title-->
                                <!--begin::Label-->
                                <span
                                    class="badge badge-light-{{ $trend == 'up' ? 'success' : ($trend == 'down' ? 'danger' : 'muted') }} fs-base">
                                    <i
                                        class="ki-outline fs-5 {{ $trend == 'up' ? 'text-success ki-arrow-up' : ($trend == 'down' ? 'text-danger ki-arrow-down' : 'text-muted ki-arrow-up-down') }} ms-n1"></i>{{ $calculatePercentage }}%</span>
                                <!--end::Label-->
                            </div>
                            <!--end::Heading-->
                            <!--begin::Description-->
                            <span class="fs-6 fw-semibold text-gray-500">{{ __("Top Cities This Month") }}</span>
                            <!--end::Description-->
                        </div>
                        <!--end::Statistics-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-0 pb-1">
                        <div id="kt_charts_top_cities" class="min-h-auto"></div>
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Chart widget 27-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-xxl-4 mb-5 mb-xl-10">
                <!--begin::List widget 20-->
                <div class="card h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span
                                class="card-label fw-bold text-gray-900">{{ __("Top Providers") . ' - ' . now()->translatedFormat('F') }}</span>
                        </h3>
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-6">
                        @forelse ($topProviders as $provider)
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-40px me-4">
                                    {{--  <div class="symbol-label fs-2 fw-semibold" data-bs-toggle="tooltip"  --}}
                                        {{--  title="{{ $provider->full_name }}">
                                        @if (!empty($provider->image))
                                            <img alt="Pic" src="{{ $provider->full_image_path }}" />
                                        @else
                                            @php
                                                $bgColors = ['bg-warning', 'bg-primary', 'bg-danger', 'bg-success', 'bg-info'];
                                                $color    = $bgColors[$loop->index % count($bgColors)];

                                                $sourceName = $provider->first_name;
                                                $initial    = mb_substr($sourceName, 0, 1, 'UTF-8');
                                                $isArabic   = preg_match('/\p{Arabic}/u', $initial);
                                            @endphp
                                            <span class="symbol-label {{ $color }} text-inverse fw-bold" style="color: white">
                                                {{ $initial }}
                                            </span>
                                        @endif
                                    {{--  </div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Section-->
                                <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                    <!--begin:Author-->
                                    <div class="flex-grow-1 me-2">
                                        <a href="pages/user-profile/overview.html"
                                            class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $provider->full_name }}</a>
                                        <span
                                            class="text-muted fw-semibold d-block fs-7">{{ $provider->offers_count . ' ' . __("Offers") }}</span>
                                    </div>
                                    <!--end:Author-->
                                    <!--begin::Actions-->
                                    <a href="{{ route('dashboard.users.show', $provider->id) }}"
                                        class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px">
                                        <i class="ki-outline ki-arrow-{{ isArabic() ? 'left' : 'right' }} fs-2"></i>
                                    </a>
                                    <!--begin::Actions-->
                                </div>
                                <!--end::Section-->
                            </div>
                            <!--end::Item-->
                            @if(!$loop->last)
                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-4"></div>
                                <!--end::Separator-->
                            @endif
                            <!--end::Item-->
                        @empty
                            <div class="text-center text-muted">{{ __("No providers found for this month") }}</div>
                        @endforelse


                    </div>
                    <!--end::Body-->
                </div>
                <!--end::List widget 20-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-xxl-4 mb-5 mb-xl-10">
                <!--begin::List widget 21-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span
                                class="card-label fw-bold text-gray-900">{{ __("Most Active Fields") . ' - ' . now()->translatedFormat('F') }}</span>
                            <span class="text-muted mt-1 fw-semibold fs-7">{{ __("Avg") . '.' }} {{ $avgCompletion ?? 0 }}%
                                {{ __("completed missions") }}</span>
                        </h3>
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <a href="#" class="btn btn-sm btn-light">{{ __("All Fields") }}</a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-5">
                        @forelse ($mostActiveFields as $field)
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <!--begin::Wrapper-->
                                <div class="d-flex align-items-center me-3">
                                    <!--begin::Logo-->
                                    <img src="{{ $field->full_image_path }}" class="me-4 w-30px" alt="" />
                                    <!--end::Logo-->
                                    <!--begin::Section-->
                                    <div class="flex-grow-1">
                                        <!--begin::Text-->
                                        <a href="#"
                                            class="text-gray-800 text-hover-primary fs-5 fw-bold lh-0">{{ $field->name }}</a>
                                        <!--end::Text-->
                                        <!--begin::Description-->
                                        <span
                                            class="text-gray-500 fw-semibold d-block fs-6">{{ number_format($field->received_missions_count, '0', '.', ',') . ' ' . __("Missions Delivered") }}</span>
                                        <!--end::Description=-->
                                    </div>
                                    <!--end::Section-->
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Statistics-->
                                <div class="d-flex align-items-center w-100 mw-125px">
                                    <!--begin::Progress-->
                                    @php
                                        $progressClass = match (true)
                                        {
                                            $field->completion_percentage >= 80 => 'bg-success',
                                            $field->completion_percentage >= 60 => 'bg-primary',
                                            $field->completion_percentage >= 40 => 'bg-warning',
                                            default => 'bg-danger',
                                        };
                                    @endphp
                                    <div
                                        class="progress h-6px w-100 me-2 bg-light-{{ str_replace('bg-', '', $progressClass) }}">
                                        <div class="progress-bar {{ $progressClass }}" role="progressbar"
                                            style="width: {{ $field->completion_percentage }}%"
                                            aria-valuenow="{{ $field->completion_percentage }}" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                    <!--end::Progress-->
                                    <!--begin::Value-->
                                    <span class="text-gray-500 fw-semibold">{{ $field->completion_percentage }}%</span>
                                    <!--end::Value-->
                                </div>
                                <!--end::Statistics-->
                            </div>
                            <!--end::Item-->
                            @if(!$loop->last)
                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-3"></div>
                                <!--end::Separator-->

                            @endif
                            <!--end::Item-->
                        @empty
                            <div class="text-center text-muted">{{ __("No fields found for this month") }}</div>
                        @endforelse
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::List widget 21-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row g-5 g-xl-10">
            <!--begin::Col-->
            <div class="col-xxl-6">
                <!--begin::Row-->
                <div class="row g-5 g-xl-10">
                    <!--begin::Col-->
                    <!--begin::Chart widget 26-->
                    <div class="card card-flush overflow-hidden h-xl-100">
                        <!--begin::Header-->
                        <div class="card-header pt-7 mb-2">
                            <!--begin::Title-->
                            <h3 class="card-title text-gray-800 fw-bold">{{ __("User History") }}</h3>
                            <!--end::Title-->
                            <!--begin::Toolbar-->
                            <div class="card-toolbar">
                                <!--begin::Daterangepicker(defined in src/js/layout/app.js)-->
                                <div data-users-daterangepicker="true" data-users-daterangepicker-opens="left"
                                    class="btn btn-sm btn-light d-flex align-items-center px-4">
                                    <!--begin::Display range-->
                                    <div class="text-gray-600 fw-bold">{{ __("Loading date range...") }}
                                    </div>
                                    <!--end::Display range-->
                                    <i class="ki-outline ki-calendar-8 text-gray-500 lh-0 fs-2 ms-2 me-0">
                                    </i>
                                </div>
                                <!--end::Daterangepicker-->
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Header-->
                        <!--begin::Card body-->
                        <div class="card-body d-flex justify-content-between flex-column pt-0 pb-1 px-0">
                            <!--begin::Info-->
                            <div class="px-9 mb-5">
                                <!--begin::Statistics-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Value-->
                                    <span class="fs-2hx fw-bold text-gray-800 me-2 lh-1 ls-n2" id="count-user"></span>
                                    <!--end::Value-->
                                </div>
                                <!--end::Statistics-->
                            </div>
                            <!--end::Info-->
                            <!--begin::Chart-->
                            <div id="kt_charts_count_user" class="min-h-auto ps-4 pe-6" data-kt-chart-info="Transactions"
                                style="height: 300px"></div>
                            <!--end::Chart-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Chart widget 26-->
                    <!--end::Col-->

                </div>
                <!--end::Row-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-xl-6">
                <!--begin::Table widget 13-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">{{ __("Most Popular Provider") }}</span>
                            <span class="text-gray-500 mt-1 fw-semibold fs-6" id="count-mission-deliveries">
                                {{-- in js dashboard 
                            </span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Daterangepicker(defined in src/js/layout/app.js)-->
                            <div data-providers-daterangepicker="true" data-providers-daterangepicker-opens="left"
                                class="btn btn-sm btn-light d-flex align-items-center px-4">
                                <!--begin::Display range-->
                                <div class="text-gray-600 fw-bold">{{ __("Loading date range...") }}
                                </div>
                                <!--end::Display range-->
                                <i class="ki-outline ki-calendar-8 text-gray-500 lh-0 fs-2 ms-2 me-0">
                                </i>
                            </div>
                            <!--end::Daterangepicker-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-3 pb-4">
                        <!--begin::Table container-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table table-row-dashed align-middle gs-0 gy-4 my-0">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="fs-7 fw-bold text-gray-500 border-bottom-0">
                                        <th class="p-0 min-w-200px"></th>
                                        <th class="p-0 min-w-150px"></th>
                                        <th class="p-0 min-w-125px"></th>
                                        <th class="p-0 min-w-125px"></th>
                                        <th class="p-0 w-100px"></th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody id="providers-table-body">

                                </tbody>
                                <!--end::Table body-->
                            </table>
                        </div>
                        <!--end::Table container-->
                    </div>
                    <!--end: Card Body-->
                </div>
                <!--end::Table widget 13-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
    </div>
@endsection
@push('scripts')
    <script>
        let topCitiesBasedUser = @json($topCitiesBasedUser);
        let inProgressMissions = @json($chartData);
        let deliveredMissions = @json($deliveredChartData);
    </script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush --}}
