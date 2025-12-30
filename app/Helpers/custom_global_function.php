<?php

use App\Models\Examination\Exam;
use App\Models\Examination\ExamSetupTitle;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Permission;
use App\Models\Student\Student;
use App\Models\Subject\Subject;
use App\Models\RoleHasPermission;
use App\Models\UserHasRole;
use App\Models\Examination\Grade;
use App\Models\Examination\Mark;
use App\Models\UserInformation;
use Illuminate\Support\Facades\DB;
function positionInClass($exam_id, $class_id, $session_id = null, $group_id = null, $section_id = null, $student_id = null)
{
    $students = Student::when($class_id, function($q) use($class_id) {
            $q->where('class_id', $class_id);
        })->when($session_id, function($q) use($session_id) {
            $q->where('session_id', $session_id);
        })->when($group_id, function($q) use($group_id) {
            $q->where('group_id', $group_id);
        })->when($section_id, function($q) use($section_id) {
            $q->where('section_id', $section_id);
        })->orderBy('id')->get();

    $merit_list = [];
    foreach ($students as $key => $student) {
        $mark_details = Mark::join('students', 'students.id', 'marks.student_id')
            ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
            ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
            ->join('grades', 'grades.id', 'marks.grade_id')
            ->where('students.id', $student->id)
            ->where('marks.exam_id', $exam_id)
            ->select('exam_setups.subject_id as subject_id', 'marks.total_marks as mark', 'grades.gpa as gpa',
                'grades.name as grade', 'subjects.type as type', 'subjects.subject_code as subject_code')
            ->get();

        $constant_gpa = 0;
        $optional_gpa = 0;
        $subject = 0;
        $student_fail = false;

        foreach ($mark_details as $key => $mark) {
            if ($mark->type != '2' && $mark->type != '3') {
                $constant_gpa += $mark->gpa;
                $subject++;
                if ($mark->gpa == 0) {
                    $student_fail = true;
                }
            }
            if ($mark->type == '2') {
                if ($mark->gpa > 2) {
                    $optional_gpa += $mark->gpa - 2;
                }
            }
        }
        $total_gpa = ($constant_gpa + $optional_gpa) / ($subject == 0 ? 1 : $subject);
        $total_mark = $mark_details->sum('mark');

        $marks['total_mark'] = $total_mark;
        $marks['student_id'] = $student->id;
        $marks['name'] = $student->name;
        $marks['roll'] = $student->roll_number;

        if ($student_fail) {
            $marks['gpa'] = number_format(0.00, 2);
        } else {
            $marks['gpa'] = $total_gpa > 5 ? number_format(5.00, 2) : number_format($total_gpa, 2);
        }

        array_push($merit_list, $marks);
    } 

    $final_result = collect($merit_list)->sortByDesc('total_mark')->sortByDesc('gpa')->values()->all();
    $position = 0;

    foreach ($final_result as $key => $student) {
        $position++;
        if ($student['student_id'] == $student_id) {
            break;
        }
    }

    return $position;
}


/**
 * get index evaluation item 
 **/
function getEvaluation($studentId, $examId, $subjectId, $indexId) {
    // find the index evaluate item 
    $evaluation = DB::table('index_evaluate_items')
        ->join('index_evaluate', 'index_evaluate.id', 'index_evaluate_items.index_evaluate_id')
        ->where('index_evaluate.student_id', $studentId ?? null)
        ->where('index_evaluate.exam_id', $examId ?? null)
        ->where('index_evaluate.subject_id', $subjectId ?? null)
        ->where('index_evaluate_items.index_id', $index->id)
        ->first();
 
    // 01722535105 - redex parcel
        
    return $evaluation;
}

function settings() {
    return DB::table('phones')->first();
}

function getOrdinalNumber($number) {
    $suffixes = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
    
    if (($number % 100) >= 11 && ($number % 100) <= 13) {
        return $number . 'th';
    } else {
        return $number . $suffixes[$number % 10];
    }
}

    function userHasPermission($permission){
            
            $user = auth()->user()->id;
            $role = UserHasRole::where('user_id',$user)->first();

            $permission = Permission::where('name',$permission)->first();
            if($permission && $role)
            {
                $valide = RoleHasPermission::where(['role_id'=>$role->role_id,'permission_id'=>$permission->id])->first();
                if($valide){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }


    }

    function hasNotPermission(){
        return abort(500, "you has not permission");
    }

    function branchName(){
        return Auth()->user()->branch_id;
    }

    function examination($id){
        return Exam::find($id)->name;
    }

    function examsetuptitle(){
        return ExamSetupTitle::all();
    }
    
    function students(){
        return Student::count();
    }
    
    function grade()
    {
        return Grade::orderBy('gpa','desc')->get();
    }
    function subjects($details){
        
        return Subject::join('subject_assign_classes','subject_assign_classes.subject_id','subjects.id')
            ->join('exam_setups','exam_setups.subject_id','subjects.id')
            ->where('subject_assign_classes.class_id',$details['class_id'])
            ->where('exam_setups.class_id',$details['class_id'])
            ->where('exam_setups.group_id',$details['group_id'])
            ->where('subject_assign_classes.group_id',$details['group_id'])
            ->where('exam_setups.exam_id',$details['exam_id'])
            ->select('subjects.*')
            ->get();
    }

    function mark($id,$exam_id){
        return Mark::join('students','students.id','marks.student_id')
                ->join('exam_setups','exam_setups.id','marks.exam_setup_id')
                ->join('subjects','subjects.id','exam_setups.subject_id')
                ->join('grades','grades.id','marks.grade_id')
                ->where('students.id',$id)->where('exam_setups.exam_id',$exam_id)
                ->select('exam_setups.subject_id as subject_id','marks.total_marks as mark','grades.gpa as gpa',
                    'grades.name as grade','subjects.type as type','subjects.subject_code as subject_code')
                ->get();
        // return Mark::join('students','students.id','marks.student_id')
        //         ->join('exam_setups','exam_setups.id','marks.exam_setup_id')
        //         ->join('subjects','subjects.id','exam_setups.subject_id')
        //         ->join('grades','grades.id','marks.grade_id')
        //         ->where('students.id',$id)->where('exam_setups.exam_id',$exam_id)
        //         ->select('exam_setups.subject_id as subject_id','marks.total_marks as mark','grades.gpa as gpa',
        //             'grades.name as grade','subjects.type as type','subjects.subject_code as subject_code')
        //         ->get();
    }


