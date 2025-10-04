<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\LicenseService;
use Illuminate\Http\Request;
use App\Http\Requests\Dashboard\StoreLicenseRequest;
use App\Http\Requests\Dashboard\UpdateLicenseRequest;
use App\Models\License;

class LicenseController extends Controller
{
    protected $service;

    public function __construct(LicenseService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        $this->authorize('view_license_types');
        return $this->service->index($request);
    }

    public function store(StoreLicenseRequest $request)
    {
        $this->authorize('create_license_types');
        $this->service->store($request->validated());
    }
    public function update(UpdateLicenseRequest $request, License $license_type)
    {
        // dd($license_type);
        $this->authorize('update_license_types');
        $this->service->update($request->validated(), $license_type);
    }

    public function destroy(Request $request, License $license_type)
    {

        $this->authorize('delete_license_types');
        $this->service->destroy($request, $license_type);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_license_types');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_license_types');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, License $license_type)
    {
        $this->authorize('delete_license_types');
        return $this->service->restore($request, $license_type);
    }
}
