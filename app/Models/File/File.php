<?php

namespace App\Models\File;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    protected $fillable = [
        'path',
        'size',
        'mime_type',
        'type',
        'status',
    ];


    public function model()
    {
        return $this->morphTo();
    }

}
