<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Sector;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\NotNumbersOnly;
use App\Rules\ExistButDeleted;

class UpdateSectorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
     public function authorize(): bool
    {
        return abilities()->contains('update_sectors');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
      public function rules(): array
    {

        $sector = request()->route('sector');
        // dd($sector);

        return [
            'name_ar'    => [ 'required','string','max:255','unique:sectors,name_ar,' . $sector->id ,new NotNumbersOnly(), new ExistButDeleted(new Sector())],
            'name_en'    => [ 'required','string','max:255','unique:sectors,name_en,' . $sector->id,new NotNumbersOnly(), new ExistButDeleted(new Sector())],
            'neighborhood_id' => 'required|exists:neighborhood,id',
        ];
    }
}
