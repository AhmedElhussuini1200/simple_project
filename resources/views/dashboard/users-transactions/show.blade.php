@extends('dashboard.partials.master')
@push('styles')
    <link href="{{ asset('assets/css/datatables' . (isDarkMode() ? '.dark' : '') . '.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/js/custom/datatables/datatables.bundle' . (isArabic() ? '.rtl' : '') . '.css') }}"
        rel="stylesheet" type="text/css" />
@endpush
@section('content')
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container container-xxl">
            <!--begin::Layout-->
            <div class="d-flex flex-column flex-lg-row">
                <!--begin::Content-->
                <div class="flex-lg-row-fluid me-lg-15 order-2 order-lg-1 mb-10 mb-lg-0">
                    <!--begin::Card-->
                    <div class="card card-flush pt-3 mb-5 mb-xl-10">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <h2 class="fw-bold">{{ __("Withdrawal Request Details") }}</h2>
                            </div>
                            <!--begin::Card title-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-3">
                            <!--begin::Section-->
                            <div class="mb-10">
                                <!--begin::Details-->
                                <div class="d-flex flex-wrap py-5">
                                    <!--begin::Row-->
                                    <div class="flex-equal me-5">
                                        <!--begin::Details-->
                                        <table class="table fs-6 fw-semibold gs-0 gy-2 gx-2 m-0">
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-500 min-w-175px w-175px">{{ __('User Name') }}:</td>
                                                <td class="text-gray-800 min-w-200px">
                                                    <a href="{{ route('dashboard.users.show', $transaction->user->id) }}"
                                                        class="text-gray-800 text-hover-primary">{{ $transaction->user->full_name }}</a>
                                                </td>
                                            </tr>
                                            <!--end::Row-->
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-500">{{ __('Bank') }}:</td>
                                                <td class="text-gray-800">{{ $transaction->bank?->name ?? '--' }}</td>
                                            </tr>
                                            <!--end::Row-->

                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-500">{{ __('Bank Account Iban') }}:</td>
                                                <td class="text-gray-800">{{ $transaction->user?->bank_iban ?? '--' }}</td>
                                            </tr>
                                            <!--end::Row-->

                                        </table>
                                        <!--end::Details-->
                                    </div>
                                    <!--end::Row-->
                                    <!--begin::Row-->
                                    <div class="flex-equal">
                                        <!--begin::Details-->
                                        <table class="table fs-6 fw-semibold gs-0 gy-2 gx-2 m-0">
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-500 min-w-175px w-175px">{{ __('Status') }}:
                                                </td>
                                                <td class="text-gray-800 min-w-200px">
                                                    {{$transaction->statusTransaction->name ?? '__' }}
                                                </td>
                                            </tr>
                                            <!--end::Row-->
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-500">{{ __('Bank Account Number') }}:</td>
                                                <td class="text-gray-800">
                                                    {{$transaction->user?->bank_account_number ?? '--' }}
                                                </td>
                                            </tr>
                                            <!--end::Row-->
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-500">{{ __('Current Balance') }}:</td>
                                                <td class="text-gray-800">
                                                    <span dir="rtl">
                                                        {{ number_format($transaction->user->wallet->balance, 0, '.', ',')
                                                                                            }}
                                                        <img alt="riyal"
                                                            src="{{ asset('placeholder_images/riyal_logo.svg') }}"
                                                            class="w-20px h-20px" />
                                                    </span>
                                                </td>
                                            </tr>
                                            <!--end::Row-->

                                        </table>
                                        <!--end::Details-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                    <!--begin::Card-->
                    <div class="card card-flush pt-3 mb-5 mb-xl-10">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <h2>{{ __("Payment Receipt") }}</h2>
                            </div>
                            <!--end::Card title-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-2">
                            <!--begin::Tab Content-->
                            <!--begin::Table wrapper-->
                            <div class="table-responsive">
                                <!--begin::Table-->
                                <div id="kt_carousel_1_carousel" class="carousel carousel-custom slide"
                                    data-bs-ride="carousel" data-bs-interval="8000">
                                    <!--begin::Carousel-->
                                    <div class="carousel-inner pt-8">
                                        <div class="d-flex justify-content-center align-items-center"
                                            style="height: 400px;">
                                            <img src="{{ asset($transaction->UserCollecting->full_image_path) }}"
                                                class="img-fluid"
                                                style="max-width: 70%; max-height: 100%; object-fit: contain;"
                                                alt="Product Image">
                                        </div>
                                    </div>

                                </div>
                                <!--end::Table-->
                            </div>
                            <!--end::Table wrapper-->
                            <!--end::Tab Content-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Layout-->
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
@endsection


@push('scripts')
    <script> window['onAjaxSuccess'] = () => {

            showToast();

            setTimeout(function () {
                window.location.reload();
            }, 1000);
        }
    </script>
@endpush