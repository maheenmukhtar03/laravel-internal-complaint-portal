<?php

namespace App\Http\Requests\Frontend;

use App\Rules\PasswordRequirement;
use Illuminate\Foundation\Http\FormRequest;

class ComplainantResetPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'password'                      => ['required',new PasswordRequirement],
            'confirm_password'              => 'required|same:password',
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
                     
                #password
                'password.required'                      => 'The Password field is required.',
                #confirm_password
                'confirm_password.required'              => 'The Confirm Password field is required.',
                'confirm_password.same'                  => 'The Confirm Password and Password must match.',
                'confirm_password.min'                   => 'The Confirm Password must be at least :min characters.',
                'confirm_password.max'                   => 'The Confirm Password must not be greater than :max characters.',
                       
         ];
    }
}
