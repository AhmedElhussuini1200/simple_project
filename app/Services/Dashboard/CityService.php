<?php

namespace App\Services\Dashboard;

use App\Models\City;
use App\Repositories\Dashboard\Contracts\CityRepositoryInterface;

class CityService
{
    protected $cityRepository;

    public function __construct(CityRepositoryInterface $cityRepository)
    {
        $this->cityRepository = $cityRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->cityRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.cities.index');
    }

    public function store($data)
    {
        return $this->cityRepository->store($data);
    }

    public function update($data, $city)
    {
        return $this->cityRepository->update($data, $city);
    }

    public function destroy($data, $city)
    {
        return $this->cityRepository->destroy($data, $city);
    }

    public function deleteSelected($data)
    {
        return $this->cityRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->cityRepository->restoreSelected($data);
    }

    public function restore($data, $city)
    {
        return $this->cityRepository->restore($data, $city);
    }
}
