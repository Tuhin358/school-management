@extends('layouts.backend.main')
@section('title','Proficiency Index List')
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
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body"> 
          <div class="table-responsive p-3">
            <table class="table align-items-center table-flush table-hover" id="dataTableHover">
              <thead class="">
                <tr>
                  <th>{{ __('SL') }}</th>
                  <th>{{ __('Student') }}</th>
                  <th>{{ __('Roll') }}</th>
                  <th class="text-center">{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                 @foreach($students as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->roll_number }}</td>
                        <td>
                            @php
                                
                                if($examId && $subjectId) {
                                    $inserted = DB::table('index_evaluate')->where('student_id', $item->id)->where('exam_id', $examId)->where('subject_id', $subjectId)->count();
                                }else{
                                    $inserted = 0;
                                }
                            @endphp
                            <button {{ $inserted > 0 ? 'disabled' : '' }} type="button" class="btn btn-primary mark-input-btn" data-toggle="modal" data-target="#inputIndexMark" data-student-id="{{ $item->id }}">
                              Input
                            </button>
                        </td>
                    </tr>
                 @endforeach
              </tbody>
            </table>
          </div>
        </div>
    </div>
    
    
    <!-- Modal -->
    <div class="modal fade" id="inputIndexMark" tabindex="-1" role="dialog" aria-labelledby="inputIndexMark" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
        <form action="{{ route('backend.pro-index.input.post') }}" method="POST">
            <input type="hidden" id="student_id" name="student_id" />    
            <input type="hidden" id="post_exam_id" name="exam_id" value="{{ $examId ?? '' }}" />    
            <input type="hidden" id="post_subject_id" name="subject_id" value="{{ $subjectId ?? '' }}" />    
            
            
          <div class="modal-header">
            <h5 class="modal-title" id="inputIndexMark">Evaluate</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <table class="table">
                  <thead>
                      <tr>
                          <th>PI</th>
                          <th><span class="mdi mdi-square"></span></th>
                          <th><span class="mdi mdi-circle"></span></th>
                          <th><span class="mdi mdi-triangle"></span></th>
                      </tr>
                  </thead>
                  <tbody>
                      
                          @csrf
                          @foreach($indexList as $index)
                            @php
                                // find the index evaluate item 
                                $evaluation = DB::table('index_evaluate_items')
                                    ->join('index_evaluate', 'index_evaluate.id', 'index_evaluate_items.index_evaluate_id')
                                    ->where('index_evaluate.student_id', $studentId ?? null)
                                    ->where('index_evaluate.exam_id', $examId ?? null)
                                    ->where('index_evaluate.subject_id', $subjectId ?? null)
                                    ->where('index_evaluate_items.index_id', $index->id)
                                    ->first();
                                    
                                $correct = $evaluation->correct_column ?? null;
                            @endphp
                            <tr>
                                <td><strong>{{ $index->point }}</strong> {{ $index->index_name }} </td>
                                <td>
                                    <input {{ $correct == 1 ? 'checked' : '' }} name="index_level[{{$index->id}}]" type="radio" value="index_level_1" id="{{ $loop->iteration }}index_level_1" />
                                    <label for="{{ $loop->iteration }}index_level_1">{{ $index->index_level_1 }}</label>
                                </td>
                                <td>
                                    <input {{ $correct == 2 ? 'checked' : '' }} name="index_level[{{$index->id}}]" type="radio" value="index_level_2" id="{{ $loop->iteration }}index_level_2" />
                                    <label for="{{ $loop->iteration }}index_level_2">{{ $index->index_level_2 }}</label> 
                                </td>
                                <td>
                                    <input {{ $correct == 3 ? 'checked' : '' }} name="index_level[{{$index->id}}]" type="radio" value="index_level_3" id="{{ $loop->iteration }}index_level_3" />
                                    <label for="{{ $loop->iteration }}index_level_3">{{ $index->index_level_3 }}</label>
                                </td>
                            </tr>
                          @endforeach
                      </form>
                  </tbody>
              </table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
        </div>
      </div>
    </div>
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
