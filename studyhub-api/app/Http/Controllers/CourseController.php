<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    
    public function index() {

        $courses = Course::orderBy('title')->get();

        return response()->json([
            'success' => true,
            'data' => $courses
        ], 200);

    }

    public function store(Request $request) {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'required|string|max:255'
        ]);

        $course = Course::create($validated);

        return response()->json([
            'success' => true,
            'course' => $course
        ], 201);

    }

    public function show($id) {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        };

        return response()->json([
            'success' => true,
            'data' => $course
        ], 200);

    }

}
