<?php

namespace App\Http\Requests\TranslationType;

use Illuminate\Foundation\Http\FormRequest;

class TranslationTypeRequest extends FormRequest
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
            'personal_resume_id'     => 'required|exists:personal_resumes,id',
            'book_or_article_name'   => 'required|string|max:255',
            'translation_type_id'    => 'required|exists:translation_types,id',
            'publication_year'       => 'required|integer|digits:4|min:1000|max:' . (date('Y') + 1),
            'publisher_name'         => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',

        ];
    }
}
