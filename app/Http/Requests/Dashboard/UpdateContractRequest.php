<?php

namespace App\Http\Requests\Dashboard;

use App\Rules\NotNumbersOnly;
use Illuminate\Foundation\Http\FormRequest;

class UpdateContractRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_contracts');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $contract = request()->route('contract');
        return [
            'name_ar'    => ['required', 'string', 'max:255', 'unique:contracts,name_ar,' . $contract->id, new NotNumbersOnly()],
            'name_en'    => ['required', 'string', 'max:255', 'unique:contracts,name_en,' . $contract->id, new NotNumbersOnly()],
        ];
    }
}
