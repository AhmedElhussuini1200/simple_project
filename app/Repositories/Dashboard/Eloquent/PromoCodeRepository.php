<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\PromoCode;
use App\Repositories\Dashboard\Contracts\PromoCodeRepositoryInterface;
use Illuminate\Http\Request;

class PromoCodeRepository implements PromoCodeRepositoryInterface
{
    protected $model;

    public function __construct(PromoCode $model)
    {
        $this->model = $model;
    }

    public function index(Request $request)
    {
        $query = PromoCode::with(['promoCodeType', 'promoApplicableTo']);

        $recordsTotal = $query->count();

        if ($request->has('promo_code_type_id') && in_array($request->promo_code_type_id, ['fixed', 'percentage'])) {
            $type = $request->promo_code_type_id;
            $query->whereHas('promoCodeType', function ($subQuery) use ($type) {
                $subQuery->where('name', $type);
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            switch ($status) {
                case 'available':
                    $query->available();
                    break;
                case 'expired':
                    $query->expired();
                    break;
                case 'inactive':
                    $query->inactive();
                    break;
                case 'notAvailable':
                    $query->Upcoming();
                    break;

                case 'all':

                    break;
            }
        }



        if ($request->has('promo_applicable_to') && in_array($request->promo_applicable_to, ['owner', 'provider', 'All'])) {
            $applicable = $request->promo_applicable_to;
            $query->whereHas('promoApplicableTo', function ($subQuery) use ($applicable) {
                $subQuery->where('name', $applicable);
            });
        }

        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('value', 'like', "%{$search}%")
                    ->orWhere('starts_promo', 'like', "%{$search}%")
                    ->orWhere('expires_at', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $query->count();

        $start  = $request->start ?? 0;
        $length = $request->length ?? 10;


        if ($length > 0) {
            $data = $query->skip($start)->take($length)->get();
        } else {
            $data = $query->get();
        }
        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }


    public function store(array $data)
    {
        return PromoCode::create($data);
    }
    public function edit($id)
    {
        return PromoCode::with(['promoCodeType', 'promoApplicableTo'])->findOrFail($id);
    }

    public function update(array $data, PromoCode $promoCode)
    {
        $promoCode->update($data);
        return $promoCode;
    }
     public function destroy($request, $promo_code)
    {
                if ($request->ajax()) {
                $promo_code->delete();
        }
    }

    public function deleteSelected($data)
    {

        return PromoCode::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return PromoCode::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $promocode)
    {
        return $promocode->restore();
    }
}
