<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\PromoCodeService;
use App\Models\PromoCode;
use App\Http\Requests\Dashboard\storePromoRequest;
use App\Http\Requests\Dashboard\UpdatePromoRequest;
use Symfony\Component\HttpFoundation\Response;

class PromoCodeController extends Controller
{
    protected $service;

    public function __construct(PromoCodeService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of promo codes.
     */
    public function index(Request $request)
    {

        $this->authorize('view_promo_codes');
        return $this->service->index($request);
    }

    /**
     * Show the form for creating a new promo code.
     */
    public function create()
    {

        $this->authorize('create_promo_codes');
        return $this->service->create();
    }

    /**
     * Store a newly created promo code.
     */
    public function store(StorePromoRequest $request)
    {
        $this->authorize('create_promo_codes');
        $this->service->store($request->validated());
        // return response(['created successfully']);
    }




    /**
     * Update the specified promo code.
     */
  public function update(UpdatePromoRequest $request, PromoCode $promo_code)
{
    $this->authorize('update_promo_codes');

    $this->service->update($request->validated(), $promo_code);

    return redirect()->route('dashboard.promo-codes.index');
}


    public function edit(PromoCode $promo_code)
    {

        $this->authorize('update_promo_codes');
        return $this->service->edit($promo_code);
    }

    /**
     * Delete selected promo codes.
     */


    /**
     * Delete a specific promo code.
     */
    public function destroy(Request $request, PromoCode $promo_code)
    {
        $this->authorize('delete_promo_codes');
        return  $this->service->destroy($request, $promo_code);

    }
    public function deleteSelected(Request $request)
    {
        $this->authorize('delete_promo_codes');
        return $this->service->deleteSelected($request);
    }

    /**
     * Restore selected promo codes.
     */
    public function restoreSelected(Request $request)
    {
        $this->authorize('delete_promo_codes');
        return $this->service->restoreSelected($request);
    }

    /**
     * Restore a specific promo code.
     */
    public function restore(Request $request, PromoCode $promocode)
    {
        $this->authorize('delete_promo_codes');
        return $this->service->restore($request, $promocode);
    }
}
