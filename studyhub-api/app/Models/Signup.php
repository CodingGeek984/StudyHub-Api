<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signup extends Model
{
    protected $table = 'signup';

    protected $fillable = [
        'name',
        'email',
        'status',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
