<?php

namespace App\Services\Dashboard;

use App\Models\City;
use App\Models\Municipality;
use App\Repositories\Dashboard\Contracts\DistrictRepositoryInterface;

class DistrictService
{
    protected $districtRepository;

    public function __construct(DistrictRepositoryInterface $districtRepository)
    {
        $this->districtRepository = $districtRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->districtRepository->index($data);
            return response()->json($data);
        }
        $municipalities=Municipality::get();
        return view('dashboard.districts.index',compact(['municipalities']));
    }

    public function store($data)
    {
        return $this->districtRepository->store($data);
    }

    public function update($data,$district)
    {
        return $this->districtRepository->update($data,$district);
    }

    public function destroy($data,$district)
    {
        return $this->districtRepository->destroy($data,$district);
    }

    public function deleteSelected($data)
    {
        return $this->districtRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->districtRepository->restoreSelected($data);
    }

    public function restore($data,$district)
    {
        return $this->districtRepository->restore($data,$district);
    }
}
