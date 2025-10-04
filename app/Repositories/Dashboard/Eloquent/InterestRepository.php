<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Interest;
use App\Repositories\Dashboard\Contracts\InterestRepositoryInterface;

class InterestRepository implements InterestRepositoryInterface
{
    public function index($data)
    {
        return getModelData(new Interest());
    }

    public function store($data)
    {
        return Interest::create($data);
    }

    public function update($data, $interest)
    {
        $interest->update($data);
    }

    public function destroy($data, $interest)
    {
        if ($data->ajax()) {
            abort_if($interest->users()->exists(), '404', __('This interest cannot be deleted because it is linked to existing users.'));

            $interest->delete();
        }
    }

    public function deleteSelected($data)
    {
        $interests = Interest::whereIn('id', $data['selected_items_ids'])->with('users')->get();
        abort_if($interests->contains(function ($interest) {
            return $interest->users->isNotEmpty();
        }), '404', __('This interest cannot be deleted because it is linked to existing users.'));
        return $interests->each->delete();
    }
}
