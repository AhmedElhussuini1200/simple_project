<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\PhoneNumber;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use App\Models\Mission;
use App\Rules\ExistPhone;

class StoreMissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('create_missions');

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
        'complaint_number' => 'required|string|max:50|unique:missions,complaint_number',
        'customer_name'    => ['required','string','max:150', new NotNumbersOnly(), new ExistButDeleted(new Mission())],
        'customer_phone'   => ['required','string','max:10', new PhoneNumber(), new ExistPhone(new Mission())],
        'title'            => 'required|string|max:200',
        'description'      => 'required|string',
        'address'          => 'required|string|max:255',
        'street'           => 'required|string|max:150',
        'plot_number'      => 'required|string|max:50',
        'warning_icon'     => 'required|string|max:50',
        'qrcode'           => 'required|string',
        'is_completed'     => 'sometimes|boolean',
        'completed_at'     => 'nullable|date',
        'location_lat'     => 'required|numeric|between:-90,90',
        'location_long'    => 'required|numeric|between:-180,180',

        // foreign keys
        'license_type_id'  => 'required|exists:license_type,id',
        'municipality_id'  => 'required|exists:municipalities,id',
        'priority_id'      => 'required|exists:priorities,id',
        'neighborhood_id'  => 'required|exists:neighborhood,id',
        'category_id'      => 'required|exists:categories,id',
        'statue_id'        => 'required|exists:status,id',

        // images as files
        'images'           => 'nullable|array',
        'images.*'         => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
    ];
    }
}
