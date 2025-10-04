<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\CategoryRepositoryInterface;
use App\Models\Category;


class CategoryRepository implements CategoryRepositoryInterface
{
    // implement methods
     public function index($request)
    {
        // استبدل getModelData بالمنطق المناسب لجلب البيانات مع DataTables إذا كنت تستخدمه
        return getModelData(new Category());
    }

    public function store($data)
    {
        return Category::create($data);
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
        return Category::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Category::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data,$priority)
    {
        $priority->restore();
        return $priority;
    }
}
