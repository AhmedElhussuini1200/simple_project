<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\ArbitrationRepositoryInterface;

class ArbitrationService
{
    use \App\Traits\MissionNotificationTrait;
    protected $arbitrationRepository;

    public function __construct(ArbitrationRepositoryInterface $arbitrationRepository)
    {
        $this->arbitrationRepository = $arbitrationRepository;
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $query = $this->arbitrationRepository->index($request);
            $response = [
                "recordsTotal" => $query->count(),
                "recordsFiltered" => $query->count(),
                'data' => $query->get()
            ];
            return response($response);
        }
        return view('dashboard.arbitrations.index');
    }

    public function show($mission)
    {
        $mission = $this->arbitrationRepository->show($mission);
        return view('dashboard.arbitrations.show', compact('mission'));
    }

    public function updateStatus($request, $mission)
    {
        $mission = $this->arbitrationRepository->updateStatus($request, $mission);
        $users = collect([
            $mission->offerAccepted->user,
            $mission->user,
        ]);
        $this->notifyMissionResolved($mission, $users);
        return $mission;
    }
}
