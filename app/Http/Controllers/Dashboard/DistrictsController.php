<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\District;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\DistrictService;
use App\Http\Requests\Dashboard\StoreDistrictsRequest;
use App\Http\Requests\Dashboard\UpdateDistrictsRequest;

class DistrictsController extends Controller
{
    protected $service;

    public function __construct(DistrictService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_districts');
        return $this->service->index($request);
    }

    public function store(StoreDistrictsRequest $request)
    {
        $this->authorize('create_districts');
        $this->service->store($request->validated());
    }
    public function update(UpdateDistrictsRequest $request,  $id)
    {
        $districts=District::find($id);
        $this->authorize('update_districts');
        $this->service->update($request->validated(), $districts);
    }

    public function destroy(Request $request, District $districts)
    {
        $this->authorize('delete_districts');
        $this->service->destroy($request, $districts);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_districts');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_districts');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, District $districts)
    {
        $this->authorize('delete_districts');
        return $this->service->restore($request, $districts);
    }
}
