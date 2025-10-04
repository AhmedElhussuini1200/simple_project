<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\EarningSummaryRepositoryInterface;

class EarningSummaryService
{
    protected $earningSummaryRepository;

    public function __construct(EarningSummaryRepositoryInterface $earningSummaryRepository)
    {
        $this->earningSummaryRepository = $earningSummaryRepository;
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $query = $this->earningSummaryRepository->index($request);
            $response = [
                "recordsTotal" => $query->count(),
                "recordsFiltered" => $query->count(),
                'data' => $query->get()
            ];
            return response($response);
        }
        return view('dashboard.earnings-summaries.index');
    }

    public function excel($request)
    {
        return $this->earningSummaryRepository->excel($request);
    }

    public function show($transaction)
    {
        $transaction = $this->earningSummaryRepository->show($transaction);
        return view('dashboard.earnings-summaries.show', compact('transaction'));
    }
}
