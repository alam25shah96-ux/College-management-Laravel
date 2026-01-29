<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
{
    $subjects = Subject::leftJoin('departments', 'subjects.department_id', '=', 'departments.id')
        ->select(
            'subjects.*',
            'departments.department_name as department_name'
        )
        ->orderBy('subjects.id', 'ASC') 
        ->get();

    return response()->json($subjects);
}

public function subjectsByDepartment($department_id)
{
    return Subject::where('department_id', $department_id)->get();
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_name' => 'required|max:150',
            'subject_code' => 'required|max:50',
            'department_id' => 'nullable|integer',
        ]);

        $subject = Subject::create($validated);

        return response()->json([
            'message' => 'Subject created successfully!',
            'data' => $subject
        ], 201);
    }

    public function show($id)
    {
        $subject = Subject::with('department')->findOrFail($id);
        return response()->json($subject);
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $validated = $request->validate([
            'subject_name' => 'required|max:150',
            'subject_code' => 'required|max:50',
            'department_id' => 'nullable|integer',
        ]);

        $subject->update($validated);

        return response()->json([
            'message' => 'Subject updated successfully!',
            'data' => $subject
        ]);
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return response()->json([
            'message' => 'Subject deleted successfully!'
        ]);
    }
}
