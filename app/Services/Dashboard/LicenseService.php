<?php

namespace App\Services\Dashboard;

use App\Models\License;
use App\Repositories\Dashboard\Contracts\LicenseRepositoryInterface;

class LicenseService
{
    protected $licenseRepository;

    public function __construct(LicenseRepositoryInterface $licenseRepository)
    {
        $this->licenseRepository = $licenseRepository;
    }


     public function index($data)
    {
        if ($data->ajax()) {
        $data = $this->licenseRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.license_types.index');
    }

    public function store($data)
    {
        return $this->licenseRepository->store($data);
    }

    public function update($data, $license)
    {
        // dd($license_type);
        return $this->licenseRepository->update($data, $license);
    }

    public function destroy($data,   $license_type)
    {
        return $this->licenseRepository->destroy($data, $license_type);
    }

    public function deleteSelected($data)
    {
        return $this->licenseRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->licenseRepository->restoreSelected($data);
    }

    public function restore($data, $license_type)
    {
        return $this->licenseRepository->restore($data, $license_type);
    }
}
