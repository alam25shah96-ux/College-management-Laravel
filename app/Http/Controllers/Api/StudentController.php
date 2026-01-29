<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
public function index()
{
    $student = Student::leftJoin('classes', 'students.class_id', '=', 'classes.id')
        ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
        ->leftJoin('religions', 'students.religion_id', '=', 'religions.id')
        ->select(
            'students.*',
            'classes.name as class_name',
            'religions.name as religion_name',
            'departments.department_name as department_name'
        )
        ->get();  

    return response()->json($student);
}



   
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|max:150',
        'father_name' => 'required|max:150',
        'mother_name' => 'required|max:150',
        'gender' => 'required',
        'date_of_birth' => 'required|date',
        'addmission_date' => 'required|date',
    ]);

    $data = $request->except('photo');

 
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('students', $fileName, 'public');
        $data['photo'] = $filePath;
    }

    
    $student = Student::create($data);

    return response()->json([
        'message' => 'Student created successfully!',
        'data' => $student
    ], 201);
}

    
 public function show($id)
{
     $student = Student::leftJoin('classes', 'students.class_id', '=', 'classes.id')
        ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
        ->select(
            'students.*',
            'classes.name as class_name',
            'departments.department_name as department_name'
        )
        ->where('students.id', $id)
        ->first();

    return response()->json($student);
}



   
    public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);

    $data = $request->all();

    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('students', $fileName, 'public');
        $data['photo'] = $filePath;
    }

    $student->update($data);

    return response()->json([
        'message' => 'Student updated successfully!',
        'data' => $student
    ], 200);
}


    
    public function destroy($id)
    {
        Student::destroy($id);

        return response()->json([
            'message' => 'Student deleted successfully!'
        ]);
    }
}
