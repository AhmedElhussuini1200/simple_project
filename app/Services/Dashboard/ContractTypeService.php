<?php

namespace App\Services\Dashboard;

use App\Models\ContractType;
use App\Repositories\Dashboard\Contracts\ContractTypeRepositoryInterface;

class ContractTypeService
{
    protected $contractTypeRepository;

    public function __construct(ContractTypeRepositoryInterface $contractTypeRepository)
    {
        $this->contractTypeRepository = $contractTypeRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->contractTypeRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.contract_types.index');
    }

    public function store($data)
    {
        return $this->contractTypeRepository->store($data);
    }

    public function update($data, ContractType $contractType)
    {
        return $this->contractTypeRepository->update($data, $contractType);
    }

    public function destroy($data, ContractType $contractType)
    {
        return $this->contractTypeRepository->destroy($data, $contractType);
    }

    public function deleteSelected($data)
    {
        return $this->contractTypeRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->contractTypeRepository->restoreSelected($data);
    }

    public function restore($data, ContractType $contractType)
    {
        return $this->contractTypeRepository->restore($data, $contractType);
    }
}
