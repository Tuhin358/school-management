@extends('layouts.backend.main')
@section('title','Result')
@section('content') 

<div class="container-fluid" id="container-wrapper">
    <div class="card mb-3">
        <div class="card-body">
            <form action="" method="get">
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
                        <select name="group_id" id="group_id" class="form-control selectpicker" data-live-search="true" title="Select Group">
                            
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
                    
                    <div class="col-md-12">
                        <div class="table_items">
                            
                        </div>
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <input type="submit" class="btn btn-primary" value="{{ __('Submit') }}">
                        @if(isset($classId) && isset($examId) && isset($subjectId) && (isset($sectionId) || isset($groupId) ))
                        <a class="btn btn-danger" href="?delete=true&class_id={{ $classId}}&exam_id={{$examId}}&section_id={{$sectionId}}&subject_id={{$subjectId}}">Delete Result</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    @if(isset($examId) && isset($classId) && isset($subjectId))
        <div class="card">
        <div class="card-body">
            <h3>Student's List</h3>
            
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Roll</th>
                        <th>Student</th>
                        @php
                            $points = DB::table('exam_index')
                                ->join('proficiency_indices', 'proficiency_indices.id', 'exam_index.index_id')
                                    ->when($examId, function($q) use($examId) {
                                        $q->where('exam_index.exam_id', $examId);
                                    })
                                    ->when($subjectId, function($q) use($subjectId) {
                                        $q->where('exam_index.subject_id', $subjectId);
                                    })
                                    ->when($classId, function($q) use($classId) {
                                        $q->where('exam_index.class_id', $classId);
                                    })
                                        ->pluck('proficiency_indices.point');
                        @endphp
                        @foreach($points as $point)
                            <th>{{ $point }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->roll_number }}</td>
                            <td>{{ $student->name }}</td>
                            @php
                                $studentsQuery = DB::table('index_evaluate');
                                $items = $studentsQuery->when($examId, function($q) use($examId) {
                                    $q->where('index_evaluate.exam_id', $examId);
                                })->when($examId, function($q) use($subjectId) {
                                    $q->where('index_evaluate.subject_id', $subjectId);
                                })
                                    ->join('index_evaluate_items', 'index_evaluate_items.index_evaluate_id', 'index_evaluate.id')  
                                    ->join('proficiency_indices', 'index_evaluate_items.index_id', 'proficiency_indices.id')
                                    ->where('index_evaluate.student_id', $student->id)
                                    ->select('proficiency_indices.*', 'index_evaluate.student_id', 'index_evaluate_items.correct_column')
                                    ->get();
                            @endphp 
                            @foreach($items as $item)
                                @if($item->correct_column == 1)
                                    <td><i class="fa fa-square"></i></td>
                                @elseif($item->correct_column == 2)
                                    <td><i class="fa fa-circle"></i></td>
                                @else                           
                                    <td><span class="mdi mdi-triangle"></span></td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    
    
</div>

@php
    $sections = DB::table('sections')
        ->join('class_section_assigns', 'class_section_assigns.section_id', 'sections.id')
        ->select('sections.*', 'class_section_assigns.class_id')
        ->get();
    $groups = DB::table('groups')->get();
@endphp
 

@endsection

@push('js')

    <script>
        const section = @json($sections);
        const group = @json($groups);
        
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

        function getSection(id){
            console.log(section);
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
            }
        }
    </script>
@endpush
