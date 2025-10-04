<?php

namespace App\Repositories\Dashboard\Eloquent;

use Carbon\Carbon;
use App\Models\Transaction;
use App\Repositories\Dashboard\Contracts\EarningSummaryRepositoryInterface;
use Rap2hpoutre\FastExcel\FastExcel;

class EarningSummaryRepository implements EarningSummaryRepositoryInterface
{
    public function index($data)
    {
        $query = Transaction::query()->with(['lastTransactionHistory', 'calculator', 'ownerPromocodeUsage', 'providerPromocodeUsage', 'mission' => fn($query) => $query->withTrashed(), 'userpaid', 'userDelivered']);
        if ($data->search["value"]) {
            $query->where(function ($query) use ($data) {
                $query->whereHas('mission', function ($query) use ($data) {
                    $query->where('description', 'LIKE', "%" . $data->search["value"] . "%");
                })->orWhereHas('userpaid', function ($query) use ($data) {
                    $query->where(\DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$data->search["value"]}%");
                })->orWhereHas('userDelivered', function ($query) use ($data) {
                    $query->where(\DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$data->search["value"]}%");
                });
                // ->orWhere('created_at', 'LIKE', "%" . $data->search["value"] . "%");
            });
        }
        if (!empty($data->columns[10]['search']['value']) && $data->columns[10]['search']['value'] !== 'all') {
            $query->where('is_collected_tax', $data->columns[10]['search']['value']);
        }
        if ($data->columns[14]['search']['value'] != null) {
            // Split the date range string by the '-' delimiter
            $dateRange = explode(' - ', $data->columns[14]['search']['value']);

            // Parse the "from" and "to" dates using Carbon
            $fromDate = $dateRange[0];
            $toDate = $dateRange[1];

            if ($fromDate == $toDate) {
                $query->orderBy('created_at', 'DESC')->whereDate('created_at', Carbon::parse($fromDate)->toDateString());
            } else {
                $query->orderBy('created_at', 'DESC')->whereBetween('created_at', array(Carbon::parse($fromDate)->startOfDay(), Carbon::parse($toDate)->endOfDay()));
            }
        }
        return $query;
    }
    public function excel($request)
    {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        // Load orders
        $query = Transaction::query()->with([
            'lastTransactionHistory',
            'calculator',
            'ownerPromocodeUsage',
            'providerPromocodeUsage',
            'mission' => fn($query) => $query->withTrashed(),
            'userpaid',
            'userDelivered'
        ]);
        if ($fromDate && $toDate) {
            if ($fromDate == $toDate) {
                $query->orderBy('created_at', 'DESC')->whereDate('created_at', Carbon::parse($fromDate)->toDateString());
            } else {
                $query->orderBy('created_at', 'DESC')->whereBetween('created_at', array(Carbon::parse($fromDate)->toDateString(), Carbon::parse($toDate)->toDateString()));
            }
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $transactions = $query->get();
        return (new FastExcel($transactions))->download('earnings-summaries.xlsx', function ($transaction) {
            return [
                __('id') => $transaction->id,
                __("Owner Name") => $transaction?->userpaid?->full_name,
                __("Provider Name") => $transaction?->userDelivered?->full_name,
                __('Owner Commission') => number_format($transaction?->owner_commition, 0, '.', ''),
                __('Provider Commission') => number_format($transaction?->vendor_commition, 0, '.', ''),
                __('Owner PromoCode') => number_format($transaction?->ownerPromocodeUsage?->promocode_value, 0, '.', ''),
                __('Provider PromoCode') => number_format($transaction?->providerPromocodeUsage?->promocode_value, 0, '.', ''),
                __('Provider Due') => number_format($transaction?->vendor_due, 0, '.', ''),
                __('Total') => number_format($transaction?->total_cost, 0, '.', ''),
                __('Is Collected Tax') => $transaction->is_collected_tax ? __("Yes") : __("No"),
                __('Tax') => number_format($transaction->tax, 0, '.', ''),
                __('Mission Tax') => number_format($transaction->calculator?->mission_tax, 0, '.', ''),
                __('Mission Profit') => number_format($transaction->calculator?->mission_profit, 0, '.', ''),
                __('Status') => $transaction->lastTransactionHistory?->transactionStatus?->name ?? '--',
                __('Created at') => $transaction->created_at->format('Y-m-d H:i:s'),
            ];
        });
    }

    public function show($transaction)
    {
        $transaction = Transaction::with([
            'transactionHistories.user',
            'transactionHistories.transactionStatus',
            'calculator',
            'ownerPromocodeUsage',
            'providerPromocodeUsage',
            'mission' => fn($query) => $query->withTrashed(),
            'userpaid',
            'userDelivered',
            'payment'
        ])->find($transaction);
        return $transaction;
    }
}
