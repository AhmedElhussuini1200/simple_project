<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\SkillRepositoryInterface;

class SkillService
{
    protected $skillRepository;

    public function __construct(SkillRepositoryInterface $skillRepository)
    {
        $this->skillRepository = $skillRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->skillRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.skills.index');
    }

    public function store($data)
    {
        return $this->skillRepository->store($data);
    }

    public function update($data, $skill)
    {
        return $this->skillRepository->update($data, $skill);
    }

    public function destroy($data, $skill)
    {
        return $this->skillRepository->destroy($data, $skill);
    }

    public function deleteSelected($data)
    {
        return $this->skillRepository->deleteSelected($data);
    }
}
