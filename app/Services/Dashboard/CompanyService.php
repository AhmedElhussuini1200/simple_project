<?php

namespace App\Services\Dashboard;

use App\Models\City;
use App\Models\Company;
use App\Repositories\Dashboard\Contracts\CompanyRepositoryInterface;

class CompanyService
{
    protected $companyRepository;

    public function __construct(CompanyRepositoryInterface $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->companyRepository->index($data);
            return response()->json($data);
        }
           $cities=City::get();
        return view('dashboard.companies.index',compact(['cities']));
     }

    public function store($data)
    {
        if (isset($data['stamp'])) {
            $data['stamp'] = uploadImageToDirectory($data['stamp'], 'Stamps');
        }
        return $this->companyRepository->store($data);
    }

    public function update($data,  $company)
    {
         if (isset($data['stamp'])) {
            $data['stamp'] = uploadImageToDirectory($data['stamp'], 'Stamps');
        }
        return $this->companyRepository->update($data,  $company);
    }

    public function destroy($data,  $company)
    {
        return $this->companyRepository->destroy($data,  $company);
    }

    public function deleteSelected($data)
    {
        return $this->companyRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->companyRepository->restoreSelected($data);
    }

    public function restore($data,  $company)
    {
        return $this->companyRepository->restore($data,  $company);
    }
}
