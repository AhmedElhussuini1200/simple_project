<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\Dashboard\EarningSummaryService;

class EarningSummaryController extends Controller
{
    protected $service;

    public function __construct(EarningSummaryService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_transactions');
        return $this->service->index($request);
    }

    public function excel(Request $request)
    {
        $this->authorize('view_transactions');
        return $this->service->excel($request);
    }


    public function show(Request $request,$transaction)
    {
        $this->authorize('show_transactions');

        return $this->service->show($transaction);
    }
}
