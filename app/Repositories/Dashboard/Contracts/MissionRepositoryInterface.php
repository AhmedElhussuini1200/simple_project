<?php

namespace App\Repositories\Dashboard\Contracts;

use Illuminate\Http\Request;
use App\Models\Mission;

interface MissionRepositoryInterface
{
    /* =======================
       ✅ DataTables + Show
       ======================= */
    public function index(Request $request);
    public function show(Mission $mission);

    /* =======================
       ✅ CRUD Operations
       ======================= */
    public function store(array $data);
    public function update(int $missionId, array $data);
    public function destroy($data, Mission $mission);
    public function deleteSelected(array $data);
    public function restoreSelected(array $data);

    /* =======================
       ✅ Extra Lists (for create/edit forms)
       ======================= */
    public function getStatus();
    public function getLicenseTypes();
    public function getMunicipalities();
    public function getPriorities();
    public function getNeighborhoods();
    public function getCategories();
}
