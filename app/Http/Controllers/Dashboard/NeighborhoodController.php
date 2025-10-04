<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Neighborhood;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\NeighborhoodService;
use App\Http\Requests\Dashboard\StoreNeighborhoodRequest;
use App\Http\Requests\Dashboard\UpdateNeighborhoodRequest;

class NeighborhoodController extends Controller
{
    protected $service;

    public function __construct(NeighborhoodService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_neighborhood');
        return $this->service->index($request);
    }

    public function store(StoreNeighborhoodRequest $request)
    {
        $this->authorize('create_neighborhood');
        $this->service->store($request->validated());
    }
    public function update(UpdateNeighborhoodRequest $request, Neighborhood $neighborhood)
    {
        $this->authorize('update_neighborhood');
        $this->service->update($request->validated(), $neighborhood);
    }

    public function destroy(Request $request, Neighborhood $neighborhood)
    {
        $this->authorize('delete_neighborhood');
        $this->service->destroy($request, $neighborhood);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_neighborhood');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_neighborhood');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Neighborhood $neighborhood)
    {
        $this->authorize('delete_neighborhood');
        return $this->service->restore($request, $neighborhood);
    }
}
