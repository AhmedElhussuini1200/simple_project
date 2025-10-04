<?php

namespace App\Http\Requests\Dashboard;

use App\Models\City;
use App\Models\District;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_cities');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
public function rules(): array
{
    $districtId = $this->route('district'); // هنا district id كـ string

    return [
        'name_ar' => [
            'required',
            'string',
            'max:255',
            Rule::unique('districts', 'name_ar')->ignore($districtId),
            new NotNumbersOnly(),
            new ExistButDeleted(new District()),
        ],
        'name_en' => [
            'required',
            'string',
            'max:255',
            Rule::unique('districts', 'name_en')->ignore($districtId),
            new NotNumbersOnly(),
            new ExistButDeleted(new District()),
        ],
        'municipality_id' => 'required|exists:municipalities,id',
    ];
}

}
