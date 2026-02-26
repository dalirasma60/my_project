<?php

namespace App\Http\Requests\EducationalRecord;

use Illuminate\Foundation\Http\FormRequest;

class EducationalRecordRequest extends FormRequest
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
            'course_name'       => 'required|string|max:255',
            'start_date'        => 'required|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'duration_hours'    => 'required|integer|min:1',
            'executor_type_id'  => 'required|exists:executor_types,id',
            'executor_name'     => 'required|string|max:255',
            'county_id'         => 'required|exists:counties,id',
            'personal_resume_id' => 'required|exists:personal_resumes,id',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',

        ];
    }
}
