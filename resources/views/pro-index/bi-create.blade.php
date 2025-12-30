@extends('layouts.backend.main')
@section('title','Proficiency Index List')
@section('content') 

<div class="container-fluid" id="container-wrapper">
    <div class="card">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
              <h1 class="h3 mb-0 text-gray-800">
                {{ __('Behaviour Index List') }}
              </h1>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Behaviour Index List</li>
              </ol>
            </div>
            
            <form action="{{ route('backend.pro-index.bi-index.store') }}" method="POST">
                <div class="row mt-3">
                    @csrf
                    <div class="col-md-12 mb-3"> 
                        <p class="">{{ __('All * mark filed is required') }}</p>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="class_id">{{__('Class') }}</label><span class="ml-2">*</span>
                        <select name="class_id" id="class_id" class="form-control selectpicker" data-live-search="true" title="{{ __('Select Class') }}" onchange="getSection(this.value)" required>
                            @php
                                $items = App\Models\Academic\Classes::where('is_active',1)->get();
                            @endphp
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                        <select name="subject_ids[]" multiple data-size="8" id="subject_id" class="form-control selectpicker" data-live-search="true" title="{{ __('Select Subject') }}"   required>
                            @php
                                $subjects = DB::table('subjects')->get();
                            @endphp
                            @foreach ($subjects as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-light">@error('subject_id'){{ $message }}@enderror</span>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="point">{{ __('BI') }}</label> <span class="ml-2">*</span>
                        <input type="text" class="form-control" name="point" id="point" required />
                    </div>
                     
                    <div class="col-md-12 mb-3">
                        <label for="index_name">{{ __('Behaviour Index') }}</label> <span class="ml-2">*</span>
                        <input type="text" class="form-control" name="index_name" id="index_name" required />
                    </div>
                    
                    <!--index levels -->
                    <div class="col-md-4">
                        <label for="index_level_1">{{ __('Behaviour Index One') }}</label> 
                        <span class="mdi mdi-square"></span> <span class="ml-2">*</span>
                        <textarea type="text" class="form-control" id="index_level_1" name="index_level_1" required></textarea>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="index_level_2">{{ __('Behaviour Index Two') }}</label> 
                        <span class="mdi mdi-circle"></span> <span class="ml-2">*</span>
                        <textarea type="text" class="form-control" id="index_level_2" name="index_level_2" required></textarea>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="index_level_3">{{ __('Behaviour Index Three') }}</label> 
                        <span class="mdi mdi-triangle"></span><span class="ml-2">*</span>
                        <textarea type="text" class="form-control" id="index_level_3" name="index_level_3" required ></textarea>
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
    $sections = DB::table('sections')->get();
    $groups = DB::table('groups')->get();
    
    $subjects = DB::table('subjects')->join('subject_assign_classes', 'subject_assign_classes.subject_id', 'subjects.id')
        ->select('subjects.*', 'subject_assign_classes.class_id')
        ->get();
@endphp
 

@endsection

@push('js')

    <script>
        const section = @json($sections);
        const group = @json($groups);
        const subjects = @json($subjects); 

        $('#class_id').on('change', function() {
            const classId = $(this).val();
            const filteredSubjects = subjects.filter(subjectItem => subjectItem.class_id == classId);
      
            $('#subject_id').empty();
            $('#subject_id').append('<option value="">Select Subject</option>');
            filteredSubjects.map(subject => {
                $('#subject_id').append(`<option value="${subject.id}">${subject.name}</option>`);
            });
             
            $('#subject_id').selectpicker('refresh');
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
