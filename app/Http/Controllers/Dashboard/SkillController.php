<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Skill;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\SkillService;
use App\Http\Requests\Dashboard\StoreSkillRequest;
use App\Http\Requests\Dashboard\UpdateSkillRequest;

class SkillController extends Controller
{
    protected $service;


    public function __construct(SkillService $service)
    {
        $this->service = $service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_skills');
        return $this->service->index($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSkillRequest $request)
    {
        $this->authorize('create_skills');
        return $this->service->store($request->validated());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSkillRequest $request, Skill $skill)
    {
        $this->authorize('update_skills');
        return $this->service->update($request->validated(), $skill);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Skill $skill)
    {
        $this->authorize('delete_skills');
        return $this->service->destroy($request, $skill);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_skills');
        return $this->service->deleteSelected($request);
    }
}