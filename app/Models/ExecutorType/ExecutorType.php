<?php

namespace App\Models\ExecutorType;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ExecutorType extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];
    
    public function teachingRecords()
    {
        return $this->hasMany(\App\Models\TeachingRecord\TeachingRecord::class);
    }

    public function educationalRecords()
    {
        return $this->hasMany(\App\Models\EducationalRecord\EducationalRecord::class);
    }
}
