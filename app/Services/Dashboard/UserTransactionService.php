<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\UserTransactionRepositoryInterface;

class UserTransactionService
{
    protected $userTransactionRepository;

    public function __construct(UserTransactionRepositoryInterface $userTransactionRepository)
    {
        $this->userTransactionRepository = $userTransactionRepository;
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $query = $this->userTransactionRepository->index($request);
            $response = [
                "recordsTotal" => $query->count(),
                "recordsFiltered" => $query->count(),
                'data' => $query->get()
            ];
            return response($response);
        }
        $userCollectings = $this->userTransactionRepository->usersCollecting();

        return view('dashboard.users-transactions.index', compact('userCollectings'));
    }

    public function store($request)
    {
        return $this->userTransactionRepository->store($request);
    }

    public function show($transaction)
    {
        $transaction = $this->userTransactionRepository->show($transaction);
        return view('dashboard.users-transactions.show', compact('transaction'));
    }

    public function withdrawalTotal($request)
    {
        return $this->userTransactionRepository->withdrawalTotal($request);
    }
}
