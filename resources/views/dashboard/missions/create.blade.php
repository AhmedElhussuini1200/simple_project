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
            <form id="crud_form" class="ajax-form" action="{{ route('dashboard.missions.store') }}" method="POST"
                enctype="multipart/form-data" data-redirection-url="{{ route('dashboard.missions.index') }}">
                @csrf

                <div class="card card-flush shadow-sm mb-6">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">{{ __('Mission Details') }}</h3>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">
                            <!-- Complaint Number -->
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="complaint_number_inp">{{ __('Complaint Number') }}</label>
                                <input type="text" name="complaint_number" class="form-control"
                                    id="complaint_number_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="complaint_number"></div>
                            </div>

                            <!-- Customer Name -->
                            <div class="col-md-3">
                                <label class="form-label required" for="customer_name_inp">{{ __('Customer Name') }}</label>
                                <input type="text" name="customer_name" class="form-control" id="customer_name_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="customer_name"></div>
                            </div>

                            <!-- Customer Phone -->
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="customer_phone_inp">{{ __('Customer Phone') }}</label>
                                <input type="text" name="customer_phone" class="form-control" id="customer_phone_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="customer_phone"></div>
                            </div>

                            <!-- Title -->
                            <div class="col-md-3">
                                <label class="form-label required" for="title_inp">{{ __('Title') }}</label>
                                <input type="text" name="title" class="form-control" id="title_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="title"></div>
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label required" for="description_inp">{{ __('Description') }}</label>
                                <textarea name="description" class="form-control" rows="3" id="description_inp"></textarea>
                                <div class="fv-plugins-message-container invalid-feedback" id="description"></div>
                            </div>

                            <!-- Address -->
                            <div class="col-md-3">
                                <label class="form-label required" for="address_inp">{{ __('Address') }}</label>
                                <input type="text" name="address" class="form-control" id="address_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="address"></div>
                            </div>

                            <!-- Street -->
                            <div class="col-md-3">
                                <label class="form-label required" for="street_inp">{{ __('Street') }}</label>
                                <input type="text" name="street" class="form-control" id="street_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="street"></div>
                            </div>

                            <!-- Plot Number -->
                            <div class="col-md-3">
                                <label class="form-label required" for="plot_number_inp">{{ __('Plot Number') }}</label>
                                <input type="text" name="plot_number" class="form-control" id="plot_number_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="plot_number"></div>
                            </div>

                            <!-- Warning Icon -->
                            <div class="col-md-3">
                                <label class="form-label required" for="warning_icon_inp">{{ __('Warning Icon') }}</label>
                                <input type="text" name="warning_icon" class="form-control" id="warning_icon_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="warning_icon"></div>
                            </div>

                            <!-- QR Code -->
                            <div class="col-md-3">
                                <label class="form-label required" for="qrcode_inp">{{ __('QR Code') }}</label>
                                <input type="text" name="qrcode" class="form-control" id="qrcode_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="qrcode"></div>
                            </div>

                            <!-- Completed -->
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="is_completed_inp">{{ __('Is Completed') }}</label>
                                <select name="is_completed" class="form-select" id="is_completed_inp">
                                    <option value="0">{{ __('No') }}</option>
                                    <option value="1">{{ __('Yes') }}</option>
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="is_completed"></div>
                            </div>

                            <!-- Completed At -->
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="completed_at_inp">{{ __('Completed At') }}</label>
                                <input type="date" name="completed_at" class="form-control" id="completed_at_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="completed_at"></div>
                            </div>

                            <!-- Lat / Long -->
                            <div class="col-md-3">
                                <label class="form-label required" for="location_lat_inp">{{ __('location at') }}</label>
                                <input type="text" name="location_lat" class="form-control" id="location_lat_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="location_lat"></div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="location_long_inp">{{ __('location log') }}</label>
                                <input type="text" name="location_long" class="form-control" id="location_long_inp">
                                <div class="fv-plugins-message-container invalid-feedback" id="location_long"></div>
                            </div>

                            <!-- License Type -->
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="license_type_id_inp">{{ __('License Type') }}</label>
                                <select name="license_type_id" class="form-select" id="license_type_id_inp">
                                    <option value="">{{ __('Select') }}</option>
                                    @foreach ($licenseTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="license_type_id"></div>
                            </div>

                            <!-- Municipality -->
                            <div class="col-md-3">
                                <label class="form-label required"
                                    for="municipality_id_inp">{{ __('Municipality') }}</label>
                                <select name="municipality_id" class="form-select" id="municipality_id_inp">
                                    <option value="">{{ __('Select') }}</option>
                                    @foreach ($municipalities as $m)
                                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="municipality_id"></div>
                            </div>

                            <!-- Priority -->
                            <div class="col-md-3">
                                <label class="form-label required" for="priority_id_inp">{{ __('Priority') }}</label>
                                <select name="priority_id" class="form-select" id="priority_id_inp">
                                    <option value="">{{ __('Select') }}</option>
                                    @foreach ($priorities as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="priority_id"></div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label required" for="">{{ __('Status') }}</label>
                                <select name="statue_id" class="form-select" id="statue_id_inp">
                                    <option value="">{{ __('Select') }}</option>
                                    @foreach ($statuses as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="statue_id"></div>
                            </div>

                            <!-- Neighborhood -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('Neighborhood') }}</label>
                                <select name="neighborhood_id" class="form-select" id="neighborhood_id_inp">
                                    <option value="">{{ __('Select') }}</option>
                                    @foreach ($neighborhoods as $n)
                                        <option value="{{ $n->id }}">{{ $n->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="neighborhood_id"></div>
                            </div>

                            <!-- Category -->
                            <div class="col-md-3">
                                <label class="form-label required">{{ __('Category') }}</label>
                                <select name="category_id" class="form-select" id="category_id_inp">
                                    <option value="">{{ __('Select') }}</option>
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <div class="fv-plugins-message-container invalid-feedback" id="category_id"></div>
                            </div>

                            {{-- Mission Images --}}
                            <div class="col-12 text-center mb-4">
                                <label class="form-label fs-6 fw-bold mb-3">{{ __('صور المهمة') }}</label>

                                <div class="row g-4">
                                    {{-- صورة 1 --}}
                                    <div class="col-md-4">
                                        <label class="form-label d-block">{{ __('صورة 1') }}</label>
                                        <x-dashboard.upload-image-inp name="images[]" :image="null" :directory="null"
                                            placeholder="default.svg" type="editable">
                                        </x-dashboard.upload-image-inp>
                                        <div class="fv-plugins-message-container invalid-feedback" id="images_0"></div>
                                    </div>

                                    {{-- صورة 2 --}}
                                    <div class="col-md-4">
                                        <label class="form-label d-block">{{ __('صورة 2') }}</label>
                                        <x-dashboard.upload-image-inp name="images[]" :image="null" :directory="null"
                                            placeholder="default.svg" type="editable">
                                        </x-dashboard.upload-image-inp>
                                        <div class="fv-plugins-message-container invalid-feedback" id="images_1"></div>
                                    </div>

                                    {{-- صورة 3 --}}
                                    <div class="col-md-4">
                                        <label class="form-label d-block">{{ __('صورة 3') }}</label>
                                        <x-dashboard.upload-image-inp name="images[]" :image="null" :directory="null"
                                            placeholder="default.svg" type="editable">
                                        </x-dashboard.upload-image-inp>
                                        <div class="fv-plugins-message-container invalid-feedback" id="images_2"></div>
                                    </div>
                                </div>
                            </div>


                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-6">
                            <a href="{{ route('dashboard.missions.index') }}" class="btn btn-light">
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
    <script src="{{ asset('assets/js/datatables/mission.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>
@endpush
