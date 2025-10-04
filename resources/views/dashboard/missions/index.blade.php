@extends('dashboard.partials.master')
@push('styles')
    <link href="{{ asset('assets/css/datatables' . (isDarkMode() ? '.dark' : '') . '.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/js/custom/datatables/datatables.bundle' . (isArabic() ? '.rtl' : '') . '.css') }}"
        rel="stylesheet" type="text/css" />
    <style>
        #kt_datatable th,
        #kt_datatable td {
            text-align: center !important;
        }
    </style>
@endpush

@section('content')
    {{-- @dd($company) --}}
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content">
        <!--begin::Products-->
        <div class="card card-flush">
            {{-- @dd($promoCodeTypes,$applies) --}}
            <!--begin::Card header (Title)-->
            <div class="card-header border-0 cursor-pointer " role="button" data-bs-toggle="collapse"
                data-bs-target="#kt_account_profile_details" aria-expanded="true" aria_controls="kt_account_profile_details"
                id="crud_form">
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('Missions List') }}</h3>
                </div>
            </div>
            <!--end::Card header (Title)-->
            <!--begin::Card header (Toolbar + Search)-->
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">

                <!--begin::Search + Filter-->
                <div class="card-title d-flex align-items-center">
                    <!-- Search -->
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4 w-200px ps-40"></i>
                        <input type="text" data-kt-docs-table-filter="search" name="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('Search For Mission') }}" />
                    </div>
                    <!-- Status Filter -->
                    {{-- <div class="ms-3" style="text-align:center">
                        <select id="status_filter" class="form-select form-select-solid filter-input" data-control="select2"
                            data-hide-search="true" data-placeholder="{{ __('Select Status') }}" data-filter-index="4" name="statusFilter"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">

                            <!-- الاختيار الفاضي -->
                            <option value="">{{ __('Select Status') }}</option>

                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="ms-3" style="text-align:center">
                        {{-- <select class="form-select form-select-'solid filter-input" data-control="select2"
                            data-hide-search="true" data-placeholder="{{ __('All Status') }}"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" id="status_filter" name="statusFilter"> --}}
                            <select id="status_filter" class="form-select mb-2 w-200px ps-40 filter-input"
                                data-control="select2" data-hide-search="true" data-placeholder="{{ __('Select Status') }}" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                            <option ></option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ms-6" style="text-align:center">
                        <select id="priority_filter" class="form-select mb-2 w-200px ps-40 filter-input"
                            data-control="select2" data-hide-search="true" data-placeholder="{{ __('Select Priority') }}"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" name="priorityFilter">

                            <!-- الاختيار الفاضي -->
                            <option ></option>

                            @foreach ($priorities as $priority)
                                <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                            @endforeach
                        </select>
                    </div>


                </div>


                <!--begin::Toolbar-->
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <!-- Add Button -->
                    <div class="d-flex justify-content-end" data-kt-docs-table-toolbar="base">
                        <a href="{{ route('dashboard.missions.create') }}" class="btn btn-primary">
                            {{ __('Create New Mission') }}
                        </a>
                    </div>

                    <!-- Bulk Delete -->
                    <div class="d-flex justify-content-end align-items-center d-none" data-kt-docs-table-toolbar="selected">
                        <div class="fw-bold me-5">
                            <span class="me-2" data-kt-docs-table-select="selected_count"></span>
                            {{ __('Selected item') }}
                        </div>

                        <button type="button" class="btn btn-danger"
                            data-kt-docs-table-select="delete_selected">{{ __('delete') }}</button>
                    </div>
                </div>
                <!--end::Toolbar-->

            </div>
      

            <!--begin::Card body-->
            <div class="card-body pt-0">
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable" style="text-align: center">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input class="form-check-input" type="checkbox" data-kt-check="true"
                                        data-kt-check-target="#kt_datatable .form-check-input" value="1"
                                        data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" />
                                </div>
                            </th>
                            <th class="text-start">{{ __('customer_name') }}</th>
                            {{-- <th>{{ __('customer_phone') }}</th> --}}
                            <th>{{ __('title') }}</th>
                            <th>{{ __('description') }}</th>
                            <th>{{ __('address') }}</th>
                            <th>{{ __('street') }}</th>
                            <th>{{ __('plot_number') }}</th>
                            <th>{{ __('status') }}</th>
                            <th>{{ __('priority') }}</th>
                            <th>{{ __('Created At') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600"></tbody>
                </table>
            </div>
            <!--end::Card body-->

        </div>
        <!--end::Products-->
    </div>
    <!--end::Content-->
@endsection


@push('scripts')
    <script>
        window.isArabic = '{{ isArabic() }}';
    </script>

    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/mission.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>



@endpush
