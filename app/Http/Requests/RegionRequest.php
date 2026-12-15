<?php

namespace App\Http\Requests;

use App\Region;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class RegionRequest extends FormRequest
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
                'required', 'min:3', Rule::unique((new Region())->getTable())->ignore($this->route()->region->id ?? null)
            ],
            'status' => [
                'required'
            ],

            //['guard_name'=>'web'],
        ];
    }
}
