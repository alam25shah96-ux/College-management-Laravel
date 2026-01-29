<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Classroom;
use Carbon\Carbon; 

class AttendController extends Controller
{
 


public function index(Request $request)
{
    $date = $request->query('date', now()->toDateString());

    $attendances = Attendance::leftJoin('students', 'attendances.student_id', '=', 'students.id')
        ->leftJoin('departments', 'attendances.department_id', '=', 'departments.id')
        ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
        ->select(
            'attendances.id',
            'students.name as student_name',
            'departments.department_name',
            'classes.name as class_name',
            'attendances.date',
            'attendances.status'
        )
        ->where('attendances.date', $date)
        ->orderBy('students.name')
        ->get();

    return response()->json($attendances);
}

 
   
}
