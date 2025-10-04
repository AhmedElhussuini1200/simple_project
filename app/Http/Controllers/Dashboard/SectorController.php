<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Models\Sector;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\SectorsService ;
use App\Http\Requests\Dashboard\StoreSectorRequest;
use App\Http\Requests\Dashboard\UpdateSectorRequest;

class SectorController extends Controller
{
    protected $service;

    public function __construct(SectorsService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_sectors');
        return $this->service->index($request);
    }

    public function store(StoreSectorRequest $request)
    {
        $this->authorize('create_sectors');
        $this->service->store($request->validated());
    }
    public function update(UpdateSectorRequest $request, Sector $sector)
    {
        $this->authorize('update_sectors');
        $this->service->update($request->validated(), $sector);
    }

    public function destroy(Request $request, Sector $sector)
    {
        $this->authorize('delete_sectors');
        $this->service->destroy($request, $sector);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_sectors');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_sectors');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Sector $sector)
    {
        $this->authorize('delete_sectors');
        return $this->service->restore($request, $sector);
    }
}


