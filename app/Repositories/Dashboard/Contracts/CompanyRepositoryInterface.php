<?php

namespace App\Repositories\Dashboard\Contracts;

interface CompanyRepositoryInterface
{
    public function index($data);
    public function store($data);
    public function update($data, $company);
    public function destroy($data, $company);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $company);
}
