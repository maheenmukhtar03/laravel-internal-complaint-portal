<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class ProvincialAssemblyUpdateRequest extends FormRequest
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
        $paId = request()->route('pa');
        return [
            'name' => 'required|unique:provincial_assemblies,name,'.$paId.',id,deleted_at,NULL',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required!',
        ];
    }
}
