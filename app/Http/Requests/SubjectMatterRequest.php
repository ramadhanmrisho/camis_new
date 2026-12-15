<?php

namespace App\Http\Requests;

use App\Models\SubjectMatter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class SubjectMatterRequest extends FormRequest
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
                'required', 'min:3', Rule::unique((new SubjectMatter())->getTable())->ignore($this->route()->subject_matter->id ?? null)
            ],
            'benefit_type_id' => [
                'required'
            ],
            'status' => [
                'required'
            ],

            //['guard_name'=>'web'],
        ];
    }
}
