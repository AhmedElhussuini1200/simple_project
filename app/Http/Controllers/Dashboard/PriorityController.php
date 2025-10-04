<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\PriorityService;
use App\Models\Priority;
use Illuminate\Http\Request;
use App\Http\Requests\Dashboard\UpdatePiorityRequest;
use App\Http\Requests\Dashboard\StorerPiorityRequest;


class PriorityController extends Controller
{
    protected $service;

    public function __construct(PriorityService $service)
    {
        $this->service = $service;
    }

     public function index(Request $request)
    {
        $this->authorize('view_priorities');
        return $this->service->index($request);
    }

    public function store(StorerPiorityRequest $request)
    {
        $this->authorize('create_priorities');
        return $this->service->store($request->validated());
    }

    public function update(UpdatePiorityRequest $request, Priority $priority)
    {
        $this->authorize('update_priorities');
        return $this->service->update($request->validated(), $priority);
    }

    public function destroy(Request $request, Priority $priority)
    {
        $this->authorize('delete_priorities');
        return $this->service->destroy($request, $priority);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_priorities');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_priorities');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Priority $priority)
    {
        $this->authorize('delete_priorities');
        return $this->service->restore($request, $priority);
    }
}
