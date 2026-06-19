<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Lesson;

class Progress extends Model
{
    protected $table = 'progress';

    protected $fillable = [
        'student_id',
        'lesson_id',
        'completed',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;

    public function student() {
        return $this->belongsTo(Student::class);
    }

    public function lesson() {
        return $this->belongsTo(Lesson::class);
    }
}
