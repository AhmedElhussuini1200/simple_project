<?php

namespace App\Repositories\Dashboard\Eloquent;

use Carbon\Carbon;
use App\Models\Calculator;
use App\Models\TaxCollecting;
use App\Models\Transaction;
use App\Repositories\Dashboard\Contracts\TaxTransferRepositoryInterface;

class TaxTransferRepository implements TaxTransferRepositoryInterface
{
    public function index($data)
    {
        $query = TaxCollecting::query();
        return $query;
    }

    public function calculateTotal($request)
    {
        $selectedDate = $request->from_to_date;
        // Split the date range string by the '-' delimiter
        $dateRange = explode(' - ', $selectedDate);

        if ($dateRange[0] == "") {
            // Parse the "from" and "to" dates using Carbon
            $fromDate = null;
            $toDate   = null;
        } else {
            // Parse the "from" and "to" dates using Carbon
            $fromDate = $dateRange[0];
            $toDate   = $dateRange[1];
        }
        $query = Transaction::query()->with('calculator')->where('is_collected_tax', 0);
        if ($fromDate == $toDate) {
            $query->whereDate('created_at', Carbon::parse($fromDate)->toDateString());
        } else {
            $startDate = Carbon::createFromFormat('Y-m-d', $fromDate)->startOfDay();
            $endDate = Carbon::createFromFormat('Y-m-d', $toDate)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        $transactions = $query->get();
        $calculator = $transactions->pluck('calculator')->sum('mission_tax');
        return $calculator;
    }

    public function store($request)
    {
        $selectedDate = $request['from_to_datep'];
        // Split the date range string by the '-' delimiter
        $dateRange = explode(' - ', $selectedDate);

        // Parse the "from" and "to" dates using Carbon
        $fromDate = $dateRange ? $dateRange[0] : null;
        $toDate   = $dateRange ? $dateRange[1] : null;
        $request['payment_image'] = uploadImageToDirectory($request['image'], "Taxes");
        $request['start_date']    = $fromDate;
        $request['end_date']      = $toDate;
        unset($request['from_to_datep'], $request['image']);
        $tax = TaxCollecting::create($request);
        Transaction::whereBetween('created_at', [$fromDate, $toDate])->where('is_collected_tax', 0)
            ->update([
                'tax_collecting_id' => $tax->id,
                'is_collected_tax'  => 1
            ]);
        return $tax;
    }
}
