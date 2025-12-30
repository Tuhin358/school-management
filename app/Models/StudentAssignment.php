<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAssignment extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    function student() {
        return $this->belongsTo(Student::class,'student_id','id');
    }
    function assignment() {
        return $this->belongsTo(Assignment::class,'assignment_id','id');
    }
}
