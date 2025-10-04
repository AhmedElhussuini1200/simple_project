<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\District;
use App\Repositories\Dashboard\Contracts\DistrictRepositoryInterface;

class DistrictRepository implements DistrictRepositoryInterface
{
public function index($data)
{
    return getModelData(
        new District(),
        relations: ['municipalities']
    );
}


    public function store($data)
    {
        return District::create($data);
    }

    public function update($data, $district)
    {
        $district->update($data);
    }

    public function destroy($data, $district)
    {
        if ($data->ajax()) {
            $district->delete();
        }
    }

    public function deleteSelected($data)
    {
        return District::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return District::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $district)
    {
        $district->restore();
    }
}
