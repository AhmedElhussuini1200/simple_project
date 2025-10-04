<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\NotNumbersOnly;


class updateSpecialistRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
            return abilities()->contains('update_specialists');

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $specialist = request()->route('specialist');

        return [
            'name_ar'    => [ 'required','string','max:255','unique:specialists,name_ar,' . $specialist->id ,new NotNumbersOnly()],
            'name_en'    => [ 'required','string','max:255','unique:specialists,name_en,' . $specialist->id,new NotNumbersOnly() ],
            'field_id' =>'required|exists:fields,id',
        ];
    }
}
