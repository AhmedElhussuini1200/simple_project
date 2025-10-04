<?php

namespace App\Repositories\Dashboard\Contracts;

interface RoleRepositoryInterface
{
    public function index();
    public function show($role, $data);
    public function admins($role, $data);
    public function store($data);
    public function update($data, $role);
    public function destroy($id);
}
