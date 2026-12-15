<?php

namespace App\Http\Requests;

use App\District;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class DistrictRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => [
                'required', 'min:3', Rule::unique((new District())->getTable())->ignore($this->route()->district->id ?? null)
            ],
            'status' => [
                'required'
            ],
            'region_id' => [
                'required'
            ],

            //['guard_name'=>'web'],
        ];
    }
}
