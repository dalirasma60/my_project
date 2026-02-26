<?php

namespace App\Http\Resources\EducationHistory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EducationHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'personal_resume_id' => $this->personal_resume_id,
            'education_level_id' => $this->education_level_id,
            'study_group_id' => $this->study_group_id,
            'field_of_study_id' => $this->field_of_study_id,
            'university_type_id' => $this->university_type_id,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->format('Y-m-d H:i:s') : null,
        ];
    }
}
