<?php

namespace App\Http\Resources\TranslationType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TranslationTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'personal_resume_id' => $this->personal_resume_id,
            'book_or_article_name' => $this->book_or_article_name,
            'translation_type_id' => $this->translation_type_id,
            'publication_year' => $this->publication_year,
            'publisher_name' => $this->publisher_name,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->format('Y-m-d H:i:s') : null,
        ];
    }
}
