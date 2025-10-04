<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use App\Models\Neighborhood;
use App\Models\Sector;

class StoreSectorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('create_sectors');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_ar'    => ['required', 'string', 'max:255', 'unique:sectors', new NotNumbersOnly(), new ExistButDeleted(new Sector())],
            'name_en'    => ['required', 'string', 'max:255', 'unique:sectors', new NotNumbersOnly(), new ExistButDeleted(new Sector())],
            'neighborhood_id' => 'required|exists:neighborhood,id',

        ];
    }
}
