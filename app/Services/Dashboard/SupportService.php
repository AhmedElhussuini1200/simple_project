<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\SupportRepositoryInterface;
use App\Traits\webNotificationsTrait;

class SupportService
{
    use webNotificationsTrait;
    protected $supportRepository;

    public function __construct(SupportRepositoryInterface $supportRepository)
    {
        $this->supportRepository = $supportRepository;
    }
    public function index($data)
    {
        if ($data->ajax()) {
            $query = $this->supportRepository->index($data);
            return response()->json($query);
            $this->newSupportNotification();
        }
        return view('dashboard.supports.index');
    }
}
