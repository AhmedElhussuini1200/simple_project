<?php

namespace App\Http\Requests\Dashboard;

use App\Models\City;
use App\Models\Municipality;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMunicipalityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_municipalities');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
$municipality = request()->route('municipality'); // lowercase

        return [
            'name_ar'    => [ 'required','string','max:255','unique:municipalities,name_ar,' . $municipality->id ,new NotNumbersOnly(), new ExistButDeleted(new Municipality())],
            'name_en'    => [ 'required','string','max:255','unique:municipalities,name_en,' . $municipality->id,new NotNumbersOnly(), new ExistButDeleted(new Municipality())],
            'city_id' => 'required|exists:cities,id',

        ];
    }
}
