<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\District;
use App\Models\Neighborhood;
 use App\Repositories\Dashboard\Contracts\NeighborhoodRepositoryInterface;

class NeighborhoodRepository implements NeighborhoodRepositoryInterface
{
public function index($data)
{
    return getModelData(
        new Neighborhood(),
        relations: ['district']
    );
}


    public function store($data)
    {
        return Neighborhood::create($data);
    }

    public function update($data,$neighborhood)
    {
       $neighborhood->update($data);
    }

    public function destroy($data,$neighborhood)
    {
        if ($data->ajax()) {
           $neighborhood->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Neighborhood::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Neighborhood::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data,$neighborhood)
    {
       $neighborhood->restore();
    }
}
