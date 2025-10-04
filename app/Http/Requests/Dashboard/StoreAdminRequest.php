<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Admin;
use App\Rules\ExistPhone;
use App\Rules\PhoneNumber;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('create_admins');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', new NotNumbersOnly()],
            'phone' => ['required', 'string', new PhoneNumber(), new ExistButDeleted(new Admin()), new ExistPhone(new Admin()), new ExistButDeleted(new Admin())],
            'email' => ['required', 'string', 'email:rfc,dns,filter', new ExistButDeleted(new Admin()), 'unique:admins', new ExistButDeleted(new Admin())],
            'roles' => ['required', 'array', 'min:1'],
            'password' => ['required', Password::min(8)->max(16)->letters()->numbers()],
            'password_confirmation' => ['required', 'same:password'],
            'start_contract_date' => ['required', 'date', 'before:end_contract_date'],
            'end_contract_date' => ['required', 'date', 'after:start_contract_date'],
            'company_id' => ['required', 'exists:companies,id'],
            'contract_type_id' => ['required', 'exists:contract_types,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'municipality_id' => ['required', 'exists:municipalities,id'],
            'sector_id' => ['required', 'exists:sectors,id'],
            'neighborhood_id' => ['required', 'exists:neighborhood,id'],
            'reporting_to_id' => ['nullable', 'exists:admins,id'],
            // 'is_blocked' => ['required', 'in:0,1'],
            'stamp'=>['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'type' => ['required', Rule::in(['admin','consultant','contractor'])],
        ];
    }
}
