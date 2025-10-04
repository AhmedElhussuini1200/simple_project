<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\Contracts\FieldRepositoryInterface;
use App\Http\Helpers\dashboard_functions;;

class FieldService
{
    protected $fieldRepository;

    public function __construct(FieldRepositoryInterface $fieldRepository)
    {
        $this->fieldRepository = $fieldRepository;
    }
    public function index($data)
    {
        if ($data->ajax()) {
            $data = $this->fieldRepository->index($data);
            return response()->json($data);
        }
        return view('dashboard.fields.index');
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = uploadImageToDirectory($data['image'], 'Fields');
        }
        return $this->fieldRepository->store($data);
    }

    public function update($data, $field)
    {
        if (!empty($data['image'])) {

            if (!empty($field->image) && file_exists(storage_path('app/public/Images/Fields/' . $field->image))) {
                unlink(storage_path('app/public/Images/Fields/' . $field->image));
            }

            $data['image'] = uploadImageToDirectory($data['image'], 'Fields');
        } else {
            $data['image'] = $field->image;
        }

        $field->update($data);

        return $field;
    }


    public function destroy($data, $field)
    {
        // لو الـ field مربوط بأي user
        abort_if(($field->users()->exists()|| $field->missions()->exists()), '404', __('This field cannot be deleted because it is linked to existing tasks or professionals.'));

        // لو مفيش علاقة، احذفه
        $field->delete();
        return $this->fieldRepository->destroy($data, $field);
    }
    public function deleteSelected($data)
    {

        return $this->fieldRepository->deleteSelected($data);
    }
    public function restoreSelected($data)
    {
        return $this->fieldRepository->restoreSelected($data);
    }
    public function restore($data, $field)
    {
        return $this->fieldRepository->restore($data, $field);
    }
}
