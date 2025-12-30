@extends('layouts.backend.main')
@section('title','Proficiency Index List')
@section('content') 

<div class="container-fluid" id="container-wrapper">
    <div class="card mb-4 upload_form" style="display: none">
        <div class="card-body">
            <form  action="{{ route('backend.pro-index.setting.upload_bi_csv') }}" method="POST" class="mt-4" enctype="multipart/form-data">
                @csrf
                <h3 class="mb-3">Upload CSV</h3>
                <input type="hidden" name="exam_id" id="up_exam_id" />
                <input type="hidden" name="class_id" id="up_class_id" />
                <input type="hidden" name="section_id" id="up_section_id" />
                <input type="hidden" name="group_id" id="up_group_id" />
                <input type="hidden" name="subject_id" id="up_subject_id" />
                <div class="form-group">
                    <label for="csv_file">Upload File</label>
                    <input type="file" class="form-control" name="csv_file" id="csv_file" />
                </div>
                <button type="submit" class="btn btn-primary mt-3">Submit</button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
              <h1 class="h3 mb-0 text-gray-800"> 
              </h1>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Proficiency Index List</li>
              </ol>
            </div>
            
            <form action="{{ route('backend.pro-index.setting.store') }}" method="POST">
                <div class="row mt-3">
                    @csrf 
                    <div class="col-md-3 mb-3">
                        <label for="exam_id">{{__('Exam') }}</label><span class="ml-2">*</span>
                        <select name="exam_id" id="exam_id" class="form-control selectpicker" data-live-search="true" title="{{ __('Select Exam') }}"  required>
                            @php
                                $items = DB::table('exams')->get();
                            @endphp
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                        <select name="section_id" id="section_id" required class="form-control selectpicker" data-live-search="true" title="Select Section">
                            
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
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                        <a class="btn btn-success ml-2 disabled" disabled  href="{{ route('backend.pro-index.setting.download_bi_csv') }}" id="download_btn" target="_blank">Download CSV</a>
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
@endphp
 

@endsection

@push('js')

    <script>
        const section = @json($sections);
        const group = @json($groups);
        
        $(document).ready(function() {
             
            $('#exam_id, #section_id, #subject_id, #class_id').on('change', function() {
                if(!$('#class_id').val()) return false;
                fetchTableItems();
                
                const examId = $('#exam_id').val();
                const class_id = $('#class_id').val();
                const section_id = $('#section_id').val();
                const subject_id = $('#subject_id').val();
                
                // fill 
                $('#up_exam_id').val(examId);
                $('#up_class_id').val(class_id);
                $('#up_section_id').val(section_id);
                $('#up_group_id').val(group_id);
                $('#up_subject_id').val(subject_id); 
                
                if(examId && class_id && subject_id) {
                    $('#download_btn').removeClass('disabled');
                    $('#download_btn').removeAttr('disabled');
                
                    $('.upload_form').show();
                }
                
                let queryParams = `?class_id=${class_id}`;
                queryParams += `&section_id=${section_id}`;
                queryParams += `&subject_id=${subject_id}`;
                
                let prevUrl = $('#download_btn').attr('href');
                $('#download_btn').attr('href', prevUrl + queryParams);
            });
            
            const loadingIcon = `<div style="margin-left: 50% !important;">
                                   <i class="fa-3x fas fa-spinner fa-pulse"></i>                            
                                </div>`;
                                
            const noDataIcon = `<div style="margin-left: 50% !important;">
                                    No Data  <i class="fas fa-exclamation my-4"></i>                           
                                </div>`;
    
            function fetchTableItems( ) {
                $('.table_items').html(loadingIcon);
                
                $.ajax({
                    url: '/authority/proficiency-index/settings/bi',  
                    method: 'GET',
                    data: {
                        exam_id: $('#exam_id').val(),
                        class_id: $("#class_id").val(),
                        section_id: $('#seciton_id').val(),
                        subject_id: $('#subject_id').val(),
                    },
                    success: function(response) { 
                        if(String(response).length > 0) {
                            $('.table_items').empty();
                            $('.table_items').html(response);
                        } else {
                            $('.table_items').empty();
                            $('.table_items').html(noDataIcon);
                        }
                    },
                    error: function(xhr) { 
                        $('.table_items').html(noDataIcon);
                        console.log(xhr.responseText);
                    }
                });
            }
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
