<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class ProvincialAssemblyAddRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            /**
             * the below line lets you add new ps and checks the whole db
            */
            // 'name' => 'required|unique:provincial_assemblies,name,NULL,deleted_at',
             /**
             * the below line lets you add new area and checks for deleted_at is null
            */
            'name' => 'required|unique:provincial_assemblies,name,NULL,id,deleted_at,NULL',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required!',
        ];
    }
}
