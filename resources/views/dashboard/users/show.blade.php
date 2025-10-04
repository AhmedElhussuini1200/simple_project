@extends('dashboard.partials.master')
@push('styles')
    <link href="{{ asset('assets/css/datatables' . (isDarkMode() ? '.dark' : '') . '.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/js/custom/datatables/datatables.bundle' . (isArabic() ? '.rtl' : '') . '.css') }}"
        rel="stylesheet" type="text/css" />
@endpush
@section('content')
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content">
        <!--begin::Navbar-->
        <div class="card mb-5 mb-xxl-8">
            <div class="card-body pt-9 pb-0">
                <!--begin::Details-->
                <div class="d-flex flex-wrap flex-sm-nowrap">
                    <!--begin: Pic-->
                    <div class="me-7 mb-4">
                        <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                            <img src="{{ $user->full_image_path }}" alt="image" />

                        </div>
                    </div>
                    <!--end::Pic-->
                    <!--begin::Info-->
                    <div class="flex-grow-1">
                        <!--begin::Title-->
                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                            <!--begin::User-->
                            <div class="d-flex flex-column">
                                <!--begin::Name-->
                                <div class="d-flex align-items-center mb-2">
                                    <a href="#"
                                        class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">{{ $user->full_name }}</a>
                                    <a href="#">
                                        <i class="ki-outline ki-verify fs-1 text-primary"></i>
                                    </a>
                                </div>
                                <!--end::Name-->
                                <!--begin::Info-->
                                <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                    <a href="#"
                                        class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2 {{ $user->field ? '' : 'd-none' }}">
                                        <i class="ki-outline ki-profile-circle fs-4 me-1"></i>{{ $user->field?->name }}</a>
                                    <a href="#"
                                        class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                        <i class="ki-outline ki-geolocation fs-4 me-1"></i>{{ $user->city?->name }}</a>
                                    <a href="#"
                                        class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                        <i class="ki-outline ki-phone fs-4 me-1"></i>{{ $user->phone }}</a>
                                    <a href="#"
                                        class="d-flex align-items-center text-gray-500 text-hover-primary me-5  mb-2 {{ $user->email ? '' : 'd-none' }}">
                                        <i class="ki-outline ki-sms fs-4 me-1"></i>{{ $user->email }}</a>
                                    <a href="#"
                                        class="d-flex align-items-center text-gray-500 text-hover-primary me-5  mb-2">
                                        <i
                                            class="ki-outline ki-calendar-add fs-4 me-1"></i>{{ $user->created_at->toDateString() }}</a>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::User-->
                            <div class="d-flex my-4">
                                <!--begin::Menu-->
                                @if ($user->is_valid == 0)
                                    <form class="form ajax-form" action="{{ route('dashboard.users.is-valid', $user->id) }}"
                                        method="POST" data-success-callback="onAjaxSuccess" data-hide-alert="true">
                                        @csrf
                                        <input type="hidden" name="is_valid" value="1">
                                        <button type="submit" class="btn btn-sm btn-primary me-2">
                                            <span class="indicator-label">
                                                {{ __('Approved') }}
                                            </span>
                                            <span class="indicator-progress">
                                                {{ __('Please wait...') }} <span
                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                    </form>
                                @endif
                                {{-- <button type="submit" class="btn btn-sm btn-light me-2" data-bs-toggle="modal"
                                    data-bs-target="#kt_modal_create_app">
                                    {{ __('Approved') }}
                                </button> --}}
                                <!--end::Menu-->
                            </div>
                            <!--begin::Actions-->
                            <!--end::Actions-->
                        </div>
                        <!--end::Title-->
                        <!--begin::Stats-->
                        <div class="d-flex flex-wrap flex-stack">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column flex-grow-1 pe-8">
                                <!--begin::Stats-->
                                <div class="d-flex flex-wrap">
                                    <!--begin::Stat-->
                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <!--begin::Number-->
                                        <div class="d-flex align-items-center">
                                            <i class="ki-outline ki-route fs-3 me-2"></i>
                                            <div class="fs-2 fw-bold" data-kt-countup="true"
                                                data-kt-countup-value="{{ $user->missions_count }}">0</div>
                                        </div>
                                        <!--end::Number-->
                                        <!--begin::Label-->
                                        <div class="fw-semibold fs-6 text-gray-500">{{ __('Missions') }}</div>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Stat-->
                                    <!--begin::Stat-->
                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <!--begin::Number-->
                                        <div class="d-flex align-items-center">
                                            <i class="ki-outline ki-route fs-3 text-success me-2"></i>
                                            <div class="fs-2 fw-bold" data-kt-countup="true"
                                                data-kt-countup-value="{{ $user->delivered_count }}">0</div>
                                        </div>
                                        <!--end::Number-->
                                        <!--begin::Label-->
                                        <div class="fw-semibold fs-6 text-gray-500">{{ __('Delivered Missions') }}</div>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Stat-->
                                    <!--begin::Stat-->
                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <!--begin::Number-->
                                        <div class="d-flex align-items-center">
                                            <i class="ki-outline ki-route fs-3 text-danger me-2"></i>
                                            <div class="fs-2 fw-bold" data-kt-countup="true"
                                                data-kt-countup-value="{{ $user->canceled_count }}">0</div>
                                        </div>
                                        <!--end::Number-->
                                        <!--begin::Label-->
                                        <div class="fw-semibold fs-6 text-gray-500">{{ __('Cancelled Missions') }}</div>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Stat-->
                                    <!--begin::Stat-->
                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <!--begin::Number-->
                                        <div class="d-flex align-items-center">
                                            <i class="ki-outline ki-notepad-bookmark fs-3 text-success me-2"></i>
                                            <div class="fs-2 fw-bold" data-kt-countup="true"
                                                data-kt-countup-value="{{ $user->offer_accepted_count }}">0
                                            </div>
                                        </div>
                                        <!--end::Number-->
                                        <!--begin::Label-->
                                        <div class="fw-semibold fs-6 text-gray-500">{{ __('Accepted Offers') }}</div>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Stat-->
                                    <!--begin::Stat-->
                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <!--begin::Number-->
                                        <div class="d-flex align-items-center">
                                            <i class="ki-outline ki-notepad-bookmark fs-3 text-danger me-2"></i>
                                            <div class="fs-2 fw-bold" data-kt-countup="true"
                                                data-kt-countup-value="{{ $user->offer_canceld_count }}">0
                                            </div>
                                        </div>
                                        <!--end::Number-->
                                        <!--begin::Label-->
                                        <div class="fw-semibold fs-6 text-gray-500">{{ __('Rejected Offers') }}</div>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Stat-->

                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Stats-->
                    </div>
                    <!--end::Info-->
                </div>
                <!--end::Details-->
                <!--begin::Navs-->
                <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5 active" data-bs-toggle="tab"
                            href="#experiences" data-type="experiences">{{ __('Experiences') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#certificates"
                            data-type="certificates">{{ __('Certificates') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#licenses"
                            data-type="licenses">{{ __('Licenses') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#portfolios"
                            data-type="portfolios">{{ __('Portfolios') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" data-type="offers"
                            href="#offers">
                            {{ __('Offers') }}
                        </a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#interests"
                            data-type="interests">{{ __('Interests') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#reviews"
                            data-type="reviews">{{ __('Reviews') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#reports"
                            data-type="reports">{{ __('Reports') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    <li class="nav-item mt-2">
                        <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#offers_reports"
                            data-type="offers_reports">{{ __('Reports Linked to Offers') }}</a>
                    </li>
                    <!--end::Nav item-->
                    <!--begin::Nav item-->
                    @can('show_chats')
                        <li class="nav-item mt-2">
                            <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#chats"
                                data-type="chats">{{ __('Chats') }}</a>
                        </li>
                    @endcan
                    <!--end::Nav item-->
                </ul>
                <!--begin::Navs-->
            </div>
        </div>
        <!--end::Navbar-->
        <!--begin::Row-->
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade experiences-container show active" id="experiences" role="tabpanel">
            </div>
            <div class="tab-pane fade certificates-container" id="certificates" role="tabpanel">
            </div>
            <div class="tab-pane fade licenses-container" id="licenses" role="tabpanel">
            </div>
            <div class="tab-pane fade portfolios-container" id="portfolios" role="tabpanel">
            </div>
            <div class="tab-pane fade" id="offers" role="tabpanel">
            </div>
            <div class="tab-pane fade interests-container" id="interests" role="tabpanel">
            </div>
            <div class="tab-pane fade reviews-container" id="reviews" role="tabpanel" style="margin-bottom: 40px;">
                <div class="card card-flush">
                    <div class="card-body pt-0">
                        <!--begin::Table wrapper-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table id="kt_datatable_reviews"
                                class="table align-middle table-row-dashed fs-6 text-gray-600 fw-semibold gy-5">
                                <!--begin::Table head-->
                                <thead>
                                    <!--begin::Table row-->
                                    <tr
                                        class="border-bottom border-gray-200 text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-150px">{{ __('User') }}</th>
                                        <th class="min-w-150px">{{ __('Mission') }}</th>
                                        <th class="min-w-125px">{{ __('Rate') }}</th>
                                        <th class="min-w-125px">{{ __('Comment') }}</th>
                                        <th class="min-w-125px">{{ __('Created at') }}</th>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="fw-bold text-gray-600" id="table-body">
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table wrapper-->
                    </div>
                </div>
            </div>
            <div class="tab-pane fade reports-container" id="reports" role="tabpanel" style="margin-bottom: 40px;">
                <div class="card card-flush">
                    <div class="card-body pt-0">
                        <!--begin::Table wrapper-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table id="kt_datatable_reports"
                                class="table align-middle table-row-dashed fs-6 text-gray-600 fw-semibold gy-5">
                                <!--begin::Table head-->
                                <thead>
                                    <!--begin::Table row-->
                                    <tr
                                        class="border-bottom border-gray-200 text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-150px">{{ __('User') }}</th>
                                        <th class="min-w-150px">{{ __('Reason for complaint') }}</th>
                                        <th class="min-w-125px">{{ __('Other Reason') }}</th>
                                        <th class="min-w-125px">{{ __('Created at') }}</th>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="fw-bold text-gray-600" id="table-body">
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table wrapper-->
                    </div>
                </div>
            </div>
            <div class="tab-pane fade offers_reports-container" id="offers_reports" role="tabpanel"
                style="margin-bottom: 40px;">
                <div class="card card-flush">
                    <div class="card-body pt-0">
                        <!--begin::Table wrapper-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table id="kt_datatable_offers_reports"
                                class="table align-middle table-row-dashed fs-6 text-gray-600 fw-semibold gy-5">
                                <!--begin::Table head-->
                                <thead>
                                    <!--begin::Table row-->
                                    <tr
                                        class="border-bottom border-gray-200 text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-150px">{{ __('User') }}</th>
                                        <th class="min-w-150px">{{ __('Mission Description') }}</th>
                                        <th class="min-w-150px">{{ __('Offer') }}</th>
                                        <th class="min-w-150px">{{ __('Reason for complaint') }}</th>
                                        <th class="min-w-125px">{{ __('Other Reason') }}</th>
                                        <th class="min-w-125px">{{ __('Created at') }}</th>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="fw-bold text-gray-600" id="table-body">
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table wrapper-->
                    </div>
                </div>
            </div>
            <div class="tab-pane fade chats-container" id="chats" role="tabpanel" style="margin-bottom: 40px;">
                <!--begin::Content-->
                <div id="kt_app_content" class="app-content">
                    <!--begin::Layout-->
                    <div class="d-flex flex-column flex-lg-row">
                        <!--begin::Sidebar-->
                        <div class="flex-column flex-lg-row-auto w-100 w-lg-300px w-xl-400px mb-10 mb-lg-0">
                            <!--begin::Contacts-->
                            <div class="card card-flush">
                                <!--begin::Card header-->
                                <div class="card-header pt-7" id="kt_chat_contacts_header">
                                    <!--begin::Form-->
                                    <form class="w-100 position-relative" autocomplete="off">
                                        <!--begin::Icon-->
                                        <i
                                            class="ki-outline ki-magnifier fs-3 text-gray-500 position-absolute top-50 ms-5 translate-middle-y"></i>
                                        <!--end::Icon-->
                                        <!--begin::Input-->
                                        <input type="text" class="form-control form-control-solid px-13" name="search"
                                            value="" placeholder="{{ __("Search by name or email") }}" />
                                        <!--end::Input-->
                                    </form>
                                    <!--end::Form-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-5" id="kt_chat_contacts_body">
                                    <!--begin::List-->
                                    <div class="scroll-y me-n5 pe-5 h-200px h-lg-auto" data-kt-scroll="true"
                                        data-kt-scroll-activate="{default: false, lg: true}"
                                        data-kt-scroll-max-height="680px"
                                        data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_toolbar, #kt_app_toolbar, #kt_footer, #kt_app_footer, #kt_chat_contacts_header"
                                        data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_contacts_body"
                                        data-kt-scroll-offset="5px">
                                        <!--begin::User-->

                                    </div>
                                    <!--end::List-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Contacts-->
                        </div>
                        <!--end::Sidebar-->
                        <!--begin::Content-->
                        <div class="flex-lg-row-fluid ms-lg-7 ms-xl-10">
                            <!--begin::Messenger-->
                            <img src="{{ asset('assets/media/illustrations/sigma-1/16.png') }}" class="image-bg" alt=""
                                style=" height: 500px;width: 50%;margin: 0 260px;">
                            <div class="card" id="kt_chat_messenger" style="display: none;">
                                <!--begin::Card header-->
                                <div class="card-header" id="kt_chat_messenger_header">
                                    <!--begin::Title-->
                                    <div class="card-title">
                                        <!--begin::User-->
                                        <div class="d-flex justify-content-center flex-column me-3">
                                            <a href="#"
                                                class="fs-4 fw-bold text-gray-900 text-hover-primary me-1 mb-2 lh-1"></a>
                                        </div>
                                        <!--end::User-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body" id="kt_chat_messenger_body">
                                    <!--begin::Messages-->
                                    <div class="scroll-y me-n5 pe-5 h-300px h-lg-auto" data-kt-element="messages"
                                        data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                                        data-kt-scroll-max-height="680px"
                                        data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_app_toolbar, #kt_toolbar, #kt_footer, #kt_app_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                                        data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_messenger_body"
                                        data-kt-scroll-offset="5px">

                                    </div>
                                    <!--end::Messages-->
                                </div>
                                <!--end::Card body-->

                            </div>
                            <!--end::Messenger-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Layout-->
                    <!--end::Modals-->
                </div>
                <!--end::Content-->
            </div>
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row g-6 g-xl-9">
            <!--begin::Col-->
            <div class="col-md-12 col-xxl-12  flex-column" style="display: none" id="no-results-alert">
                {{-- <div class="spinner-border d-none mx-auto" id="loading-alert" role="status">
                    <span class="sr-only">{{ __('Loading...') }}</span>
                </div> --}}
                <!--begin::Button-->
                <div class="" style="justify-items: center">
                    <!--begin::Illustration-->
                    <img src="{{ asset("assets/media/illustrations/unitedpalms-1/no_results.png") }}" alt=""
                        class="mw-100 mh-250px d-flex">
                    <!--end::Illustration-->
                    <!--begin::Label-->
                    <div class="fs-4 text-gray-800 fw-bold mb-0">
                        {{ __('There is no data') }}
                    </div>
                    <!--end::Label-->
                </div>
                <!--begin::Button-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->

        <!--begin::Pagination-->
        <div class="d-flex flex-stack flex-wrap pt-10 mt-5" id="pagination-container">
            <div class="fs-6 fw-semibold pagination-info"></div>
            <!--begin::Pages-->
            <ul class="pagination">
            </ul>
            <!--end::Pages-->
        </div>
        <div id="offer-container"></div>

        <!--end::Pagination-->
    </div>

    <!--end::Content-->
@endsection


@push('scripts')
    <script>
        window.isArabic = '{{ isArabic() }}';

        let user = {!! json_encode($user) !!};
        const t = {
            id: "{{ __('ID') }}",
            mission: "{{ __('Mission') }}",
            user: "{{ __('User') }}",
            status: "{{ __('Status') }}",
            budget: "{{ __('Available Budget') }}",
            created_at: "{{ __('Created At') }}"
        };
    </script>
    <script>
        let userId = @json($user->id);
        let riyalLogoUrl = "{{ asset('placeholder_images/riyal_logo.svg') }}";
    </script>
    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script>
        var type = "experiences"; // Declare globally
        document.addEventListener("DOMContentLoaded", function () {
            loadScriptForType(type); // Load the default script
            document.querySelectorAll(".nav-link").forEach(function (tab) {
                tab.addEventListener("click", function () {
                    type = this.getAttribute("data-type"); // Read the selected type
                    console.log("Clicked Tab Type:", type); // Verify in console
                    // Call the function to reload DataTable based on the selected tab

                    loadScriptForType(type);
                });
            });
        });


        // Function to load the required script based on tab selection
        function loadScriptForType(type) {
            $("#no-results-alert").hide();
            let scriptSrc =
                type === "certificates" ? "{{ asset('assets/js/forms/users/certificates.js') }}" :
                    type === "experiences" ? "{{ asset('assets/js/forms/users/experiences.js') }}" :
                        type === "licenses" ? "{{ asset('assets/js/forms/users/licenses.js') }}" :
                            type === "portfolios" ? "{{ asset('assets/js/forms/users/portfolios.js') }}" :
                                type === "offers" ? "{{ asset('assets/js/forms/users/offer.js') }}" :
                                    type === "interests" ? "{{ asset('assets/js/forms/users/interests.js') }}" :
                                        type === "reviews" ? "{{ asset('assets/js/forms/users/reviews.js') }}" :
                                            type === "reports" ? "{{ asset('assets/js/forms/users/reports.js') }}" :
                                                type === "offers_reports" ? "{{ asset('assets/js/forms/users/offer_reports.js') }}" : null;
            if (type === "chats") {
                $("#pagination-container").attr("style", "display: none !important");

                $("input[name='search']").keyup(function (e) {
                    const q = $(this).val().trim();
                    loadChats(userId, q);
                });
                loadChats(userId)

            }

            if (!scriptSrc) return; // Prevent execution if type is not valid

            // Create script element
            let script = document.createElement("script");
            script.src = scriptSrc;
            document.body.appendChild(script);
        }
        function loadChats(userId, q = '') {
            const listWrapper = document.querySelector('#kt_chat_contacts_body .scroll-y');

            // Loader بسيط
            listWrapper.innerHTML = `<div class="py-5 text-center text-muted">${__("Loading…")}</div>`;
            $.ajax({
                type: 'GET',
                url: `/dashboard/users/${userId}/chats`,
                data: q ? { search: q } : {},
                headers: { 'Accept': 'application/json' },
                success: function (response) {

                    if (!Array.isArray(response) || response.length === 0) {
                        listWrapper.innerHTML = `<div class="py-5 text-center text-muted">${__("No conversations")}</div>`;
                        return;
                    }

                    let html = '';
                    response.forEach((c, i) => {
                        console.log(c);
                        html += renderContactItem(c);
                        if (i !== response.length - 1) {
                            html += `<div class="separator separator-dashed"></div>`;
                        }
                    });
                    listWrapper.innerHTML = html;
                },
                error: function (xhr) {
                    console.error(xhr);
                    listWrapper.innerHTML = `<div class="py-5 text-center text-danger">${__("An error occurred while loading conversations.")}</div>`;
                }
            });
        }
        function renderContactItem(c) {
            const avatar = c.sender.full_image_path
                ? `<img alt="Pic" src="${c.sender.full_image_path}"/>`
                : `<span class="symbol-label bg-light-primary text-primary fs-6 fw-bolder">${(c.sender.full_name || '?').charAt(0).toUpperCase()}</span>`;

            return `
                                                                                                                                                                                                                                                              <div class="d-flex flex-stack py-4 chat-user" data-user-id="${c.sender.id}">
                                                                                                                                                                                                                                                                <div class="d-flex align-items-center">
                                                                                                                                                                                                                                                                  <div class="symbol symbol-45px symbol-circle">
                                                                                                                                                                                                                                                                    ${avatar}
                                                                                                                                                                                                                                                                  </div>
                                                                                                                                                                                                                                                                  <div class="ms-5">
                                                                                                                                                                                                                                                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary mb-2">${escapeHtml(c.sender.full_name || '')}</a>
                                                                                                                                                                                                                                                                    <div class="fw-semibold text-muted">${escapeHtml(c.message || '')}</div>
                                                                                                                                                                                                                                                                  </div>
                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                <div class="d-flex flex-column align-items-end ms-2">
                                                                                                                                                                                                                                                                  <span class="text-muted fs-7 mb-1">${escapeHtml(formatTime(c.created_at) || '')}</span>
                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                              </div>
                                                                                                                                                                                                                                                            `;
        }

        // حماية بسيطة من إدخال HTML غير مرغوب
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
        }
        function formatTime(timeString) {
            let date = new Date(timeString);
            return date.toLocaleTimeString(locale === 'en' ? 'en-US' : 'ar-EG', { hour: '2-digit', minute: '2-digit' });
        }

        $(document).on('click', '.chat-user', function (e) {
            e.preventDefault();

            let otherUserId = $(this).data('user-id');

            $.ajax({
                type: 'GET',
                url: `/dashboard/users/${userId}/chat/${otherUserId}`, // الروت اللي بترجع المحادثة
                success: function (response) {
                    $('.image-bg').hide();
                    $('#kt_chat_messenger').show();
                    console.log('Chats with user', userId, response);
                    let messagesContainer = $('#kt_chat_messenger_body [data-kt-element="messages"]');
                    messagesContainer.empty(); // مسح القديم
                    $('#kt_chat_messenger_header .card-title a').text(response.received_name);

                    response.messages.forEach(msg => {
                        if (msg.sender.id === userId) {
                            // أنا المرسل → out
                            messagesContainer.append(renderOutgoing(msg));
                        } else {
                            // الآخر المرسل → in
                            messagesContainer.append(renderIncoming(msg));
                        }
                    });

                    // Scroll to bottom
                    messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
                },
                error: function (xhr) {
                    console.error('Error loading chat', xhr);
                }
            });
        });
        function renderIncoming(msg) {
            const avatarSender = msg.sender.full_image_path
                ? `
                                                                                                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                                                                                                            <img alt="Pic" src="${msg.sender.full_image_path}" />
                                                                                                                                                        </div>
                                                                                                                                                      `
                : `
                                                                                                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                                                                                                            <span class="symbol-label bg-light-primary text-primary fs-6 fw-bolder">
                                                                                                                                                                ${(msg.sender.full_name || '?').charAt(0).toUpperCase()}
                                                                                                                                                            </span>
                                                                                                                                                        </div>
                                                                                                                                                      `;
            return `
                                                                                                                                                                                                <div class="d-flex justify-content-start mb-10">
                                                                                                                                                                                                    <div class="d-flex flex-column align-items-start">
                                                                                                                                                                                                        <div class="d-flex align-items-center mb-2">
                                                                                                                                                                                                            <div class="symbol symbol-35px symbol-circle">
                                                                                                                                                                                                               ${avatarSender}
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                            <div class="ms-3">
                                                                                                                                                                                                                <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">${escapeHtml(msg.sender.full_name)}</a>
                                                                                                                                                                                                                <span class="text-muted fs-7 mb-1">${escapeHtml(formatTime(msg.created_at))}</span>
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                        <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start"
                                                                                                                                                                                                            data-kt-element="message-text">${escapeHtml(msg.message)}</div>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                </div>
                                                                                                                                                                                                `;
        }

        function renderOutgoing(msg) {
            const avatarSender = msg.sender.full_image_path
                ? `
                                                                                                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                                                                                                            <img alt="Pic" src="${msg.sender.full_image_path}" />
                                                                                                                                                        </div>
                                                                                                                                                      `
                : `
                                                                                                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                                                                                                            <span class="symbol-label bg-light-primary text-primary fs-6 fw-bolder">
                                                                                                                                                                ${(msg.sender.full_name || '?').charAt(0).toUpperCase()}
                                                                                                                                                            </span>
                                                                                                                                                        </div>
                                                                                                                                                      `;
            return `
                                                                                                                                                                                                <div class="d-flex justify-content-end mb-10">
                                                                                                                                                                                                    <div class="d-flex flex-column align-items-end">
                                                                                                                                                                                                        <div class="d-flex align-items-center mb-2">
                                                                                                                                                                                                            <div class="me-3">
                                                                                                                                                                                                                <span class="text-muted fs-7 mb-1">${escapeHtml(formatTime(msg.created_at))}</span>
                                                                                                                                                                                                                <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                            <div class="symbol symbol-35px symbol-circle">
                                                                                                                                ${avatarSender}
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                        <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end"
                                                                                                                                                                                                            data-kt-element="message-text">${escapeHtml(msg.message)}</div>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                </div>
                                                                                                                                                                                                `;
        }
    </script>
    <script>
        window['onAjaxSuccess'] = () => {

            showToast();

            setTimeout(function () {
                window.location.reload();
            }, 1000);
        }
    </script>
@endpush