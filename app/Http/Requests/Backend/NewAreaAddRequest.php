<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class NewAreaAddRequest extends FormRequest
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
             * the below line lets you add new area and checks the whole db
            */
            // 'name' => 'required|unique:new_areas,name,NULL,deleted_at',
            /**
             * the below line lets you add new area and checks for deleted_at is null
            */
            'name' => 'required|unique:new_areas,name,NULL,id,deleted_at,NULL',
            'city_id' => 'required|int',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required!',
            'name.unique' => 'This new area already exists!',
            'city_id.required' => 'City is required!',
            'city_id.int' => 'Please enter a valid city!',
        ];
    }
}
