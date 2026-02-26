<?php

namespace App\Models\UniversityType;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class UniversityType extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function educationHistories()
    {
        return $this->hasMany(\App\Models\EducationHistory\EducationHistory::class);
    }
}
