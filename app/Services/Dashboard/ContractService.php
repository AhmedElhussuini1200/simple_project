<?php

namespace App\Services\Dashboard;

use App\Models\Contract;
use App\Repositories\Dashboard\Contracts\ContractRepositoryInterface;

class ContractService
{
    protected $contractRepository;

    public function __construct(ContractRepositoryInterface $contractRepository)
    {
        $this->contractRepository = $contractRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->contractRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.contracts.index');
    }

    public function store($data)
    {
        return $this->contractRepository->store($data);
    }

    public function update($data, $contract)
    {
        return $this->contractRepository->update($data, $contract);
    }

    public function destroy($data, $contract)
    {
        return $this->contractRepository->destroy($data, $contract);
    }

    public function deleteSelected($data)
    {
        return $this->contractRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->contractRepository->restoreSelected($data);
    }

    public function restore($data, $contract)
    {
        return $this->contractRepository->restore($data, $contract);
    }
}
