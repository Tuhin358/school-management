<x-student-layout title="Exam List">
   

    @php
        $student = \App\Models\Student\Student::with('gender')
            ->where('student_unique_id', intval(auth()->user()->username))
            ->first();

        $exams = DB::table('online_exams')
            ->join('classes', 'classes.id', 'online_exams.class_id')
            ->where('classes.id', $student->class_id)
            ->select('online_exams.*', 'classes.name as class')
            ->get();

    @endphp

    <div class="card mb-4">
        <h2 class="card-header">Exam List</h2>
        
        <div class="table-responsive p-3">
            <table class="table" id="dataTableHover">
              <thead>
                <tr>
                  <th>Sl</th>
                  <th>Exam Name</th>
                  <th>Exam Description</th>
                  <th>Exam Deadline</th>
                  <th>Class</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($exams as $exam)
                <tr>
                  <td>{{$loop->iteration}}</td>
                  <td>{{$exam->name}}</td>
                  <td>{{$exam->description}}</td>
                  <td>{{$exam->end_time}}</td>
                  <td>{{$exam->class}}</td>
                  <td>
                    <div class="dropdown">
                      <a class="dropdown-toggle btn btn-info" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                        Action
                      </a>
                    
                      <div class="dropdown-menu">  
                        <a href="{{ route('backend.student.dashboard.attend-exam', $exam->id) }}" class="dropdown-item">Attend</a>
                      </div>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
    </div>
</x-student-layout>
