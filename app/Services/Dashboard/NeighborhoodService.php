<?php

namespace App\Services\Dashboard;

use App\Models\City;
use App\Models\District;
use App\Models\Municipality;
use App\Repositories\Dashboard\Contracts\NeighborhoodRepositoryInterface;

class NeighborhoodService
{
    protected $neighborhoodRepository;

    public function __construct(NeighborhoodRepositoryInterface $neighborhoodRepository)
    {
        $this->neighborhoodRepository = $neighborhoodRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->neighborhoodRepository->index($data);
            return response()->json($data);
        }
        $districts=District::get();
        return view('dashboard.Neighborhoodes.index',compact(['districts']));
    }

    public function store($data)
    {
        return $this->neighborhoodRepository->store($data);
    }

    public function update($data,$neighborhood)
    {
        return $this->neighborhoodRepository->update($data,$neighborhood);
    }

    public function destroy($data,$neighborhood)
    {
        return $this->neighborhoodRepository->destroy($data,$neighborhood);
    }

    public function deleteSelected($data)
    {
        return $this->neighborhoodRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->neighborhoodRepository->restoreSelected($data);
    }

    public function restore($data,$neighborhood)
    {
        return $this->neighborhoodRepository->restore($data,$neighborhood);
    }
}
