<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Specialist;
use App\Repositories\Dashboard\Contracts\SpecialistRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Resources\SpecialistResource;

class SpecialistRepository implements SpecialistRepositoryInterface
{

    public function index(Request $request)
    {
        $query = Specialist::query();

        // Total records before filter
        $recordsTotal = (clone $query)->count();

        $query->when(
            $request->has('field_id') && $request->field_id !== 'all',
            function ($q) use ($request) {
                $fieldId = $request->field_id;
                $q->whereHas('fields', function ($subQuery) use ($fieldId) {
                    $subQuery->where('fields.id', $fieldId);
                });
            }
        );

        // Apply search
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%");
                $q->orwhere('name_en', 'like', "%{$search}%");
            });
        }

        // Records after filter
        $recordsFiltered = (clone $query)->count();

        // Get paginated results with relationships
        $data = $query->with('fields')
            ->skip($request->start)
            ->take($request->length)
            ->get();

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }


    public function filterByField($request)
    {
        // return
        $query = Specialist::with('fields');
        if ($request->filled('field_id') && $request->field_id != 'all') {
            $query->where('field_id', $request->field_id);
        }


        // return ;
    }

    public function store($data)
    {
        $fieldIds = isset($data['field_id']) ? (array) $data['field_id'] : [];

        unset($data['field_id']);


        $specialist = Specialist::create($data);

        if (!empty($fieldIds)) {
            $specialist->fields()->sync($fieldIds);
        }

        return $specialist->load('fields');
    }



    public function update($data, $specialist)
    {

        $fields = $data['field_id'];
        unset($data['field_id']);

        $specialist->update($data);


        $specialist->fields()->sync($fields);

        return $specialist->load('fields');
    }

    public function destroy($data, $specialist)
    {
        if ($data->ajax()) {
            abort_if(($specialist->users()->exists() || $specialist->missions()->exists()), '404', __('This specialist cannot be deleted because it is linked to existing tasks or professionals.'));
            $specialist->delete();
        }
    }

    public function deleteSelected($data)
    {
        $specialists = Specialist::whereIn('id', $data['selected_items_ids'])->with('users', 'missions')->get();
        abort_if($specialists->contains(function ($specialist) {
            return $specialist->users->isNotEmpty() || $specialist->missions->isNotEmpty();
        }), '404', __('This specialist cannot be deleted because it is linked to existing tasks or professionals.'));
        return $specialists->each->delete();
        // return Specialist::whereIn('id', $data['selected_items_ids'])->delete();
    }

    public function restoreSelected($data)
    {
        return Specialist::withTrashed()->whereIn('id', $data['selected_items_ids'])->restore();
    }

    public function restore($data, $specialist)
    {
        return $specialist->restore();
    }
}
