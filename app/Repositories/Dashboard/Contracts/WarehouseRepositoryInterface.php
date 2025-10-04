<?php

namespace App\Repositories\Dashboard\Contracts;

interface WarehouseRepositoryInterface
{
    // define methods
      public function index($data);
    public function store($data);
    public function update($data,$warehouse);
    public function destroy($data,$warehouse);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data,$warehouse);
}
