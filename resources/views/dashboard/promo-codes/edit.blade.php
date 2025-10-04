@extends('dashboard.partials.master')

@section('content')
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">

            <form id="kt_create_promo_code_form" class="ajax-form"
                action="{{ route('dashboard.promo-codes.update', $promo_code->id) }}" method="POST"
                data-redirection-url="{{ route('dashboard.promo-codes.index') }}">
                @csrf
                @method('PUT')

                <!-- Promo Code Details -->
                <div class="card card-flush shadow-sm mt-6">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">{{ __('Promo Code Details') }}</h3>
                    </div>

                    <div class="card-body pt-0">
                        <div class="row g-4 align-items-start">
                            <!-- Promo Code -->
                            <div class="col-md-4">
                                <label class="form-label required">{{ __('Promo Code') }}</label>
                                <input type="text" name="code" class="form-control"
                                    placeholder="{{ __('Enter promo code') }}" maxlength="6"
                                    value="{{ old('code', $promo_code->code) }}" />
                                <div class="fv-plugins-message-container invalid-feedback" id="code"></div>
                            </div>

                            <!-- Applicable To -->
                            <div class="col-md-8">
                                <label class="fs-6 fw-semibold mb-2 required">{{ __('Applicable To') }}</label>
                                <div class="row g-3">
                                    @foreach ($applies as $apply)
                                        <div class="col-md-4">
                                            <label
                                                class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-4 {{ old('promo_applicable_to_id', $promo_code->promo_applicable_to_id) == $apply->id ? 'active' : '' }}">
                                                <span
                                                    class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                                    <input class="form-check-input" type="radio"
                                                        name="promo_applicable_to_id" value="{{ $apply->id }}"
                                                        {{ old('promo_applicable_to_id', $promo_code->promo_applicable_to_id) == $apply->id ? 'checked' : '' }} />
                                                </span>
                                                <span class="ms-4">
                                                    <span class="fs-5 fw-bold d-block">{{ $apply->name }}</span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="invalid-feedback" id="promo_applicable_to_id"></div>

                            </div>
                        </div>

                        <!-- Discount Type & Value -->
                        <div class="row align-items-center g-3 mt-4">
                            <div class="col-md-6">
                                <label class="fs-6 fw-semibold mb-2 required">{{ __('Discount Type') }}</label>
                                <div class="row g-4">
                                    <!-- Fixed Price -->
                                    <div class="col-md-6">
                                        <label
                                            class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-4 {{ old('promo_code_type_id', $promo_code->promo_code_type_id) == 1 ? 'active' : '' }}">
                                            <span
                                                class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                                <input class="form-check-input" type="radio" name="promo_code_type_id"
                                                    value="1"
                                                    {{ old('promo_code_type_id', $promo_code->promo_code_type_id) == 1 ? 'checked' : '' }}>
                                            </span>
                                            <span class="ms-6">
                                                <span class="fs-5 fw-bold d-block">{{ __('Fixed Price') }}</span>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="invalid-feedback" id="promo_code_type_id" value="1"></div>

                                    <!-- Percentage -->
                                    <div class="col-md-6">
                                        <label
                                            class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex text-start p-4 {{ old('promo_code_type_id', $promo_code->promo_code_type_id) == 2 ? 'active' : '' }}">
                                            <span
                                                class="form-check form-check-custom form-check-solid form-check-sm align-items-start mt-1">
                                                <input class="form-check-input" type="radio" name="promo_code_type_id"
                                                    value="2"
                                                    {{ old('promo_code_type_id', $promo_code->promo_code_type_id) == 2 ? 'checked' : '' }}>
                                            </span>
                                            <span class="ms-6">
                                                <span class="fs-5 fw-bold d-block">{{ __('Percentage %') }}</span>
                                            </span>
                                        </label>
                                        <div class="invalid-feedback" id="promo_code_type_id" value="2"></div>

                                    </div>
                                </div>
                            </div>

                            <!-- Discount Value -->
                            <div class="col-md-4" id="discountValueField"
                                style="{{ $promo_code->promo_code_type_id ? '' : 'display:none;' }}">
                                <label class="form-label" id="discountLabel">
                                    {{ $promo_code->promo_code_type_id == 2 ? __('Discount Percentage (%)') : __('Fixed Discount Value') }}
                                </label>
                                <input type="number" name="value" id="discountValueInput"
                                    class="form-control no-arrow numeric-input" placeholder="{{ __('write value here') }}"
                                    step="{{ $promo_code->promo_code_type_id == 2 ? '0.1' : '0.01' }}" min="0"
                                    {{ $promo_code->promo_code_type_id == 2 ? 'max=100' : '' }}
                                    value="{{ old('value', $promo_code->value) }}">
                            </div>
                            <div class="invalid-feedback" id="value"></div>

                        </div>
                    </div>
                </div>

                <!-- Dates & Status -->
                <div class="card card-flush shadow-sm mt-6">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">{{ __('Dates & Status') }}</h3>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row mb-6">
                            <div class="col-md-6">
                                <label class="form-label required">{{ __('Start Date') }}</label>
                                <input type="text" id="starts_date_picker" name="starts_promo" class="form-control"
                                    value="{{ old('starts_date', $promo_code->starts_date) }}"
                                    placeholder="{{ __('Select a date') }}" />
                            </div>
                            <div class="invalid-feedback" id="starts_date"></div>

                            <div class="col-md-6">
                                <label class="form-label required">{{ __('End Date') }}</label>
                                <input type="text" id="expires_date_picker" name="expires_at" class="form-control"
                                    value="{{ old('expires_at', $promo_code->expires_at) }}"
                                    placeholder="{{ __('Select a date') }}" />
                            </div>
                            <div class="invalid-feedback" id="expires_at"></div>

                        </div>

                        <div class="row mb-6">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Usage Limit') }}</label>
                                <input type="text" name="usage_limit" class="form-control no-arrow numeric-input"
                                    value="{{ old('usage_limit', $promo_code->usage_limit) }}"
                                    placeholder="{{ __('Enter Fixed Usage Limit') }}">
                            </div>
                            <div class="invalid-feedback" id="usage_limit"></div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('Status') }}</label>
                                <select name="is_active" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" class="form-select form-select-solid"
                                data-control="select2" data-hide-search="true">
                                    <option value="1"
                                        {{ old('is_active', $promo_code->is_active) == 1 ? 'selected' : '' }}>
                                        {{ __('Active') }}
                                    </option>
                                    <option value="0"
                                        {{ old('is_active', $promo_code->is_active) == 0 ? 'selected' : '' }}>
                                        {{ __('Inactive') }}
                                    </option>
                                </select>
                            </div>
                            <div class="invalid-feedback" id="is_active"></div>

                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-end mt-6">
                            <a href="{{ route('dashboard.promo-codes.index') }}"
                                class="btn btn-light me-5">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-primary">
                                <span class="indicator-label">{{ __('update') }}</span>
                                <span class="indicator-progress">{{ __('Please wait...') }}
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.isArabic = '{{ isArabic() }}';
    </script>

    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/promo-code.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>
    <script src=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDatePicker = flatpickr("#starts_date_picker", {
                dateFormat: "Y-m-d",
                minDate: "today",
                defaultDate: "{{ old('starts_promo', $promo_code->starts_promo) }}",
                locale: window.isArabic ? 'ar' : 'default',
                onChange: function(selectedDates, dateStr) {
                    if (selectedDates.length > 0) {
                        endDatePicker.set('minDate', dateStr);
                    }
                }
            });

            const endDatePicker = flatpickr("#expires_date_picker", {
                dateFormat: "Y-m-d",
                defaultDate: "{{ old('expires_at', $promo_code->expires_at) }}",
                locale: window.isArabic ? 'ar' : 'default',
            });

            const discountFieldWrapper = document.getElementById('discountValueField');
            const discountLabel = document.getElementById('discountLabel');
            const discountInput = document.getElementById('discountValueInput');

            document.querySelectorAll('input[name="promo_code_type_id"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    discountFieldWrapper.style.display = 'block';
                    if (this.value === '2') {
                        discountLabel.textContent = "{{ __('Discount Percentage (%)') }}";
                        discountInput.min = 0;
                        discountInput.max = 100;
                        discountInput.step = 0.1;
                        discountInput.placeholder = "{{ __('Enter percentage') }}";
                    } else {
                        discountLabel.textContent = "{{ __('Fixed Discount Value') }}";
                        discountInput.removeAttribute('max');
                        discountInput.step = 0.01;
                        discountInput.min = 0;
                        discountInput.placeholder = "{{ __('Enter fixed value') }}";
                    }
                });
            });
        });
    </script>
@endpush
