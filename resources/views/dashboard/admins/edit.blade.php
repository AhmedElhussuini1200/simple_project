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
            <form id="crud_form" class="ajax-form" action="{{ route('dashboard.admins.update', $admin->id) }}"
                method="POST" data-redirection-url="{{ route('dashboard.admins.index') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

     <div class="card card-flush shadow-sm mb-3">
    <div class="card-header">
        <h3 class="card-title fw-bold">{{ __('Admin Details') }}</h3>
    </div>

    <div class="d-flex align-items-center justify-content-between">
        <label class="form-label fw-semibold me-3 mb-0">{{ __('Is Blocked') }}</label>

        <!-- hidden input عشان يضمن يبعت 0 لو مطفي -->
        <input type="hidden" name="is_blocked" value="0">

        <div class="form-check form-switch form-check-custom form-check-solid">
            <input 
                class="form-check-input" 
                type="checkbox" 
                id="is_blocked_inp" 
                name="is_blocked" 
                value="1"
                {{ old('is_blocked', $admin->is_blocked ?? 0) == 1 ? 'checked' : '' }} 
            />
            <label class="form-check-label ms-2 mb-0" for="is_blocked_inp" id="is_blocked_label">
                {{ old('is_blocked', $admin->is_blocked ?? 0) == 1 ? __('Blocked') : __('Unblocked') }}
            </label>
        </div>
    </div>
