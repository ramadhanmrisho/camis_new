<?php

namespace App\Http\Requests;

use App\Models\Department;
use App\Role;
use App\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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

    protected function prepareForValidation()
    {
        $checkNumber = $this->input('check_number');
        if (is_string($checkNumber) && ctype_digit($checkNumber)) {
            $this->merge(['check_number' => ltrim($checkNumber, '0') ?: '0']);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => [
                'required', 'string', 'min:3', 'max:255'
            ],

            'middle_name' => ['nullable', 'string', 'max:255'],

            'last_name' => [
                'required', 'string', 'min:3', 'max:255'
            ],

            'email' => [
                'required', 'email', 'max:255', Rule::unique((new User)->getTable())->ignore($this->route()->user->id ?? null)
            ],
            'role_id' => [
                'required', 'integer', 'exists:'.(new Role)->getTable().',id'
            ],
            'department_id' => [
                'required', 'integer', 'exists:'.(new Department())->getTable().',id'
            ],
            'phone_number' => [
                'required', 'phone:TZ'
            ],
            'status' => [
                'required', Rule::in(['Enabled', 'Disabled'])
            ],
            'check_number' => [
                'required', 'integer', 'min:0'
            ],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'role_id' => 'role',
        ];
    }
}
