<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePromoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_promo_codes');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:6',
                Rule::unique('promo_codes', 'code')->ignore($this->route('promo_code')), // ignore current promo code
            ],
            'promo_code_type_id' => ['required', 'exists:promo_code_types,id', Rule::in([1, 2])],
            'promo_applicable_to_id' => ['required', 'exists:promo_applicable_to,id'],
            'starts_promo' => ['required', 'date', 'after_or_equal:today'],
            'expires_at' => ['required', 'date', 'after_or_equal:starts_promo'],
            'usage_limit' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($this->promo_code_type_id == 1 && $value <= 0) {
                        $fail(__('Fixed discount must be greater than 0.'));
                    }
                    if ($this->promo_code_type_id == 2 && ($value <= 0 || $value > 100)) {
                        $fail(__('Percentage must be between 1 and 100.'));
                    }
                }
            ],
        ];
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'usage_limit' => $this->input('usage_limit', 0),
        ]);
    }
}
