<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\TaxTransferRepositoryInterface;

class TaxTransferService
{
    protected $taxTransferRepository;

    public function __construct(TaxTransferRepositoryInterface $taxTransferRepository)
    {
        $this->taxTransferRepository = $taxTransferRepository;
    }
    public function index($request)
    {
        if ($request->ajax()) {
            $query = $this->taxTransferRepository->index($request);
            $response = [
                "recordsTotal" => $query->count(),
                "recordsFiltered" => $query->count(),
                'data' => $query->get()
            ];
            return response($response);
        }
        return view('dashboard.tax-transfers.index');
    }

    public function calculateTotal($request)
    {
        $total = $this->taxTransferRepository->calculateTotal($request);
        return $total;
    }

    public function store($request)
    {
        return $this->taxTransferRepository->store($request);
    }
}
