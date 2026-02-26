<?php

namespace App\Models\StudyGroup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyGroup extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];
    
      public function educationHistories()
    {
        return $this->hasMany(\App\Models\EducationHistory\EducationHistory::class);
    }
    
}
