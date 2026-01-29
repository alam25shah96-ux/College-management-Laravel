<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    
   
    public function index()
{
    $teacher = Teacher::leftJoin('subjects', 'teachers.subject_id', '=', 'subjects.id')
        ->leftJoin('departments', 'teachers.department_id', '=', 'departments.id')
        ->select(
            'teachers.*',
            'subjects.subject_name as subject_name',
            'departments.department_name as department_name'
        )
        ->get();  

    return response()->json($teacher);
}

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'nullable|email|unique:teachers,email',
            'salary' => 'nullable|numeric',
        ]);

        $data = $request->except('photo');

         if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('teachers', $fileName, 'public');
        $data['photo'] = $filePath;
    }

        $teacher = Teacher::create($data);
        
        return response()->json([
            'message' => 'Teacher created successfully',
            'data' => $teacher
        ], 201);
    }

    
    public function show($id)
    {
        return Teacher::with(['department', 'subject'])->findOrFail($id);
    }

 
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $teacher->update($request->all());

        return response()->json([
            'message' => 'Teacher updated successfully',
            'data' => $teacher
        ]);
    }

     
    public function destroy($id)
    {
        Teacher::destroy($id);

        return response()->json([
            'message' => 'Teacher deleted successfully'
        ]);
    }
}
