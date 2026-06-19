<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Progress;

class ProgressController extends Controller
{
    
    public function index() {

        $progress = Progress::with(['student', 'lesson'])->get();

        return response()->json([
            'progress' => $progress
        ]);

    }

    public function store(Request $request) {

        $validated = $request->validate([
            'student_id' => 'required|exists:student,id',
            'lesson_id' => 'required|exists:lesson,id',
            'completed' => 'required|boolean'
        ]);

        $progress = Progress::create($validated);

        return response()->json($progress, 201);

    }

}
