@extends('layouts.backend.main')
@section('title', 'Add Online Exam')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Edit Online Exam
        </h1> 
    </div>
    
     <div class="row mt-3">
        <div class="col-lg-12"> 
            <a href="{{ route('backend.online-exam.index') }}" class="btn btn-sm btn-primary mr-2 mb-3" >
              <i class="fa fa-list"></i> Online Exam List
            </a>
 
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('backend.online-exam.update', $exam->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Exam Name *</label>
                            <input type="text" id="name" class="form-control" name="name" value="{{ $exam->name }}" />
                        </div>
                        <div class="form-group">
                            <label for="description">Exam Description *</label>
                            <textarea class="form-control" name="description" id="description">{!! $exam->description !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="class_id">Class *</label>
                            <select class="form-control" id="class_id" name="class_id">
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option {{ $exam->class_id == $class->id ? 'selected' : '' }} value="{{ $class->id }}">{{ $class->name }}</option>                            
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="section_id">Section</label>
                                    <select class="form-control" id="section_id" name="section_id">
                                        <option value="">Select Section</option>
                                        @foreach($sections as $section)
                                            <option {{ $exam->section_id == $section->id ? 'selected' : '' }} value="{{ $section->id }}">{{ $section->name }}</option>                            
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="group_id">Group</label>
                                    <select class="form-control" id="group_id" name="group_id">
                                        <option value="">Select Group</option>
                                        @foreach($groups as $group)
                                            <option {{ $exam->group_id == $group->id ? 'selected' : '' }} value="{{ $group->id }}">{{ $group->name }}</option>                            
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject_id">Subject *</label>
                            <select class="form-control" id="subject_id" name="subject_id">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option {{ $exam->subject_id == $subject->id ? 'selected' : '' }} value="{{ $subject->id }}">{{ $subject->name }}</option>                            
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_time">Start Time *</label>
                                    <input type="date" class="form-control" id="start_time" name="start_time" value="{{ $exam->start_time }}" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_time">End Time *</label>
                                    <input type="date" class="form-control" id="end_time" name="end_time" value="{{ $exam->end_time }}" /> 
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="allowed_time">Exam time in minutes(0 for no limitation) *</label>
                            <input type="number" class="form-control" id="allowed_time" name="allowed_time" value="{{ $exam->allowed_time }}" />
                        </div> 
                        
                        <div class="form-group">
                            <label for="questions">Questions *</label>
                            <select class="form-control" id="questions" name="questions[]" multiple> 
                                @foreach($questions as $question)
                                    <option value="{{ $question->id }}">{{ $question->name }}</option>                            
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
          </div>
    </div>
    
</div>

@endsection

@push('js')
  <script>
    const classes = @json($classes); 
    const sections = @json($sections);
    const groups = @json($groups);
    
  </script>
@endpush
