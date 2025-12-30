@extends('layouts.backend.main')
@section('title', 'Add Online Exam')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Edit Question
        </h1> 
    </div>

     <div class="row mt-3">
        <div class="col-lg-12"> 
            <a href="{{ route('backend.online-exam.question.index') }}" class="btn btn-sm btn-primary mr-2 mb-3" >
              <i class="fa fa-list"></i> Question List
            </a>
 
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('backend.online-exam.question.update', $question->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Question *</label>
                            <textarea class="form-control" name="name" id="name" value="{{ $question->name }}">{!! $question->name !!}</textarea>
                        </div>  

                        <div class="form-group">
                            <label for="mark">Mark *</label>
                            <input type="number" class="form-control" name="mark" value="{{ $question->mark }}" id="mark" />
                        </div>  
                        
                        <div class="form-group">
                            <label for="subject_id">Subject *</label>
                            <select class="form-control" class="subject_id" name="subject_id">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option {{ $question->subject_id == $subject->id ? 'selected' : '' }} value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>  
                        
                        <div class="form-group">
                            <label for="question_type">Question Type *</label>
                            <select class="form-control" id="question_type" name="type">
                                <option value="">Select Question Type</option>
                               <option {{ $question->type == 'mcq' ? 'selected' : '' }} value="mcq">MCQ</option>
                               <option {{ $question->type == 'text' ? 'selected' : '' }} value="text">Text</option>
                            </select>
                        </div>  
                        
                        <div class="answers-container mt-4">
                            <div class="header d-flex justify-content-between mb-3">
                                <h4>Answers</h4>
                                <button type="button" id="add_button" class="btn btn-success">
                                    Add New
                                </button>
                            </div>
                            <div class="items">
                                @php
                                    $answers = DB::table('answers')->where('question_id', $question->id)->get();
                                @endphp
                                
                                @if($question->type == 'mcq')
                                    @foreach($answers as $answer)
                                        <div class="input-group mb-3">
                                            <input value="{{ $answer->text }}" placeholder="Type your answer here" type="text" name="answers[]" class="form-control" aria-label="Text input with checkbox">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"> 
                                                    <label for="">
                                                        <input {{ $answer->correct ? 'checked' : '' }} type="checkbox" name="true_answers[]"  value="0" class="mr-2"   />
                                                        Make True Answer
                                                    </label>
                                                    <button type="button" class="btn btn-danger btn-sm btn-rounded ml-3"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    @foreach($answers as $answer)
                                        <div class="input-group mb-3">
                                            <input value="{{ $answer->text }}" placeholder="Type your answer here" type="text" name="answers[]" class="form-control" aria-label="Text input with checkbox">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">  
                                                    <button type="button" class="btn btn-danger btn-sm btn-rounded ml-3"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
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
    $('#question_type').on('change', function() {
        const type = $(this).val();
     
        switch(type) {
            case 'mcq':
               const htmlStr = `
                        <div class="input-group mb-3">
                            <input placeholder="Type your answer here" type="text" name="answers[]" class="form-control" aria-label="Text input with checkbox">
                            <div class="input-group-prepend">
                                <div class="input-group-text"> 
                                    <label for="">
                                        <input type="checkbox" name="true_answers[]"  value="0" class="mr-2"   />
                                        Make True Answer
                                    </label>
                                    <button type="button" class="btn btn-danger btn-sm btn-rounded ml-3"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                $('.answers-container .items').html(htmlStr);                

                break;
            case 'text':
                const html = `
                        <div class="input-group mb-3">
                            <input placeholder="Type your answer here" type="text" name="answers[]" class="form-control" aria-label="Text input with checkbox">
                            <div class="input-group-prepend">
                                <div class="input-group-text"> 
                                    <button type="button" class="btn btn-danger btn-sm btn-rounded ml-3"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    `; 
                    
                $('.answers-container .items').html(html);
                break;
                 
            default:
                $('.answers-container').html('');
        }
    });
    
    $(document).on('click', '.btn.btn-danger.btn-rounded', function() {
        $(this)
            .closest('.input-group')
            .remove();
    })
    
    $('#add_button').on('click', function() {
            if($('#question_type').val() == 'mcq') {
                $('.answers-container .items').append(`
                        <div class="input-group mb-3">
                            <input placeholder="Type your answer here" type="text" name="answers[]" class="form-control" aria-label="Text input with checkbox">
                            <div class="input-group-prepend">
                                <div class="input-group-text"> 
                                    <label for="">
                                        <input name="true_answers[]"  type="checkbox" class="mr-2" />
                                        Make True Answer
                                    </label>
                                    <button type="button" class="btn btn-danger btn-sm btn-rounded ml-3"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>`
                );
                
            } else if($('#question_type').val() == 'text') {
                $('.answers-container .items').append(`
                        <div class="input-group mb-3">
                            <input placeholder="Type your answer here" type="text" name="answers[]" class="form-control" aria-label="Text input with checkbox">
                            <div class="input-group-prepend">
                                <div class="input-group-text">  
                                    <button type="button" class="btn btn-danger btn-sm btn-rounded ml-3"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>`
                );
            }
        });
        
        $('form').on('submit', function() { 
            $('input[type="checkbox"]').each(function() {
                if($(this).is(':checked')) {
                    $(this).prop('checked', true);
                    $(this).attr('value', '1');
                } else {
                    $(this).prop('checked', true);
                    $(this).attr('value', '0');                    
                }
            });
        });
  </script>
@endpush
