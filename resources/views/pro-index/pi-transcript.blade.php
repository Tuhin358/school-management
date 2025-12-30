@extends('layouts.backend.main')
@section('title','PI Transcript')
@section('content') 

<div class="container-fluid" id="container-wrapper">
    <div class="card mb-3">
        <div class="card-body">
            <form action="" method="get" target="_blank">
                <div class="row mt-3">
                    @csrf 
                    <div class="col-md-3 mb-3">
                        <label for="exam_id">{{__('Exam') }}</label><span class="ml-2">*</span>
                        <select name="exam_id" id="exam_id" class="form-control selectpicker" data-live-search="true" title="{{ __('Select Exam') }}"  required>
                            @php
                                $items = DB::table('exams')->get();
                            @endphp
                            @foreach ($items as $item)
                                <option {{ request()->get('exam_id') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-light">@error('exam_id'){{ $message }}@enderror</span>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="class_id">{{__('Class') }}</label><span class="ml-2">*</span>
                        <select name="class_id" id="class_id" class="form-control selectpicker" data-live-search="true" title="{{ __('Select Class') }}" onchange="getSection(this.value)" required>
                            @php
                                $items = App\Models\Academic\Classes::where('is_active',1)->get();
                            @endphp
                            @foreach ($items as $item)
                                <option {{ request()->get('class_id') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-light">@error('class_id'){{ $message }}@enderror</span>
                    </div>
                    
                    <div class="col-md-3 mb-3" id="group" style="display: none">
                        <label for="group_id">Group</label><span class="ml-2">*</span>
                        <select name="group_id" id="group_id" class="form-control selectpicker" data-live-search="true" title="Select Group" >
                            
                        </select>
                        <span class="text-light">@error('group_id'){{ $message }}@enderror</span>
                    </div>
                    
                    <div class="col-md-3 mb-3" id="section" style="display: none">
                        <label for="section_id">Section</label><span class="ml-2">*</span>
                        <select name="section_id" id="section_id" class="form-control selectpicker" data-live-search="true" title="Select Section" onchange="getStudent()">
                            
                        </select>
                        <span class="text-light">@error('section_id'){{ $message }}@enderror</span>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="subject_id">{{__('Subject') }}</label><span class="ml-2">*</span>
                        <select name="subject_id" id="subject_id" class="form-control selectpicker" data-live-search="true" title="{{ __('Select Subject') }}"   required>
                            @php
                                $subjects = DB::table('subjects')->get();
                            @endphp
                            @foreach ($subjects as $item)
                                <option {{ request()->get('subject_id') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-light">@error('subject_id'){{ $message }}@enderror</span>
                    </div>
                    
                    <div class="col-md-3 mb-3" id="Student">
                        <label for="Student_id">Student</label><span class="ml-2">*</span>
                        <select name="student_id" id="student_id" class="form-control selectpicker" data-live-search="true" title="Select Student">
                            
                        </select>
                        <span class="text-light">@error('subject_id'){{ $message }}@enderror</span>
                      </div>
                    
                    <div class="col-md-12">
                        <div class="table_items">
                            
                        </div>
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <input type="submit" class="btn btn-primary" value="{{ __('Submit') }}">
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    
</div>

@php
    $sections = DB::table('sections')
        ->join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
        ->select('sections.*', 'class_section_assigns.class_id')
        ->get();
    $groups = DB::table('groups')->get();
    $students_all = App\Models\Student\Student::orderBy('roll_number')->get();
@endphp
 

@endsection

@push('js')

    <script>
        const section = @json($sections);
        const group = @json($groups);
        const student = @json($students_all);
        
        $('.mark-input-btn').on('click', function() {
            if(!$('#exam_id').val() || !$('#subject_id').val()) {
                alert('Please select exam and subject');
                return false;
            }
        });
        
        $('#inputIndexMark').on('shown.bs.modal', function (e) {
            const button = e.relatedTarget;
            
            $('#student_id').val($(button).data('student-id'));
        });

        $('#same_address').change(function(){
            if(this.checked) {
                $('#parmanent_district').prop('readonly', true);
                $('#parmanent_upozila').prop('readonly', true);
                $('#parmanent_post').prop('readonly', true);
                $('#parmanent_village').prop('readonly', true);
            }else{
                $('#parmanent_district').prop('readonly', false);
                $('#parmanent_upozila').prop('readonly', false);
                $('#parmanent_post').prop('readonly', false);
                $('#parmanent_village').prop('readonly', false);
            }
            
        });
        
        function getStudent(){
            var class_id = $('#class_id').val();
            var group_id = $('#group_id').val() == '' ? null:$('#group_id').val();
            var section_id = $('#section_id').val() == '' ? null:$('#section_id').val(); 
                $('#student_id').html(null);
                $('#student_id').append('<option value="" hidden>Select Section</option>');
                student.filter(function(item){
                    if((item.class_id == class_id && item.group_id == group_id && item.section_id == section_id)) {
                        return item;
                    }
                }).map(function(item){
                    $('#student_id').append(`<option value="${item.id}">${item.name}[${item.roll_number}]</option>`);
                });
                $('#student_id').val(0);
                $('#student_id').selectpicker("refresh");
        }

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
                }else{
                    $('#group').css('display','none');
                }
                $('#group_id').val(0);
                $('#group_id').selectpicker("refresh");
                getStudent();
            }
        }
    </script>
@endpush
