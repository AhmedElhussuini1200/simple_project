<?php

namespace App\Repositories\Dashboard\Contracts;

interface ContractItemRepositoryInterface
{
    // define methods
    public function index($data);
    public function store($data);
    public function update($data, $contractItem);
    public function destroy($data, $contractItem);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $contractItem);
}
