<?php

namespace App\Models;

use App\Models\Student\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentHomework extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    function student() {
        return $this->belongsTo(Student::class,'student_id','id');
    }
    function homework() {
        return $this->belongsTo(Homework::class,'homework_id','id');
    }
}
