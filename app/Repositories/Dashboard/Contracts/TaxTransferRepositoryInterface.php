<?php

namespace App\Repositories\Dashboard\Contracts;

interface TaxTransferRepositoryInterface
{
    public function index($request);
    public function calculateTotal($request);
    public function store($request);
}
