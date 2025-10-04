<?php

namespace App\Repositories\Dashboard\Contracts;

interface PriorityRepositoryInterface
{
    // define methods

     public function index($data);
    public function store($data);
    public function update($data, $priority);
    public function destroy($data, $priority);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $priority);
}
