<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\SupportMessage;
use App\Repositories\Dashboard\Contracts\SupportRepositoryInterface;

class SupportRepository implements SupportRepositoryInterface
{
    public function index($data)
    {
        $query = getModelData(new SupportMessage());
        return $query;
    }
}
