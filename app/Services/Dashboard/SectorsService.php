<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\SectorsRepositoryInterface;
use App\Models\Neighborhood;
use App\Models\Sector;

class SectorsService
{
    protected $sectorsRepository;

    public function __construct(SectorsRepositoryInterface $sectorsRepository)
    {
        $this->sectorsRepository = $sectorsRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->sectorsRepository->index($data);
            return response()->json($data);
        }
        $neighborhoods = Neighborhood::all();
        return view('dashboard.sectors.index', compact('neighborhoods'));
    }

    public function store($data)
    {
        return $this->sectorsRepository->store($data);
    }

 
    public function update($data, $sector)
    {
        // $sector = Sector::findOrFail($sector);
        return $this->sectorsRepository->update($data, $sector);
    }

    public function destroy($data, $sector)
    {
        return $this->sectorsRepository->destroy($data, $sector);
    }

    public function deleteSelected($data)
    {
        return $this->sectorsRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->sectorsRepository->restoreSelected($data);
    }

    public function restore($data, $sector)
    {
        return $this->sectorsRepository->restore($data, $sector);
    }


}
