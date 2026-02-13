<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PaymentRequest extends FormRequest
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
            'traveler_first_name'=>'required',
            'traveler_last_name'=>'required',
            'traveler_address'=>'required',
            'traveler_city'=>'required',
            'traveler_state'=>'required',
            'traveler_zip_code'=>'required',
            'traveler_phone_number'=>'required',
            "card_number"=>'required|numeric',
            'expiry_month'=>'required|date_format:m/Y',
            'cvv_pin'=>'required',
            'card_holder_name'=>'required',
        ];
    }

    /**
        * Get the error messages for the defined validation rules.*
        * @return array
    */
    protected function failedValidation(Validator $validator){
        throw new HttpResponseException(response()->json([
            'errors' => $validator->errors(),
        ], 422));
    }
}
