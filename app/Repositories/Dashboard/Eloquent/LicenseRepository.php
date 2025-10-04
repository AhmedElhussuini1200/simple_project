<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\License;
use App\Repositories\Dashboard\Contracts\LicenseRepositoryInterface;



class LicenseRepository implements LicenseRepositoryInterface
{
    // implement methods
     public function index($data)
    {
        return getModelData(new License());
    }

    public function store($data)
    {
        return License::create($data);
    }

    public function update($data, $license)
    {
        $license->update($data);
    }

    public function destroy($data, $license_type)
    {
        if ($data->ajax()) {
            $license_type->delete();
        }
    }

    public function deleteSelected($data)
    {
        return License::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return License::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $license_type)
    {
        $license_type->restore();
    }
}
