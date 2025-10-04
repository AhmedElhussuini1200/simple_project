<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\PromoCodeRepositoryInterface;
use App\Models\PromoCodeType;
use App\Models\PromoApplicable;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeService
{
    protected $repository;

    public function __construct(PromoCodeRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request)
    {
        if ($request->ajax()) {
            return $this->repository->index($request);
        }

        $promocodes = PromoCode::with(['promoCodeType', 'promoApplicableTo'])->get();

        return view('dashboard.promo-codes.index', compact('promocodes'));
    }

    public function create()
    {
        $promoCodeTypes = PromoCodeType::all();
        $applies = PromoApplicable::all();

        return view('dashboard.promo-codes.create', compact('promoCodeTypes', 'applies'));
    }

    public function edit(PromoCode $promo_code)
    {

        $promoCodeTypes = PromoCodeType::all();
        $applies = PromoApplicable::all();

        return view('dashboard.promo-codes.edit', compact('promo_code', 'promoCodeTypes', 'applies'));
    }

    public function store(array $data)
    {

        // إذا نوع الخصم ثابت ولم يتم إدخال قيمة، اجعل القيمة 0
        if ($data['promo_code_type_id'] == 1) {
            $data['value'] = $data['value'] ?? 0;
        }

        // $promoCode = $this->repository->store($data);

        return $this->repository->store($data);
    }

    public function update(array $data, PromoCode $promo_code)
    {

        return $this->repository->update($data, $promo_code);
    }

    public function destroy($data, $promocode)
    {
        $this->repository->destroy($data, $promocode);
    }

    public function deleteSelected($data)
    {
        return $this->repository->deleteSelected($data);
    }

    public function restoreSelected($data)
    {
        return $this->repository->restoreSelected($data);
    }

    public function restore($request, $promoCode)
    {
        $this->repository->restore($request, $promoCode);

        return [
            'redirect_url' => route('dashboard.promo-codes.index')
        ];
    }
}
