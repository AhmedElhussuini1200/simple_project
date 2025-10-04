<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Mission;
use App\Models\MissionStatue;
use App\Models\Status;
use App\Repositories\Dashboard\Contracts\ArbitrationRepositoryInterface;

class ArbitrationRepository implements ArbitrationRepositoryInterface
{
    public function index($request)
    {
        $query = Mission::query()->with('user', 'lastStatue.status')->whereHas('lastStatue.status', function ($query) use ($request) {
            $query->where('name_en', 'Under arbitration');
        });
        if ($request->search["value"]) {
            $query->where(function ($query) use ($request) {
                $query
                    ->whereHas('user', function ($query) use ($request) {
                        $query->where(\DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$request->search["value"]}%");
                    })
                    ->orWhere('description', 'LIKE', "%" . $request->search["value"] . "%")
                    ->orWhere('budget', 'LIKE', "%" . $request->search["value"] . "%");
            });
        }
        return $query;
    }

    public function show($mission)
    {
        $mission = Mission::find($mission);
        $locale = app()->getLocale();
        $sep    = $locale === 'ar' ? '، ' : ', ';
        $col    = $locale === 'ar' ? 'name_ar' : 'name_en';
        $mission->load([
            'user',
            'field',
            'specialist',
            'city',
            'attachments',
            'transaction.payment',
            'transaction.ownerPromocodeUsage',
            'transaction.providerPromocodeUsage',
            'transaction.transactionStatus',
            'messages' => function ($q) {
                $q->orderBy('created_at', 'asc');
            },
            'messages.attachments',
            'messages.sender',
            'messages.receiver',
            'offerAccepted.user',
            'lastStatue.status',
            'reports' => function ($q) use ($col, $sep) {
                $q->with('user')->select(
                    'user_id',
                    \DB::raw("GROUP_CONCAT(reports.$col SEPARATOR '$sep') AS names"),
                    \DB::raw('MAX(mission_reports.created_at) AS pivot_created_at'),
                    \DB::raw("GROUP_CONCAT(mission_reports.details) AS details"),

                )->groupBy('user_id');
            },
        ]);
        // dd($mission);
        return $mission;
    }

    public function updateStatus($request, $mission)
    {
        $status = Status::where('name_en', $request->status)->first();
        $mission = Mission::find($mission);
        $mission->statue()->create([
            'status_id' => $status->id,
            'reason' => $request->reason,
            'entitled_id' => $request->status == 'delivered' ?  $mission->user_id_delivered : $mission->user_id_paid,
        ]);
        return $mission;
    }
}
