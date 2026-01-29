<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;

class ExamScheduleController extends Controller
{
   public function index()
{
    $examSchedules = DB::table('exam_schedules')
        ->leftJoin('exams', 'exam_schedules.exam_id', '=', 'exams.id')
        ->leftJoin('subjects', 'exam_schedules.subject_id', '=', 'subjects.id')
        ->leftJoin('classes', 'exam_schedules.class_id', '=', 'classes.id')
        ->leftJoin('departments', 'exam_schedules.department_id', '=', 'departments.id')
        ->select(
            'exam_schedules.*',
            'exams.name as exam_name',
            'subjects.subject_name as subject_name',
            'classes.name as class_name',
            'departments.department_name as department_name'
        )
        ->get();

    return response()->json([
        'exam_schedules' => $examSchedules
    ]);
}
    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|integer',
            'subject_id' => 'required|integer',
            'class_id' => 'required|integer',
            'department_id' => 'required|integer',
            'start_time' => 'required',
            'end_time' => 'required',
            'date' => 'required|date',
        ]);

        $examSchedule = ExamSchedule::create($request->all());

        return response()->json($examSchedule, 201);
    }

    public function show($id)
    {
        $examSchedule = ExamSchedule::findOrFail($id);
        return response()->json($examSchedule);
    }

    public function update(Request $request, $id)
    {
        $examSchedule = ExamSchedule::findOrFail($id);
        $examSchedule->update($request->all());
        return response()->json($examSchedule);
    }

    public function destroy($id)
    {
        ExamSchedule::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
