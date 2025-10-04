<?php

namespace App\Repositories\Dashboard\Contracts;

interface ContractTypeRepositoryInterface
{
    // define methods

     public function index($data);
    public function store($data);
    public function update($data, $fqa);
    public function destroy($data, $fqa);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $fqa);
}
