<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateTeacherRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $teacher = $this->route('teacher');
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:tbl_users,email,' . $teacher->user->id,
            'password'         => 'nullable|string|min:6',
            'subject_id'       => 'required|exists:tbl_subjects,id',
            'employee_number' => 'required|string|unique:tbl_teachers,employee_number,' . $teacher->id,
            'gender'           => 'required|in:male,female',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(response()->json([
            'success' => false, 'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
