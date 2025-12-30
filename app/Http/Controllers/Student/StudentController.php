<?php

namespace App\Http\Controllers\Student;

use Response;
use Exception;
use App\Models\User;
use App\Models\Religion;
use Illuminate\Http\Request;
use App\Imports\StudentImport;
use App\Models\Academic\Group;
use App\Models\Student\Student;
use App\Models\Academic\Classes;
use App\Models\Academic\Section;
use App\Models\Academic\Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{ 
    public function printStudentTestimonial($id) {
        $testi = DB::table('student_testimonials')->where('id', $id)->first();
        
        if($testi) {
            return view('print-student-testimonial', compact('testi'));
        } else {
            return back()->with('error', 'Testimonial not found');
        }
    }
    
    public function updateStudentTestimonial(Request $request, $id) {
         $request->validate([
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'gpa' => 'required|numeric|min:0|max:5',
            'roll_no' => 'required|string|max:20',
            'registration_no' => 'required|string|max:20',
            'session' => 'required|string|max:255',
            'dob' => 'required|date'
        ]);
         
     
        DB::table('student_testimonials')
            ->where(['id' => $id])
            ->update([
                'student_name' => $request->input('student_name'),
                'father_name' => $request->input('father_name'),
                'mother_name' => $request->input('mother_name'),
                'gpa' => $request->input('gpa'),
                'roll_no' => $request->input('roll_no'),
                'registration_no' => $request->input('registration_no'),
                'session' => $request->session,
                'dob' => $request->input('dob'),
                'group_name' => $request->input('group_name'),
            ]);
     
        return redirect()
            ->route('backend.get-student-testimonial.list')
            ->with('success', 'Student testimonial update successfully.');
    }
    
    
    public function editStudentTestimonial($id) {
        $testimonial = DB::table('student_testimonials')->where('id', $id)->first();
        
        return view('student-testimonial-view-edit', compact('testimonial'));
    }
    
    
    public function storeStudentTestimonial(Request $request) {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'gpa' => 'required|numeric|min:0|max:5',
            'roll_no' => 'required|string|max:20',
            'registration_no' => 'required|string|max:20',
            'session' => 'required|string|max:255',
            'dob' => 'required|date'
        ]);
     
        DB::table('student_testimonials')->insert([
            'student_name' => $request->input('student_name'),
            'father_name' => $request->input('father_name'),
            'mother_name' => $request->input('mother_name'),
            'gpa' => $request->input('gpa'),
            'roll_no' => $request->input('roll_no'),
            'registration_no' => $request->input('registration_no'),
            'session' => $request->input('session'),
            'dob' => $request->input('dob'),
            'group_name' => $request->input('group_name'),
        ]);
     
        return redirect()
            ->route('backend.get-student-testimonial.list')
            ->with('success', 'Student testimonial added successfully.');
    }
    
    public function deleteStudentTestimonial($id) {
        
        DB::beginTransaction();
        try {
            DB::table('student_testimonials')->where('id', $id)->delete();
            
            DB::commit();
            return back()->with('success', 'Deleted item successfully!');
        } catch(Exeption $e) {
            DB::rollBack();
            return back()->with('success', 'Something went wrong!');            
        }
    }

    
    public function createStudentTestimonial() {
        return view('student-testimonial-view-create');
    }
    
     /**
   * Get student tesimonial view
   */
   public function getStudentTestimonialList() {
       $testimonials = DB::table('student_testimonials')->get();
       return view('student-testimonial-view-list', compact('testimonials'));
   }
   
     /** 
   * Get student tesimonial view 
   */
   public function getStudentTestimonial() {
       return view('student-testimonial-view');
   }

  /**
   * Post student tesimonial view
   */ 
    public function postStudentTestimonial(Request $request) {
        // Validate the uploaded file
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048',
        ]);
        
        DB::beginTransaction();
        try {
            // Check if the file was uploaded successfully
            if ($request->hasFile('csv_file')) {
                $path = $request->file('csv_file')->getRealPath();
         
                $data = array_map('str_getcsv', file($path));
         
                $header = array_shift($data);
        
                // Insert data into the "student_testimonials" table using DB::table()->insert()
                foreach ($data as $row) {
                    DB::table('student_testimonials')->insert([
                        'id' => $row[0],
                        'student_name' => $row[1],
                        'father_name' => $row[2],
                        'mother_name' => $row[3],
                        'gpa' => $row[4],
                        'roll_no' => $row[5],
                        'registration_no' => $row[6],
                        'session' => $row[7],
                        'dob' => $row[8],
                        'year' => $row[9],
                        'gpa_maximum' => $row[10],
                    ]);
                }
        
                DB::commit();
                return back()->with('success', 'CSV file data has been inserted into the database.');
            }
        } catch(\Exepction $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to upload the CSV file.');
        }
    
        // If there was an issue with the file upload, redirect back with an error message
        return back()->with('error', 'Failed to upload the CSV file.');
    }
    
    
  public function index(Request $request)
  {
    if (!userHasPermission('student-index')) {
      hasNotPermission();
    }

    $section = Section::join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
      ->select('class_section_assigns.*', 'sections.*')
      ->get();
    $group = Group::join('class_assign_groups', 'class_assign_groups.group_id', 'groups.id')
      ->select('class_assign_groups.*', 'groups.*')
      ->get();
    if ($request->class_id) {
      $student = Student::where(['class_id' => $request->class_id, 'section_id' => $request->section_id, 'is_active' => 1, 'group_id' => $request->group_id])->orderBy('roll_number', 'asc')->get();
      
      return view('components.student.index', compact('section', 'student', 'group'));
    }
    return view('components.student.index', compact('section', 'group'));
  }

  public function getPendingStudents(Request $request)
  {
    $pendingStudents = DB::table('student_admissions')
      ->join('classes', 'student_admissions.class_id', 'classes.id')
      ->where('student_admissions.status',0)
      ->select('student_admissions.*', 'classes.name as class_name')
      ->get();

    return view('components.student.pending', compact('pendingStudents'));
  }
  
  public function approvePendingStudents($id){
      $pending_student = DB::table('student_admissions')->where('id',$id)->first();
      
      DB::beginTransaction();
      try{
          $unique_id = Student::orderBy('id', 'desc')->first();
      if ($unique_id) {
        // $data['student_unique_id'] = date('Y') . '000' . '1';
        $student_unique_id = (int) $unique_id->student_unique_id + 1;
        $roll = (int) $unique_id->roll_number + 1;
        $session = (int) $unique_id->session_id;
      } else {
        $student_unique_id = date('Y') . '000' . '1';
        $roll = 1;
        $session = Session::lastet()->first()->session_id ?? 1;
      }
      
      $student = new Student();
      
      $student->class_id = $pending_student->class_id;
      $student->student_unique_id = $student_unique_id;
      $student->roll_number = $roll;
      $student->name = $pending_student->student_name_english;
      $student->father_name = $pending_student->father_name_english;
      $student->mother_name = $pending_student->mother_name_english;
      $student->parent_phone = $pending_student->father_mobile_no;
      $student->student_phone = $pending_student->father_mobile_no;
      $student->session_id = $session;
      $student->gender = $pending_student->gender;
      $student->religion = $pending_student->religion;
      $student->blood_group = $pending_student->blood_group;
      $student->date_of_birth = $pending_student->date_of_birth;
      $student->birth_certificate_number = $pending_student->nid_or_birth_cert;
      $student->photo = $pending_student->image;
      $student->village = $pending_student->present_address;
      $student->post = $pending_student->present_address;
      $student->upozila = $pending_student->present_address;
      $student->district = $pending_student->present_address;
      
      $user = new User();
      $user->username = $student['student_unique_id'];
      $user->password = Hash::make('12345678');
      $user->branch_id = 1;
      $user->is_student = true;
      $user->save();
      
      $student->user_id = $user->id;
      
      $student->save();
      
      DB::table('student_admissions')->where('id',$id)->update(['status'=>1]);
      
      DB::commit();
      }catch(Exception $e){
          DB::rollBack();
          dd($e->getMessage());
      }
      return back()->with('success','Student Approved Successfully');
  }

  public function create()
  {
    $section = Section::join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
      ->select('class_section_assigns.*', 'sections.*')
      ->get();
    $group = Group::join('class_assign_groups', 'class_assign_groups.group_id', 'groups.id')
      ->select('class_assign_groups.*', 'groups.*')
      ->get();

    return view('components.student.create', compact('section', 'group'));
  }
  public function store(Request $request)
  {

    if (!userHasPermission('student-store')) {
      hasNotPermission();
    }
  
    $request->validate([
      'roll_number' => 'required',
      'name' => 'required',
      'father_name' => 'required',
      'mother_name' => 'required',
      'student_phone' => 'min:11'
    ]);

    DB::beginTransaction();
    try {
      $data = $request->all();

      $unique_id = Student::orderBy('id', 'desc')->first();
      if ($unique_id) { 
        $data['student_unique_id'] = (int) $unique_id->student_unique_id + 1;
      } else {
        $data['student_unique_id'] = date('Y') . '000' . '1';
      }
      if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $des = "images\students";
        $name = time() . '.' . $file->getClientOriginalExtension();
        $file->move($des, $name);
        $data['photo'] = $name;
      }

      if ($request->same_address == true) {
        $data['parmanent_village'] = $request->village;
        $data['parmanent_post'] = $request->post;
        $data['parmanent_upozila'] = $request->upozila;
        $data['parmanent_district'] = $request->district;
      }
      // store password
      $student = new Student($data); 
      
    //   if found user, delete it
        $foundUser = User::where('username', $data['student_unique_id'])->first();
        if($foundUser) {
            $foundUser->delete();
        }
      
      $user = new User();
      $user->username = $data['student_unique_id'];
      $user->password = Hash::make('12345678');
      $user->branch_id = 1;
      $user->is_student = true;
      $user->save();
      
      $u_id = User::orderBy('id', 'desc')->first()->id;
      $student->user_id = $u_id;
      $student->save();
      
      DB::commit();
    } catch (Exception $e) {
      DB::rollback();
      dd($e->getMessage());
    }

    return redirect()->back()->with('success', 'Student Inserted Successfully');
  }

  public function edit($id)
  {
    $student = Student::find($id);
    $section = Section::join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
      ->select('class_section_assigns.*', 'sections.*')
      ->get();
    $group = Group::join('class_assign_groups', 'class_assign_groups.group_id', 'groups.id')
      ->select('class_assign_groups.*', 'groups.*')
      ->get();
    return view('components.student.edit', compact('student', 'section', 'group'));
  }

  public function update(Request $request, $id)
  {
    if (!userHasPermission('student-update')) {
      hasNotPermission();
    }
    $student = Student::find($id);
    $request->validate([
      'roll_number' => 'required',
      'name' => 'required',
      'father_name' => 'required',
      'mother_name' => 'required',
      'parent_phone' => 'required'
    ]);
    $data = $request->all();
    if ($request->hasFile('photo')) {
      $des = "images\students";
      if (File::Exists($des, $student->photo)) {
        File::delete($des, $student->photo);
      }
      $file = $request->file('photo');

      $name = time() . '.' . $file->getClientOriginalExtension();
      $file->move($des, $name);
      $data['photo'] = $name;
    }
    if ($request->same_address == true) {
      $data['parmanent_village'] = $request->village;
      $data['parmanent_post'] = $request->post;
      $data['parmanent_upozila'] = $request->upozila;
      $data['parmanent_district'] = $request->district;
    }
    $student->update($data);
    return redirect()->route('backend.student.index')->with('success', 'Student Updated Successfully');
  }

  public function destroy($id)
  {
    Student::find($id)->delete();
    return redirect()->back()->with('success', 'Student Deleted Successfully');
  }

  public function activedeactive($id)
  {
    $student = Student::find($id);
    if ($student->is_active == true) {
      $student->update(['is_active' => false]);
    } else {
      $student->update(['is_active' => true]);
    }
    return back();
  }

  public function deactive(Request $request)
  {
    if (!userHasPermission('student-index')) {
      hasNotPermission();
    }

    $section = Section::join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
      ->select('class_section_assigns.*', 'sections.*')
      ->get();
    $group = Group::join('class_assign_groups', 'class_assign_groups.group_id', 'groups.id')
      ->select('class_assign_groups.*', 'groups.*')
      ->get();
    if ($request->class_id) {
      $student = Student::where(['class_id' => $request->class_id, 'section_id' => $request->section_id, 'is_active' => 0, 'group_id' => $request->group_id])->orderBy('roll_number', 'asc')->get();
      return view('components.student.deactive', compact('section', 'student', 'group'));
    }
    return view('components.student.deactive', compact('section', 'group'));
  }

  public function import(Request $request)
  {
    if (!userHasPermission('student-store')) {
      hasNotPermission();
    }

    $section = Section::join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
      ->select('class_section_assigns.*', 'sections.*')
      ->get();
    $group = Group::join('class_assign_groups', 'class_assign_groups.group_id', 'groups.id')
      ->select('class_assign_groups.*', 'groups.*')
      ->get();

    if ($request->filter == 1) {
      $info = array('class' => $request->class_id, 'session' => $request->session_id, 'group' => $request->group_id, 'section' => $request->section_id);
      return view('components.student.import', compact('section', 'info', 'group'));
    }
    return view('components.student.import', compact('section', 'group'));
  }

  public function download()
  {
    $filePath = public_path("download/student.xlsx");
    return Response::download($filePath);
  }

  public function import_store(Request $request)
  {
    $this->validate($request, [
      'file' => 'required|mimes:xls,xlsx',
    ]);

    $file = $request->file('file');

    $post_students = Excel::toArray(new StudentImport, $file)[0];
    $inserted = 0;
    $index = 1;

    DB::beginTransaction();
    try {
      foreach ($post_students as $item) {
        if (empty($item) || !$item) {
          continue;
        }

        $index++;

        $class_name = $item['class'];
        $group_name = $item['group'];
        $session_name = $item['session'];
        $section_name = $item['section'];
        $religion = $item['religion'];

        try {
          $class = Classes::firstOrCreate(['name' => trim($class_name)]);

          $group = null;
          if ($group_name) {
            $group = Group::firstOrCreate(['name' => trim($group_name)]);
          }
          $session = Session::firstOrCreate(['name' => trim($session_name)]);

          $section = null;
          if ($section_name) {
            $section = Section::firstOrCreate(['name' => trim($section_name)]);
          }

          $religion = Religion::firstOrCreate(['name' => trim($religion)]);

          $data = [
            'student_unique_id' => $item['student_unique_id'],
            'roll_number' => $item['roll_number'],
            'name' => $item['name'],
            'father_name' => $item['father_name'],
            'mother_name' => $item['mother_name'],
            'parent_phone' => $item['parent_phone'] ?? null,
            'student_phone' => $item['student_phone'],
            'class_id' => $class->id,
            'group_id' => $group->id ?? null,
            'session_id' => $session->id,
            'section_id' => $section->id ?? null,
            'gender' => $item['gender'],
            'religion' => $religion->id,
            'blood_group' => $item['blood_group'] ?? null,
            'date_of_birth' => $item['date_of_birth'] ? date('Y-m-d', strtotime($item['date_of_birth'])) : null,
            'birth_certificate_number' => $item['birth_certificate_number'],
            'photo' => $item['photo'],
            'village' => $item['village'],
            'post' => $item['post'],
            'upozila' => $item['upozila'],
            'district' => $item['district'],
            'parmanent_village' => $item['parmanent_village'],
            'parmanent_post' => $item['parmanent_post'],
            'parmanent_upozila' => $item['parmanent_upozila'],
            'parmanent_district' => $item['parmanent_district'],
            'password' => bcrypt('password'),
            'user_id' => auth()->id(),
          ];

          if (strtolower($data['gender']) == strtolower('Male')) {
            $data['gender'] = 1;
          }

          if (strtolower($data['gender']) == strtolower('Male')) {
            $data['gender'] = 2;
          }

          if (strtolower($data['gender']) == (strtolower('other') or strtolower('others'))) {
            $data['gender'] = 3;
          }

          $student = new Student($data);
          $student->save();

          $inserted++;
        } catch (\Exception $e) {
          dd($e);
          return back()->with('error', $e->getMessage());
        }
      }

      DB::commit();
    } catch (\Exception $e) {
      DB::rollback();
    }

    $index = 1;

    $student = Student::latest()->first();
    return redirect()->to('/authority/student/index?class_id=' . $student->class_id . '&group_id=' . $student->group_id . '&section_id=' . $student->section_id);
    // return back()->with('success', $index . ' ' . str('student')->plural($index) . ' imported');
  }

  public function search_student($key)
  {
    $data = Student::where('student_unique_id', $key)->with('class')->first();
    return response()->json($data);
  }
}
