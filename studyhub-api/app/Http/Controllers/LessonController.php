<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;

class LessonController extends Controller
{
    
    public function index() {
        
        $lessons = Lesson::orderBy('id')->get([
            'title',
            'content',
            'course_id'
        ]);

        return response()->json([
            'lessons' => $lessons
        ], 200);
        
    }

    public function store(Request $request) {

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:255',
            'course_id' => 'required|integer'
        ]);

        $lesson = Lesson::create([
            'title' => $request->title,
            'content' => $request->content,
            'course_id' => $request->course_id
        ]);

        return response()->json([
            'lesson' => $lesson
        ], 201);

    }

    public function show($id) {

        $lesson = Lesson::find($id);

        if (!$lesson) {
            return response()->json([
                'error' => 'Lesson does not exist'
            ], 404);
        };  

        return response()->json([
            'lesson' => $lesson
        ], 200);

    }
    
}
