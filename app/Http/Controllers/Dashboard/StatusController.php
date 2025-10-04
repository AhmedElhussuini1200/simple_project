<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Status;
use App\Services\Dashboard\StatusService;
use App\Http\Requests\Dashboard\StoreStatusRequest;
use App\Http\Requests\Dashboard\UpdateStatusRequest;

class StatusController extends Controller
{
    protected $service;

    public function __construct(StatusService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_status');
        return $this->service->index($request);
    }

    public function store(StoreStatusRequest $request)
    {
        $this->authorize('create_status');
        return $this->service->store($request->validated());
    }

    public function update(UpdateStatusRequest $request, Status $status)
    {
        $this->authorize('update_status');
        return $this->service->update($request->validated(), $status);
    }

    public function destroy(Request $request, Status $status)
    {
        $this->authorize('delete_status');
        return $this->service->destroy($request, $status);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_status');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_status');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Status $status)
    {
        $this->authorize('delete_status');
        return $this->service->restore($request, $status);
    }
}
