<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\ContractItemRepositoryInterface;
use App\Models\ContarctItem;

class ContractItemRepository implements ContractItemRepositoryInterface
{
    // implement methods
    public function index($data)
    {

        return getModelData(new ContarctItem(),relations: ['contract','unit']);
    }

    public function store($data)
    {
        return ContarctItem::create($data);
    }

    public function update($data, $contractItem)
    {
        $contractItem->update($data);
    }

    public function destroy($data, $contractItem)
    {
        if ($data->ajax()) {
            $contractItem->delete();
        }
    }

    public function deleteSelected($data)
    {
        return ContarctItem::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return ContarctItem::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $contractItem)
    {
        $contractItem->restore();
    }
}
