<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\ContractItemRepositoryInterface;
use App\Models\ContractItem;
use App\Models\Contract;
use App\Models\Unit;


class ContractItemService
{
    protected $contractItemRepository;

    public function __construct(ContractItemRepositoryInterface $contractItemRepository)
    {
        $this->contractItemRepository = $contractItemRepository;
    }

    public function index($data)
    {


        if ($data->ajax()) {
            $data = $this->contractItemRepository->index($data);
             return response()->json($data);
        }

        $units=Unit::get();
        $contracts=Contract::get();

        // dd($data);
        return view('dashboard.contractItems.index',compact(['units','contracts']));
    }

    public function store($data)
    {


        // احسب total_price
        $data['total_price'] = $data['quantity'] * $data['unit_price'];

        // ابعتها للريبو
        return $this->contractItemRepository->store($data);
    }


    public function update($data, $contractItem)
    {
        $validatedData = $data->validated();

        $validatedData['total_price'] = $validatedData['quantity'] * $validatedData['unit_price'];

        return $this->contractItemRepository->update($validatedData, $contractItem);
    }


    public function destroy($data, $contractItem)
    {
        return $this->contractItemRepository->destroy($data, $contractItem);
    }

    public function deleteSelected($data)
    {
        return $this->contractItemRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->contractItemRepository->restoreSelected($data);
    }

    public function restore($data, $contractItem)
    {
        return $this->contractItemRepository->restore($data, $contractItem);
    }
}
