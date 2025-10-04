<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Role;
use App\Models\Ability;
use App\Repositories\Dashboard\Contracts\RoleRepositoryInterface;

class RoleRepository implements RoleRepositoryInterface
{
    public function index()
    {
        $roles     = Role::withoutGlobalScopes()->with('abilities:id,category,action', 'admins:id')->whereNot('id', 2)->get();
        $abilities = Ability::select('id', 'name', 'category', 'action')->get();
        return [$roles, $abilities];
    }

    public function show($role, $data)
    {
        $role->load('abilities', 'admins:id');
        $abilities = Ability::select('id', 'name', 'category', 'action')->get();
        return [$role, $abilities];
    }

    public function admins($role, $data)
    {
        $role->load('admins:id,name,email,phone,image,created_at');
        $adminsCount = $role->admins->count();
        return [$role, $adminsCount];
    }

    public function store($data)
    {
        $role = Role::create($data);

        $role->abilities()->attach($data['abilities']);
    }

    public function update($data, $role)
    {
        $role->update($data);
        $role->abilities()->sync($data['abilities']);
    }

    public function destroy($id)
    {
        return Role::destroy($id);
    }
}
