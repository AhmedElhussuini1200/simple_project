<?php

namespace App\Http\Requests\Dashboard;

use App\Rules\NotNumbersOnly;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSkillRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_skills');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $skill = request()->route('skill');
        return [
            'name_ar'    => ['required', 'string', 'max:255', 'unique:skills,name_ar,' . $skill->id, new NotNumbersOnly()],
            'name_en'    => ['required', 'string', 'max:255', 'unique:skills,name_en,' . $skill->id, new NotNumbersOnly()],
        ];
    }
}
