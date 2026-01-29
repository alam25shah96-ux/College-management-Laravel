<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    
    public function index()
    {
        return Department::all();
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_name' => 'required|max:100',
        ]);

        return Department::create($validated);
    }

    
    public function show($id)
    {
        return Department::findOrFail($id);
    }

    
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'department_name' => 'required|max:100',
        ]);

        $department->update($validated);

        return $department;
    }

    
    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return response()->json(['message' => 'Department deleted successfully']);
    }
}
