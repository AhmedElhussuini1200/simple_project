<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\WarehouseRepositoryInterface;
use App\Models\Warehouse;
use App\Models\Admin;
use App\Models\City;
use App\Models\District;
use App\Models\Municipality;


class WarehouseService
{
    protected $warehouseRepository;

    public function __construct(WarehouseRepositoryInterface $warehouseRepository)
    {
        $this->warehouseRepository = $warehouseRepository;
    }

    public function index($data)
    {
        // dd("welcome to warehouse services");

        if ($data->ajax()) {
            $data = $this->warehouseRepository->index($data);
            return response()->json($data);
        }
        $warehouses = Warehouse::get();
        $managers = Admin::get();
        $cities = City::get();
        $districts = District::get();
        $municipalities = Municipality::get();


        return view('dashboard.warehouses.index', compact(['warehouses','managers','cities','districts','municipalities']));
    }


    public function store($data)
    {
        // dd("welcome to warehouse store");
        return $this->warehouseRepository->store($data);
    }

    public function update($data,$warehouse)
    {
        return $this->warehouseRepository->update($data,$warehouse);
    }

    public function destroy($data,$warehouse)
    {
        return $this->warehouseRepository->destroy($data,$warehouse);
    }

    public function deleteSelected($data)
    {
        return $this->warehouseRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->warehouseRepository->restoreSelected($data);
    }

    public function restore($data,$warehouse)
    {
        return $this->warehouseRepository->restore($data,$warehouse);
    }
}
