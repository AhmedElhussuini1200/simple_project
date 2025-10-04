<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\City;
use App\Models\Status;
use App\Repositories\Dashboard\Contracts\StatusRepositoryInterface;

class StatusRepository implements StatusRepositoryInterface
{
     public function index($request)
    {
        // استبدل getModelData بالمنطق المناسب لجلب البيانات مع DataTables إذا كنت تستخدمه
        return getModelData(new Status());
    }

    public function store($data)
    {
        return Status::create($data);
    }

    public function update($data, $status)
    {
        $status->update($data);
        return $status;
    }

    public function destroy($data,  $status)
    {
        if ($data->ajax()) {
            $status->delete();
        }
    }

    public function deleteSelected($data)
    {
        return Status::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Status::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data,$status)
    {
        $status->restore();
        return $status;
    }


}
