<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\CompanyService;
use App\Http\Requests\Dashboard\StoreCompanyRequest;
use App\Http\Requests\Dashboard\UpdateCompanyRequest;

class CompaniesController extends Controller
{
    protected $service;

    public function __construct(CompanyService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_companies');
        return $this->service->index($request);
    }

    public function store(StoreCompanyRequest $request)
    {
        $this->authorize('create_companies');
        $this->service->store($request->validated());
    }
    public function update(UpdateCompanyRequest $request, Company  $company)
    {
        $this->authorize('update_companies');
        $this->service->update($request->validated(),  $company);
    }

    public function destroy(Request $request, Company  $company)
    {
        $this->authorize('delete_companies');
        $this->service->destroy($request,  $company);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_companies');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_companies');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Company  $company)
    {
        $this->authorize('delete_companies');
        return $this->service->restore($request,  $company);
    }
}
