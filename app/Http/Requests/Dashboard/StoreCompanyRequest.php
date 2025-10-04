<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Company;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;
use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // هنا غيّر الـ ability لو عندك صلاحية خاصة بالشركات
        return abilities()->contains('create_companies');
    }

public function rules(): array
    {
        return [
            'name_ar' => [
                'required',
                'string',
                'max:255',
                'unique:companies,name_ar',
                new NotNumbersOnly(),
                new ExistButDeleted(new Company()),
            ],
            'name_en' => [
                'required',
                'string',
                'max:255',
                'unique:companies,name_en',
                new NotNumbersOnly(),
                new ExistButDeleted(new Company()),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'tax_number' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:companies,email'],
            'city_id' => ['required', 'exists:cities,id'],
             'stamp' => ['nullable', 'image','mimes:jpeg, jpg, png,svg,webp,bmp,tiff, tif,heic, heif','max:2048'],

        ];
    }
}
