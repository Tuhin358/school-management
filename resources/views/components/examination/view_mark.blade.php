@extends('layouts.backend.main')
@section('title','Edit Mark')
@section('content')


<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">
        Edit Mark
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Home</a></li>
        <li class="breadcrumb-item" aria-current="page">Edit Mark</li>
      </ol>
    </div>
    
    
    <div class="row mt-3">
        <div class="col-md-12 mb-3">
            <form action="{{ route('backend.view_mark.seachStudent') }}" method="get">
              @csrf
                <div class="row">
                  <div class="col-md-3 mb-3">
                    <label for="class_id">Class</label><span class="ml-2 text-danger">*</span>
                    <select name="class_id" id="class_id" class="form-control selectpicker" data-live-search="true" title="Select Class" onchange="getSection(this.value)">
                        @foreach (App\Models\Academic\Classes::where('is_active',1)->get() as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    <span class="text-light">@error('class_id'){{ $message }}@enderror</span>
                  </div>
                  <div class="col-md-3 mb-3" id="group" style="display: none">
                      <label for="group_id">Group</label><span class="ml-2">*</span>
                      <select name="group_id" id="group_id" class="form-control selectpicker" data-live-search="true" title="Select Group" onchange="getSubject(this.value)">
                          
                      </select>
                      <span class="text-light">@error('group_id'){{ $message }}@enderror</span>
                  </div>
                  <div class="col-md-3 mb-3" id="section" style="display: none">
                      <label for="section_id">Section</label><span class="ml-2">*</span>
                      <select name="section_id" id="section_id" class="form-control selectpicker" data-live-search="true" title="Select Section">
                          
                      </select>
                      <span class="text-light">@error('section_id'){{ $message }}@enderror</span>
                  </div>
                  <div class="col-md-3 mb-3">
                      <label for="subject_id">Subject</label><span class="ml-2">*</span>
                      <select name="subject_id" id="subject_id" class="form-control selectpicker" data-live-search="true" title="Select Subject" required>
                          
                      </select>
                      <span class="text-light">@error('subject_id'){{ $message }}@enderror</span>
                  </div>
                  <div class="col-md-3 mb-3">
                    <label for="exam_id">Exam Name</label><span class="ml-2 text-danger">*</span>
                    <select name="exam_id" id="exam_id" class="form-control selectpicker" data-live-search="true" title="Select Class" required>
                        @foreach (App\Models\Examination\Exam::where('is_active',1)->get() as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    <span class="text-light">@error('class_id'){{ $message }}@enderror</span>
                  </div>
                  <div class="col-md-3">
                      <input type="submit" class="btn btn-primary" value="Search" style="margin-top: 30px">
                  </div>
                </div>
            </form>
        </div>
        @if(isset($students))
            @php
                $subject = DB::table('subjects')->where('id',request()->subject_id)->first();
                
            @endphp
          <div class="container mt-4">
              <div class="card card-body">
                  <div class="row">
                      <div class="col-md-12 mx-auto">
                          <h3>Subject: {{$subject->name ?? null}}</h3>
                          <form action="" method="POST">
                              @csrf 
                              
                              <div class="responsive-table mt-3">
                                  <table class="table m-0 table-bordered">
                                      <thead>
                                          <th>Student Roll</th>
                                          <th>Student Name</th>
                                          @foreach($titles as $title)
                                            <th>{{$title->name}}</th>
                                          @endforeach
                                      </thead>

                                      <tbody>
                                        @foreach($students as $key=>$student) 
                                            @php
                                                $marks = DB::table('marks')->join('grades', 'marks.grade_id','grades.id')
                                                    ->where('marks.exam_id', request()->exam_id)
                                                    ->where('marks.student_id', $student->id)
                                                    ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
                                                    ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
                                                    ->where('exam_setups.subject_id',request()->subject_id)
                                                    ->join('exams', 'exams.id', 'marks.exam_id')
                                                     ->select(
                                                        "exam_setups.exam_mark", "exam_setups.title_name as titles",   "marks.*", 
                                                        "exams.name as exam", "grades.gpa", "grades.name")
                                                    ->first();
                                                
                                                
                                                $yes = 0;
                                            @endphp
                                             
                                             @if($marks) 
                                                @php
                                                    $mark = explode(',', trim($marks -> marks, ','));
                                                    $exam_titles = explode(',', trim($marks -> titles, ','));
                                                @endphp
                                            <tr>
                                                <td>{{$student->roll_number}}</td>
                                                <td>{{$student->name}}</td>
                                                @foreach($titles as $title)
                                                    @foreach($exam_titles as $keys=>$ex_title)
                                                        @if($ex_title == $title->id && $keys<count($mark))
                                                            <td>
                                                            <input class="form-control form-control-sm" name="marks[{{$marks->id}}][]" type="text" value="{{ $mark[$keys]}}" required/></td>
                                                            @php $yes++; @endphp
                                                        @endif
                                                    @endforeach
                                                    @if($yes == 0)
                                                        <td></td>
                                                    @endif
                                                @endforeach
                                            </tr>
                                            @endif
                                        @endforeach
                                      </tbody>
                                  </table>
                              </div>
                              <button type="submit" class="btn btn-primary mt-3">Submit</button>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
        @else 
          <div class="container mt-4">
              <div class="card card-body">
                  <h2 class="text-center">
                      No data found
                  </h2>
              </div>
          </div>
        @endif
    </div>
    
</div>


@php
    $subject = App\Models\Academic\Classes::join('subject_assign_classes','subject_assign_classes.class_id','classes.id')
        ->join('subjects','subjects.id','subject_assign_classes.subject_id')
        ->select('subjects.name as name','subjects.id as id','subject_assign_classes.*')
        ->get();
    $classes = App\Models\Academic\Classes::all();
@endphp

@endsection

@push('js')

    <script>
        const section = @json($section);
        const group = @json($group);
        const subjects = @json($subject);
        const classes = @json($classes);
        
        function getSection(id){
            if(id){
                $('#section_id').html(null);
                $('#section_id').append('<option value="" hidden>Select Section</option>');
                var i = 0;
                section.filter(function(item){
                    if((item.class_id == id)) {
                        return item;
                        
                    }
                }).map(function(item){
                    $('#section_id').append(`<option value="${item.id}">${item.name}</option>`);
                    i++;
                });
                
                if (i != 0) {
                    $('#section').css('display','block');
                }else{
                    $('#section').css('display','none');
                }
                $('#section_id').val(0);
                $('#section_id').selectpicker("refresh");


                $('#group_id').html(null);
                $('#group_id').append('<option value="" hidden>Select Group</option>');
                var j = 0;
                group.filter(function(item){
                    if((item.class_id == id)) {
                        return item;
                    }
                }).map(function(item){
                    $('#group_id').append(`<option value="${item.id}">${item.name}</option>`);
                    j++;
                });
                if (j != 0) {
                    $('#group').css('display','block');
                    $('#subject_id').html(null);
                    $('#subject_id').selectpicker("refresh");
                }else{
                    $('#group').css('display','none');
                    $('#subject_id').html(null);
                    $('#subject_id').append('<option value="" hidden>Select Section</option>');
                    subjects.filter(function(item){
                        if((item.class_id == id)) {
                            return item;
                        }
                    }).map(function(item){
                      $('#subject_id').append(`<option value="${item.subject_id}">${item.name}</option>`);
                    });
                    $('#subject_id').val(0);
                    $('#subject_id').selectpicker("refresh");
                }
                $('#group_id').val(0);
                $('#group_id').selectpicker("refresh");
            }
        }

        function getSubject(id){
          var class_id = $('#class_id').val();
          if(id){
              
            $('#subject_id').html(null);
            $('#subject_id').append('<option value="" hidden>Select Section</option>');
            subjects.filter(function(item){
                if((item.class_id == class_id && item.group_id == id)) {
                    return item;
                }
            }).map(function(item){
              $('#subject_id').append(`<option value="${item.subject_id}">${item.name}</option>`);
            });
            $('#subject_id').val(0);
            $('#subject_id').selectpicker("refresh");
          }

        }
        
        $('#markValidation').on('click keyup', function () {
          var values = $(this).val();
          alert(values);
        });

        function markvalid(id){
          if (id > mark) {
            alert("You Can't insert more than Mark");
          }
        }

        $("#all_permission").click(function(){
            $('input:checkbox').not(this).prop('checked', this.checked);
        });
    </script>
@endpush
