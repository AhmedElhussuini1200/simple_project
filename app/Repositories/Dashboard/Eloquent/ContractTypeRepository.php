<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\ContractType;
 use App\Repositories\Dashboard\Contracts\ContractTypeRepositoryInterface;

class ContractTypeRepository implements ContractTypeRepositoryInterface
{
    public function index($data)
    {
        return getModelData(new ContractType());
    }

    public function store($data)
    {
        return ContractType::create($data);
    }

    public function update($data, $contractType)
    {
        $contractType->update($data);
    }

    public function destroy($data, $contractType)
    {
        if ($data->ajax()) {
            $contractType->delete();
        }
    }

    public function deleteSelected($data)
    {
        return ContractType::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return ContractType::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $contractType)
    {
        $contractType->restore();
    }
}
