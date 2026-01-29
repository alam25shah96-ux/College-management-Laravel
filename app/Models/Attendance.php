<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id', 
        'department_id' , 
        'date', 
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function className()
    {
        return $this->belongsTo(Classroom::class);
    }
}
