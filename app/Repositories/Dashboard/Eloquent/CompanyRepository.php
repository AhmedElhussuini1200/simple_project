<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\City;
use App\Models\Company;
use App\Repositories\Dashboard\Contracts\CompanyRepositoryInterface;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function index($data)
    {
        return getModelData(new Company(),relations: ['city']
);
    }

    public function store($data)
    {
        return Company::create($data);
    }

    public function update($data, $company)
    {
        $company->update($data);
    }

    public function destroy($data, $company)
    {
        if ($data->ajax()) {
            $company->delete();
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

    public function restore($data, $company)
    {
        $company->restore();
    }
}
