<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ClassroomController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\ReligionController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AttendController;
use App\Http\Controllers\Api\ExamScheduleController;



Route::post('/register', [ApiController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:api')->group(function () {

    
   Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth:api');

   

 
    Route::apiResource('/users', UserController::class);
    

   Route::apiResource('roles', RoleController::class);
   Route::apiResource('religions', ReligionController::class);
   Route::apiResource('exams', ExamController::class);


    
    Route::apiResource('/categories', CategoryController::class);
    Route::apiResource('/products', ProductController::class);

   
    Route::apiResource('/classes', ClassroomController::class);
    Route::apiResource('/students', StudentController::class);
    Route::apiResource('/departments', DepartmentController::class);
    Route::apiResource('/subjects', SubjectController::class);
    Route::get('/subjects/department/{department_id}', [SubjectController::class, 'subjectsByDepartment']);

   
    Route::apiResource('/teachers', TeacherController::class);
    Route::apiResource('/results', ResultController::class);
    Route::get('/marksheet/{student_id}', [ResultController::class, 'marksheet']);

    

    Route::apiResource('attendance', AttendanceController::class);
    Route::apiResource('attendances', AttendController::class);
    

    Route::apiResource('exam-schedules', ExamScheduleController::class);




});
