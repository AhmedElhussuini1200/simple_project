<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreMissionRequest;
use App\Http\Requests\Dashboard\UpdateMissionRequest;
use App\Models\Mission;
use App\Services\Dashboard\MissionService;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    protected MissionService $service;

    public function __construct(MissionService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_missions');
        return $this->service->index($request);
    }

    public function show(Mission $mission)
    {

        $this->authorize('show_missions');

        return $this->service->show($mission);
    }

    public function create()
    {
        $this->authorize('create_missions');
        return $this->service->create();
    }

    public function store(StoreMissionRequest $request)
    {
        $this->authorize('create_missions');
        return $this->service->store($request->validated());
    }

    public function edit(Mission $mission)
    {
        $this->authorize('update_missions');
        return $this->service->edit($mission);
    }

    public function update(UpdateMissionRequest $request, Mission $mission)
    {
        $this->authorize('update_missions');
        return $this->service->update($mission->id, $request->validated());
    }

    public function destroy(Request $request, Mission $mission)
    {
        $this->authorize('delete_missions');
        return $this->service->destroy($request, $mission);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_missions');
        return $this->service->deleteSelected($request->all());
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_missions');
        return $this->service->restoreSelected($request->all());
    }
}
