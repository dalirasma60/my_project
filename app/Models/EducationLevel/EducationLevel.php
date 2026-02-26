<?php

namespace App\Models\EducationLevel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class EducationLevel extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function educationHistories()
    {
        return $this->hasMany(\App\Models\EducationHistory\EducationHistory::class);
    }
}
