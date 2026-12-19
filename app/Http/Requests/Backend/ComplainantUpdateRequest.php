<?php

namespace App\Http\Requests\Backend;

use App\Rules\PasswordRequirement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComplainantUpdateRequest extends FormRequest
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
        $complainant = request()->route('complainant');

        return [
            'status'                => 'nullable|in:' . implode(',', array_values(config('constants.complainant_status'))),
            'full_name'             => 'nullable',
            'email'                 => 'nullable|email:rfc,dns|unique:complainants,email,'.$complainant,
            'job_title'             => 'nullable',
            'department'            => 'nullable',
            'office_location'       => 'nullable',
            'date_of_joining'       => 'nullable',
            'mobile_number'         => 'nullable|max:11|min:11|unique:complainants,mobile_number,'.$complainant,
            'password'              => ['nullable',new PasswordRequirement],
            'confirm_password'      => 'nullable|same:password',
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            #full_name
            'full_name.required'                     => 'The Full Name field is required!',
            'full_name.max'                          => 'The Full Name must not be greater than :max characters.',
            'full_name.regex'                        => 'The Full Name format is invalid',
            
            #email
            'email.required'                         => 'The Email Address is required!',
            'email.email'                            => 'The Email Address field must be a valid email address!',
            'email.unique'                           => 'Sorry, This Email Address is already used by another user. Please try with different one, thank you.',
            'email.max'                              => 'Email Address must not be greater than :max characters.',
            
            #mobile_number
            'mobile_number.max'                      => 'The Mobile Number must not be greater than :max characters.!',
            'mobile_number.min'                      => 'The Mobile Number must not be less than :min characters.!',
            'mobile_number.unique'                   => 'Sorry, This Mobile Number is already used by another user.!',
            'mobile_number.required'                 => 'The Mobile Number is required!',

            #status
            'status.required'                        => 'Please select Status',
            'status.in'                              => 'Invalid Status Option',
                 
        ];
    }
}
