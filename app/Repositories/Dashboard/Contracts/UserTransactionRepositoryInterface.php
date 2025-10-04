<?php

namespace App\Repositories\Dashboard\Contracts;

interface UserTransactionRepositoryInterface
{
    public function index($request);
    public function usersCollecting();
    public function show($transaction);
    public function store($request);
    public function withdrawalTotal($request);
}
