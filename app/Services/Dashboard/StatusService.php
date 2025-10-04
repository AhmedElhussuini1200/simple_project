<?php

namespace App\Services\Dashboard;

use App\Models\Status;
use App\Repositories\Dashboard\Contracts\StatusRepositoryInterface;

class StatusService
{
    protected $statusRepository;

    public function __construct(StatusRepositoryInterface $statusRepository)
    {
        $this->statusRepository = $statusRepository;
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $data = $this->statusRepository->index($request);
            return response()->json($data);
        }
        return view('dashboard.status.index');
    }

    public function store(array $data)
    {
        return $this->statusRepository->store($data);
    }

    public function update(array $data, Status $status)
    {
        return $this->statusRepository->update($data, $status);
    }

    public function destroy($request, Status $status)
    {
        return $this->statusRepository->destroy($request, $status);
    }

    public function deleteSelected($request)
    {
        return $this->statusRepository->deleteSelected($request);
    }

    public function restoreSelected($request)
    {
        return $this->statusRepository->restoreSelected($request);
    }

    public function restore($request, Status $status)
    {
        return $this->statusRepository->restore($request, $status);
    }
}
