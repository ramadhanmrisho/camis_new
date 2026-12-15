<?php

namespace App\Http\Requests;

use App\Models\BenefitType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class BenefitTypeRequest extends FormRequest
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
                     'required', 'min:3', Rule::unique((new BenefitType())->getTable())->ignore($this->route()->benefit_type ?? null)
                 ],
                 'selection_type' => [
                     'required'
                 ],
                 'status' => [
                     'required'
                 ],

                 //['guard_name'=>'web'],
             ];
    }
}
