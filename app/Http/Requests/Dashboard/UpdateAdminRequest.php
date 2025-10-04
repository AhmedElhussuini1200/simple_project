<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Admin;
use App\Rules\ExistPhone;
use App\Rules\PhoneNumber;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return abilities()->contains('update_admins');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $admin = $this->route('admin');

        return [
            'name' => ['nullable', 'string', 'max:255', new NotNumbersOnly()],
            'phone' => ['nullable', Rule::unique('admins')->ignore($admin->id), new PhoneNumber(), new ExistPhone(new Admin(), $admin->id), new ExistButDeleted(new Admin())],
            'email' => ['nullable', 'string', 'email', Rule::unique('admins')->ignore($admin->id), new ExistButDeleted(new Admin())],
            'roles' => ['nullable', 'array', 'min:1'],
            'password' => ['nullable', 'sometimes', Password::min(8)->max(16)->letters()->numbers()],
            'password_confirmation' => ['nullable', 'sometimes', 'same:password'],
            'start_contract_date' => ['nullable', 'date', 'before:end_contract_date'],
            'end_contract_date' => ['nullable', 'date', 'after:start_contract_date'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'contract_type_id' => ['nullable', 'exists:contract_types,id'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'municipality_id' => ['nullable', 'exists:municipalities,id'],
            'sectors_id' => ['nullable', 'exists:sectors,id'],
            'neighborhood_id' => ['nullable', 'exists:neighborhood,id'],
            'reporting_to_id' => ['nullable', 'exists:admins,id'],
            'is_blocked' => ['nullable', 'in:0,1'],
            'stamp'=>['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'type' => ['nullable', Rule::in(['admin','consultant','contractor'])],


        ];
    }
}
