@extends('layouts.backend.main')
@section('title', 'Online Exam')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Questions Bank
        </h1>
        
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
        </ol>
    </div>
    
    
     <div class="row mt-3">
        <div class="col-lg-12"> 
            <a href="{{ route('backend.online-exam.question.create') }}" class="btn btn-sm btn-primary mr-2 mb-3" >
              <i class="fa fa-plus"></i> Add New
            </a>
 
            <div class="card mb-4">
                
              <div class="table-responsive p-3">
                <table class="table align-items-center table-flush table-hover table-striped" id="dataTableHover">
                  <thead class="bg-primary text-light">
                    <tr>
                      <th>Sl</th>
                      <th>Question</th>
                      <th>Subject</th>
                      <th>Type</th> 
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($questions as $question)
                    <tr>
                      <td>{{$loop->iteration}}</td>
                      <td>{{$question->name}}</td>
                      <td>{{$question->subject}}</td>
                      <td>{{$question->type}}</td>
                      <td>
                        <div class="dropdown">
                          <a class="dropdown-toggle btn btn-info" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            Action
                          </a>
                        
                          <div class="dropdown-menu"> 
                            <a class="dropdown-item" href="{{ route('backend.online-exam.question.edit', $question->id) }}"><i class="fas fa-edit mr-2"></i> Edit</a>
                            <form method="POST"  action="{{ route('backend.online-exam.question.destroy', $question->id) }}">
                                @csrf
                                @method("DELETE")
                                <button class="dropdown-item"><i class="fas fa-trash mr-2"></i> Delete</button>
                            </form>
                          </div>
                          
                        </div>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
    </div>
    
</div>

@endsection

@push('js')
  <script>
    
  </script>
@endpush
