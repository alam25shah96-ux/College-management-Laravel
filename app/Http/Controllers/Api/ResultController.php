<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Result;
use Illuminate\Support\Facades\DB;


class ResultController extends Controller
{

public function marksheet($student_id)
{
    $student = DB::table('students')
        ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
        ->leftJoin('departments', 'students.department_id', '=', 'departments.id')
        ->leftJoin('results', 'results.student_id', '=', 'students.id')
        ->leftJoin('exams', 'results.exam_id', '=', 'exams.id')
        ->where('students.id', $student_id)
        ->select(
            'students.id as student_id',
            'students.name as student_name',
            'students.father_name',
            'students.mother_name',
            'students.registration_no',
            'students.id_number',
            'classes.name as class_name',
            'departments.department_name',
            'exams.name as exam_name'
        )
        ->first();

    $results = DB::table('results')
        ->join('subjects', 'results.subject_id', '=', 'subjects.id')
        ->where('results.student_id', $student_id)
        ->select(
            'subjects.subject_name',
            'results.marks',
            'results.percentage',
            'results.grade',
            'results.gpa',
            'results.status'
        )
        ->get();

    return response()->json([
        'student' => $student,
        'results' => $results
    ]);
}

public function index(Request $request)
{
    $query = DB::table('results')
        ->join('students', 'results.student_id', '=', 'students.id')
        ->join('classes', 'students.class_id', '=', 'classes.id')
        ->join('departments', 'students.department_id', '=', 'departments.id')
        ->join('exams', 'results.exam_id', '=', 'exams.id');

    if ($request->exam_id) {
        $query->where('results.exam_id', $request->exam_id);
    }

    if ($request->class_id) {
        $query->where('students.class_id', $request->class_id);
    }

    if ($request->department_id) {
        $query->where('students.department_id', $request->department_id);
    }

    $data = $query->select(
            'students.id as student_id',
            'students.name as student_name',
            'classes.name as class_name',
            'departments.department_name',
            'exams.name as exam_name',

            DB::raw('SUM(results.marks) as total_marks'),
            DB::raw('ROUND(AVG(results.percentage), 2) as percentage'),
            DB::raw('ROUND(AVG(results.gpa), 2) as gpa')
        )
        ->groupBy(
            'students.id',
            'students.name',
            'classes.name',
            'departments.department_name',
            'exams.name'
        )
        ->get();

   
    $data = $data->map(function ($item) {
        $percentage = $item->percentage;

        if ($percentage >= 80) {
            $item->grade = 'A+';
            $item->status = 'Pass';
        } elseif ($percentage >= 70) {
            $item->grade = 'A';
            $item->status = 'Pass';
        } elseif ($percentage >= 60) {
            $item->grade = 'A-';
            $item->status = 'Pass';
        } elseif ($percentage >= 50) {
            $item->grade = 'B';
            $item->status = 'Pass';
        } elseif ($percentage >= 40) {
            $item->grade = 'C';
            $item->status = 'Pass';
        } else {
            $item->grade = 'F';
            $item->status = 'Fail';
        }

        return $item;
    });

    return response()->json($data);
}


public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'exam_id'    => 'required|exists:exams,id', 
        'marks'      => 'required|array',
    ]);

    foreach ($request->marks as $subject_id => $mark) {

        if ($mark === null || $mark === '') continue;

        $percentage = $mark;
        $status = $percentage >= 40 ? 'Pass' : 'Fail';

        if ($percentage >= 80) {
            $grade = 'A+';
            $gpa = 4.00;
        } elseif ($percentage >= 70) {
            $grade = 'A';
            $gpa = 3.75;
        } elseif ($percentage >= 60) {
            $grade = 'A-';
            $gpa = 3.50;
        } elseif ($percentage >= 50) {
            $grade = 'B';
            $gpa = 3.00;
        } elseif ($percentage >= 40) {
            $grade = 'C';
            $gpa = 2.50;
        } else {
            $grade = 'F';
            $gpa = 0.00;
        }

        Result::create([
            'student_id' => $request->student_id,
            'exam_id'    => $request->exam_id, 
            'subject_id' => $subject_id,
            'marks'      => $mark,
            'percentage' => $percentage,
            'grade'      => $grade,
            'gpa'        => $gpa,
            'status'     => $status,
        ]);
    }

    return response()->json([
        'message' => 'Results saved successfully'
    ], 201);
}



    public function show($id)
    {
        return Result::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $result = Result::findOrFail($id);
        $result->update($request->all());

        return response()->json([
            'message' => 'Result Updated Successfully!',
            'data' => $result
        ]);
    }

    public function destroy($id)
    {
        $result = Result::findOrFail($id);
        $result->delete();

        return response()->json([
            'message' => 'Result Deleted Successfully!'
        ]);
    }
}
