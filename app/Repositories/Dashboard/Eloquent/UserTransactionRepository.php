<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\User;
use App\Models\UserCollecting;
use App\Models\WithDrawRequest;
use App\Repositories\Dashboard\Contracts\UserTransactionRepositoryInterface;

class UserTransactionRepository implements UserTransactionRepositoryInterface
{

    public function index($data)
    {
        $query = WithDrawRequest::query()->with(['user.wallet', 'bank', 'statusTransaction']);
        if ($data->search["value"]) {
            $query->where(function ($query) use ($data) {
                $query->whereHas('user', function ($query) use ($data) {
                    $query->where(\DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$data->search["value"]}%");
                });
            });
        }
        if (!empty($data->columns[6]['search']['value']) && $data->columns[6]['search']['value'] !== 'all') {
            $query->whereHas('statusTransaction', function ($query) use ($data) {
                $query->where('name_en', 'LIKE', "%" . $data->columns[6]['search']['value'] . "%");
            });
        }

        return $query;
    }
    public function usersCollecting()
    {
        $userCollectings = WithDrawRequest::where('transaction_status_id', 1)->with('user.wallet')->get()->pluck('user');
        return $userCollectings;
    }

    public function store($request)
    {
        try {
            return \DB::transaction(function () use ($request) {
                $withdrawalRequest = WithDrawRequest::where('transaction_status_id', 1)->where('user_id', $request['user_collecting_id'])->first();
                $request['payment_image'] = uploadImageToDirectory($request['image'], "Users-Collectings");
                $request['with_draw_id'] = $withdrawalRequest->id;
                unset($request['image']);
                UserCollecting::create($request);
                $withdrawalRequest->update(['transaction_status_id' => 2]);
                User::find($request['user_collecting_id'])->wallet()->update(['balance' => 0]);
            });
        } catch (\Throwable $th) {
            deleteImageFromDirectory($request['image'], "Users-Collectings");
            return $th->getMessage();
        }
    }

    public function show($transaction)
    {
        $withDrawRequest = WithDrawRequest::with('user.wallet', 'bank', 'statusTransaction', 'UserCollecting')->find($transaction);
        return $withDrawRequest;
    }

    public function withdrawalTotal($request)
    {
        $withdrawalTotal = WithDrawRequest::with('user.wallet')->where('transaction_status_id', 1)->where('user_id', $request->user_id)->first();
        return $withdrawalTotal->user->wallet->balance;
    }
}
