<?php
namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\WarehouseRepositoryInterface;
use App\Models\Warehouse;

class WarehouseRepository implements WarehouseRepositoryInterface
{
    // implement methods
    public function index($data)
{
    return getModelData(
        new Warehouse(),relations: ['city','district','municipality','manager']);
}

 public function store($data)
    {
        return Warehouse::create($data);
    }

      public function update($data,$warehouse)
    {
       $warehouse->update($data);
    }

    public function destroy($data,$warehouse)
    {
        if ($data->ajax()) {
           $warehouse->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Warehouse::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Warehouse::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data,$warehouse)
    {
       $warehouse->restore();
    }
}
