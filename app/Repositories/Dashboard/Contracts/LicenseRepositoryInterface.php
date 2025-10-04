<?php

namespace App\Repositories\Dashboard\Contracts;

use App\Models\License;

interface LicenseRepositoryInterface
{
    // define methods
    public function index($data);
    public function store($data);
    public function update($data, $license_type);
    public function destroy($data,  $license_type);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($data, $license_type);
}
