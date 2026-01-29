<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    
    
    public function index()
    {
        $classes = Classroom::leftJoin('departments', 'classes.department_id', '=', 'departments.id')       
        ->select(
            'classes.*',
            'departments.department_name as department_name'
        )
        ->get();  
        return response()->json($classes);
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'department_id' => 'nullable|integer',
            'year' => 'nullable|string',
        ]);

        $class = Classroom::create($request->all());

        return response()->json([
            'message' => 'Class created successfully',
            'data' => $class
        ], 201);
    }

    
    public function show($id)
    {
        $class = Classroom::find($id);

        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        return response()->json($class);
    }

   
    public function update(Request $request, $id)
    {
        $class = Classroom::find($id);

        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $class->update($request->all());

        return response()->json([
            'message' => 'Class updated successfully',
            'data' => $class
        ]);
    }

    
    public function destroy($id)
    {
        $class = Classroom::find($id);

        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $class->delete();

        return response()->json(['message' => 'Class deleted successfully']);
    }
}
