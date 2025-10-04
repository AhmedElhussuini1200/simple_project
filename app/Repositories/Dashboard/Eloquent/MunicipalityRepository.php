<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Municipality;
use App\Repositories\Dashboard\Contracts\MunicipalityRepositoryInterface;

class MunicipalityRepository implements MunicipalityRepositoryInterface
{
public function index($data)
{
    return getModelData(
        new Municipality(),
        relations: ['city']
    );
}


    public function store($data)
    {
        return Municipality::create($data);
    }

    public function update($data, $municipality)
    {
        $municipality->update($data);
    }

    public function destroy($data, $municipality)
    {
        if ($data->ajax()) {
            $municipality->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Municipality::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Municipality::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $municipality)
    {
        $municipality->restore();
    }
}
