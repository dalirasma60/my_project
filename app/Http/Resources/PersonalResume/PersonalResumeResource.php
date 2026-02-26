<?php

namespace App\Http\Resources\PersonalResume;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonalResumeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'gender_id' => $this->gender_id,
            'username' => $this->username,
            'father_name' => $this->father_name,
            'phone' => $this->phone,
            'address' => $this->address,
            'birth_date' => $this->birth_date ? $this->birth_date : null,
            'birth_place' => $this->birth_place,
            'resident_country' => $this->resident_country,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
