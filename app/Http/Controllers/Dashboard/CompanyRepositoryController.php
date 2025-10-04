<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\CompanyRepositoryService;

class CompanyRepositoryController extends Controller
{
    protected $service;

    public function __construct(CompanyRepositoryService $service)
    {
        $this->service = $service;
    }
}
