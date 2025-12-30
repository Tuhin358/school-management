@extends('layouts.backend.main')

@section('content')
<div class="container-fluid mb-5">
    <div class="card">
        <div class="card-body">
        <h4 class="mb-3">Upload student testimonials: </h4>
        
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
        
        <form method="POST" action="{{ route('backend.post-student-testimonial') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="csv_file" class="form-control mb-1" accept=".csv">

            <br />
            
            <button class="btn btn-primary" type="submit">Upload CSV</button>
        </form>
    </div>
</div>
@endsection