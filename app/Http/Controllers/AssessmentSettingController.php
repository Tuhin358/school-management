<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB; 
use App\Models\ProficiencyIndex;
use App\Models\BehaviourIndex;

class AssessmentSettingController extends Controller
{
    public function __construct() {
        app()->setLocale('bn');
    }
    
     /**
     * Behaviour Index(BI)
     * Upload CSV for student's
     **/
    public function uploadBiCsv(Request $request)
    {
        $this->validate($request, [
            'exam_id' => 'required',
            'csv_file' => 'required',
            // 'subject_id' => 'required',
            'class_id' => 'required'
        ]);
        
        DB::beginTransaction();
        try {
            $classId = $request->class_id;
            $examId = $request->exam_id;
            $subjectId = $request->subject_id;
            $sectionId = $request->section_id;
            $groupId = $request->group_id;
        
            $csvFile = $request->file('csv_file');
            $rows = array_map('str_getcsv', file($csvFile)); 
        
            // Remove the header row from the CSV data
            $header = array_shift($rows); 
            
            foreach ($rows as $row) {
                // Extract the student's roll number from the CSV row
                $rollNumber = $row[0];
                
                // Find the student's ID based on the class, section, and roll number
                $studentId = DB::table('students')
                    ->where('class_id', $classId)
                    ->where('section_id', $sectionId)
                    ->where('roll_number', $rollNumber)
                    ->value('id'); 
                    
                if ($studentId) {
                    // Insert the record into the 'index_evaluate' table
                    $indexEvaluateId = DB::table('bi_index_evaluate')
                        ->insertGetId([
                            'student_id' => $studentId,
                            'exam_id' => $examId,
                            'subject_id' => $subjectId,
                        ]);
                     
                    // Process each column in the CSV row
                    for ($i = 2; $i < count($row); $i++) {
                        $columnName = $header[$i];
        
                        // Find the index ID based on the column name (point)
                        $biIndexId = DB::table('behaviour_indices')
                            ->join('bi_subject', 'bi_subject.behaviour_index_id', 'behaviour_indices.id')
                            ->where('behaviour_indices.id', $columnName)
                            ->where('bi_subject.subject_id', $subjectId)
                            ->where('behaviour_indices.class_id', $classId)
                            ->value('behaviour_indices.id');
        
                        if ($biIndexId) { 
                            DB::table('bi_index_evaluate_items')
                            ->insert([
                                'bi_index_id' => $biIndexId,
                                'index_evaluate_id' => $indexEvaluateId,
                                'correct_column' => intval($row[$i]),
                            ]);
                        }
                    }
                }
            }
            
            DB::commit();
            return back()->with('success', 'Inserted successfully'); 
        } catch(\Exception $e) {
            DB::rollBack();
            dd($e->getMessage(), $e->getMessage());
        }
    }
    
