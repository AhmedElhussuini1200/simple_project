<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contract;
use App\Services\Dashboard\ContractService;
use App\Http\Requests\Dashboard\StoreContractRequest;
use App\Http\Requests\Dashboard\UpdateContractRequest;

class ContractController extends Controller
{
    protected $service;

    public function __construct(ContractService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_contracts');
        return $this->service->index($request);
    }

    public function store(StoreContractRequest $request)
    {
        $this->authorize('create_contracts');
        return $this->service->store($request->validated());
    }

    public function update(UpdateContractRequest $request, Contract $contract)
    {
        $this->authorize('update_contracts');
        return $this->service->update($request->validated(), $contract);
    }

    public function destroy(Request $request, Contract $contract)
    {
        $this->authorize('delete_contracts');
        return $this->service->destroy($request, $contract);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_contracts');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_contracts');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Contract $contract)
    {
        $this->authorize('delete_contracts');
        return $this->service->restore($request, $contract);
    }
}
