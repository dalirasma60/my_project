<?php

namespace App\Models\EducationalRecord;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\File;

class EducationalRecord extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function personalResume()
    {
        return $this->belongsTo(\App\Models\PersonalResume\PersonalResume::class);
    }

    public function executorType()
    {
        return $this->belongsTo(\App\Models\ExecutorType\ExecutorType::class);
    }

    public function county()
    {
        return $this->belongsTo(\App\Models\County\County::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model');
    }
}
