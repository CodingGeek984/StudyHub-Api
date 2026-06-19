<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    
    public function index() {

        $students = Student::orderBy('id', 'asc')->get();

        $result = []; 

        foreach ($students as $student) {

            $result[] = [
                'name' => $student->name,
                'email' => $student->email,
                'created_at' => $student->created_at,
                'updated_at' => $student->updated_at,
            ];

        };

        return response()->json([
            'Students' => $result
        ], 200);

    }

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255'
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return response()->json([
            'message' => 'Student added successfully'
        ], 201);

    }

    public function show($id) {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'error' => 'Student does not exist'
            ], 404);
        };

        return response()->json([
            'message' => $student
        ], 200);

    }

}
