<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Progress;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_courses' => Course::count(),

            'total_lessons' => Lesson::count(),

            'total_students' => Student::count(),

            'completed_lessons' => Progress::where('completed', true)->count(),

            'uncompleted_lessons' => Progress::where('completed', false)->count(),
        ]);
    }
}