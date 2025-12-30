<x-student-layout title="Attend Exam">
   

    @php
        $student = \App\Models\Student\Student::with('gender')
            ->where('student_unique_id', intval(auth()->user()->username))
            ->first(); 
    @endphp

    <div class="card mb-4">
        <div class="d-flex justify-content-between align-items-center py-2">
            <h2 class="card-header">Attending Exam</h2>

            <div>
                <time style="font-size: 20px" class="d-block">60:00</time>
                <a class="btn btn-danger mr-3 ml-2" style="align-self: center; " href="{{ route('backend.student.dashboard.exam') }}">Exit</a>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            @foreach($questions as $question)
                <h4>{{ $loop->iteration }}. {{ $question->name }}</h4>
                
                <ul>
                    @php
                        $answers = DB::table('answers')->where('question_id', $question->id)->get();
                    @endphp
                    @foreach($answers as $answer)
                        <li style="list-style-type: none;">
                            <label>
                                <input type="checkbox" />
                                <span class="ml-2">{{ $answer->text }}</span>    
                            </label>
                        </li>
                    @endforeach
                </ul>
                
                <hr />
            @endforeach
            
            <button class="btn btn-primary mt-2">Submit</button>
        </div>
    </div>
    
</x-student-layout>
