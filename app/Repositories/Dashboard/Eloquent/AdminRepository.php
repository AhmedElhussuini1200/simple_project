<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Role;
use App\Models\Admin;
use App\Repositories\Dashboard\Contracts\AdminRepositoryInterface;

class AdminRepository implements AdminRepositoryInterface
{
    public function index($data)
    {
        $query = getModelData(new Admin(), andsFilters: [['email', '!=', 'support@webstdy.com']],
         relations: ['roles' => ['id', 'name_ar', 'name_en'], 'company' => ['id', 'name_ar','name_en']]);
        return $query;
    }

    public function store($data)
    {
        $admin = Admin::create($data);

        $admin->roles()->attach($data['roles']);
    }

    public function update($data, $admin)
    {
        $admin->update($data);
        $admin->roles()->sync($data['roles']);
    }

    public function destroy($data, $admin)
    {
        $admin->delete();
    }

    public function deleteSelected($data)
    {
        return Admin::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Admin::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }
}
