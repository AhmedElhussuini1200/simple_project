<?php

namespace App\Repositories\Dashboard\Contracts;

use Illuminate\Http\Request;

interface SpecialistRepositoryInterface
{
    // define methods
    public function index(Request $request);
    public function store(array $data);
    public function update($request, $Specialist); 
    public function destroy($request, $Specialist);
    public function deleteSelected($request);
    public function restoreSelected($request);
    public function restore($request, $Specialist);
    // public function getAllWithFields();
    public function filterByField($request);

}
