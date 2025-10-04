<?php

namespace App\Repositories\Dashboard\Contracts;

use App\Models\PromoCode;
use Illuminate\Http\Request;

interface PromoCodeRepositoryInterface
{
    /**
     * Get filtered promo codes query
     */
    public function index(Request $request);

    /**
     * Create new promo code
     */
    public function store(array $data);

    /**
     * Update existing promo code
     */
    public function update(array $data, PromoCode $promoCode);

    /**
     * Delete promo code
     */
    public function edit(PromoCode $promoCode);

    public function destroy(Request $request,PromoCode $promoCode);

    /**
     * Delete multiple promo codes
     */
    public function deleteSelected($request);

    /**
     * Restore multiple deleted promo codes
     */
    public function restoreSelected($request);

    /**
     * Restore deleted promo code
     */
    public function restore($request, $promoCode);
}
    // public function destroy($request, $Specialist);
    // public function deleteSelected($request);
    // public function restoreSelected($request);
    // public function restore($request, $Specialist);
