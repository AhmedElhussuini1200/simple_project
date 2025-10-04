<?php

namespace App\Repositories\Dashboard\Contracts;

interface ArbitrationRepositoryInterface
{
    public function index($request);
    public function show($mission);
    public function updateStatus($request, $mission);
}
