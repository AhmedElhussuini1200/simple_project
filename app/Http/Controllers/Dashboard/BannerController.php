<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\BannerService;
use App\Http\Requests\Dashboard\StoreBannerRequest;
use App\Http\Requests\Dashboard\UpdateBannerRequest;

class BannerController extends Controller
{

    protected $service;

    public function __construct(BannerService $service)
    {
        $this->service = $service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_banners');
        return $this->service->index($request);
    }

    public function updateSort(Request $request)
    {
        $this->authorize('update_banners');
        return $this->service->updateSort($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $document)
    {
        $this->authorize('view_banners');
        return $this->service->show($document);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBannerRequest $request)
    {
        $this->authorize('create_banners');
        $this->service->store($request->validated());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBannerRequest $request, Banner $banner)
    {
        $this->authorize('update_banners');
        return $this->service->update($request->validated(), $banner);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        $this->authorize('delete_cities');
        return $this->service->destroy($banner);
    }

    public function toggleVisibility(Banner $banner)
    {
        $this->authorize('update_banners');
        $banner->update(['hidden_flag' => $banner->hidden_flag == 0 ? 1 : 0]);
        return response()->json(['message' => __('Banner visibility updated successfully.')]);
    }
}
