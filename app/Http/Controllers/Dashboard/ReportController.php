<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Report;
use Illuminate\Http\Request;
use App\Http\Requests\StoreReport;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReportRequest;
use App\Services\Dashboard\ReportsService;

class ReportController extends Controller
{
    protected $service;

    public function __construct(ReportsService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        $this->authorize('view_reports');
        return $this->service->index($request);
    }

    public function store(StoreReport $request)
    {
        $this->authorize('create_reports');
        return $this->service->storeReport($request->validated());
    }

    public function update(UpdateReportRequest $request, Report $report)
    {
        $this->authorize('update_reports');
        return $this->service->updateReport($request->validated(), $report);
    }
    public function destroy(Request $request, Report $report)
    {
        $this->authorize('delete_reports');
        return $this->service->delete($request, $report);
    }
    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_reports');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_reports');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, Report $report)
    {
        $this->authorize('delete_reports');
        return $this->service->restore($request, $report);
    }
}
