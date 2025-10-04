<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\MunicipalityService;
use App\Http\Requests\Dashboard\StoreMunicipalityRequest;
use App\Http\Requests\Dashboard\UpdateMunicipalityRequest;

class MunicipalitiesController extends Controller
{
    protected $service;

    public function __construct(MunicipalityService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_municipalities');
        return $this->service->index($request);
    }

    public function store(StoreMunicipalityRequest $request)
    {
        $this->authorize('create_municipalities');
        $this->service->store($request->validated());
    }
    public function update(UpdateMunicipalityRequest $request, Municipality $municipality)
    {
        $this->authorize('update_municipalities');
        $this->service->update($request->validated(), $municipality);
    }

    public function destroy(Request $request, Municipality $municipality)
    {
        $this->authorize('delete_municipalities');
        $this->service->destroy($request, $municipality);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_municipalities');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_municipalities');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Municipality $municipality)
    {
        $this->authorize('delete_municipalities');
        return $this->service->restore($request, $municipality);
    }
}
