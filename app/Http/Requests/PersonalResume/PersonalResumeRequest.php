<?php

namespace App\Http\Requests\PersonalResume;

use Illuminate\Foundation\Http\FormRequest;

class PersonalResumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'gender_id'        => 'required|exists:genders,id',
            'username'         => 'required|string|max:255|unique:personal_resumes,username,' . $this->route('personalResume'),
            'father_name'      => 'nullable|string|max:255',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'birth_date'       => 'nullable|date',
            'birth_place'      => 'nullable|string|max:255',
            'resident_country' => 'nullable|string|max:255',
        ];
    }
}
