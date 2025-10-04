<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\UnitRepositoryInterface;

class UnitService
{
    protected $unitRepository;

    public function __construct(UnitRepositoryInterface $unitRepository)
    {
        $this->unitRepository = $unitRepository;
    }

     public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->unitRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.unites.index');
    }

    public function store($data)
    {
        return $this->unitRepository->store($data);
    }

    public function update($data, $unite)
    {
        return $this->unitRepository->update($data, $unite);
    }

    public function destroy($data, $unite)
    {
        return $this->unitRepository->destroy($data, $unite);
    }

    public function deleteSelected($data)
    {
        return $this->unitRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->unitRepository->restoreSelected($data);
    }

    public function restore($data, $unite)
    {
        return $this->unitRepository->restore($data, $unite);
    }

}
