<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\DashboardRepositoryInterface;

class DashboardService
{
    protected $dashboardRepository;

    public function __construct(DashboardRepositoryInterface $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    public function index($request)
    {
        // Logic for the index method if needed
        [
            $currentMonthcountUsers,
            $topCitiesBasedUser,
            $calculatePercentage,
            $trend,
            $topFields,
            $countFields,
            $chartData,
            $totalMissions,
            $calculateMissionDeliveriesPercentage,
            $trendMissionDeliveries,
            $deliveredChartData,
            $deliveredTotalMissions,
            $deliveredCalculateMissionDeliveriesPercentage,
            $deliveredTrendMissionDeliveries,
            $totalOwnerCommission,
            $uniqueUsers,
            $remainingCount,
            $totalProviderCommission,
            $providerUniqueUsers,
            $providerRemainingCount,
            $calculatePercentageStatus,
            $usersTrendStatus,
            $totalUsers,
            $totalUsersAproved,
            $totalUsersNotAproved,
            $approvedPercent,
            $notApprovedPercent,
            $topProviders,
            $mostActiveFields,
            $avgCompletion,
            $activeMissions,
            $activeMissionsBasedStatus,
            $pendingMissions,
            $pendingPercentageMissions
        ] = $this->dashboardRepository->index($request);
        return  view('welcome', compact(
            'currentMonthcountUsers',
            'topCitiesBasedUser',
            'calculatePercentage',
            'trend',
            'topFields',
            'countFields',
            'chartData',
            'totalMissions',
            'calculateMissionDeliveriesPercentage',
            'trendMissionDeliveries',
            'deliveredChartData',
            'deliveredTotalMissions',
            'deliveredCalculateMissionDeliveriesPercentage',
            'deliveredTrendMissionDeliveries',
            'totalOwnerCommission',
            'uniqueUsers',
            'remainingCount',
            'totalProviderCommission',
            'providerUniqueUsers',
            'providerRemainingCount',
            'calculatePercentageStatus',
            'usersTrendStatus',
            'totalUsers',
            'totalUsersAproved',
            'totalUsersNotAproved',
            'approvedPercent',
            'notApprovedPercent',
            'topProviders',
            'mostActiveFields',
            'avgCompletion',
            'activeMissions',
            'activeMissionsBasedStatus',
            'pendingMissions',
            'pendingPercentageMissions'
        ));
    }
    public function getUserStatistics($request)
    {
        if ($request->ajax()) {
            $userStatistics = $this->dashboardRepository->getUserStatistics($request);
            return response()->json($userStatistics);
        }
        return view('welcome');
    }
    public function getMostPopularProviders($request)
    {
        if ($request->ajax()) {
            $mostPopularProviders = $this->dashboardRepository->getMostPopularProviders($request);
            return response()->json($mostPopularProviders);
        }
        return view('welcome');
    }

    public function getAllMissionsStatus($request)
    {
        if ($request->ajax()) {
            $missionsStatus = $this->dashboardRepository->getAllMissionsStatus($request);
            return response()->json($missionsStatus);
        }
        return view('welcome');
    }
}
