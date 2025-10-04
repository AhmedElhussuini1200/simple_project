<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use App\Models\ContarctItem;

class UpdateContractItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_contractItems');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ContarctItem = request()->route('contractItem');

        return [
            'name_ar'    => ['required', 'string', 'max:255', 'unique:cities,name_ar,' . $ContarctItem->id, new NotNumbersOnly(), new ExistButDeleted(new ContarctItem())],
            'name_en'    => ['required', 'string', 'max:255', 'unique:cities,name_en,' . $ContarctItem->id, new NotNumbersOnly(), new ExistButDeleted(new ContarctItem())],
            'item_description' => ['nullable', 'string', new NotNumbersOnly()],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'unit_price_text' => ['required', 'string', 'max:255', new NotNumbersOnly()],
            'total_unit_price_text'=>['required', 'string', 'max:255', new NotNumbersOnly()],

            'total_price' => ['required', 'numeric', 'min:0'],
            'unit_id' => ['required', 'exists:unites,id'],

            'contract_id' => ['required', 'exists:contracts,id'],
        ];
    }
}
