<?php

namespace App\Http\Requests\Dashboard;

use App\Models\District;
use App\Models\Municipality;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Foundation\Http\FormRequest;

class StoreDistrictsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('create_districts');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'name_ar'    => ['required', 'string', 'max:255', 'unique:districts', new NotNumbersOnly(), new ExistButDeleted(new District())],
            'name_en'    => ['required', 'string', 'max:255', 'unique:districts', new NotNumbersOnly(), new ExistButDeleted(new District())],
            'municipality_id' => 'required|exists:municipalities,id',

        ];
    }
}