</div>


        <div class="card-body">
            <!-- Stamp -->
            <div class="col-12 text-center mb-4">
                <label for="image_inp" class="form-label required fs-6 fw-bold mb-3">{{ __('Stamp') }}</label>
                <x-dashboard.upload-image-inp name="stamp" :image="$admin->stamp ?? null" :directory="'stamps'" placeholder="default.svg"
                    type="editable"></x-dashboard.upload-image-inp>
                <div class="fv-plugins-message-container invalid-feedback" id="stamp"></div>
            </div>

            <div class="row g-4">
                <!-- Name -->
                <div class="col-md-3">
                    <label for="name_inp" class="form-label required">{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control" id="name_inp"
                        placeholder="{{ __('Admin name') }}" value="{{ old('name', $admin->name) }}">
                    <div class="fv-plugins-message-container invalid-feedback" id="name"></div>
                </div>

                <!-- Email -->
                <div class="col-md-3">
                    <label for="email_inp" class="form-label required">{{ __('Email') }}</label>
                    <input type="text" name="email" autocomplete="new-password" class="form-control" id="email_inp"
                        placeholder="{{ __('Admin email') }}" value="{{ old('email', $admin->email) }}">
                    <div class="fv-plugins-message-container invalid-feedback" id="email"></div>
                </div>

                <!-- Phone -->
                <div class="col-md-3">
                    <label for="phone_inp" class="form-label required">{{ __('Phone') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">+966</span>
                        <input type="text" name="phone" class="form-control" id="phone_inp" placeholder="0xxxxxxxx"
                            value="{{ old('phone', $admin->phone) }}">
                    </div>
                    <div class="fv-plugins-message-container invalid-feedback" id="phone"></div>
                </div>

                <!-- type -->
                <div class="col-md-3">
                    <label class="form-label">{{ __('Type') }}</label>
                    <select name="type" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        @foreach ($types as $type)
                            <option value="{{ $type }}"
                                {{ old('type', $admin->type) == $type ? 'selected' : '' }}>
                                {{ __($type) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="type"></div>
                </div>

                <!-- Start Contract Date -->
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Start Contract Date') }}</label>
                    <div class="input-group" id="starts_date_contract">
                        <input type="date" name="start_contract_date" id="starts_date_contract_inp"
                            placeholder="{{ __('Pick date & time') }}"
                            class="form-control form-control datetimepickerWithoutTime"
                            value="{{ old('start_contract_date', isset($admin->start_contract_date) && $admin->start_contract_date ? \Carbon\Carbon::parse($admin->start_contract_date)->format('Y-m-d') : '') }}" />
                        <span class="input-group-text" data-td-target="#starts_promo_date"
                            data-td-toggle="datetimepickerWithoutTime">
                            <i class="bi bi-calendar-check fs-2"></i>
                        </span>
                    </div>
                    <div class="fv-plugins-message-container invalid-feedback" id="start_contract_date">
                    </div>
                </div>

                <!-- End Contract Date -->
                <div class="col-md-3">
                    <label class="required form-label" for="end_contract_date_inp">{{ __('End Date') }}</label>
                    <div class="input-group" id="end_contract_date_inp">
                        <input type="date" name="end_contract_date" id="end_contract_date_inp"
                            placeholder="{{ __('Pick date & time') }}"
                            class="form-control form-control datetimepickerWithoutTime"
                            value="{{ old('end_contract_date', isset($admin->end_contract_date) && $admin->end_contract_date ? \Carbon\Carbon::parse($admin->end_contract_date)->format('Y-m-d') : '') }}" />
                        <span class="input-group-text" data-td-target="#expires_at_date"
                            data-td-toggle="datetimepickerWithoutTime">
                            <i class="bi bi-calendar-check fs-2"><span class="path1"></span><span
                                    class="path2"></span></i>
                        </span>

                        <div class="fv-plugins-message-container invalid-feedback" id="end_contract_date">
                        </div>
                    </div>
                </div>

                <!-- Contract Type -->
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Contract Type') }}</label>
                    <select name="contract_type_id" class="form-select">
                        <option value="">{{ __('Select Contract Type') }}</option>
                        @foreach ($contractTypes as $type)
                            <option value="{{ $type->id }}"
                                {{ old('contract_type_id', $admin->contract_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="contract_type_id"></div>
                </div>



                <!-- Contract File -->
                <div class="col-md-3">
                    <label for="contract_file_inp" class="form-label required">{{ __('Contract File') }}</label>
                    <input type="file" name="contract_file" class="form-control" id="contract_file_inp">
                    <div class="fv-plugins-message-container invalid-feedback" id="contract_file"></div>
                </div>


                <!-- City -->
                <div class="col-md-3">
                    <label class="form-label required">{{ __('City') }}</label>
                    <select name="city_id" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        <option value="">{{ __('Select City') }}</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}"
                                {{ old('city_id', $admin->city_id) == $city->id ? 'selected' : '' }}>
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="city_id"></div>
                </div>

                <!-- Municipality -->
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Municipality') }}</label>
                    <select name="municipality_id" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        <option value="">{{ __('Select Municipality') }}</option>
                        @foreach ($municipalities as $municipality)
                            <option value="{{ $municipality->id }}"
                                {{ old('municipality_id', $admin->municipality_id) == $municipality->id ? 'selected' : '' }}>
                                {{ $municipality->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="municipality_id"></div>
                </div>

                <!-- Sector -->
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Sector') }}</label>
                    <select name="sectors_id" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" id="sector_id_inp">
                        <option value="">{{ __('Select Sector') }}</option>
                        @foreach ($sectors as $sector)
                            <option value="{{ $sector->id }}"
                                {{ old('sectors_id', $admin->sector_id) == $sector->id ? 'selected' : '' }}>
                                {{ $sector->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="sector_id"></div>
                </div>

                <!-- Neighborhood -->
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Neighborhood') }}</label>
                    <select name="neighborhood_id" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        <option value="">{{ __('Select Neighborhood') }}</option>
                        @foreach ($neighborhoods as $neighborhood)
                            <option value="{{ $neighborhood->id }}"
                                {{ old('neighborhood_id', $admin->neighborhood_id) == $neighborhood->id ? 'selected' : '' }}>
                                {{ $neighborhood->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="neighborhood_id"></div>
                </div>

                <!-- Company -->
                <div class="col-md-3">
                    <label for="company_id_inp" class="form-label required">{{ __('Company') }}</label>
                    <select name="company_id" id="company_id_inp" class="form-select"
                        data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        <option value="">{{ __('Select Company') }}</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ old('company_id', $admin->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="company_id"></div>
                </div>


                <!-- Manager -->
                <div class="col-md-3"1>
                    <label class="form-label">{{ __('Manager') }}</label>
                    <select name="reporting_to_id" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        <option value="">{{ __('Select Manager') }}</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}"
                                {{ old('reporting_to_id', $admin->reporting_to_id) == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="reporting_to_id"></div>
                </div>

                <!-- type -->




                <!-- Roles -->
                <div class="col-md-6">
                    <label for="roles_inp" class="form-label required">{{ __('Roles') }}</label>
                    @php
                        // $adminRoles can be passed from controller; fall back to admin current roles
                        $selectedRoles = old(
                            'roles',
                            isset($adminRoles) ? $adminRoles : $admin->roles->pluck('id')->toArray() ?? [],
                        );
                    @endphp
                    <select class="form-select" multiple name="roles[]" id="roles_inp" data-control="select2"
                        data-placeholder="{{ __('Select roles') }}" data-allow-clear="true"
                        data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ in_array($role->id, (array) $selectedRoles) ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="fv-plugins-message-container invalid-feedback" id="roles"></div>
                </div>

                {{-- <!-- Password -->
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Password') }}</label>
                                <input type="password" name="password" class="form-control" placeholder="{{ __('Leave empty to keep current password') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="password"></div>
                            </div>

                            <!-- Password Confirmation -->
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Password confirmation') }}</label>
                                <input type="password" name="password_confirmation" class="form-control">
                                <div class="fv-plugins-message-container invalid-feedback" id="password_confirmation">
                                </div>
                            </div>
                        </div> --}}






                <div class="d-flex justify-content-end gap-3 mt-6">
                    <a href="{{ route('dashboard.admins.index') }}" class="btn btn-light">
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
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/admins.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>
    {{-- <script>
        $(document).ready(function() {
            // ensure select2 shows current roles (works if select2 initialized by your global scripts)
            try {
                $('#roles_inp').val(@json($selectedRoles)).trigger('change');
            } catch (e) {}
        });
    </script> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const checkbox = document.getElementById("is_blocked_inp");
            const label = document.getElementById("is_blocked_label");

            function updateLabel() {
                if (checkbox.checked) {
                    label.innerText = "{{ __('Blocked') }}";
                } else {
                    label.innerText = "{{ __('Unblocked') }}";
                }
            }

            // أول ما يفتح الصفحة يظبطها
            updateLabel();

            // كل مرة يتغير الـ switch يحدّث النص
            checkbox.addEventListener("change", updateLabel);
        });
    </script>
@endpush
