<x-student-layout title="Assignment">

  @php
    $student = \App\Models\Student\Student::with('gender')
        ->where('student_unique_id', intval(auth()->user()->username))
        ->first();
    
    $assignment = App\Models\Assignment::where('class_id', $student->class_id)
        ->when($student->section_id, function ($q) use ($student) {
            $q->where('section_id', $student->section_id);
        })
        ->when($student->group_id, function ($q) use ($student) {
            $q->where('group_id', $student->group_id);
        })
        ->get();
  @endphp

  <div class="card">
    <div class="card-header">
      <h3>Assignment</h3>
    </div>
    <div class="card-body">
      <table class="table table-striped" id="dataTableHover">
        <thead>
          <tr>
            <th>SL</th>
            <th>Class</th>
            <th>Subject</th>
            <th>Assignment Date</th>
            <th>Submission Date</th>
            <th>Document</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($assignment as $key => $item)
            @php
              $is_submit = DB::table('student_assignments')
                  ->where('student_id', $student->id)
                  ->where('assignment_id', $item->id)
                  ->first();
            @endphp
            <tr>
              <td>{{ ++$key }}</td>
              <td>{{ $item->class->name ?? 'N/A' }}</td>
              <td>{{ $item->subject->name ?? 'N/A' }}</td>
              <td>{{ $item->assignment_date }}</td>
              <td>{{ $item->submission_date }}</td>
              <td class="d-flex"><a href="{{ route('students.assignment.pdf.show', $item->file) }}" target="_black"> <i
                    class="fa fa-file-pdf"></i>
                  {{ $item->file }}</a></td>
              @if ($item->is_active == true)
                <td><span class="badge bg-info text-light">Active</span></td>
              @else
                <td><span class="badge bg-danger text-light">Active</span></td>
              @endif

              <td>
                <a class="dropdown-item" href="#" data-target="#assignmentModel" data-id="{{ $item->id }}"
                  data-toggle="modal"><i class="fas fa-arrow-circle-right mr-1"></i> {{ $is_submit == [] ? 'Submit':'Update' }}</a>
              </td>

            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="assignmentModel" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Submit Assignment</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{ route('students.assignment') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="assignment_id" id="assignment_id">
            <div class="mb-3">
              <label for="document">Document</label>
              <input type="file" name="document[]" multiple id="documnet" class="form-control" required>
            </div>
            <div class="mb-3">
              <input type="submit" value="Submit" class="btn btn-success">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  @push('js')
    <script>
      $('#assignmentModel').on('shown.bs.modal', function(e) {
        const button = e.relatedTarget;
        const id = $(button).data('id')

        $(this).find('#assignment_id').val(id);

      });
    </script>
  @endpush
</x-student-layout>
