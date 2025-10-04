<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\RoleService;
use App\Http\Requests\Dashboard\StoreRoleRequest;
use App\Http\Requests\Dashboard\UpdateRoleRequest;

class RoleController extends Controller
{
    protected $service;

    public function __construct(RoleService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $this->authorize('view_roles');
        return $this->service->index();
    }

    public function show(Role $role, Request $request)
    {
        $this->authorize('show_roles');
        return $this->service->show($role, $request);
    }

    public function admins(Role $role, Request $request)
    {
        return $this->service->admins($role, $request);
    }

    public function store(StoreRoleRequest $request)
    {
        $this->authorize('create_roles');
        return $this->service->store($request->validated());
    }
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $this->authorize('update_roles');
        return $this->service->update($request->validated(), $role);
    }
}
