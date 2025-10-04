<?php

namespace App\Repositories\Dashboard\Contracts;

interface AdminRepositoryInterface
{
    public function index($data);
    public function store($data);
    public function update($data, $admin);
    public function destroy($data, $admin);
    public function deleteSelected($data);
    public function restoreSelected($data);
}
