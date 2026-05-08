<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'class_name'         => $this->class_name,
            'archived'           => $this->archived,
            'created_at'         => $this->created_at->toDateTimeString(),
            'updated_at'         => $this->updated_at->toDateTimeString(),
        ];
    }
}
