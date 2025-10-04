@extends('dashboard.partials.master')

@push('styles')
    <link href="{{ asset('assets/css/datatables' . (isDarkMode() ? '.dark' : '') . '.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/js/custom/datatables/datatables.bundle' . (isArabic() ? '.rtl' : '') . '.css') }}"
        rel="stylesheet" type="text/css" />
@endpush

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-fluid">
        <form id="kt_create_promo_code_form"  class="ajax-form"  action="{{ route('dashboard.promo-codes.store') }}"
            method="POST"
            data-redirection-url="{{ route('dashboard.promo-codes.index') }}">
            <!-- تفاصيل كود الترويج -->
            <div class="card card-flush shadow-sm mb-6">
                <div class="card-header">
                    <h3 class="card-title fw-bold">{{ __('Promo Code Details') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-6 mb-6">
                        <!-- كود الترويج -->
                        <div class="col-md-4">
                            <label class="form-label required">{{ __('Promo Code') }}</label>
                            <input type="text" name="code" class="form-control"
                                placeholder="{{ __('Enter promo code') }}"
                                maxlength="6" id="code_inp" />
                            {{-- <div class="invalid-feedback" id="code"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="code"></div>
                        </div>

                        <!-- ينطبق على -->
                        <div class="col-md-8">
                            <label class="fs-6 fw-semibold mb-2 required">{{ __('Applicable To') }}</label>
                            <div class="row g-3">
                                @foreach ($applies as $apply)
                                <div class="col-md-4">
                                    <label class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-4 {{ old('promo_applicable_to_id') == $apply->id ? 'active' : '' }}">
                                        <span class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                            <input class="form-check-input" type="radio"
                                                name="promo_applicable_to_id"
                                                value="{{ $apply->id }}"
                                                {{ old('promo_applicable_to_id') == $apply->id ? 'checked' : '' }} />
                                        </span>
                                        <span class="ms-4">
                                            <span class="fs-5 fw-bold d-block">{{ $apply->name }}</span>
                                        </span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            {{-- <div class="invalid-feedback" id="promo_applicable_to_id"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="promo_applicable_to_id"></div>

                        </div>
                    </div>

                    <div class="row g-6">
                        <div class="col-md-6">
                            <label class="fs-6 fw-semibold mb-2">{{ __('Discount Type') }}</label>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-4">
                                        <span class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                            <input class="form-check-input" type="radio"
                                                name="promo_code_type_id" value="2">
                                        </span>
                                        <span class="ms-6">
                                            <span class="fs-5 fw-bold d-block">{{ __('Percentage %') }}</span>
                                        </span>
                                    </label>
                                </div>

                                <!-- قيمة ثابتة -->
                                <div class="col-md-6">
                                    <label class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-4">
                                        <span class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                            <input class="form-check-input" type="radio"
                                                name="promo_code_type_id" value="1">
                                        </span>
                                        <span class="ms-6">
                                            <span class="fs-5 fw-bold d-block">{{ __('Fixed Price') }}</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                            {{-- <div class="invalid-feedback" id="promo_code_type_id"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="promo_code_type_id"></div>

                        </div>

                        <div class="col-md-4 d-none" id="discountValueField">
                            <label class="form-label" id="discountLabel">{{ __('Discount Value') }}</label>
                            <input type="number" name="value" id="value_inp"
                                class="form-control no-arrow numeric-input"
                                placeholder="{{ __('write value here') }}"
                                step="0.01" min="0" >
                            {{-- <div class="invalid-feedback" id="value"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="value"></div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- التاريخ والحالة -->
            <div class="card card-flush shadow-sm">
                <div class="card-header">
                    <h3 class="card-title fw-bold">{{ __('Dates & Status') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-6 mb-6">
                        <!-- تاريخ البدء -->
                        <div class="col-md-6">
                            <label class="required form-label">{{ __('Start Date') }}</label>
                            <div class="input-group" id="starts_promo_date">
                                <input type="text" name="starts_promo" id="starts_promo_inp"
                                    placeholder="{{ __('Pick date & time') }}"
                                    class="form-control form-control datetimepickerWithoutTime" />
                                <span class="input-group-text" data-td-target="#starts_promo_date"
                                    data-td-toggle="datetimepickerWithoutTime">
                                    <i class="bi bi-calendar-check fs-2"><span class="path1"></span><span
                                            class="path2"></span></i>
                                </span>
                            </div>
                            {{-- <div class="invalid-feedback" id="starts_promo"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="starts_promo"></div>

                        </div>

                        <!-- تاريخ الانتهاء -->
                        <div class="col-md-6">
                            <label class="required form-label">{{ __('End Date') }}</label>
                            <div class="input-group" id="expires_at_date">
                                <input type="text" name="expires_at" id="expires_at_inp"
                                    placeholder="{{ __('Pick date & time') }}"
                                    class="form-control form-control datetimepickerWithoutTime" />
                                <span class="input-group-text" data-td-target="#expires_at_date"
                                    data-td-toggle="datetimepickerWithoutTime">
                                    <i class="bi bi-calendar-check fs-2"><span class="path1"></span><span
                                            class="path2"></span></i>
                                </span>
                            </div>
                            {{-- <div class="invalid-feedback" id="expires_at"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="expires_at"></div>

                        </div>
                    </div>

                    <div class="row g-6">
                        <!-- حد الاستخدام -->
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Usage Limit') }}</label>
                            <input type="number" name="usage_limit" id="usage_limit_inp"
                                class="form-control no-arrow numeric-input"
                                placeholder="{{ __('Enter Fixed Usage Limit') }}"
                                min="1"  />
                            {{-- <div class="invalid-feedback" id="usage_limit"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="usage_limit"></div>

                        </div>

                        <!-- الحالة -->
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Status') }}</label>
                            <select name="is_active" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" class="form-select form-select-solid"
                                data-control="select2" data-hide-search="true">
                                <option value="1" selected>{{ __('Active') }}</option>
                                <option value="0">{{ __('Inactive') }}</option>
                            </select>
                            {{-- <div class="invalid-feedback" id="is_active"></div> --}}
                             <div class="fv-plugins-message-container invalid-feedback" id="is_active"></div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- أزرار النموذج -->
            <div class="d-flex justify-content-end gap-3 mt-6">
                <a href="{{ route('dashboard.promo-codes.index') }}" class="btn btn-light">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" id="submit" class="btn btn-primary">
                    <span class="indicator-label">{{ __('Save') }}</span>
                    <span class="indicator-progress">
                        {{ __('Please wait...') }}
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // إدارة نوع الخصم وقيمة الخصم
        const discountField = {
            wrapper: document.getElementById('discountValueField'),
            label: document.getElementById('discountLabel'),
            input: document.getElementById('value_inp'),
            init() {
                this.hide();
                this.setupEventListeners();
            },
            hide() {
                this.wrapper.classList.add('d-none');
                this.input.removeAttribute('required');
            },
            show() {
                this.wrapper.classList.remove('d-none');
                this.input.setAttribute('required', 'required');
            },
            setupEventListeners() {
                document.querySelectorAll('input[name="promo_code_type_id"]').forEach(radio => {
                    radio.addEventListener('change', () => this.handleDiscountTypeChange(radio.value));
                });
            },
            handleDiscountTypeChange(type) {
                if (type === '2') {
                    this.label.textContent = "{{ __('Discount Percentage (%)') }}";
                    this.input.min = 0;
                    this.input.max = 100;
                    this.input.step = 0.1;
                    this.input.placeholder = "{{ __('Enter percentage') }}";
                } else if (type === '1') {
                    this.label.textContent = "{{ __('Fixed Discount Value') }}";
                    this.input.removeAttribute('max');
                    this.input.step = 0.01;
                    this.input.min = 0;
                    this.input.placeholder = "{{ __('Enter fixed value') }}";
                }
                this.show();
            }
        };

        // تهيئة منتقي التاريخ
        const initDatePickers = () => {
            if (typeof flatpickr !== 'undefined') {
                const startDatePicker = flatpickr("#starts_promo_inp", {
                    dateFormat: "Y-m-d H:i",
                    enableTime: false,
                    minDate: "today",
                    locale: "{{ isArabic() ? 'ar' : 'en' }}",
                    onChange: function(selectedDates) {
                        if (selectedDates.length > 0) {
                            endDatePicker.set('minDate', selectedDates[0]);
                            if (endDatePicker.selectedDates[0] &&
                                endDatePicker.selectedDates[0] < selectedDates[0]) {
                                endDatePicker.setDate(selectedDates[0]);
                            }
                        }
                    }
                });

                const endDatePicker = flatpickr("#expires_at_inp", {
                    dateFormat: "Y-m-d H:i",
                    enableTime: false,
                    minDate: "today",
                    locale: "{{ isArabic() ? 'ar' : 'en' }}"
                });
            }
        };
        // تهيئة جميع المكونات
        discountField.init();
        initDatePickers();
    });
</script>

<script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
<script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
{{--  <script src="{{ asset('assets/js/datatables/promo-code.js') }}"></script>  --}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>
{{--  <script src="{{ asset('assets/js/datatables/createpromo.js') }}"></script>  --}}

@endpush
