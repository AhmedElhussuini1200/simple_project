<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\PriorityRepositoryInterface;
use App\Models\Priority;

class PriorityService
{
    protected $priorityRepository;

    public function __construct(PriorityRepositoryInterface $priorityRepository)
    {
        $this->priorityRepository = $priorityRepository;
    }

     public function index($request)
    {
        if ($request->ajax()) {
            $data = $this->priorityRepository->index($request);
            return response()->json($data);
        }
        return view('dashboard.priorities.index');
    }

    public function store(array $data)
    {
        return $this->priorityRepository->store($data);
    }

    public function update(array $data, Priority $priority)
    {
        return $this->priorityRepository->update($data, $priority);
    }

    public function destroy($request, Priority $priority)
    {
        return $this->priorityRepository->destroy($request, $priority);
    }

    public function deleteSelected($request)
    {
        return $this->priorityRepository->deleteSelected($request);
    }

    public function restoreSelected($request)
    {
        return $this->priorityRepository->restoreSelected($request);
    }

    public function restore($request, Priority $priority)
    {
        return $this->priorityRepository->restore($request, $priority);
    }
}
