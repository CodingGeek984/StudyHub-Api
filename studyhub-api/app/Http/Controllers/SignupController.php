<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signup;

class SignupController extends Controller
{
    public function index() {

        $signup = Signup::orderBy('id')->get([
            'id',
            'name',
            'email',
            'status'
        ]);
        
        return response()->json([
            'signup' => $signup
        ], 200);
        
    }

    public function store(Request $request) {

        if (
            !$request->name ||
            !$request->email ||
            !$request->status 
        ) {
            return response()->json([
                'message' => 'Signup request does not exist'
            ], 404);
        };

        $signup = Signup::create([
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Signup request added successfully'
        ], 201);
        
    }

    public function approve($id) {

        $signup = Signup::find($id);

        if (!$signup) {
            return response()->json([
                'message' => 'Signup does not exist'
            ], 404);
        };

        $signup->update(['status' => 'approved']);

        return response()->json([
            'message' => 'Signup successfully approved'
        ], 200);

    }

    public function reject($id) {

        $signup = Signup::find($id);

        if (!$signup) {
            return response()->json([
                'message' => 'Signup does not exist'
            ], 404);
        };

        $signup->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'Signup successfully rejected'
        ], 200);

    }

}
