<?php

namespace App\Http\Requests;

use App\Models\AttachmentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachmentTypesRequest extends FormRequest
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
                'required', 'min:3', Rule::unique((new AttachmentType())->getTable())->ignore($this->route()->attachment->id ?? null)
            ],
            'description' => [
                'nullable', 'min:5'
            ],
            'scope' => [
                'required'
            ],
            'status' => [
                'required'
            ],
            //['guard_name'=>'web'],
        ];
    }
}
