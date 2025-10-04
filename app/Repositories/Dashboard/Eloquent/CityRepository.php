<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\City;
use App\Repositories\Dashboard\Contracts\CityRepositoryInterface;

class CityRepository implements CityRepositoryInterface
{
    public function index($data)
    {
        return getModelData(new City());
    }

    public function store($data)
    {
        return City::create($data);
    }

    public function update($data, $city)
    {
        $city->update($data);
    }

    public function destroy($data, $city)
    {
        if ($data->ajax()) {
            $city->delete();
        }
    }

    public function deleteSelected($data)
    {
        return City::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return City::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $city)
    {
        $city->restore();
    }
}
