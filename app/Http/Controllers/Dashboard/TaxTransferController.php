<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\TaxTransferService;
use App\Http\Requests\Dashboard\StoreTaxTransferRequest;

class TaxTransferController extends Controller
{
    protected $service;

    public function __construct(TaxTransferService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_transactions');
        return $this->service->index($request);
    }

    public function calculateTotal(Request $request)
    {
        $this->authorize('view_transactions');
        return $this->service->calculateTotal($request);
    }

    public function store(StoreTaxTransferRequest $request)
    {
        $this->authorize('create_transactions');
        return $this->service->store($request->validated());
    }
}
