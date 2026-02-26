<?php

namespace App\Models\EducationHistory;

use App\Models\File\File;
use App\Models\StudyGroup\StudyGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EducationHistory extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

     public function personalResume()
    {
        return $this->belongsTo(\App\Models\PersonalResume\PersonalResume::class);
    }

    public function educationLevel()
    {
        return $this->belongsTo(\App\Models\EducationLevel\EducationLevel::class);
    }

    public function fieldOfStudy()
    {
        return $this->belongsTo(\App\Models\FieldOfStudy\FieldOfStudy::class);
    }

    public function universityType()
    {
        return $this->belongsTo(\App\Models\UniversityType\UniversityType::class);
    }
    
    public function studyGroup()
    {
        return $this->belongsTo(\App\Models\StudyGroup\StudyGroup::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model');
    }

}
