<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Mission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ArbitrationStoreRequest;
use App\Services\Dashboard\ArbitrationService;
use Illuminate\Http\Request;

class ArbitrationController extends Controller
{
    protected $service;

    public function __construct(ArbitrationService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_arbitrations');
        return $this->service->index($request);
    }
    /**
     * Display the specified resource.
     */
    public function show($mission)
    {
        $this->authorize('show_arbitrations');
        return $this->service->show($mission);
    }

    public function update(ArbitrationStoreRequest $request, $mission)
    {
        $this->authorize('update_arbitrations');
        
        return $this->service->updateStatus($request, $mission);
    }
}
