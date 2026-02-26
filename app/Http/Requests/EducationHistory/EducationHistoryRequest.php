<?php

namespace App\Http\Requests\EducationHistory;

use Illuminate\Foundation\Http\FormRequest;

class EducationHistoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'education_level_id' => 'required|exists:education_levels,id',
            'study_group_id' => 'required|exists:study_groups,id',
            'field_of_study_id' => 'required|exists:fields_of_study,id',
            'university_type_id' => 'required|exists:university_types,id',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',

        ];
    }
}
