<?php

namespace App\Http\Requests\Dashboard;

 use App\Models\Municipality;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Foundation\Http\FormRequest;

class StoreMunicipalityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('create_municipalities');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_ar'    => ['required', 'string', 'max:255', 'unique:municipalities', new NotNumbersOnly(), new ExistButDeleted(new Municipality())],
            'name_en'    => ['required', 'string', 'max:255', 'unique:municipalities', new NotNumbersOnly(), new ExistButDeleted(new Municipality())],
            'city_id' => 'required|exists:cities,id',

        ];
    }
}
