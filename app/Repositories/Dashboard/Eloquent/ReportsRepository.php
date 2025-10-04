<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Report;
use App\Repositories\Dashboard\Contracts\ReportsRepositoryInterface;

class ReportsRepository implements ReportsRepositoryInterface
{

    public function index($data)
    {
        return getModelData(new Report());
    }
    public function updateReport($data, $report)
    {
        return $report->update($data);
    }


    public function storeReport($data)
    {
        return Report::create($data);
    }

    public function delete($data, $report)
    {
        if ($data->ajax()) {
            $report->delete();
        }
    }
    public function deleteSelected($data)
    {
        return Report::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Report::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($report)
    {
        $report->restore();
    }
}
