<?php

namespace App\Repositories\Dashboard\Contracts;

interface UnitRepositoryInterface
{
    // define methods
    public function index($data);
    public function store($data);
    public function update($data, $unite);
    public function destroy($data, $unite);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $unite);
}
