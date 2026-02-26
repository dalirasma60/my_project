<?php

namespace App\Http\Resources\TeachingRecord;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeachingRecordResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_name' => $this->course_name,
            'start_date' => $this->start_date ? $this->start_date->format('Y-m-d') : null,
            'end_date' => $this->end_date ? $this->end_date->format('Y-m-d') : null,
            'duration_hours' => $this->duration_hours,
            'teaching_level_id' => $this->teaching_level_id,
            'executor_type_id' => $this->executor_type_id,
            'executor_name' => $this->executor_name,
            'county_id' => $this->county_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
