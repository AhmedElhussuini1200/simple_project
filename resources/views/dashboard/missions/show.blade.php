@extends('dashboard.partials.master')

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-fluid">
        <div class="card card-flush shadow-sm mb-6">
            <div class="card-header">
                <h3 class="card-title fw-bold">{{ __('Mission Details') }}</h3>
            </div>

            <div class="card-body">
                <div class="row g-4">

                    {{-- Complaint Number --}}
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Complaint Number') }}</label>
                        <p class="form-control-plaintext">{{ $mission->complaint_number }}</p>
                    </div>

                    {{-- Customer Name --}}
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Customer Name') }}</label>
                        <p class="form-control-plaintext">{{ $mission->customer_name }}</p>
                    </div>

                    {{-- Customer Phone --}}
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Customer Phone') }}</label>
                        <p class="form-control-plaintext">{{ $mission->customer_phone }}</p>
                    </div>

                    {{-- Title --}}
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Title') }}</label>
                        <p class="form-control-plaintext">{{ $mission->title }}</p>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label">{{ __('Description') }}</label>
                        <p class="form-control-plaintext">{{ $mission->description }}</p>
                    </div>

                    {{-- Address --}}
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Address') }}</label>
                        <p class="form-control-plaintext">{{ $mission->address }}</p>
                    </div>

                    {{-- باقي الحقول نفس الطريقة --}}
                    {{-- ... --}}

                    {{-- Current Images --}}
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
                </div>

                <div class="d-flex justify-content-end mt-6">
                    <a href="{{ route('dashboard.missions.index') }}" class="btn btn-light">
                        {{ __('Back') }}
                    </a>
                    <a href="{{ route('dashboard.missions.edit', $mission->id) }}" class="btn btn-primary ms-3">
                        {{ __('Edit') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
