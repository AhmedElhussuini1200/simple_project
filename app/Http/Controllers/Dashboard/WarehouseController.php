<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\WarehouseService;
use Illuminate\Http\Request;
use App\Http\Requests\Dashboard\StoreWarehouseRequest;
use App\Http\Requests\Dashboard\UpdateWarehouseRequest;
use App\Models\Warehouse;


class WarehouseController extends Controller
{
    protected $service;

    public function __construct(WarehouseService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_warehouses');
        return $this->service->index($request);
    }

    public function store(StoreWarehouseRequest $request)
    {
        $this->authorize('create_warehouses');
        $this->service->store($request->validated());
    }
    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse)
    {
        $this->authorize('update_warehouses');
        $this->service->update($request->validated(), $warehouse);
    }

    public function destroy(Request $request, Warehouse $warehouse)
    {
        $this->authorize('delete_warehouses');
        $this->service->destroy($request, $warehouse);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_warehouses');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_warehouses');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Warehouse $warehouse)
    {
        $this->authorize('delete_warehouses');
        return $this->service->restore($request, $warehouse);
    }

}
