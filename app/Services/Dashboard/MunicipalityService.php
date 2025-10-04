<?php

namespace App\Services\Dashboard;

use App\Models\City;
use App\Repositories\Dashboard\Contracts\MunicipalityRepositoryInterface;

class MunicipalityService
{
    protected $municipalityRepository;

    public function __construct(MunicipalityRepositoryInterface $municipalityRepository)
    {
        $this->municipalityRepository = $municipalityRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->municipalityRepository->index($data);
            return response()->json($data);
        }
        $cities=City::get();
        return view('dashboard.municipalities.index',compact(['cities']));
    }

    public function store($data)
    {
        return $this->municipalityRepository->store($data);
    }

    public function update($data,$municipality)
    {
        return $this->municipalityRepository->update($data,$municipality);
    }

    public function destroy($data,$municipality)
    {
        return $this->municipalityRepository->destroy($data,$municipality);
    }

    public function deleteSelected($data)
    {
        return $this->municipalityRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->municipalityRepository->restoreSelected($data);
    }

    public function restore($data,$municipality)
    {
        return $this->municipalityRepository->restore($data,$municipality);
    }
}
