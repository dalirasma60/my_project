<?php

namespace App\Http\Requests\TeachingRecord;

use Illuminate\Foundation\Http\FormRequest;

class TeachingRecordRequest extends FormRequest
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
            'course_name'        => 'required|string|max:255',
            'start_date'         => 'required|date',
            'end_date'           => 'nullable|date|after_or_equal:start_date',
            'duration_hours'     => 'required|integer|min:1',
            'teaching_level_id'  => 'required|exists:teaching_levels,id',
            'executor_type_id'   => 'required|exists:executor_types,id',
            'executor_name'      => 'required|string|max:255',
            'county_id'          => 'required|exists:counties,id',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',

        ];
    }
}
