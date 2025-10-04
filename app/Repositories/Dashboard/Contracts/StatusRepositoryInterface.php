<?php

namespace App\Repositories\Dashboard\Contracts;

interface StatusRepositoryInterface
{
    public function index($data);
    public function store($data);
    public function update($data, $city);
    public function destroy($data, $city);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $city);
}
