<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\TransactionRepositoryInterface;

class TransactionService
{
    protected $transactionRepository;

    public function __construct(TransactionRepositoryInterface $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }
}
