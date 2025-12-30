<?php

namespace App\Http\Controllers;

use App\Models\Student\Student;
use App\Models\StudentHomework;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
 

class StudentDashboardController extends Controller
{
    public function studentExamList() {
        return view('students.exam.index');
    }
    
    public function attendExam($examId) {
        $questions = DB::table('online_exam_question')
                ->join('questions', 'online_exam_question.question_id', '=', 'questions.id')
                ->where('online_exam_question.exam_id', $examId)
                ->select('questions.id', 'questions.name')
                ->get();
 
        return view('students.exam.attend-exam', compact('questions'));
    }
    
    public function studentDashboard()
    {
        return view('students.dashboard');
    }

    public function studentProfile()
    {
        return view('students.profile.index');
    }

    public function studentFees()
    {
        return view('students.fees.index');
    }

    public function update_password(Request $request)
    {
        $data = $this->validate($request, [
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = Auth::user();
        if (!Hash::check($data['old_password'], $user->password)) {
            return back()->with('error', 'Old password does not match');
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return back()->with('success', 'Password updated');
    }
    
    function homework()
    {
        return view('students.homework.index');
    }
    
    function homeworkStore(Request $request)
    {
        $validated  = $this->validate($request, [
            'homework_id' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $student = Student::with('gender')->where('student_unique_id', intval(auth()->user()->username))->first();
            $homework = StudentHomework::where(['student_id' => $student->id, 'homework_id' => $request->homework_id])->first();
            if ($homework) {
                $files = explode(',',$homework->documents);
                foreach ($files as $key => $value) {
                    $file = '/upload/student_submits/' . $value;
                    if (Storage::exists($file)) {
                        Storage::delete($file);
                    }
                }
                $document_name = '';
                foreach ($request->file('document') as $key => $document) {
                    $prefix = strlen($document_name) > 0 ? ',' : '';
                    $name = time() .  '.' . $document->getClientOriginalExtension();

                    $document->move(public_path('/upload/student_submits'), $name);

                    $document_name .= $prefix . $name;
                }
                $homework->fill([
                    'documents' => $document_name,
                ]);
                $homework->save();
            } else {
                $data = new StudentHomework();
                $data->student_id = $student->id;
                $data->homework_id = $request->homework_id;
                $document_name = '';

                foreach ($request->file('document') as $key => $document) {
                    $prefix = strlen($document_name) > 0 ? ',' : '';
                    $name = time() .  '.' . $document->getClientOriginalExtension();

                    $document->move(public_path('/upload/student_submits'), $name);

                    $document_name .= $prefix . $name;
                }
                $data->documents = $document_name;
                $data->save();
            }
            DB::commit();
        } catch (Exception $th) {
            DB::rollBack();
            dd($th->getMessage());
        }
        return redirect()->route('students.homework')->with('success', 'Homework submitted successfully');
    }
}
