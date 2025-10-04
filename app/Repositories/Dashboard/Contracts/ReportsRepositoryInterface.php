<?php

namespace App\Repositories\Dashboard\Contracts;

interface ReportsRepositoryInterface
{
    public function index($data);

    public function updateReport($data, $report);

    public function storeReport($data);

    public function delete($data, $report);
    public function deleteSelected($data);
    public function restoreSelected($data);
    public function restore($report);
}
