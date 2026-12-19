<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class StoreComplaintRequest extends FormRequest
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
        $complainant = Auth::guard('complainant')->user();
        $complainantId = $complainant->id;

        $rules = [
            //Complainant Information
            'email'                             => 'nullable|email:rfc,dns|max:50|unique:complainants,email,'.$complainantId,
            'mobile_number'                     => 'nullable|unique:complainants,mobile_number,'.$complainantId,
            'department'                        => 'nullable',
            'job_title'                         => 'nullable',
            'date_of_joining'                   => 'nullable',

            //Ticket Information
            'category_id'                       => 'required|max:255',
            'title'                             => 'required|max:255',
            'description'                       => 'required|max:65000',            
            
        ];

        $category = \App\Models\Category::find($this->input('category_id'));

        if ($category && $category->name === 'Grievances / Complaints') {
            $rules['grievance_date']        = 'required|date|max:255';
            $rules['grievance_description'] = 'required|max:65000';
            $rules['incident_location']     = 'required|max:255';
            $rules['incident_description']  = 'required|max:65000';
            $rules['witness_name']          = 'nullable|max:255';
            $rules['witness_phone']         = 'nullable|max:11|min:11';
            $rules['witness_statement']     = 'nullable|max:65000';
            $rules['grievance_action']      = 'nullable|max:65000';
            $rules['desired_resolution']    = 'nullable|max:65000';
            $rules['urgency_level']         = 'required|in:' . implode(',', array_values(config('constants.urgency_level')));
        }

        return $rules;
    }


    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [ 
            // Category
            'category_id.required'              => 'The Complaint Category field is required!',
            'category_id.max'                   => 'The Complaint Category must not exceed :max characters.',

            // Title
            'title.required'                    => 'The Complaint Title field is required!',
            'title.max'                         => 'The Complaint Title must not exceed :max characters.',

            // Description
            'description.required'              => 'The Complaint Description field is required!',
            'description.max'                   => 'The Complaint Description must not exceed :max characters.',

            // Grievance Fields (conditionally required)
            'grievance_date.required'           => 'The Date of Grievance is required!',
            'grievance_date.date'               => 'The Date of Grievance must be a valid date.',
            'grievance_date.max'                => 'The Date of Grievance must not exceed :max characters.',

            'grievance_description.required'    => 'The Grievance Description is required!',
            'grievance_description.max'         => 'The Grievance Description must not exceed :max characters.',

            'incident_location.required'        => 'The Incident Location is required!',
            'incident_location.max'             => 'The Incident Location must not exceed :max characters.',

            'incident_description.required'     => 'The Incident Description is required!',
            'incident_description.max'          => 'The Incident Description must not exceed :max characters.',

            'witness_name.max'                  => 'The Witness Name must not exceed :max characters.',
            'witness_phone.max'                 => 'The Witness Phone must be exactly 11 digits.',
            'witness_phone.min'                 => 'The Witness Phone must be exactly 11 digits.',
            
            'witness_statement.max'             => 'The Witness Statement must not exceed :max characters.',
            'grievance_action.max'              => 'The Action Taken on Grievance must not exceed :max characters.',

            'desired_resolution.required'       => 'The Desired Resolution is required!',
            'desired_resolution.max'            => 'The Desired Resolution must not exceed :max characters.',

            'urgency_level.required'            => 'The Urgency Level is required!',
            'urgency_level.in'                  => 'Please select a valid Urgency Level option.',
        ];
    }



    /**
    * Get the error messages for the defined validation rules.*
    * @return array
    */
    protected function failedValidation(Validator $validator)
    {
        if($this->ajax())
        {
            throw new HttpResponseException(response()->json([
            'errors' => $validator->errors(),
            'status' => true
            ]));
        }

        return parent::failedValidation($validator);
    }
}
