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
        <!--begin::Products-->
        <div class="card card-flush">
            <!--begin::Card header-->
            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                data-bs-target="#kt_account_profile_details" aria-expanded="true"
                aria-controls="kt_account_profile_details">
                <!--begin::Card title-->
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('Users transactions list') }}</h3>
                </div>
                <!--end::Card title-->
            </div>
            <!--begin::Card header-->
            <!--begin::Card header-->
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">

                <!--begin::Card title-->
                <div class="card-title gap-2">
                    <!--begin::Search-->
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                        <input type="text" data-kt-docs-table-filter="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('Search for users') }}" />
                    </div>
                    <!--end::Search-->

                    <!--begin::Select2-->
                    <div style="width: 135px;">
                        <select class="form-select form-select-solid filter-input" data-control="select2"
                            data-hide-search="true" data-placeholder="{{ __('Status') }}" data-filter-index="6"
                            data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                            <option></option>
                            <option value="all">{{ __('All') }}</option>
                            <option value="pending">{{ __('Pending') }}</option>
                            <option value="paid">{{ __('Paid') }}</option>
                        </select>
                    </div>
                    <!--end::Select2-->
                </div>
                <!--end::Card title-->
                <!--end::Group actions-->

                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <!--begin::Add product-->
                    <div class="d-flex justify-content-end" id="add_btn" data-bs-toggle="modal" data-bs-target="#crud_modal"
                        data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary" data-bs-toggle="tooltip"
                            data-bs-original-title="Coming Soon" data-kt-initialized="1">
                            {{ __('User Collectings') }}</button>
                    </div>
                    <!--end::Add product-->
                </div>
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2">
                                #
                            </th>
                            <th>{{ __('User Name') }}</th>
                            <th>{{ __('Bank') }}</th>
                            <th>{{ __('Bank Account Number') }}</th>
                            <th>{{ __('Bank Account Iban') }}</th>
                            <th>{{ __('Current Balance') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-start">{{ __('Created at') }}</th>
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
    <form id="crud_form" class="ajax-form" action="{{ route('dashboard.users-withdraw.store') }}" method="post"
        data-success-callback="onAjaxSuccess" data-error-callback="onAjaxError">
        @csrf
        <div class="modal fade" tabindex="-1" id="crud_modal">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="form_title">{{ __('Create New User Collecting') }}</h5>
                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ki-outline ki-cross fs-1"></i>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body">
                        <div class="fv-row mb-0 fv-plugins-icon-container">
                            <label for="image"
                                class="form-label required fs-6 fw-bold mb-3 d-flex justify-content-center">{{ __('Attach payment photo') }}</label>
                            <x-dashboard.upload-image-inp name="image" :image="null" :directory="null"
                                placeholder="default.svg" type="editable"></x-dashboard.upload-image-inp>
                        </div>
                        <div class="fv-row mb-0 fv-plugins-icon-container">
                            <label for="user_collecting_id_inp"
                                class="form-label required fs-6 fw-bold mb-3 d-flex justify-content-start">{{ __('Users Collectings') }}</label>
                            <select name="user_collecting_id" class="form-select form-select-solid"
                                id="user_collecting_id_inp" data-control="select2" data-hide-search="false"
                                data-placeholder="{{ __('Users Collectings') }}">
                                <option></option>
                                @forelse($userCollectings as $collecting)
                                    <option value="{{ $collecting->id }}">{{ $collecting->full_name }}</option>
                                @empty
                                @endforelse
                            </select>
                            <div class="fv-plugins-message-container invalid-feedback" id="user_collecting_id"></div>
                        </div>
                        <div class="fv-row mb-0 fv-plugins-icon-container" style="margin-top: 8px;">
                            <!--begin::Option-->
                            <label
                                class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-6">
                                <!--begin::Radio-->
                                <span
                                    class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                    <span class="fs-4 fw-bold text-gray-800 d-block">{{ __('Total') }}</span>
                                </span>
                                <!--begin::Info-->
                                <h1 class="ms-5" style="color: green; font-weight: bold;" id="total-value">
                                    0
                                </h1>
                                <!--end::Info-->
                                <input type="hidden" name="total" id="total_inp">
                                <!--end::Radio-->
                            </label>
                            <div class="fv-plugins-message-container invalid-feedback" id="total"></div>

                            <!--end::Option-->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">
                                {{ __('Save') }}
                            </span>
                            <span class="indicator-progress">
                                {{ __('Please wait....') }} <span
                                    class="spinner-border spinner-border-sm align-middle ms-2"></span>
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
        let riyalLogoUrl = "{{ asset('placeholder_images/riyal_logo.svg') }}";

    </script>
    <script>

        $('#user_collecting_id_inp').change(function () {
            // Gather selected client ID and date range
            let userCollectingId = $('#user_collecting_id_inp').val();
            // Make an AJAX request to fetch the total value based on the selected client ID and date range
            $.ajax({
                url: '/dashboard/with-drawal-total',
                type: 'GET',
                data: {
                    user_id: userCollectingId,
                },
                success: function (response) {
                    // Update the displayed total value in the HTML
                    $('#total-value').text(Number(response).toLocaleString());
                    $('#total_inp').val(Number(response).toLocaleString());
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        });
        $(document).ready(function () {
            $("#add_btn").click(function (e) {
                e.preventDefault();

                $("[name='_method']").remove();
                $('#total-value').text(0);
                $('#total_inp').text(0);
                $('.image-input-wrapper').css('background-image', `url('/placeholder_images/default.svg')`);
                $('.image-input-wrapper').css('background-position', `center`);
                $("#user_collecting_id_inp").find('option').attr("selected", false);
                $("#crud_form").trigger('reset');
                $("#crud_form").attr('action', `/dashboard/transactions/users-withdraw`);
                $("#user_collecting_id_inp").select2({
                    dropdownParent: $('#crud_modal')
                });
            });
        });
    </script>

    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/users-transactions.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>

@endpush