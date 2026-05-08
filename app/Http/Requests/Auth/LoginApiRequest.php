<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;


class LoginApiRequest extends FormRequest
{
    public function authorize(): bool { return true; }


    public function rules(): array {
        return [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ];
    }


    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(response()->json([
            'success' => false, 'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422));
    }

}
