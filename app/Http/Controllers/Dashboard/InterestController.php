<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Interest;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\InterestService;
use App\Http\Requests\Dashboard\StoreInterestRequest;
use App\Http\Requests\Dashboard\UpdateInterestRequest;

class InterestController extends Controller
{
    protected $service;

    public function __construct(InterestService $service)
    {
        $this->service = $service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_interests');
        return $this->service->index($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInterestRequest $request)
    {
        $this->authorize('create_interests');
        return $this->service->store($request->validated());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInterestRequest $request, Interest $interest)
    {
        $this->authorize('update_interests');
        return $this->service->update($request->validated(), $interest);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Interest $interest)
    {
        $this->authorize('delete_interests');
        return $this->service->destroy($request, $interest);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_interests');
        return $this->service->deleteSelected($request);
    }
}
