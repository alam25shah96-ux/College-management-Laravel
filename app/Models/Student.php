<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'photo',
        'father_name',
        'mother_name',
        'id_number',
        'department_id',
        'class_id',
        'registration_no',
        'gender',
        'date_of_birth',
        'religion_id',
        'email',
        'phone',
        'address',
        'addmission_date',
    ];

   
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function className()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }
    public function Result()
    {
        return $this->belongsTo(Result::class, 'exam_id');
    }
    public function Religion()
    {
        return $this->belongsTo(Religion::class,'religion_id');
    }
}
