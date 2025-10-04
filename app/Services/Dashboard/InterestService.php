<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\InterestRepositoryInterface;

class InterestService
{
    protected $interestRepository;

    public function __construct(InterestRepositoryInterface $interestRepository)
    {
        $this->interestRepository = $interestRepository;
    }

    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->interestRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.interests.index');
    }

    public function store($data)
    {
        return $this->interestRepository->store($data);
    }

    public function update($data, $interest)
    {
        return $this->interestRepository->update($data, $interest);
    }

    public function destroy($data, $interest)
    {
        return $this->interestRepository->destroy($data, $interest);
    }

    public function deleteSelected($data)
    {
        return $this->interestRepository->deleteSelected($data);
    }
}
