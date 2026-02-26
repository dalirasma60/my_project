<?php

namespace App\Models\TranslationRecord;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\File;


class TranslationRecord extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function personalResume()
    {
        return $this->belongsTo(\App\Models\PersonalResume\PersonalResume::class);
    }
    public function translationType()
    {
        return $this->belongsTo(\App\Models\TranslationType\TranslationType::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model');
    }
}
