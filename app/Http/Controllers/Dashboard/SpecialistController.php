<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\SpecialistService;
use App\Http\Requests\Dashboard\storeSpecialistRequest;
use App\Http\Requests\Dashboard\updateSpecialistRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Specialist;

class SpecialistController extends Controller
{
    protected SpecialistService $service;

    public function __construct(SpecialistService $service)
    {
        $this->service = $service;
    }

    /**
     * Display specialists listing
     */
    public function index(Request $request): mixed
    {
        $this->authorize('view_specialists');
        return $this->service->index($request);
    }

    /**
     * Filter specialists by field
     */
    public function filter(Request $request)
    {
        $this->authorize('view_specialists');
        return $this->service-> filterByField( $request);
    }

    /**
     * Store a newly created specialist
     */
    public function store(storeSpecialistRequest $data)
    {
        $this->authorize('create_specialists');
        return  $this->service->store($data->validated());

    }

    /**
     * Update the specified specialist
     */
    public function update(updateSpecialistRequest $request, Specialist $specialist)
    {
        $this->authorize('update_specialists');
       return  $this->service->update($request->validated(), $specialist);


    }

    /**
     * Remove the specified specialist
     */
    public function destroy(Request $request, Specialist $specialist)
    {
        $this->authorize('delete_specialists');
        return  $this->service->destroy($request, $specialist);

    }

    /**
     * Delete multiple specialists
     */
    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_specialists');
        return $this->service->deleteSelected($request);

    }

    /**
     * Restore the specified specialist
     */
    public function restore(Request $request, Specialist $specialist)
    {
        $this->authorize('delete_specialists');
        return $this->service->restore($request, $specialist);

    }

    /**
     * Restore multiple specialists
     */
    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_specialists');
        return $this->service->restoreSelected($request);

    }
}
