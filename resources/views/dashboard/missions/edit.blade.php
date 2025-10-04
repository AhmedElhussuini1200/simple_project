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
        <form id="crud_form" class="ajax-form"
              action="{{ route('dashboard.missions.update', $mission->id) }}"
              method="POST" enctype="multipart/form-data"
              data-redirection-url="{{ route('dashboard.missions.index') }}">
            @csrf
            @method('PUT')
            <div class="card card-flush shadow-sm mb-6">
                <div class="card-header">
                    <h3 class="card-title fw-bold">{{ __('Edit Mission') }}</h3>
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        {{-- Complaint Number --}}
                        <div class="col-md-3">
                            <label class="form-label required">{{ __('Complaint Number') }}</label>
                            <input type="text" name="complaint_number" class="form-control"
                                   value="{{ old('complaint_number', $mission->complaint_number) }}"
                                   placeholder="{{ __('Enter complaint number') }}">
                            <div class="invalid-feedback" id="complaint_number"></div>
                        </div>

                        {{-- Customer Name --}}
                        <div class="col-md-3">
                            <label class="form-label required">{{ __('Customer Name') }}</label>
                            <input type="text" name="customer_name" class="form-control"
                                   value="{{ old('customer_name', $mission->customer_name) }}"
                                   placeholder="{{ __('Enter customer name') }}">
                            <div class="invalid-feedback" id="customer_name"></div>
                        </div>

                        {{-- Customer Phone --}}
                        <div class="col-md-3">
                            <label class="form-label required">{{ __('Customer Phone') }}</label>
                            <input type="text" name="customer_phone" class="form-control"
                                   value="{{ old('customer_phone', $mission->customer_phone) }}"
                                   placeholder="05xxxxxxxx">
                            <div class="invalid-feedback" id="customer_phone"></div>
                        </div>

                        {{-- Title --}}
                        <div class="col-md-3">
                            <label class="form-label required">{{ __('Title') }}</label>
                            <input type="text" name="title" class="form-control"
                                   value="{{ old('title', $mission->title) }}"
                                   placeholder="{{ __('Mission title') }}">
                            <div class="invalid-feedback" id="title"></div>
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label">{{ __('Description') }}</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="{{ __('Enter description') }}">{{ old('description', $mission->description) }}</textarea>
                            <div class="invalid-feedback" id="description"></div>
                        </div>

                        {{-- Address --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Address') }}</label>
                            <input type="text" name="address" class="form-control"
                                   value="{{ old('address', $mission->address) }}">
                            <div class="invalid-feedback" id="address"></div>
                        </div>

                        {{-- Street --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Street') }}</label>
                            <input type="text" name="street" class="form-control"
                                   value="{{ old('street', $mission->street) }}">
                            <div class="invalid-feedback" id="street"></div>
                        </div>

                        {{-- Plot Number --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Plot Number') }}</label>
                            <input type="text" name="plot_number" class="form-control"
                                   value="{{ old('plot_number', $mission->plot_number) }}">
                            <div class="invalid-feedback" id="plot_number"></div>
                        </div>

                        {{-- Warning Icon --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Warning Icon') }}</label>
                            <input type="text" name="warning_icon" class="form-control"
                                   value="{{ old('warning_icon', $mission->warning_icon) }}">
                            <div class="invalid-feedback" id="warning_icon"></div>
                        </div>

                        {{-- QR Code --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('QR Code') }}</label>
                            <input type="text" name="qrcode" class="form-control"
                                   value="{{ old('qrcode', $mission->qrcode) }}">
                            <div class="invalid-feedback" id="qrcode"></div>
                        </div>

                        {{-- Completed --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Is Completed') }}</label>
                            <select name="is_completed" class="form-select">
                                <option value="0" {{ old('is_completed', $mission->is_completed) == 0 ? 'selected' : '' }}>{{ __('No') }}</option>
                                <option value="1" {{ old('is_completed', $mission->is_completed) == 1 ? 'selected' : '' }}>{{ __('Yes') }}</option>
                            </select>
                            <div class="invalid-feedback" id="is_completed"></div>
                        </div>

                        {{-- Completed At --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Completed At') }}</label>
                            <input type="date" name="completed_at" class="form-control"
                                   value="{{ old('completed_at', $mission->completed_at?->format('Y-m-d')) }}">
                            <div class="invalid-feedback" id="completed_at"></div>
                        </div>

                        {{-- Location --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Location Lat') }}</label>
                            <input type="text" name="location_lat" class="form-control"
                                   value="{{ old('location_lat', $mission->location_lat) }}">
                            <div class="invalid-feedback" id="location_lat"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Location Long') }}</label>
                            <input type="text" name="location_long" class="form-control"
                                   value="{{ old('location_long', $mission->location_long) }}">
                            <div class="invalid-feedback" id="location_long"></div>
                        </div>

                        {{-- License Type --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('License Type') }}</label>
                            <select name="license_type_id" class="form-select">
                                <option value="">{{ __('Select') }}</option>
                                @foreach($licenseTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('license_type_id', $mission->license_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="license_type_id"></div>
                        </div>

                        {{-- Municipality --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Municipality') }}</label>
                            <select name="municipality_id" class="form-select">
                                <option value="">{{ __('Select') }}</option>
                                @foreach($municipalities as $m)
                                    <option value="{{ $m->id }}" {{ old('municipality_id', $mission->municipality_id) == $m->id ? 'selected' : '' }}>
                                        {{ $m->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="municipality_id"></div>
                        </div>

                        {{-- Priority --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Priority') }}</label>
                            <select name="priority_id" class="form-select">
                                <option value="">{{ __('Select') }}</option>
                                @foreach($priorities as $p)
                                    <option value="{{ $p->id }}" {{ old('priority_id', $mission->priority_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="priority_id"></div>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Status') }}</label>
                            <select name="statue_id" class="form-select">
                                <option value="">{{ __('Select') }}</option>
                                @foreach($statuses as $s)
                                    <option value="{{ $s->id }}" {{ old('statue_id', $mission->statue_id) == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="statue_id"></div>
                        </div>

                        {{-- Neighborhood --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Neighborhood') }}</label>
                            <select name="neighborhood_id" class="form-select">
                                <option value="">{{ __('Select') }}</option>
                                @foreach($neighborhoods as $n)
                                    <option value="{{ $n->id }}" {{ old('neighborhood_id', $mission->neighborhood_id) == $n->id ? 'selected' : '' }}>
                                        {{ $n->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="neighborhood_id"></div>
                        </div>

                        {{-- Category --}}
                        <div class="col-md-3">
                            <label class="form-label">{{ __('Category') }}</label>
                            <select name="category_id" class="form-select">
                                <option value="">{{ __('Select') }}</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ old('category_id', $mission->category_id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="category_id"></div>
                        </div>

                        {{-- Existing Images --}}
                        @if($mission->images && $mission->images->count())
                            <div class="col-12">
                                <label class="form-label">{{ __('Current Images') }}</label>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($mission->images as $img)
                                        <img src="{{ asset('storage/'.$img->path) }}" width="80" class="rounded border">
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Upload New Images --}}
                        <div class="col-12">
                            <label class="form-label">{{ __('Upload New Images') }}</label>
                            <input type="file" name="images[]" class="form-control" multiple>
                            <div class="invalid-feedback" id="images"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-6">
                        <a href="{{ route('dashboard.missions.index') }}" class="btn btn-light">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" id="submit" class="btn btn-primary">
                            <span class="indicator-label">{{ __('Update') }}</span>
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
