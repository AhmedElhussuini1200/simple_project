<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\UnitService;
use App\Http\Requests\Dashboard\StoreUniteRequest;
use App\Http\Requests\Dashboard\UpdateUniteRequest;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    protected $service;

    public function __construct(UnitService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        $this->authorize('view_unites');
        return $this->service->index($request);
    }

    public function store(StoreUniteRequest $request)
    {
        $this->authorize('create_unites');
        $this->service->store($request->validated());
    }
    public function update(UpdateUniteRequest $request, Unit $unite)
    {
        $this->authorize('update_unites');
        $this->service->update($request->validated(), $unite);
    }

    public function destroy(Request $request, Unit $unite)
    {
        $this->authorize('delete_unites');
        $this->service->destroy($request, $unite);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_unites');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_unites');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Unit $unite)
    {
        $this->authorize('delete_unites');
        return $this->service->restore($request, $unite);
    }
}




