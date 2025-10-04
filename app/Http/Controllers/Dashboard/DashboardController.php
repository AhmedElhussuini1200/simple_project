<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardService;

class DashboardController extends Controller
{
    protected $service;

    public function __construct(DashboardService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return $this->service->index($request);
    }
    public function chart(Request $request)
    {
        $usersStatistics = $this->service->getUserStatistics($request);
        return $usersStatistics;
    }
    public function getMostPopularProviders(Request $request)
    {
        $mostPopularProviders = $this->service->getMostPopularProviders($request);
        return $mostPopularProviders;
    }
    public function allMissionsStatus(Request $request)
    {
        $missionsStatus = $this->service->getAllMissionsStatus($request);
        return $missionsStatus;
    }
}
