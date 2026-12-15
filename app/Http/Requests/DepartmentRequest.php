<?php

namespace App\Http\Requests;

use App\Models\Department;
use App\Role;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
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
                'required', 'min:3', Rule::unique((new Department())->getTable())->ignore($this->route()->department->id ?? null)
            ],
            'description' => [
                'nullable', 'min:5'
            ],
            //['guard_name'=>'web'],
        ];
    }
}
