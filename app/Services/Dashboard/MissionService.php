<?php

namespace App\Services\Dashboard;

use Illuminate\Http\Request;
use App\Repositories\Dashboard\Contracts\MissionRepositoryInterface;

class MissionService
{
    protected MissionRepositoryInterface $missionRepository;

    public function __construct(MissionRepositoryInterface $missionRepository)
    {
        $this->missionRepository = $missionRepository;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->missionRepository->index($request);
            $total = $query->count();

            return response([
                "recordsTotal"    => $total,
                "recordsFiltered" => $total,
                "data"            => $query->get(),
            ]);
        }

        return view('dashboard.missions.index', [
            'statuses'   => $this->missionRepository->getStatus(),
            'priorities' => $this->missionRepository->getPriorities(),
        ]);
    }

    public function show($mission)
    {
        return view('dashboard.missions.show', [
            'mission' => $this->missionRepository->show($mission)
        ]);
    }

    public function create()
    {
        return view('dashboard.missions.create', $this->getFormData());
    }

    public function store(array $data)
    {
        $this->missionRepository->store($data);

        return redirect()
            ->route('dashboard.missions.index')
            ->with('success', 'Mission created successfully');
    }

    public function edit($mission)
    {
       return view('dashboard.missions.edit', compact('mission'),[
            'statuses'   => $this->missionRepository->getStatus(),
            'priorities' => $this->missionRepository->getPriorities(),
            'licenseTypes'=>$this->missionRepository->getLicenseTypes(),
            'municipalities'=>$this->missionRepository->getmunicipalities(),
            'neighborhoods'=>$this->missionRepository->getneighborhoods(),
            'categories'=>$this->missionRepository->getcategories(),
            'statuses'=>$this->missionRepository->getstatus(),
        ]);
    }

    public function update($missionId, array $data)
    {
        $this->missionRepository->update($missionId, $data);

        return redirect()
            ->route('dashboard.missions.index')
            ->with('success', 'Mission updated successfully');
    }

    public function toggleComplete($missionId)
    {
        $mission = $this->missionRepository->show($missionId);

        $this->missionRepository->update($missionId, [
            'is_completed' => !$mission->is_completed,
            'completed_at' => $mission->is_completed ? null : now(),
        ]);

        return redirect()
            ->route('dashboard.missions.index')
            ->with('success', 'Mission status updated');
    }

    public function destroy(Request $request, $mission)
    {
        if ($request->ajax()) {
            return $this->missionRepository->destroy($request, $mission);
        }
    }

    public function deleteSelected(array $data)
    {
        $this->missionRepository->deleteSelected($data);

        return response(["selected missions deleted successfully"]);
    }

    public function restoreSelected(array $data)
    {
        $this->missionRepository->restoreSelected($data);

        return response(["selected missions restored successfully"]);
    }

    /* =======================
       🔧 Private Helper Methods
       ======================= */
    private function getFormData(): array
    {
        return [
            'licenseTypes'   => $this->missionRepository->getLicenseTypes(),
            'municipalities' => $this->missionRepository->getMunicipalities(),
            'priorities'     => $this->missionRepository->getPriorities(),
            'neighborhoods'  => $this->missionRepository->getNeighborhoods(),
            'categories'     => $this->missionRepository->getCategories(),
            'statuses'       => $this->missionRepository->getStatus(),
        ];
    }
}
