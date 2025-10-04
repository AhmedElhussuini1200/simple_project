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
            <form id="crud_form" class="ajax-form" action="{{ route('dashboard.admins.store') }}" method="POST"
                data-redirection-url="{{ route('dashboard.admins.index') }}">
                @csrf

                <div class="card card-flush shadow-sm mb-6">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">{{ __('Admin Details') }}</h3>
                    </div>

                    <div class="card-body">
                        <!-- Stamp -->
                        <div class="col-12 text-center mb-4">
                            <label for="image_inp" class="form-label required fs-6 fw-bold mb-3">{{ __('Stamp') }}</label>
                            <x-dashboard.upload-image-inp name="stamp" :image="null" :directory="null"
                                placeholder="default.svg" type="editable"></x-dashboard.upload-image-inp>
                            <div class="fv-plugins-message-container invalid-feedback" id="stamp"></div>
                        </div>

                        <div class="row g-4">
                            <!-- Name -->
                            <div class="col-md-3">
                                <label for="name_inp" class="form-label required">{{ __('Name') }}</label>
                                <input type="text" name="name" class="form-control" id="name_inp"
                                    placeholder="{{ __('Admin name') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="name"></div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-3">
                                <label for="email_inp" class="form-label required">{{ __('Email') }}</label>
                                <input type="text" name="email" autocomplete="new-password" class="form-control"
                                    id="email_inp" placeholder="{{ __('Admin email') }}">
                                <div class="fv-plugins-message-container invalid-feedback" id="email"></div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-3">
                                <label for="phone_inp" class="form-label required">{{ __('Phone') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text">+966</span>
                                    <input type="text" name="phone" class="form-control" id="phone_inp"
                                        placeholder="0xxxxxxxx">
                                </div>
                                <div class="fv-plugins-message-container invalid-feedback" id="phone"></div>
                            </div>

                            <!-- type -->
                            <div class="col-md-3">
                                <label class="form-label">{{ __('Type') }}</label>
                                <select name="type" class="form-select" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select type') }}</option>

                                    <option value="admin">{{ __('admin') }}</option>
                                    <option value="consultant">{{ __('consultant') }}</option>
                                    <option value="contractor">{{ __('contractor') }}</option>

                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="reporting_to_id"></div>
                            </div>


                            <!-- Start Contract Date -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('Start Contract Date') }}</label>
                                <div class="input-group" id="starts_date_contract">
                                    <input type="date" name="start_contract_date" id="starts_date_contract_inp"
                                        placeholder="{{ __('Pick date & time') }}"
                                        class="form-control form-control datetimepickerWithoutTime" />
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
                                        class="form-control form-control datetimepickerWithoutTime" />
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
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="contract_type_id"></div>
                            </div>


                            <!-- Contract File -->
                            <div class="col-3">
                                <label for="contract_file_inp"
                                    class="form-label required">{{ __('Contract File') }}</label>
                                <input type="file" name="contract_file" class="form-control" id="contract_file_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="contract_file"></div>
                            </div>

                            <!-- City -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('City') }}</label>
                                <select name="city_id" id="city_select" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select City') }}</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="city_id"></div>
                            </div>

                            <!-- Municipality -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('Municipality') }}</label>
                                <select name="municipality_id" id="municipality_select" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select Municipality') }}</option>
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="municipality_id"></div>
                            </div>

                            <!-- District -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('District') }}</label>
                                <select name="district_id" id="district_select" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select District') }}</option>
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="district_id"></div>
                            </div>

                            <!-- Neighborhood -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('Neighborhood') }}</label>
                                <select name="neighborhood_id" id="neighborhood_select" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select Neighborhood') }}</option>
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="neighborhood_id"></div>
                            </div>

                            <!-- Sector -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('Sector') }}</label>
                                <select name="sector_id" id="sector_select" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select Sector') }}</option>
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="sector_id"></div>
                            </div>

                            <!-- Company -->
                            <div class="col-md-3">
                                <label for="company_id_inp" class="form-label required">{{ __('Company') }}</label>
                                <select name="company_id" id="company_id_inp" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="" data-placeholder="{{ __('Select Company') }}"></option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="company_id"></div>


                            </div>










                            <!-- Manager -->
                            <div class="col-md-3">
                                <label class="form-label">{{ __('Manager') }}</label>
                                <select name="reporting_to_id" class="form-select"
                                    data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    <option value="">{{ __('Select Manager') }}</option>
                                    @foreach ($managers as $manager)
                                        <option value="{{ $manager->id }}">{{ $manager->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="reporting_to_id"></div>
                            </div>


                            <!-- Roles -->
                            <div class="col-md-3">
                                <label for="roles_inp" class="form-label required">{{ __('Roles') }}</label>
                                <select class="form-select" multiple name="roles[]" id="roles_inp"
                                    data-control="select2" data-placeholder="{{ __('Select roles') }}"
                                    data-allow-clear="true" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="roles"></div>
                            </div>

                            <!-- Password -->
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Password') }}</label>
                                <input type="password" name="password" class="form-control">
                                <div class="fv-plugins-message-container invalid-feedback" id="password"></div>
                            </div>

                            <!-- Password Confirmation -->
                            <div class="col-md-6 inline-block">
                                <label class="form-label">{{ __('Password confirmation') }}</label>
                                <input type="password" name="password_confirmation" class="form-control">
                                <div class="fv-plugins-message-container invalid-feedback" id="password_confirmation">
                                </div>
                            </div>

                            {{-- <div class="col-md-3">
                            <label class="form-label required">{{ __('Is Blocked') }}</label>
                            <select name="is_blocked" data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}" class="form-select form-select-solid"
                                data-control="select2" data-hide-search="true">
                                <option value="1" selected>{{ __('Yes') }}</option>
                                <option value="0">{{ __('No') }}</option>
                            </select>
                            {{-- <div class="invalid-feedback" id="is_active"></div>
                             <div class="fv-plugins-message-container invalid-feedback" id="is_blocked"></div>

                        </div> --}}

                        </div>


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
        window.citiesData = @json($cities);
    </script>

    <script>
        window.isArabic = '{{ isArabic() }}';
    </script>
    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/admins.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>
    <script>
        $(document).ready(function() {
            $("#add_btn").click(function(e) {
                e.preventDefault();
                $("#form_title").text(__('Add new admin'));
                $("[name='_method']").remove();
                $("#roles_inp").find('option').prop("selected", false);
                $("#crud_form").trigger('reset');
                $("#crud_form").attr('action', `/dashboard/admins`);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#city_select').on('change', function() {
                let cityId = $(this).val();
                let city = citiesData.find(c => c.id == cityId);

                $('#municipality_select').empty().append(
                    '<option value="">{{ __('Select Municipality') }}</option>');
                $('#district_select').empty().append(
                    '<option value="">{{ __('Select District') }}</option>');
                $('#neighborhood_select').empty().append(
                    '<option value="">{{ __('Select Neighborhood') }}</option>');
                $('#sector_select').empty().append('<option value="">{{ __('Select Sector') }}</option>');

                if (city) {
                    city.municipalities.forEach(m => {
                        $('#municipality_select').append(
                            `<option value="${m.id}">${m.name}</option>`);
                    });
                }
            });

            $('#municipality_select').on('change', function() {
                let cityId = $('#city_select').val();
                let municipalityId = $(this).val();
                let city = citiesData.find(c => c.id == cityId);
                let municipality = city.municipalities.find(m => m.id == municipalityId);

                $('#district_select').empty().append(
                    '<option value="">{{ __('Select District') }}</option>');
                $('#neighborhood_select').empty().append(
                    '<option value="">{{ __('Select Neighborhood') }}</option>');
                $('#sector_select').empty().append('<option value="">{{ __('Select Sector') }}</option>');

                if (municipality) {
                    municipality.districts.forEach(d => {
                        $('#district_select').append(`<option value="${d.id}">${d.name}</option>`);
                    });
                }
            });

            $('#district_select').on('change', function() {
                let cityId = $('#city_select').val();
                let municipalityId = $('#municipality_select').val();
                let districtId = $(this).val();

                let city = citiesData.find(c => c.id == cityId);
                let municipality = city.municipalities.find(m => m.id == municipalityId);
                let district = municipality.districts.find(d => d.id == districtId);

                $('#neighborhood_select').empty().append(
                    '<option value="">{{ __('Select Neighborhood') }}</option>');
                $('#sector_select').empty().append('<option value="">{{ __('Select Sector') }}</option>');

                if (district) {
                    district.neighborhoods.forEach(n => {
                        $('#neighborhood_select').append(
                            `<option value="${n.id}">${n.name}</option>`);
                    });
                }
            });

            $('#neighborhood_select').on('change', function() {
                let cityId = $('#city_select').val();
                let municipalityId = $('#municipality_select').val();
                let districtId = $('#district_select').val();
                let neighborhoodId = $(this).val();

                let city = citiesData.find(c => c.id == cityId);
                let municipality = city.municipalities.find(m => m.id == municipalityId);
                let district = municipality.districts.find(d => d.id == districtId);
                let neighborhood = district.neighborhoods.find(n => n.id == neighborhoodId);

                $('#sector_select').empty().append('<option value="">{{ __('Select Sector') }}</option>');
                if (neighborhood) {
                    neighborhood.sectors.forEach(s => {
                        $('#sector_select').append(`<option value="${s.id}">${s.name}</option>`);
                    });
                }
            });
        });
    </script>
@endpush
