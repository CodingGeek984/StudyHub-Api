<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'course';

    protected $fillable = [
        'title',
        'description',
        'author',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
