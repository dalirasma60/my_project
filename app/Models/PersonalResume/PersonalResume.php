<?php

namespace App\Models\PersonalResume;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class PersonalResume extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function educationHistories()
    {
        return $this->hasMany(\App\Models\EducationHistory\EducationHistory::class);
    }

    public function educationalRecords()
    {
        return $this->hasMany(\App\Models\EducationalRecord\EducationalRecord::class);
    }

    public function teachingRecords()
    {
        return $this->hasMany(\App\Models\TeachingRecord\TeachingRecord::class);
    }

    public function translationRecords()
    {
        return $this->hasMany(\App\Models\TranslationRecord\TranslationRecord::class);
    }
}
