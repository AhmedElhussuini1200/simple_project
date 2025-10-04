<?php

namespace App\Repositories\Dashboard\Contracts;

interface EarningSummaryRepositoryInterface
{
    public function index($request);
    public function excel($request);
    public function show($transaction);
}
