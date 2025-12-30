@extends('layouts.backend.main')

@section('content')
<div class="container-fluid mb-5">
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">Student Testimonial List </h4>
            <a href="{{ route('backend.get-student-testimonial') }}" class="btn btn-primary mb-1">Upload Testimonials</a>
            <a href="{{ route('backend.get-student-testimonial.create') }}" class="btn btn-primary mb-1">Add New</a>
            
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
    
    
    <div class="card mt-4">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>Mother Name</th> 
                        <th>Roll No.</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($testimonials as $testi)
                        <tr>
                            <td>{{ $testi->student_name }}</td>
                            <td>{{ $testi->father_name }}</td>
                            <td>{{ $testi->mother_name }}</td>
                            <td>{{ $testi->roll_no }}</td>
                            <td class="d-flex">
                                <a target="_blank"  href="{{ route('backend.get-student-testimonial.print', $testi->id) }}" class="btn btn-info btn-sm me-2"><i class="fa fa-print"></i></a>
                                <a href="{{ route('backend.edit-student-testimonial', $testi->id) }}" class="btn btn-primary btn-sm me-2"><i class="fa fa-pen"></i></a>
                                <form action="{{ route('backend.get-student-testimonial.delete', $testi->id) }}" method="post" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection