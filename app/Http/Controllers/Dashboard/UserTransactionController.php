<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\UserTransactionService;
use App\Http\Requests\Dashboard\StoreUserTransactionRequest;

class UserTransactionController extends Controller
{
    protected $service;

    public function __construct(UserTransactionService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_transactions');
        return $this->service->index($request);
    }

    public function store(StoreUserTransactionRequest $request)
    {
        $this->authorize('create_transactions');
        return $this->service->store($request->validated());
    }


    public function show(Request $request, $transaction)
    {
        $this->authorize('show_transactions');

        return $this->service->show($transaction);
    }

    public function withdrawalTotal(Request $request)
    {
        $this->authorize('view_transactions');
        return $this->service->withdrawalTotal($request);
    }
}
