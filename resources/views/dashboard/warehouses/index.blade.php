@extends('dashboard.partials.master')
@push('styles')
    <link href="{{ asset('assets/css/datatables' . (isDarkMode() ? '.dark' : '') . '.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/js/custom/datatables/datatables.bundle' . (isArabic() ? '.rtl' : '') . '.css') }}"
        rel="stylesheet" type="text/css" />
@endpush
@section('content')
    {{-- resources/views/dashboard/Warehouses/index.blade.php --}}
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content">
        <!--begin::Products-->
        <div class="card card-flush">
            <!--begin::Card header-->
            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                data-bs-target="#kt_account_profile_details" aria-expanded="true"
                aria-controls="kt_account_profile_details">
                <!--begin::Card title-->
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('warehouses list') }}</h3>
                </div>
                <!--end::Card title-->
            </div>
            <!--begin::Card header-->
            <!--begin::Card header-->
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">

                <!--begin::Card title-->
                <div class="card-title">
                    <!--begin::Search-->
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                        <input type="text" data-kt-docs-table-filter="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('Search for warehouse') }}" />
                    </div>
                    <!--end::Search-->
                </div>
                <!--end::Card title-->
                <!--begin::Card toolbar-->
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <!--begin::Add product-->
                    <div class="d-flex justify-content-end" id="add_btn" data-bs-toggle="modal"
                        data-bs-target="#crud_modal" data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary" data-bs-toggle="tooltip"
                            data-bs-original-title="Coming Soon" data-kt-initialized="1">
                            {{ __('Create Warehouse') }}</button>
                    </div>
                    <!--end::Add product-->
                    <!--begin::Group actions-->
                    <div class="d-flex justify-content-end align-items-center d-none" data-kt-docs-table-toolbar="selected">
                        <div class="fw-bold me-5">
                            <span class="me-2" data-kt-docs-table-select="selected_count"></span>{{ __('Selected item') }}
                        </div>
                        <button type="button" class="btn btn-danger"
                            data-kt-docs-table-select="delete_selected">{{ __('delete') }}</button>
                    </div>
                    <!--end::Group actions-->
                </div>
                <!--end::Card toolbar-->
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input class="form-check-input" type="checkbox" data-kt-check="true"
                                        data-kt-check-target="#kt_datatable .form-check-input" value="1" />
                                </div>
                            </th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('municipality') }}</th>
                            <th>{{ __('city') }}</th>
                            <th>{{ __('District') }}</th>
                            <th>{{ __('Manager') }}</th>
                            <th>{{ __('Created at') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                    </tbody>
                </table>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Products-->
    </div>
    <!--end::Content-->
    {{--  --}}
    <form id="crud_form" action="{{ route('dashboard.warehouses.store') }}" method="post"
     data-success-callback="onAjaxSuccess" data-error-callback="onAjaxError" class="ajax-form">
        @csrf
        <div class="modal fade" tabindex="-1" id="crud_modal">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="form_title">{{ __('Create new warehous') }}</h5>
                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ki-outline ki-cross fs-1"></i>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body">
                        <div class="fv-row mb-0 fv-plugins-icon-container">
                            <label for="name_ar_inp"
                                class="form-label required fs-6 fw-bold mb-3">{{ __('Name In Arabic') }}</label>
                            <input type="text" name="name_ar" class="form-control form-control-lg form-control-solid"
                                id="name_ar_inp" placeholder="{{ __('Write the name of the warehouse in Arabic') }}">
                            <div class="fv-plugins-message-container invalid-feedback" id="name_ar"></div>
                        </div>
                        <div class="fv-row mb-0 fv-plugins-icon-container">
                            <label for="name_en_inp"
                                class="form-label required fs-6 fw-bold mb-3">{{ __('Name In English') }}</label>
                            <input type="text" name="name_en" class="form-control form-control-lg form-control-solid"
                                id="name_en_inp" placeholder="{{ __('Write the name of the warehouse in English') }}">
                            <div class="fv-plugins-message-container invalid-feedback" id="name_en"></div>
                        </div>

                        <div class="fv-row mb-0 fv-plugins-icon-container">

                            <label class="fs-5 fw-bold mb-2 required">{{ __('District') }}</label>
                            <select class="form-select form-select-lg form-select-solid " data-control="select2" name="district_id" id="district_id_inp"
                                data-placeholder="{{ __('Choose the district') }}"
                                data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" data-allow-clear="true">
                                <option></option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district['id'] }}"> {{ $district['name'] }} </option>
                                @endforeach
                            </select>
                            <div class="fv-plugins-message-container invalid-feedback" id="district_id"></div>
                        </div>
                        <div class="fv-row mb-0 fv-plugins-icon-container">

                            <label class="fs-5 fw-bold mb-2 required">{{ __('Municipality') }}</label>
                            <select class="form-select form-select-lg form-select-solid" data-control="select2" name="municipality_id"
                                id="municipality_id_inp" data-placeholder="{{ __('Choose the municipality') }}"
                                data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" data-allow-clear="true">
                                <option ></option>
                                @foreach ($municipalities as $municipality)
                                    <option value="{{ $municipality['id'] }}"> {{ $municipality['name'] }} </option>
                                @endforeach
                            </select>
                            <div class="fv-plugins-message-container invalid-feedback" id="municipality_id"></div>
                        </div>
                        <div class="fv-row mb-0 fv-plugins-icon-container">

                            <label class="fs-5 fw-bold mb-2 required">{{ __('City') }}</label>
                            <select  class="form-select form-select-lg form-select-solid"
                                data-control="select2" name="city_id" id="city_id_inp"
                                data-placeholder="{{ __('Choose the city') }}"
                                data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" data-allow-clear="true">
                                <option ></option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city['id'] }}"> {{ $city['name'] }} </option>
                                @endforeach
                            </select>
                            <div class="fv-plugins-message-container invalid-feedback" id="city_id"></div>
                        </div>

                        <label class="fs-5 fw-bold mb-2 required">{{ __('Manager') }}</label>
                        <select class="form-select form-select-solid" data-control="select2" name="manager_id" id="manager_id_inp"
                            data-placeholder="{{ __('Choose the manager') }}"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }} " data-allow-clear="true">
                            <option ></option>
                            @foreach ($managers as $manager)
                                <option value="{{ $manager['id'] }}"> {{ $manager['name'] }} </option>
                            @endforeach
                        </select>
                        <div class="fv-plugins-message-container invalid-feedback" id="manager_id"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">{{ __('Save') }}</span>
                            <span class="indicator-progress">
                                {{ __('Please wait....') }}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        window.isArabic = '{{ isArabic() }}';
    </script>
    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/warehouses.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#add_btn").click(function(e) {
                e.preventDefault();

                $("#form_title").text(__('Add new warehouse'));
                $("[name='_method']").remove();
                $("#crud_form").trigger('reset');
                $(`#crud_form`)
                    .val(data.municipality_id)
                    .attr("selected", true);

                $(`#crud_form`).trigger("change");
                $("#crud_form").attr('action', `/dashboard/warehouses`);

            });
        });
    </script>
@endpush
