<?php

namespace App\Repositories\Dashboard\Contracts;

interface FieldRepositoryInterface
{
    // define methods
    public function index($data);
    public function store($data);
    public function update($data, $field);
    public function destroy($data, $field);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $field);
}
