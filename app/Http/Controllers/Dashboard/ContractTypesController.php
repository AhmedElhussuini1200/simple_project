<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContractType;
use App\Services\Dashboard\ContractTypeService;
use App\Http\Requests\Dashboard\StoreContractTypeRequest;
use App\Http\Requests\Dashboard\UpdateContractTypeRequest;

class ContractTypesController extends Controller
{
    protected $service;

    public function __construct(ContractTypeService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_contract_types');
        return $this->service->index($request);
    }

    public function store(StoreContractTypeRequest $request)
    {
        $this->authorize('create_contract_types');
        return $this->service->store($request->validated());
    }

    public function update(UpdateContractTypeRequest $request, ContractType $contractType)
    {
        $this->authorize('update_contract_types');
        return $this->service->update($request->validated(), $contractType);
    }

    public function destroy(Request $request, ContractType $contractType)
    {
        $this->authorize('delete_contract_types');
        return $this->service->destroy($request, $contractType);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_contract_types');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_contract_types');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, ContractType $contractType)
    {
        $this->authorize('delete_contract_types');
        return $this->service->restore($request, $contractType);
    }
}
