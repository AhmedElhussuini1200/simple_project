<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Field;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\FieldService;
use App\Http\Requests\Dashboard\storeFieldRequest;
use App\Http\Requests\Dashboard\UpdateFieldRequest;


class FieldController extends Controller
{
    protected $service;

    /**
     * Display a listing of the resource.
     */
    public function __construct(FieldService $service)
    {
        $this->service = $service;
    }
    public function index(Request $request)
    {
        $this->authorize('view_fields');
        return $this->service->index($request);
    }


    /**
     * Store a newly created resource in storage.
     */

    public function store(storeFieldRequest $request)
    {

        $this->authorize('create_fields');
        $this->service->store($request->validated());
    }

    /**
     * Display the specified resource.
     */
    public function update(UpdateFieldRequest $request, Field $field)
    {
        $this->authorize('update_fields');
        $this->service->update($request->validated(), $field);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_fields');
        return $this->service->deleteSelected($request);
    }


    public function destroy(Request $request, Field $field)
    {
        $this->authorize('delete_fields');
        $this->service->destroy($request, $field);
    }
    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_fields');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Field $field)
    {
        $this->authorize('delete_fields');
        return $this->service->restore($request, $field);
    }
}
