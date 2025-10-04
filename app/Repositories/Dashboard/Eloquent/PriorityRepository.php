<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\PriorityRepositoryInterface;
use App\Models\Priority;

class PriorityRepository implements PriorityRepositoryInterface
{
    // implement methods

    public function index($request)
    {
        // استبدل getModelData بالمنطق المناسب لجلب البيانات مع DataTables إذا كنت تستخدمه
        return getModelData(new Priority());
    }

    public function store($data)
    {
        return Priority::create($data);
    }

    public function update($data, $priority)
    {
        $priority->update($data);
        return $priority;
    }

    public function destroy($data,  $priority)
    {
        if ($data->ajax()) {
            $priority->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Priority::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Priority::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data,$priority)
    {
        $priority->restore();
        return $priority;
    }
}
