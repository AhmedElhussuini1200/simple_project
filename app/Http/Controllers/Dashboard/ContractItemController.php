<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\ContractItemService;
use App\Models\ContarctItem;
use Illuminate\Http\Request;
use App\Http\Requests\Dashboard\StoreContractItemRequest;
use App\Http\Requests\Dashboard\UpdateContractItemRequest;

class ContractItemController extends Controller
{
    protected $service;

    public function __construct(ContractItemService $service)
    {
        $this->service = $service;
    }

     public function index(Request $request)
    {
        $this->authorize('view_contractItems');


             return $this->service->index($request);
    }

    public function store(StoreContractItemRequest $request)
    {
        // dd($request->all());
        $this->authorize('create_contractItems');
        $this->service->store($request->validated());
    }
    public function update(UpdateContractItemRequest $request, ContarctItem $contractItem)
    {
        $this->authorize('update_contractItems');
        $this->service->update($request->validated(), $contractItem);
    }

    public function destroy(Request $request, ContarctItem $contractItem)
    {
        $this->authorize('delete_contractItems');
        $this->service->destroy($request, $contractItem);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_contractItems');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_contractItems');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, ContarctItem $contractItem)
    {
        $this->authorize('delete_contractItems');
        return $this->service->restore($request, $contractItem);
    }


}
