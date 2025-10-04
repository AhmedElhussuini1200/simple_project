<?php

namespace App\Services\Dashboard;

use App\Models\Report;
use App\Repositories\Dashboard\Contracts\ReportsRepositoryInterface;

class ReportsService
{
    protected $reportsRepository;

    public function __construct(ReportsRepositoryInterface $reportsRepository)
    {
        $this->reportsRepository = $reportsRepository;
    }

    public function index($data)
    {

        if ($data->ajax()) {
            $data = $this->reportsRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.missionReport.index');
    }
    public function storeReport($data)
    {
        return $this->reportsRepository->storeReport($data);
    }

    public function updateReport($data, $report)
    {
        return $this->reportsRepository->updateReport($data, $report);
    }
    public function delete($data, $report)
    {
        return $this->reportsRepository->delete($data, $report);
    }

    public function deleteSelected($data)
    {
        return $this->reportsRepository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->reportsRepository->restoreSelected($data);
    }

    public function restore($data, $report)
    {
        return $this->reportsRepository->restore($report);
    }
}
