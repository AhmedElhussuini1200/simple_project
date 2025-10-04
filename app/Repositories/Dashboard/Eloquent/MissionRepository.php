<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\{
    Mission,
    Status,
    License,
    Category,
    Priority,
    Municipality,
    Neighborhood
};
use Illuminate\Http\Request;
use App\Repositories\Dashboard\Contracts\MissionRepositoryInterface;

class MissionRepository implements MissionRepositoryInterface
{
public function index($request)
{
    $query = Mission::query()->with(['status', 'priority']);

    // ✅ البحث العام
    if (!empty($request->search['value'])) {
        $search = $request->search['value'];
        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('customer_name', 'LIKE', "%{$search}%")
              ->orWhere('customer_phone', 'LIKE', "%{$search}%");
        });
    }

    // ✅ فلترة بالحالة
    if (!empty($request->statusFilter)) {
        $query->where('statue_id', $request->statusFilter);
    }

    // ✅ فلترة بالأولوية
    if (!empty($request->priorityFilter)) {
        $query->where('priority_id', $request->priorityFilter);
    }

    return $query;
}


    public function show($mission)
    {
        return $mission;
    }

    /* =======================
       ✅ CRUD Operations
       ======================= */
    public function store(array $data)
    {
        return Mission::create($data);
    }

    public function update($missionId, array $data)
    {
        $mission = Mission::findOrFail($missionId);
        $mission->update($data);
        return $mission;
    }

    public function destroy($data, $mission)
    {
        return $mission->delete();
    }

    public function deleteSelected(array $data)
    {
        return Mission::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected(array $data)
    {
        return Mission::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    /* =======================
       ✅ Extra Lists (for create/edit forms)
       ======================= */
    public function getStatus()
    {
        return Status::all();
    }

    public function getLicenseTypes()
    {
        return License::all();
    }

    public function getMunicipalities()
    {
        return Municipality::all();
    }

    public function getPriorities()
    {
        return Priority::all();
    }

    public function getNeighborhoods()
    {
        return Neighborhood::all();
    }

    public function getCategories()
    {
        return Category::all();
    }
}
