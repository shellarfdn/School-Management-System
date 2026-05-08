<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateStudentRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $student = $this->route('student');
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:tbl_users,email,' . $student->user->id,
            'password'         => 'nullable|string|min:6',
            'class_id'         => 'required|exists:tbl_classes,id',
            'student_number'   => 'required|string|unique:tbl_students,student_number,' . $student->id,
            'gender'           => 'required|in:male,female',
            'date_of_birth'    => 'nullable|date',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'subjects'         => 'nullable|array',
            'subjects.*'       => 'exists:tbl_subjects,id',
        ];
    }

    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(response()->json([
            'success' => false, 'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
