<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'email'              => $this->user->email ?? null,
            'student_number'     => $this->student_number,
            'class'              => $this->classRoom->class_name ?? null,
            'subjects'           => $this->subjects->map(function ($subject) {
                return [
                    'id' => $subject->id,
                    'subject_name' => $subject->subject_name,
                ];
            }),
            'gender'             => $this->gender,
            'date_of_birth'      => $this->date_of_birth,
            'photo'              => $this->photo,
            'archived'           => $this->archived,
            'created_at'         => $this->created_at->toDateTimeString(),
            'updated_at'         => $this->updated_at->toDateTimeString(),
        ];
    }
}
