<?php

namespace App\Repositories\Dashboard\Contracts;

interface MunicipalityRepositoryInterface
{
    public function index($data);
    public function store($data);
    public function update($data,$municipality);
    public function destroy($data,$municipality);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data,$municipality);
}
