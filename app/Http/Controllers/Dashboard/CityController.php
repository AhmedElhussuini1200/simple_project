<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\City;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\CityService;
use App\Http\Requests\Dashboard\StoreCityRequest;
use App\Http\Requests\Dashboard\UpdateCityRequest;

class CityController extends Controller
{
    protected $service;

    public function __construct(CityService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $this->authorize('view_cities');
        return $this->service->index($request);
    }

    public function store(StoreCityRequest $request)
    {
        $this->authorize('create_cities');
        $this->service->store($request->validated());
    }
    public function update(UpdateCityRequest $request, City $city)
    {
        $this->authorize('update_cities');
        $this->service->update($request->validated(), $city);
    }

    public function destroy(Request $request, City $city)
    {
        $this->authorize('delete_cities');
        $this->service->destroy($request, $city);
    }

    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_cities');
        return $this->service->deleteSelected($request);
    }

    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_cities');
        return $this->service->restoreSelected($request);
    }

    public function restore(Request $request, City $city)
    {
        $this->authorize('delete_cities');
        return $this->service->restore($request, $city);
    }
}
