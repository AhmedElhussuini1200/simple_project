@extends('dashboard.partials.master')

@push('styles')
    <link href="{{ asset('assets/css/datatables' . (isDarkMode() ? '.dark' : '') . '.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/js/custom/datatables/datatables.bundle' . (isArabic() ? '.rtl' : '') . '.css') }}"
        rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div id="kt_app_content" class="app-content">
        <div class="card card-flush">
            <div class="card-header border-0">
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('Contract Items List') }}</h3>
                </div>
            </div>
            {{-- Search + Actions --}}
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                        <input type="text" data-kt-docs-table-filter="search"
                            class="form-control form-control-solid w-250px ps-12"
                            placeholder="{{ __('Search for contract Items') }}" />
                    </div>
                </div>

                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <!--begin::Add product-->
                    <div class="d-flex justify-content-end" id="add_btn" data-bs-toggle="modal"
                        data-bs-target="#crud_modal" data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary" data-bs-toggle="tooltip"
                            data-bs-original-title="Coming Soon" data-kt-initialized="1">
                            {{ __('Create contract item') }}</button>
                    </div>
                    <!--end::Add product-->
                    <!--begin::Group actions-->
                    <div class="d-flex justify-content-end align-items-center d-none" data-kt-docs-table-toolbar="selected">
                        <div class="fw-bold me-5">
                            <span class="me-2" data-kt-docs-table-select="selected_count"></span>{{ __('Selected item') }}
                        </div>
                        <button type="button" class="btn btn-danger"
                            data-kt-docs-table-select="delete_selected">{{ __('delete') }}</button>
                    </div>
                    <!--end::Group actions-->
                </div>
            </div>

            {{-- DataTable --}}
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
                            <th>{{ __('Item Description') }}</th>
                            <th>{{ __('Quantity') }}</th>
                            <th>{{ __('Unit Price') }}</th>
                            <th>{{ __('Unit Price Text') }}</th>
                            <th>{{ __('Total Price') }}</th>
                            <th>{{ __('Total Units Price Text') }}</th>
                            <th>{{ __('Unit') }}</th>
                            <th>{{ __('Contract Type') }}</th>
                            <th class="text-start">{{ __('Created at') }}</th>
                            {{-- <th>{{ __('Name en') }}</th> --}}
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- CRUD Modal --}}
    <form id="crud_form" class="ajax-form" action="{{ route('dashboard.contractItems.store') }}" method="post"
        data-success-callback="onAjaxSuccess" data-error-callback="onAjaxError">
        @csrf
        <div class="modal modal-xl fade" tabindex="-1" id="crud_modal">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="form_title">{{ __('Create New Contract Item') }}</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ki-outline ki-cross fs-1"></i>
                        </div>
                    </div>

                    <div class="modal-body">
                        {{-- Name Arabic --}}
                        <div class="fv-row mb-3">
                            <label for="name_ar_inp"
                                class="form-label required fs-6 fw-bold mb-2">{{ __('Name in Arabic') }}</label>
                            <input type="text" name="name_ar" class="form-control form-control-lg form-control-solid "
                                id="name_ar_inp" placeholder="{{ __('Write the name in Arabic') }}">
                            <div class="invalid-feedback" id="name_ar"></div>
                        </div>
                        <div class="fv-row mb-3">
                            <label for="name_en_inp"
                                class="form-label required fs-6 fw-bold mb-2">{{ __('Name in English') }}</label>
                            <input type="text" name="name_en" class="form-control form-control-lg form-control-solid"
                                id="name_en_inp" placeholder="{{ __('Write the name in English') }}">
                            <div class="invalid-feedback" id="name_en"></div>
                        </div>

                        {{-- Item Description --}}
                        <div class="fv-row mb-3">
                            <label for="item_description_id_inp"
                                class="form-label required fs-6 fw-bold mb-2">{{ __('Item Description') }}</label>
                            <input type="text" name="item_description"
                                class="form-control form-control-lg form-control-solid" id="item_description_id_inp"
                                placeholder="{{ __('Enter the item description') }}">
                            <div class="invalid-feedback" id="item_description"></div>
                        </div>

                        {{-- Quantity --}}
                        <div class="row">
                            {{-- Unit Price --}}
                            <div class="col-2 mb-3">
                                <label for="unit_price_id_inp"
                                    class="form-label required fs-6 fw-bold mb-2">{{ __('Unit Price') }}</label>
                                <input type="text" name="unit_price"
                                    class="form-control form-control-lg form-control-solid tox-number-input"
                                    id="unit_price_id_inp" placeholder="{{ __('Enter the unit price') }}">
                                <div class="invalid-feedback" id="unit_price"></div>
                            </div>

                            <div class="col-2 mb-2">
                                <label for="quantity_id_inp"
                                    class="form-label required fs-6 fw-bold mb-2">{{ __('Quantity') }}</label>
                                <input type="text" name="quantity"
                                    class="form-control form-control-lg form-control-solid tox-number-input"
                                    id="quantity_id_inp" placeholder="{{ __('Enter the quantity') }}">
                                <div class="invalid-feedback" id="quantity"></div>
                            </div>


                            {{-- Unit Price Text --}}
                            <div class="col-8 mb-3">
                                <label for="unit_price_text_id_inp"
                                    class="form-label fs-6 fw-bold mb-2 required">{{ __('Unit Price Text') }}</label>
                                <input type="text" name="unit_price_text"
                                    class="form-control form-control-lg form-control-solid tox-number-input"
                                    id="unit_price_text_id_inp" placeholder="{{ __('Enter the unit price in words') }}">
                                <div class="invalid-feedback" id="unit_price_text"></div>
                            </div>


                        </div>





                        {{-- Total Price --}}
                        <div class="fv-row mb-3">
                            <label for="total_price_id_inp"
                                class="form-label required fs-6 fw-bold mb-2 ">{{ __('Total Price') }}</label>
                            <input type="text" name="total_price"
                                class="form-control form-control-lg form-control-solid tox-number-input"
                                id="total_price_id_inp" placeholder="{{ __('Enter the total price') }}">
                            <div class="invalid-feedback" id="total_price"></div>
                        </div>

                        <div class="fv-row mb-3">
                            <label for="total_unit_price_text"
                                class="form-label fs-6 fw-bold mb-2 required">{{ __('Total Units Price Text') }}</label>
                            <input type="text" name="total_unit_price_text"
                                class="form-control form-control-lg form-control-solid tox-number-input"
                                id="total_unit_price_text" placeholder="{{ __('Enter total units price in words') }}">
                            <div class="invalid-feedback" id="total_unit_price_text"></div>
                        </div>

                        {{-- Unit --}}
                        <div class="fv-row mb-3">
                            <label class="form-label fs-6 fw-bold mb-2 required">{{ __('Unit') }}</label>
                            <select class="form-select" data-control="select2" name="unit_id" id="unit_id_inp"
                                data-placeholder="{{ __('Choose the unit') }}"
                                data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                <option value="" selected></option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit['id'] }}"> {{ $unit['name'] }} </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="unit_id"></div>
                        </div>

                        {{-- Contract --}}
                        <div class="fv-row mb-3">
                            <label class="form-label fs-6 fw-bold mb-2 required">{{ __('Contract Type') }}</label>
                            <select class="form-select" data-control="select2" name="contract_id" id="contract_id_inp"
                                data-placeholder="{{ __('Choose the contract') }}"
                                data-dir="{{ isArabic() ? 'rtl' : 'ltr' }}">
                                <option value="" selected></option>
                                @foreach ($contracts as $contract)
                                    <option value="{{ $contract['id'] }}"> {{ $contract['name'] }} </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="contract_id"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label">{{ __('Save') }}</span>
                            <span class="indicator-progress">{{ __('Please wait...') }}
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
    <script>
        $(document).ready(function() {
            $("#add_btn").click(function(e) {
                e.preventDefault();
                $("#form_title").text(__('Create new contract item'));
                $("[name='_method']").remove();
                $("#crud_form").trigger('reset');
                $("#crud_form").attr('action', `/dashboard/contractItems`);
            });
        });
    </script>

    <script src="{{ asset('assets/js/global/datatable-config.js') }}"></script>
    <script src="{{ asset('assets/js/datatables/contract_Items.js') }}"></script>
    <script src="{{ asset('assets/js/global/crud-operations.js') }}"></script>

    <script>
        const quantityInput = document.getElementById('quantity_id_inp');
        const unitPriceInput = document.getElementById('unit_price_id_inp');
        const totalPriceInput = document.getElementById('total_price_id_inp');

        function updateTotalPrice() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const unitPrice = parseFloat(unitPriceInput.value) || 0;
            const total = quantity * unitPrice;

            // لو المستخدم مش كاتب حاجة خالص، خلي الحقل فاضي
            totalPriceInput.value = total > 0 ? total.toFixed(2) : '';
        }

        // كل مرة يغيّر الكمية أو سعر الوحدة، احسب تلقائي
        quantityInput.addEventListener('input', updateTotalPrice);
        unitPriceInput.addEventListener('input', updateTotalPrice);
    </script>
@endpush
