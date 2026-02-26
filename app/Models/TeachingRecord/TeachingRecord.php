<?php

namespace App\Models\TeachingRecord;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\File;


class TeachingRecord extends Model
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

    public function file()
    {
        return $this->morphOne(File::class, 'model');
    }
}
