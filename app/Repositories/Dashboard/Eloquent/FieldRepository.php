<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Repositories\Dashboard\Contracts\FieldRepositoryInterface;
use App\Models\Field;


class FieldRepository implements FieldRepositoryInterface
{
    // implement methods
    public function index($data)
    {

        return getModelData(new Field());
    }
    public function store($data)
    {
        return Field::create($data);
    }
    public function update($data, $field)
    {
        $field->update($data);
    }
    public function destroy($data, $field)
    {
        if ($data->ajax()) {
            $field->delete();
        }
    }
    public function deleteSelected($data)
    {
        $fields = Field::whereIn('id', $data['selected_items_ids'])->with('users', 'missions')->get();
        abort_if($fields->contains(function ($field) {
            return $field->users->isNotEmpty() || $field->missions->isNotEmpty();
        }), '404', __('This field cannot be deleted because it is linked to existing tasks or professionals.'));
        return $fields->each->delete();
    }
    public function restoreSelected($data)
    {
        return Field::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }
    public function restore($data, $field)
    {
        $field->restore();
    }
}
