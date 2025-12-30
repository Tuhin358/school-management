<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use App\Models\Examination\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function onlineExamIndex() {
        $exams = DB::table('online_exams')
            ->join('classes', 'classes.id', 'online_exams.class_id')
            ->select('online_exams.*', 'classes.name as class')
            ->get();
        
        return view('components.online-exams.index', compact('exams'));
    }
    
    public function onlineExamCreate() {
        $classes = DB::table('classes')->get();
        $sections = DB::table('sections')->get();
        $groups = DB::table('groups')->get();
        $subjects = DB::table('subjects')->get();
        $questions = DB::table('questions')->get();
        
        return view('components.online-exams.create', compact('classes', 'sections', 'groups', 'subjects', 'questions'));
    }
     
    public function onlineExamStore(Request $request) {
        $data = $this->validate($request, [
                'name' => 'required',
                'class_id' => 'required',
                'subject_id' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
                'allowed_time' => 'required',
                'questions' => 'required'
            ]);
             
        DB::beginTransaction();
        try {
            $data['description'] = $request->description;
            $data['group_id'] = $request->group_id;
            $data['section_id'] = $request->section_id; 
            $questions = $data['questions'];
            
            unset($data['questions']);
            $examId = DB::table('online_exams')->insertGetId($data); 
            
            foreach($questions as $q) {
                DB::table('online_exam_question')->insert(['exam_id' => $examId, 'question_id' => $q]);
            }
            
            DB::commit();
            return redirect()->route('backend.online-exam.index')->with('success', 'Exam created');
        } catch(\Exeption $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }
    
    public function onlineExamEdit($id) {
        $exam = DB::table('online_exams')->where('id', $id)->first();
        $classes = DB::table('classes')->get();
        $sections = DB::table('sections')->get();
        $groups = DB::table('groups')->get();
        $subjects = DB::table('subjects')->get();
        $questions = DB::table('questions')->get();
        
        return view('components.online-exams.edit', compact('classes', 'sections', 'groups', 'subjects', 'questions', 'exam'));   
    }
     
    public function onlineExamUpdate(Request $request, $id)
    {
        $data = $this->validate($request, [
            'name' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'allowed_time' => 'required',
            'questions' => 'required'
        ]);
    
        DB::beginTransaction();
        try {
            $data['description'] = $request->description;
            $data['group_id'] = $request->group_id;
            $data['section_id'] = $request->section_id;
            $questions = $data['questions'];
    
            unset($data['questions']);
            DB::table('online_exams')->where('id', $id)->update($data);
    
            DB::table('online_exam_question')->where('exam_id', $id)->delete();
    
            foreach ($questions as $q) {
                DB::table('online_exam_question')->insert(['exam_id' => $id, 'question_id' => $q]);
            }
    
            DB::commit();
            return redirect()->route('backend.online-exam.index')->with('success', 'Exam updated');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }

    public function onlineExamDestroy($id) {
        DB::table('online_exam_question')->where('exam_id', $id)->delete();
        DB::table('online_exams')->where('id', $id)->delete();
        
        return back()->with('success', 'Exam deleted');
    }
    
    public function questionIndex(Request $request) {
        $questions = DB::table('questions')
            ->join('subjects', 'subjects.id', 'questions.subject_id')
            ->select('questions.*', 'subjects.name as subject')
            ->get();
            
        return view('components.online-exams.questions.index', compact('questions'));
    }
    
    public function questionCreate() { 
        $subjects = DB::table('subjects')->get();
        
        return view('components.online-exams.questions.create', compact('subjects'));
    }
    
    public function questionEdit($id) {
        $question = DB::table('questions')->where('id', $id)->first();
        $subjects = DB::table('subjects')->get();
        
        return view('components.online-exams.questions.edit', compact('subjects', 'question'));
    }
    
    public function questionUpdate(Request $request, $id) {
        $data = $this->validate($request,[
            'name' => 'required',
            'mark' => 'required',
            'subject_id' => 'required',
            'type' => 'required',
            'answers' => 'required'
        ]);
        
        DB::beginTransaction();
        
        try { 
            $answers = $data['answers'];
            unset($data['answers']);
            DB::table('questions')->where('id', $id)->update($data);
            
            $trueAnswers = $request->true_answers; 
            
            DB::table('answers')->where(['question_id' => $id])->delete();
            foreach($answers as $index => $answer) {
                if(!$answer) continue;
                
                $correct = false;
                
                if($data['type'] == 'text') $correct = true;
                else {
                    $correct = isset($trueAnswers[$index]) && $trueAnswers[$index] == '1';
                }
                
                DB::table('answers')
                ->insert([
                        'question_id' => $id,
                        'text' => $answer,
                        'correct' => $correct
                    ]);
            }
            
            DB::commit();
            return redirect()->route('backend.online-exam.question.index')->with('success', 'Question updated');
        } catch(\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }

    public function questionStore(Request $request) {
        $data = $this->validate($request,[
            'name' => 'required', 
            'subject_id' => 'required',
            'type' => 'required',
            'answers' => 'required'
        ]);
        
        DB::beginTransaction();
        try {
            $data['mark'] = $request->mark; 
            $answers = $data['answers'];
            unset($data['answers']);
            
            $questionId = DB::table('questions')
                ->insertGetId($data);
            
            $trueAnswers = $request->true_answers; 
            foreach($answers as $index => $answer) {
                if(!$answer) continue;
                
                $correct = false;
                
                if($data['type'] == 'text') $correct = true;
                else {
                    $correct = $trueAnswers[$index] == 'on';
                }
                
                DB::table('answers')
                    ->insert([
                            'question_id' => $questionId,
                            'text' => $answer,
                            'correct' => $correct
                        ]);
            }
            
            DB::commit();
            return redirect()->route('backend.online-exam.question.index')->with('success', 'Question created successfully.');
        } catch(\Exeption $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
        
    }
    
    public function questionDestroy($id) {
        DB::beginTransaction();
        try {
            DB::table('answers')->where('question_id', $id)->delete();
            DB::table('questions')->where('id', $id)->delete();
            
            DB::commit();
            return back()->with('success', 'Question deleted');
        } catch(\Exeption $e) {
            dd($e->getMessage());
            DB::rollBack();
        }
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $exams = Exam::orderBy('name','asc')->get();
        return view('components.examination.exam',compact('exams'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        Exam::create(['name' => $request->name]);
        return redirect()->route('backend.exam.index')->with('success','Exam Create Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Exam::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate(['name' => 'required']);
        Exam::find($request->update_id)->update(['name' => $request->name]);
        return redirect()->route('backend.exam.index')->with('success','Exam Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Exam::find($id)->delete();
        return redirect()->route('backend.exam.index')->with('success','Exam Deleted Successfully');
    }
}
