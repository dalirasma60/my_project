<?php

namespace App\Models\TranslationType;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TranslationType extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    public function translationRecords()
    {
        return $this->hasMany(\App\Models\TranslationRecord\TranslationRecord::class);
    }
}
