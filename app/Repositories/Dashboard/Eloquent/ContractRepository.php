<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Contract;
use App\Repositories\Dashboard\Contracts\ContractRepositoryInterface;

class ContractRepository implements ContractRepositoryInterface
{
    public function index($data)
    {
        return getModelData(new Contract());
    }

    public function store($data)
    {
        return Contract::create($data);
    }

    public function update($data, $contract)
    {
        $contract->update($data);
    }

    public function destroy($data, $contract)
    {
        if ($data->ajax()) {
            $contract->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Contract::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Contract::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $contract)
    {
        $contract->restore();
    }
}
