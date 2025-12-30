@extends('layouts.backend.main')

@section('content')
<div class="container-fluid mb-5">
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">Edit Testimonial</h4>
            <a href="{{ route('backend.get-student-testimonial.list') }}" class="btn btn-primary mb-1">Testimonial List</a> 
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div> 
            @endif
            
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('backend.update-student-testimonial', $testimonial->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label for="student_name">Student's Name *</label>
                        <input type="text" class="form-control" name="student_name" autofocus id="student_name" value="{{$testimonial->student_name}}" required />
                    </div>
                     <div class="col-md-4 mb-2">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" class="form-control" name="dob" id="dob" required value="{{$testimonial->dob}}" />
                    </div>
                    <div class="col-md-4 mb-2">
                        <label for="father_name">Father's Name *</label>
                        <input type="text" class="form-control" name="father_name" id="father_name" required value="{{$testimonial->father_name}}" />
                    </div>
                    <div class="col-md-4 mb-2">
                        <label for="mother_name">Mother's Name *</label>
                        <input type="text" class="form-control" name="mother_name" id="mother_name" required value="{{$testimonial->mother_name}}" />
                    </div> 
                    <div class="col-md-4 mb-2">
                        <label for="gpa">GPA *</label>
                        <input type="number" class="form-control" name="gpa"  id="gpa" required step="any" value="{{$testimonial->gpa}}" />
                    </div>
                    <div class="col-md-4 mb-2">
                        <label for="roll_no">Roll No *</label>
                        <input type="text" class="form-control" name="roll_no" id="roll_no" required value="{{$testimonial->roll_no}}" />
                    </div>
                    <div class="mb-2 col-md-4">
                        <label for="registration_no">Registration No *</label>
                        <input type="text" class="form-control" name="registration_no" id="registration_no" required value="{{$testimonial->registration_no}}" />
                    </div> 
                    <div class="col-md-4 mb-2">
                        <label for="session">Session *</label>
                        <input type="text" class="form-control" name="session" id="session" required value="{{$testimonial->session}}" />
                    </div>  
                    <div class="col-md-4 mb-2">
                        <label for="session">Group *</label>
                        <select name="group_name" class="form-control selectpicker" data-live-search="true">
                        <option>Select Group</option>
                            @foreach(DB::table('groups')->get() as $group)
                                <option {{ $group->name == $testimonial->group_name ? 'selected' : '' }} value="{{ $group->name }}">{{ $group->name }}</option>
                            @endforeach
                        </select> 
                    </div>  
                </div>
                
                <button type="submit" class="btn mt-2 btn-primary">Submit</button>
            </form>
        </div>
    </div>

    
    
</div>
@endsection