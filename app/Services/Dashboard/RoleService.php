<?php

namespace App\Services\Dashboard;

use App\Models\Role;
use App\Repositories\Dashboard\Contracts\RoleRepositoryInterface;

class RoleService
{
    protected $roleRepository;

    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function index()
    {
        [$roles, $abilities] = $this->roleRepository->index();
        return view('dashboard.settings.roles.index', ['roles' => $roles, 'abilities' => $abilities]);
    }
    public function show($role, $data)
    {
        [$role, $abilities] = $this->roleRepository->show($role, $data);
        if (!$data->ajax())
            return view('dashboard.settings.roles.show', ['role' => $role, 'abilities' => $abilities, 'modules' => Role::$modules, 'admins' => $role->admins()->paginate(10)]);
        else
            return response()->json(['name_ar' => $role['name_ar'], 'name_en' => $role['name_en'], 'role_abilities' => $role['abilities']]);
    }

    public function admins($role, $data)
    {
        [$role, $adminsCount] = $this->roleRepository->admins($role, $data);
        $page    = $data['page'] ?? 1;
        $perPage = $data['per_page'] ?? 10;
        return response()->json([
            "recordsTotal" => $adminsCount,
            "recordsFiltered" => $role->admins->count(),
            'data' => $role->admins->skip(($page - 1) * $perPage)->take($perPage)
        ]);
    }

    public function store($data)
    {
        $this->roleRepository->store($data);
    }
    public function update($data, $role)
    {
        abort_if($role->id == 1, 404, __("The authority of the executive director cannot be modified"));
        $this->roleRepository->update($data, $role);
    }
}
