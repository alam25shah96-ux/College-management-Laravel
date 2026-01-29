<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    
    public function index()
    {
        $Exams = Exam::get();
        return response()->json($Exams);
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $Exam = Exam::create([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'Exam created successfully',
            'data' => $Exam
        ], 201);
    }

    
    public function show($id)
    {
        $Exam = Exam::findOrFail($id);
        return response()->json($Exam);
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $Exam = Exam::findOrFail($id);
        $Exam->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'Exam updated successfully',
            'data' => $Exam
        ]);
    }

    
    public function destroy($id)
    {
        $Exam = Exam::findOrFail($id);
        $Exam->delete();

        return response()->json([
            'message' => 'Exam deleted successfully'
        ]);
    }
}
