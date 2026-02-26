<?php

namespace App\Models\FieldOfStudy;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class FieldOfStudy extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function educationHistories()
    {
        return $this->hasMany(\App\Models\EducationHistory\EducationHistory::class);
    }
}
