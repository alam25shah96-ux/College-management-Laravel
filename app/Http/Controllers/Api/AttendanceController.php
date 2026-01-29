<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon; 

class AttendanceController extends Controller
{
    public function index()
{
    $student = Student::leftJoin('classes', 'students.class_id', '=', 'classes.id')
        ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
        ->select(
            'students.*',
            'classes.name as class_name',
            'departments.department_name as department_name'
        )
        ->get();  

    return response()->json($student);
}

 
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required|in:present,absent',
        ]);

        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'date' => Carbon::today(),
            ],
            [
                'department_id' => $request->department_id,
                'status' => $request->status,
            ]
        );

        return response()->json([
            'message' => 'Attendance saved',
            'attendance' => $attendance
        ]);
    }
}
