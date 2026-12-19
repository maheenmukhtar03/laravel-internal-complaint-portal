<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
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
            'email'             => 'nullable',
            'department'        => 'nullable',
            'mobile_number'     => 'nullable',
            'office_location'   => 'nullable',
            'job_title'         => 'nullable',
            'date_of_joining'   => 'nullable',
            'avatar'            => 'image|mimes:jpeg,png,jpg|max:2048', // Validation rules for image
        ];
    }

    public function messages()
    {
        return [
            'email.required'            => 'Email is required!',
            'department.required'       => 'Department Name is required!',
            'mobile_number.required'    => 'Mobile Number is required!',
            'office_location.required'  => 'Office Location is required!',
            'job_title.required'        => 'Job Title is required!',
            'avatar.image'              => 'Please select a valid Profile Image!',
            'avatar.mimes'              => 'The Profile Image must be a file of type: jpg, png, jpeg only.',
            'avatar.max'                => 'The Profile Image must not be greater than 2 Mb!',
        ];
    }
}