    /**
     * Proficiency Index(PI)
     * Upload CSV for student's with
     **/
    public function uploadPiCsv(Request $request)
    {
        $this->validate($request, [
            'exam_id' => 'required',
            'csv_file' => 'required',
            'subject_id' => 'required',
            'class_id' => 'required'
        ]);
        
        DB::beginTransaction();
    
        try {
            $classId = $request->class_id;
            $examId = $request->exam_id;
            $subjectId = $request->subject_id;
            $sectionId = $request->section_id;
            $groupId = $request->group_id;
        
            $csvFile = $request->file('csv_file');
            $rows = array_map('str_getcsv', file($csvFile)); 
        
            // Remove the header row from the CSV data
            $header = array_shift($rows); 
           
            
            foreach ($rows as $row) {
                // Extract the student's roll number from the CSV row
                $rollNumber = $row[0]; 
                // Find the student's ID based on the class, section, and roll number
                $studentId = DB::table('students')
                    ->where('class_id', $classId)
                    ->where('section_id', $sectionId)
                    ->where('roll_number', $rollNumber)
                    ->value('id'); 
                     
                if ($studentId) {
                    // Insert the record into the 'index_evaluate' table
                    $indexEvaluateId = DB::table('index_evaluate')
                        ->insertGetId([
                            'student_id' => $studentId,
                            'exam_id' => $examId,
                            'subject_id' => $subjectId,
                        ]);
                     
                    // Process each column in the CSV row
                    for ($i = 2; $i < count($row); $i++) {
                        $columnName = $header[$i]; 
                        // Find the index ID based on the column name (point)
                        $indexId = DB::table('proficiency_indices')
                            ->where('point', $columnName)
                            ->where('subject_id', $subjectId)
                            ->where('class_id', $classId)
                            ->value('id'); 
                        if ($indexId) { 
                            // Insert the record into the 'index_evaluate_items' table
                            DB::table('index_evaluate_items')
                            ->insert([
                                'index_id' => $indexId,
                                'index_evaluate_id' => $indexEvaluateId,
                                'correct_column' => intval($row[$i]),
                            ]);
                        }
                    }
                }
            }
            
            DB::commit();
            return back()->with('success', 'Inserted indexes');
            // Return a response or redirect to indicate success
        } catch(\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }

    
    /**
     * Behaviour Index(BI)
     * Download Student's filtered by class, section, subject
     * associated with setted up exam index 
     **/
    public function downloadBiCsv(Request $request)
    {
        $classId  = $request->class_id;
        $sectionId  = $request->section_id;
        $subjectId  = $request->subject_id;
        
        // get all names(class, section, subject)
        $className = DB::table('classes')->where('id', $classId)->first()->name ?? '';
        $sectionName = DB::table('sections')->where('id', $sectionId)->first()->name ?? '';
        $subjectName = DB::table('subjects')->where('id', $subjectId)->first()->name ?? '';
         
        $indices = BehaviourIndex::query();
            
        $indices->when($classId, function($q) use($classId) {
           $q->where('class_id', $classId); 
        });
        
        $indices = $indices->get();
        
        $query = DB::table('students')
            ->when($classId, function($query) use($classId) {
                $query->where('class_id', $classId);
            })            
            ->when($sectionId, function($query) use($sectionId) {
                $query->where('section_id', $sectionId);
            })         
            ->select('students.*')
            ->get(); 
            
        // student objects to students array
        $students = [];
        foreach ($query as $student) {
            $students[] = (array) $student;
        }
    
        // csv cols
        $columns = [
            'Roll Number' => 'roll_number',
            'Name' => 'name' 
        ];
        
        // add index labels as cols
        foreach ($indices as $index) {
            $columnLabel = $index->id; 
            $columns[$columnLabel] = '';
        }
        
        // custom file name 
        $fileName = 'bi_' . $className . '_' . $sectionName . '_' . $subjectName. '.csv';

        // get the csv
        $csv = $this->generateCsv($students, $columns);
    
        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
    
    /**
     * Proficiency Index(PI)
     * Download Student's filtered by class, section, subject
     * associated with setted up exam index 
     **/
    public function downloadCsv(Request $request)
    {
        $classId  = $request->class_id;
        $sectionId  = $request->section_id;
        $subjectId  = $request->subject_id;
        
        // get all names(class, section, subject)
        $className = DB::table('classes')->where('id', $classId)->first()->name ?? '';
        $sectionName = DB::table('sections')->where('id', $sectionId)->first()->name ?? '';
        $subjectName = DB::table('subjects')->where('id', $subjectId)->first()->name ?? '';
        
        $indices = DB::table('exam_index')
            ->where('exam_index.subject_id', $subjectId)
            ->where('exam_index.class_id', $classId)
            ->join('proficiency_indices', 'proficiency_indices.id', 'exam_index.index_id')
            ->select('proficiency_indices.point')
            ->get();
        
        $query = DB::table('students')
            ->when($classId, function($query) use($classId) {
                $query->where('class_id', $classId);
            })            
            ->when($sectionId, function($query) use($sectionId) {
                $query->where('section_id', $sectionId);
            })         
            ->select('students.*')
            ->get(); 
            
        // student objects to students array
        $students = [];
        foreach ($query as $student) {
            $students[] = (array) $student;
        }
    
        // csv cols
        $columns = [
            'Roll Number' => 'roll_number',
            'Name' => 'name' 
        ];
        
        // add index labels as cols
        foreach ($indices as $index) {
            $columnLabel = $index->point; 
            $columns[$columnLabel] = '';
        }
        
        // custom file name 
        $fileName = $className . '_' . $sectionName . '_' . $subjectName. '.csv';

        // get the csv
        $csv = $this->generateCsv($students, $columns);
    
        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
    
    private function generateCsv($data, $columns)
    {
        $output = fopen('php://temp', 'w');
    
        // Write the UTF-8 Byte Order Mark (BOM) to indicate encoding
        fwrite($output, "\xEF\xBB\xBF");
        
        // Write the column headers
        fputcsv($output, array_keys($columns));
        
    
        // Write the data rows
        foreach ($data as $row) {
            $rowData = [];
    
            foreach ($columns as $column) {
                $rowData[] = $row[$column] ?? '';
            }
    
            fputcsv($output, $rowData);
        }
    
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
    
        return $csv;
    }
    
    
    /**
     * Proficiency setting with exam
     * get via ajax for now
     **/
    public function biIndex() { 
        if(request()->ajax()) {
            $examId = request()->get('exam_id');
            $classId = request()->get('class_id');
            $sectionId = request()->get('seciton_id');
            $subjectId = request()->get('subject_id');
            
            $items = BehaviourIndex::query();
            
            $items->when($classId, function($q) use($classId) {
               $q->where('class_id', $classId); 
            })->when($sectionId, function($q) use($sectionId) {
                $q->where('section_id', $sectionId);
            }); 
            
            $items = $items->get();
            
            $table = '<table class="table">';
            $table .= '<thead>';
            $table .= '<tr>';
            $table .= '<td>SL</td>';
            $table .= '<td>Point</td>';
            $table .= '<td>Behaviour Index</td>';
            $table .= '<td>Check</td>';
            $table .= '</tr>';
            $table .= '</thead>'; 
        
            $cnt = 1;
            foreach($items as $item) {
                // check exam already savedor not
                $foundExamSetup = DB::table('exam_index')->where('exam_id', $examId)->where('index_id', $item->id)->count() > 0;
                
                $table .= '<tr>';
                $table .= '<td>' . $cnt . '</td>';
                $table .= '<td>' . $item->point . ' - ' .$item->id  . '</td>';
                $table .= '<td>' . $item->index_name . '</td>';
                $table .= '<td>';
                $table .= '<input type="checkbox"'. ($foundExamSetup ? ' checked ' : '')  .'name="checked[';
                $table .= $item->id . ']" />';
                $table .= '</td>';
                $table .= '<input type="hidden" name="index_ids[]" value="'. $item->id .'" />';   
                $table .= '</tr>';
                $cnt++;
            }
            
            $table .= '</table>';
            
            return $table;
        }
        
        return view('pro-index.setting.index');
    }
    /**
     * Proficiency setting with exam
     * get via ajax for now
     **/
    public function index() { 
        if(request()->ajax()) {
            $examId = request()->get('exam_id');
            $classId = request()->get('class_id');
            $sectionId = request()->get('seciton_id');
            $subjectId = request()->get('subject_id');
            
            $items = ProficiencyIndex::query();
            
            $items->when($classId, function($q) use($classId) {
               $q->where('class_id', $classId); 
            })->when($sectionId, function($q) use($sectionId) {
                $q->where('section_id', $sectionId);
            })->when($subjectId, function($q) use($subjectId) {
                $q->where('subject_id', $subjectId);
            });
            
            $items = $items->get();
            
            $table = '<table class="table">';
            $table .= '<thead>';
            $table .= '<tr>';
            $table .= '<td>SL</td>';
            $table .= '<td>Point</td>';
            $table .= '<td>Proficiency Index</td>';
            $table .= '<td>Check</td>';
            $table .= '</tr>';
            $table .= '</thead>'; 
        
            $cnt = 1;
            foreach($items as $item) {
                // check exam already savedor not
                $foundExamSetup = DB::table('exam_index')->where('exam_id', $examId)->where('index_id', $item->id)->count() > 0;
                
                $table .= '<tr>';
                $table .= '<td>' . $cnt . '</td>';
                $table .= '<td>' . $item->point . ' - ' .$item->point_copy  . '</td>';
                $table .= '<td>' . $item->index_name . '</td>';
                $table .= '<td>';
                $table .= '<input type="checkbox"'. ($foundExamSetup ? ' checked ' : '')  .'name="checked[';
                $table .= $item->id . ']" />';
                $table .= '</td>';
                $table .= '<input type="hidden" name="index_ids[]" value="'. $item->id .'" />';   
                $table .= '</tr>';
                $cnt++;
            }
            
            $table .= '</table>';
            
            return $table;
        }
        
        return view('pro-index.setting.index');
    }
    
    public function create() { 
        return view('pro-index.setting.create');
    }
    
    public function postPiInput(Request $request) {
        DB::beginTransaction();
        
        try {
            $alreadyEvaluated = DB::table('index_evaluate')
                ->where('student_id', $request->student_id)
                ->where('exam_id', $request->exam_id)
                ->where('subject_id', $request->subject_id)
                ->count();
            
            if($alreadyEvaluated == 0) {
                $evaluateId = DB::table('index_evaluate')->insertGetId([
                    'student_id' => $request->student_id,
                    'exam_id' => $request->exam_id,
                    'subject_id' => $request->subject_id,
                ]);
                     
                    
                foreach($request->index_level as $index_id => $index_col_val) {
                    $column = str_replace("index_level_", "", $index_col_val);
                    
                    DB::table('index_evaluate_items')->insert([
                        'index_id' => $index_id,
                        'index_evaluate_id' => $evaluateId,
                        'correct_column' => $column
                    ]);
                }
            }
            
            DB::commit();
            return back()->with('success', 'Evaluated successfully !');
        } catch(\Exception $e) {
            DB::rollBack();
            dd($e->getMessage(), $e->getLine());
        }
    }
    
    public function postBiInput(Request $request) {
        DB::beginTransaction();
        
        try {
            $alreadyEvaluated = DB::table('bi_index_evaluate')
                ->where('student_id', $request->student_id)
                ->where('exam_id', $request->exam_id)
                ->where('subject_id', $request->subject_id)
                ->count();
            
            if($alreadyEvaluated == 0) {
                $evaluateId = DB::table('bi_index_evaluate')->insertGetId([
                    'student_id' => $request->student_id,
                    'exam_id' => $request->exam_id,
                    'subject_id' => $request->subject_id,
                ]);
                     
                    
                foreach($request->index_level as $index_id => $index_col_val) {
                    $column = str_replace("index_level_", "", $index_col_val);
                    
                    DB::table('bi_index_evaluate_items')->insert([
                        'bi_index_id' => $index_id,
                        'index_evaluate_id' => $evaluateId,
                        'correct_column' => $column
                    ]);
                }
            }
            
            DB::commit();
            return back()->with('success', 'Evaluated successfully !');
        } catch(\Exception $e) {
            DB::rollBack();
            dd($e->getMessage(), $e->getLine());
        }
    }
    
    /**
     * Get Pi Transcript
     **/
    public function piTranscript(Request $request) {
        $exam_id = $request->exam_id;
        $class_id = $request->class_id;
        $section_id = $request->section_id; 
        $group_id = $request->group_id; 
        $subject_id = $request->subject_id;
        $student_id = $request->student_id;
        
        if(!$exam_id || !$class_id || !$subject_id) {
            return view('pro-index.pi-transcript')->with('error', 'Please select a valid combination');
        }
        
        
        $students = DB::table('students');
        $students = $students->when($student_id, function($q) use($student_id) {
            $q->where('students.id', $student_id);
        })->when($section_id, function($q) use($section_id) {
            $q->where('students.section_id', $section_id);
        })->when($group_id, function($q) use($group_id) {
            $q->where('students.group_id', $group_id);
        })->when($class_id, function($q) use($class_id) {
            $q->where('students.class_id', $class_id);
        })
            ->orderBy('roll_number')
            ->get();
             
        $examId = $exam_id;
        $subjectId = $subject_id;
        $classId = $class_id;
         
        
        return view('pro-index.pi-transcript-printable', compact('students', 'examId', 'subjectId','classId'));
    }
    
    /**
     * View PI Result
     **/
    public function piResult(Request $request) {
        $exam_id = $request->exam_id;
        $class_id = $request->class_id;
        $section_id = $request->section_id; 
        $group_id = $request->group_id; 
        $subject_id = $request->subject_id;
        $student_id = $request->student_id;
        
        if(!$exam_id || !$class_id || !$subject_id) {
            return view('pro-index.pi-result')->with('error', 'Please select a valid combination');
        }
        
        // delete pi's
        if($request->delete === 'true' || $request->delete === true) {
            $student_ids = DB::table('students')
                ->where('class_id', $class_id)
                ->when($section_id, function($q) use($section_id) {
                    $q->where('section_id', $section_id);
                })
                ->when($group_id, function($q) use( $group_id) {
                    $q->where('group_id', $group_id);
                })
                    ->pluck('id')
                    ->toArray();
                
            DB::table('index_evaluate')
                ->whereIn('student_id', $student_ids)
                ->delete();
            
            session()->put('success', 'Result deleted');
        }
        
        
        $students = DB::table('students');
        $students = $students->when($student_id, function($q) use($student_id) {
            $q->where('students.student_id', $student_id);
        })->when($section_id, function($q) use($section_id) {
            $q->where('students.section_id', $section_id);
        })->when($group_id, function($q) use($group_id) {
            $q->where('students.group_id', $group_id);
        })->when($class_id, function($q) use($class_id) {
            $q->where('students.class_id', $class_id);
        })
            ->orderBy('roll_number')
            ->get();
             
        $examId = $exam_id;
        $subjectId = $subject_id;
        $classId = $class_id;
        $sectionId = $section_id;
        
        return view('pro-index.pi-result', compact('students', 'examId', 'subjectId','classId', 'sectionId'));
    }
     

    /**
     * View BI Result
     **/
    public function biResult(Request $request) {
        $exam_id = $request->exam_id;
        $class_id = $request->class_id;
        $section_id = $request->section_id; 
        $group_id = $request->group_id; 
        $subject_id = $request->subject_id;
        $student_id = $request->student_id;
        
        if(!$exam_id || !$class_id) {
            return view('pro-index.bi-transcript')->with('error', 'Please select a valid combination');
        }
        
        
        $students = DB::table('students');
        $students = $students->when($student_id, function($q) use($student_id) {
            $q->where('students.id', $student_id);
        })->when($section_id, function($q) use($section_id) {
            $q->where('students.section_id', $section_id);
        })->when($group_id, function($q) use($group_id) {
            $q->where('students.group_id', $group_id);
        })->when($class_id, function($q) use($class_id) {
            $q->where('students.class_id', $class_id);
        })
            ->orderBy('roll_number')
            ->get();
             
        $examId = $exam_id;
        $subjectId = $subject_id;
        $classId = $class_id;
         
        
        return view('pro-index.bi-transcript-printable', compact('students', 'examId', 'subjectId','classId'));
    }     
    
    /**
     * Get student's list by filtering for 
     * inputting their marks(index)
     **/
    public function getPiInput() {
        $examId = request()->get('exam_id');
        $classId = request()->get('class_id');
        $sectionId = request()->get('section_id');
        $subjectId = request()->get('subject_id');
        

        
        $students = DB::table('students');
        
        $indexList = ProficiencyIndex::join('exam_index', 'exam_index.index_id', 'proficiency_indices.id')
            ->where('exam_index.exam_id', $examId)
            ->where('exam_index.class_id', $classId)
            ->where('exam_index.subject_id', $subjectId)
            ->get();
        
        $students->when($classId, function($q) use($classId) {
           $q->where('class_id', $classId); 
        })->when($sectionId, function($q) use($sectionId) {
            $q->where('section_id', $sectionId);
        });
        
        $students = $students->get();
        
        return view('pro-index.pi-index-input', compact('students', 'indexList', 'examId', 'subjectId'));
    }

    /**
     * Get student's list by filtering for 
     * inputting their marks(index)
     **/
    public function getBiInput() {
        $examId = request()->get('exam_id');
        $classId = request()->get('class_id');
        $sectionId = request()->get('section_id');
        $subjectId = request()->get('subject_id');
        
        $students = DB::table('students');
        
        $indexList = DB::table('behaviour_indices')
            ->join('bi_subject', 'bi_subject.behaviour_index_id', 'behaviour_indices.id')
            ->where('behaviour_indices.class_id', $classId)
            ->where('bi_subject.subject_id', $subjectId)
            ->get();
        
        $students->when($classId, function($q) use($classId) {
           $q->where('class_id', $classId); 
        })->when($sectionId, function($q) use($sectionId) {
            $q->where('section_id', $sectionId);
        });
        
        $students = $students->get();
        
        return view('pro-index.bi-index-input', compact('students', 'indexList', 'examId', 'subjectId'));
    }
    
    public function store(Request $request) {  
    	$data = $this->validate($request, [
    		'exam_id' => 'required',
    		'class_id' => 'required',
    		'index_ids' => 'required',
    	]);
    	  
    	DB::beginTransaction();

    	try {    	
        	$checked = $request->checked ?? [];
        	$subject_id = $request->subject_id ?? null;
 
        	foreach($data['index_ids'] as $index_id) {
    	        if (array_key_exists($index_id, $checked)) {
    	           
    	           $foundAlready = DB::table('exam_index')
    	                ->where('class_id', $data['class_id'])
    	                ->where('exam_id', $data['exam_id'])
    	                ->where('index_id', $index_id)
    	                ->count();
    
    	           if($foundAlready === 0) {
    	               DB::table('exam_index')->insert([
    	                   'index_id' => $index_id,
    	                   'exam_id' => $data['exam_id'],
    	                   'class_id' => $data['class_id'],
    	                   'subject_id' => $subject_id
    	               ]);
    	           }
                } else {
    	           $foundAlready = DB::table('exam_index')
    	                ->where('class_id', $data['class_id'])
    	                ->where('exam_id', $data['exam_id'])
    	                ->where('index_id', $index_id)
    	                ->delete();
                }
        	}
        	
        	 DB::commit();
            return redirect()->route('backend.pro-index.setting.index')->with('success', __('Created successfully'));
    	    
    	} catch(\Exception $e) {
    	    DB::rollBack();
    	    dd($e->getMessage());
    	}
    }
    
    public function edit($id) { 
        return view('pro-index.setting.edit');
    }
    
    public function update(Request $request, $id) { 
        
        return redirect()->route('backend.pro-index.setting.index')->with('success', __('Updated successfully'));
    }
    
    public function destroy($id) {
        $proficiencyIndex = ProficiencyIndex::findOrFail($id);
        $proficiencyIndex->delete();
        
        return redirect()->route('backend.pro-index.setting.index')->with('success', 'Deleted successfully');
    }
}
