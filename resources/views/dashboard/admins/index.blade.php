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
                data-bs-target="#kt_account_profile_details" aria-expanded="true"
                aria_controls="kt_account_profile_details" id="crud_form">
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('Admin List') }}</h3>
                </div>
            </div>
            <!--end::Card header (Title)-->
            <!--begin::Card header (Toolbar + Search)-->
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">

                <!--begin::Search + Filter-->
                <div class="card-title d-flex align-items-center">
                    <!-- Search -->
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                        <input type="text" data-kt-docs-table-filter="search" name="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('Search For Admin') }}" />
                    </div>



                     <div class="ms-3" style="text-align:center">
                        {{-- <select class="form-select form-select-'solid filter-input" data-control="select2"
                            data-hide-search="true" data-placeholder="{{ __('All Status') }}"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" id="status_filter" name="statusFilter"> --}}
                            <select id="type_filter" class="form-select mb-2 w-200px ps-40 filter-input"
                                data-control="select2" data-hide-search="true" data-placeholder="{{ __('Select type') }}" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                            <option ></option>
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    {{-- <div class="ms-3" style="width: 135px;text-align:center">
                        <select class="form-select form-select-solid filter-input" data-control="select2"
                            data-hide-search="true" data-placeholder="{{ __('Status') }}" data-filter-index="4"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" id="status_filter">
                            {{-- <select id="status_filter" class="form-select mb-2 w-200px ps-40 filter-input"
                                data-control="select2" data-hide-search="true" data-placeholder="{{ __('Select Status') }}">
                            <option></option>
                            <option value="all">{{ __('All') }}</option>
                            <option value="available">{{ __('available') }}</option>
                            <option value="inactive">{{ __('inactive') }}</option>
                            <option value="expired">{{ __('expired') }}</option>
                            <option value="notAvailable">{{ __('notAvailable') }}</option>

                            {{--
                        </select>
                    </div> --}}
                </div>


                <!--begin::Toolbar-->
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <!-- Add Button -->
                    <div class="d-flex justify-content-end" data-kt-docs-table-toolbar="base">
                        <a href="{{ route('dashboard.admins.create') }}" class="btn btn-primary">
                            {{ __('Create New Admin') }}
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
            <!--end::Card header (Toolbar + Search)-->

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
                            <th class="text-start">{{ __('Name') }}</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Start Contract Date') }}</th>
                            <th>{{ __('End Contract Date') }}</th>
                            <th>{{ __('is_blocked') }}</th>
                            <th>{{ __('Company Name') }}</th>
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
    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/admins.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/global/translations.js') }}"></script> --}}



    {{-- <script>
        const statusLabels = {
            '1': {
                color: 'primary',
                title: @json(__('Active'))
            },
            '2': {
                color: 'danger',
                title: @json(__('Inactive'))
            }
        };
    </script> --}}
@endpush
