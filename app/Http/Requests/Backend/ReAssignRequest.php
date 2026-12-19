<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReAssignRequest extends FormRequest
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

        $flag = $this->request->get('area_flag');

        if ($flag) {

            return [
                'city_id'                           => ['required','exists:cities,id'],
                'district_input'                       => ['required'],
                'national_assembly_input'              => ['required'],
                'provincial_assembly_input'            => ['required'],
                'new_area_id'                       => ['required'],
                'mnaId'     => 'required|exists:users,id',
                'mpaId'     => 'required|exists:users,id',

            ];
        
        }else{

        
            return [
                'city_id'                           => ['required','exists:cities,id'],
                'district_id'                       => ['required','exists:districts,id'],
                'national_assembly_id'              => ['required','exists:national_assemblies,id'],
                'provincial_assembly_id'            => ['required','exists:provincial_assemblies,id'],
                'new_area_id'                       => ['required'],
                'mnaId'     => 'required|exists:users,id',
                'mpaId'     => 'required|exists:users,id',
            ];
        }

    }

    public function messages()
    {

        $flag = $this->request->get('area_flag');
        if ($flag) {
         return [
                ##City
                'city_id.required'                          => 'The City field is required!',
                'city_id.exists'                            => 'The City field is invalid!',
                
                #district
                'district_input.required'                      => 'The District field is required!',

                #national_assembly_id
                'national_assembly_input.required'             => 'The NA field is required!',

                #provincial_assembly_id
                'provincial_assembly_input.required'           => 'The PS field is required!',
                
                #new_area_id
                'new_area_id.required'                      => 'The New Area field is required!',
                'new_area_id.exists'                        => 'The New Area field is invalid!',
                'mnaId.required'   => 'Select a valid MNA to assign this complaint to.',
                'mnaId.exists'     => 'Invalid ID selected.',
                'mpaId.required'   => 'Select a valid MPA to assign this complaint to.',
                'mpaId.exists'     => 'Invalid ID selected.',
         ];
        }else{
            return [
                ##City
                'city_id.required'                          => 'The City field is required!',
                'city_id.exists'                            => 'The City field is invalid!',
                
                #district
                'district_id.required'                      => 'The District field is required!',
                'district_id.exists'                        => 'The District field is invalid!',

                #national_assembly_id
                'national_assembly_id.required'             => 'The NA field is required!',
                'national_assembly_id.exists'               => 'The NA field is invalid!',

                #provincial_assembly_id
                'provincial_assembly_id.required'           => 'The PS field is required!',
                'provincial_assembly_id.exists'             => 'The PS field is invalid!',
                
                #new_area_id
                'new_area_id.required'                      => 'The New Area field is required!',
                'new_area_id.exists'                        => 'The New Area field is invalid!',
                'mnaId.required'   => 'Select a valid MNA to assign this complaint to.',
                'mnaId.exists'     => 'Invalid ID selected.',
                'mpaId.required'   => 'Select a valid MPA to assign this complaint to.',
                'mpaId.exists'     => 'Invalid ID selected.',

         ];
        }
    }


    /**
     * Get the error messages for the defined validation rules.
     *
     * @param  Validator  $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        if($this->ajax()){
            throw new HttpResponseException(response()->json([
                'errors' => $validator->errors(),
                'status' => true,
            ]));
        }
        
    }
}
