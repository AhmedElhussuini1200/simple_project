<?php

namespace App\Repositories\Dashboard\Contracts;

interface CategoryRepositoryInterface
{
    // define methods
     public function index($data);
    public function store($data);
    public function update($data, $catogry);
    public function destroy($data, $catogry);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $catogry);
}
