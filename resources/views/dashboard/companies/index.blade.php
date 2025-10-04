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
        <!--begin::Companies-->
        <div class="card card-flush">
            <!--begin::Card header-->
            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                data-bs-target="#kt_account_profile_details" aria-expanded="true"
                aria-controls="kt_account_profile_details">
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('Companies list') }}</h3>
                </div>
            </div>

            <!--begin::Card header-->
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                        <input type="text" data-kt-docs-table-filter="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('Search for companies') }}" />
                    </div>
                </div>

                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex justify-content-end" id="add_btn" data-bs-toggle="modal"
                        data-bs-target="#crud_modal" data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary">
                            {{ __('Create Company') }}
                        </button>
                    </div>

                    <div class="d-flex justify-content-end align-items-center d-none" data-kt-docs-table-toolbar="selected">
                        <div class="fw-bold me-5">
                            <span class="me-2" data-kt-docs-table-select="selected_count"></span>{{ __('Selected item') }}
                        </div>
                        <button type="button" class="btn btn-danger"
                            data-kt-docs-table-select="delete_selected">{{ __('delete') }}</button>
                    </div>
                </div>
            </div>

            <!--begin::Card body-->
            <div class="card-body pt-0">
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
                            <th>{{ __('Tax Number') }}</th>
                            <th>{{ __('Address') }}</th>

                            <th>{{ __('Email') }}</th>
                            <th>{{ __('City') }}</th>
                            <th class="text-start">{{ __('Created at') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    <form id="crud_form" class="ajax-form" action="{{ route('dashboard.companies.store') }}" method="post"
        data-success-callback="onAjaxSuccess" data-error-callback="onAjaxError">
        @csrf
        <div class="modal fade" tabindex="-1" id="crud_modal">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="form_title">{{ __('Create new company') }}</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ki-outline ki-cross fs-1"></i>
                        </div>
                    </div>

                    <div class="modal-body">
                        <div class="row g-4">
                            <!-- Stamp -->
                            <div class="col-12 text-center">
                                <label for="image_inp"
                                    class="form-label required fs-6 fw-bold mb-3">{{ __('Stamp') }}</label>
                                <x-dashboard.upload-image-inp name="stamp" :image="null" :directory="null"
                                    placeholder="default.svg" type="editable"></x-dashboard.upload-image-inp>
                            </div>

                            <!-- Name Arabic -->
                            <div class="col-6">
                                <label for="name_ar_inp"
                                    class="form-label required fs-6 fw-bold mb-3">{{ __('Name In Arabic') }}</label>
                                <input type="text" name="name_ar" class="form-control form-control-lg form-control-solid"
                                    id="name_ar_inp" placeholder="{{ __('Write the company name in Arabic') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="name_ar"></div>
                            </div>

                            <!-- Name English -->
                            <div class="col-6">
                                <label for="name_en_inp"
                                    class="form-label required fs-6 fw-bold mb-3">{{ __('Name In English') }}</label>
                                <input type="text" name="name_en" class="form-control form-control-lg form-control-solid"
                                    id="name_en_inp" placeholder="{{ __('Write the company name in English') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="name_en"></div>
                            </div>

                            <!-- Address -->
                            <div class="col-12">
                                <label for="address_inp" class="form-label fs-6 fw-bold mb-3">{{ __('Address') }}</label>
                                <textarea name="address" class="form-control form-control-lg form-control-solid" id="address_inp"
                                    placeholder="{{ __('Enter company address') }}" rows="3"></textarea>
                                <div class="fv-plugins-message-container invalid-feedback" id="address"></div>
                            </div>

                            <!-- Tax Number -->
                            <div class="col-6">
                                <label for="tax_number_inp"
                                    class="form-label fs-6 fw-bold mb-3">{{ __('Tax Number') }}</label>
                                <input type="text" name="tax_number"
                                    class="form-control form-control-lg form-control-solid" id="tax_number_inp"
                                    placeholder="{{ __('Enter tax number') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="tax_number"></div>
                            </div>

                            <!-- Email -->
                            <div class="col-6">
                                <label for="email_inp" class="form-label fs-6 fw-bold mb-3">{{ __('Email') }}</label>
                                <input type="email" name="email"
                                    class="form-control form-control-lg form-control-solid" id="email_inp"
                                    placeholder="{{ __('Enter company email') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="email"></div>
                            </div>

                            <!-- City -->
                            <div class="col-12">
                                <label class="fs-5 fw-bold mb-2">{{ __('City') }}</label>
                                <select class="form-select" data-control="select2" name="city_id" id="city_id_inp"
                                    data-placeholder="{{ __('Choose the city') }}"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="" selected></option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city['id'] }}"> {{ $city['name'] }} </option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="city_id"></div>
                            </div>
                        </div>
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
    <script src="{{ asset('assets/js/datatables/companies.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#add_btn").click(function(e) {
                e.preventDefault();
                $("#form_title").text(__('Add new company'));
                $("[name='_method']").remove();
                $("#crud_form").trigger('reset');
                $("#crud_form").attr('action', `/dashboard/companies`);
                $('.image-input-wrapper').css('background-image', `url('/placeholder_images/default.svg')`);

            });
        });
    </script>
@endpush
