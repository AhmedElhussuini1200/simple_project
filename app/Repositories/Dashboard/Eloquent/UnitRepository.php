<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\UnitRepositoryInterface;
use App\Models\Unit;

class UnitRepository implements UnitRepositoryInterface
{
    // implement methods

     public function index($data)
    {
        return getModelData(new Unit());
    }

    public function store($data)
    {
        return Unit::create($data);
    }

    public function update($data, $unite)
    {
        $unite->update($data);
    }

    public function destroy($data, $unite)
    {
        if ($data->ajax()) {
            $unite->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Unit::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Unit::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $unite)
    {
        $unite->restore();
    }
}
