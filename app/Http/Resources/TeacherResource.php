<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'email'              => $this->user->email ?? null,
            'employee_number'    => $this->employee_number,
            'subject'            => $this->subject->subject_name ?? null,
            'gender'             => $this->gender,
            'photo'              => $this->photo,
            'archived'           => $this->archived,
            'created_at'         => $this->created_at->toDateTimeString(),
            'updated_at'         => $this->updated_at->toDateTimeString(),
        ];
    }
}
