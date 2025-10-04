<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\SectorsRepositoryInterface;
use App\Models\Sector;



class SectorsRepository implements SectorsRepositoryInterface
{
    // implement methods
    public function index($data)
{
    return getModelData(
        new Sector(),
        relations: ['neighborhood']
    );
}


    public function store($data)
    {
        return Sector::create($data);
    }

    public function update($data,$sector)
    {
       $sector->update($data);
    }

    public function destroy($data,$sector)
    {
        if ($data->ajax()) {
           $sector->delete();
        }
    }


    public function deleteSelected($data)
    {
        return Sector::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Sector::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data,$sector)
    {
       $sector->restore();
    }
}
