@extends('layouts.backend.main')
@section('title', 'Routine')
@section('content')

  @php
    $days = DB::table('days')->get();
    $classes = DB::table('classes')->get();
    $rooms = DB::table('rooms')->get();
    $subjects = DB::table('subjects')->get();
    $teachers = DB::table('teachers')->get();
    $class_id = request()->get('class_id');
    $section_id = request()->get('section_id');
  @endphp


  <div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">
        Routine
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Routine</li>
      </ol>
    </div>

    <div class="row mt-3">
      <div class="col-lg-12">
        <div class="card my-3">
          <form action="{{ route('backend.routine.index') }}" method="GET">
            <div class="row p-3">
              <div class="col-md-4">
                <div class="mb-3">
                  <label for="class">Class</label>
                  <select name="class_id" id="class_id" class="form-control selectpicker" data-live-search="true"
                    title="select class">
                    @foreach ($class as $item)
                      <option value="{{ $item->id }}" {{ $item->id == $class_id ? 'selected' : '' }}>
                        {{ $item->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label for="class">Section</label>
                  <select name="section_id" id="section_id" class="form-control selectpicker" data-live-search="true"
                    title="select section">
                    @foreach ($sections as $item)
                      <option value="{{ $item->id }}" {{ $item->id == $section_id ? 'selected' : '' }}>
                        {{ $item->name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-2">
                <label for="" style="height: 45px"></label>
                <input type="submit" class="btn btn-info" value="Search">
              </div>
            </div>
          </form>
        </div>
      </div>

      @if ($class_id)
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <ul class="nav nav-tabs" id="routine-tab" role="tablist">
                @foreach ($days as $day)
                  <li class="nav-item mr-1" role="presentation">
                    <button class="nav-link tab-active" id="{{ $day->name }}-tab" data-toggle="tab"
                      data-target="#{{ strtolower($day->name) }}" data-day-id="{{ $day->id }}" type="button"
                      role="tab" aria-controls="{{ $day->name }}"
                      aria-selected="true">{{ $day->name }}</button>
                  </li>
                @endforeach

                <li style="position: absolute; right: 0;">
                  <a class="btn btn-info"
                    target="_blank"
                    href="{{ route('backend.routine.print-routine', ['class_id' => $class_id, 'section_id' => $section_id]) }}">
                    <i class="fa fa-print mr-2"></i>
                    Print
                  </a>
                  <button class="btn btn-info" id="add_new_row"><i class="fa fa-plus-circle mr-2"></i>Add</button>
                </li>
              </ul>

              <div class="tab-content" id="myTabContent">
                @foreach ($days as $day)
                  <div class="tab-pane fade show mt-3" id="{{ strtolower($day->name) }}" role="tabpanel"
                    aria-labelledby="{{ strtolower($day->name) }}-tab">
                    <table class="table bg-light" style="border-bottom:2px solid blue">
                      <thead>
                        <tr>
                          <th>Subject</th>
                          <th>Teacher</th>
                          <th>Start Time</th>
                          <th>End Time</th>
                          <th>Class Room</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody id="tbody">
                        @php
                          $routines = DB::table('routines')
                              ->where([
                                  'class_id' => $class_id,
                                  'section_id' => $section_id,
                                  'day_id' => $day->id,
                              ])->orderBy('start_time')
                              ->get();
                        @endphp
                        @foreach ($routines as $routine)
                          <tr data-day-id="{{ $day->id }}">
                            <td>
                              <select class="form-control" id="subject_id">
                                <option value="">Subject</option>
                                @foreach ($subjects as $subject)
                                  <option {{ $routine->subject_id == $subject->id ? 'selected' : '' }}
                                    value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                              </select>
                            </td>
                            <td>
                              <select class="form-control" id="teacher_id" name="teacher_id">
                                <option value="">Teacher</option>
                                @foreach ($teachers as $teacher)
                                  <option {{ $routine->teacher_id == $teacher->id ? 'selected' : '' }}
                                    value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                              </select>
                            </td>
                            <td><input class="form-control" id="start_time" name="start_time"
                                value="{{ $routine->start_time }}" type="time" /></td>
                            <td><input class="form-control" id="end_time" name="end_time"
                                value="{{ $routine->end_time }}" type="time" /></td>
                            <td>
                              <select class="form-control" id="room_id" name="room_id">
                                <option value="">Room</option>
                                @foreach ($rooms as $room)
                                  <option {{ $routine->room_id == $room->id ? 'selected' : '' }}
                                    value="{{ $room->id }}">{{ $room->room_number }}</option>
                                @endforeach
                              </select>
                            </td>
                            <td><button id="remove_tr" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button>
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="6" class="text-center"><button class="btn btn-primary"
                              id="save_routine">Save</button></td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                @endforeach
              </div>

            </div>
          </div>
      @endif

    </div>
  </div>


@endsection

@push('js')
  <script>
    $(document).ready(function() {
      const subjects = @json($subjects);
      const teachers = @json($teachers);
      const classId = @json($class_id);
      const sectionId = @json($section_id);
      const rooms = @json($rooms);

      const tableRow = `
          <td>
            <select class="form-control" id="subject_id">
              <option value="">Subject</option>"
              ${subjects.map(function(subject) {
                const subject_id = subject.id;
                const subject_name = subject.name;
                return '<option value="' + subject_id+ '">' + subject_name +'</option>';
              })}
            </select>
          </td>
          <td>
            <select class="form-control" id="teacher_id">
              <option value="">Teacher</option>"
              ${teachers.map(function(teacher) {
                const teacher_id = teacher.id;
                const teacher_name = teacher.name;
                return '<option value="' + teacher_id+ '">' + teacher_name +'</option>';
              })}
            </select>
          </td>
          <td><input class="form-control" id="start_time" name="start_time" type="time" /></td>
          <td><input class="form-control" id="end_time" name="end_time" type="time" /></td>
          <td>
            <select class="form-control" id="room_id" name="room_id">
              <option value="">Room</option>"
              ${rooms.map(function(room) {
                const room_id = room.id;
                const room_name = room.room_number;
                return '<option value="' + room_id+ '">' + room_name +'</option>';
              })}
            </select>
          </td>
          <td><button id="remove_tr" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
      `;

      $('#add_new_row').on('click', function() {
        const activeTabId = $('#routine-tab .nav-link.active').data('target');
        const dayId = $('#routine-tab .nav-link.active').data('day-id');
        const tableBody = $(activeTabId).find('#tbody');
        const row = $('<tr></tr>');
        row.attr('data-day-id', dayId);
        row.html(tableRow);
        tableBody.append(row);
      });

      $(document).on('click', '#remove_tr', function() {
        $(this).closest('tr').remove();
      });

      $(document).on('click', '#save_routine', function() {
        var rowData = [];

        $(document).find('#myTabContent table tbody tr').each(function() {
          var row = {};

          row.class_id = classId;
          row.section_id = sectionId;
          row.day_id = $(this).data('day-id');
          row.subject_id = $(this).find('select#subject_id').val();
          row.teacher_id = $(this).find('select#teacher_id').val();
          row.start_time = $(this).find('input#start_time').val();
          row.end_time = $(this).find('input#end_time').val();
          row.room_id = $(this).find('select#room_id').val();

          rowData.push(row);
        });

        $.ajax({
          url: '/authority/academic/routine/api-store',
          type: 'POST',
          data: JSON.stringify(rowData),
          contentType: 'application/json',
          success: function(response) {
            window.location.reload();
          },
          error: function(xhr, status, error) {
            console.log(error);
          }
        });
      });
    });

    $('#class_id').on('change', function() {
      $.get("/authority/academic/routine/getSection/" + $(this).val(),
        function(data) {
          $('#section_id').html(null);
          $('#section_id').append('<option value="" hidden>Select Section</option>');
          data.map(function(item) {
            $('#section_id').append(`<option value="${item.id}">${item.name}</option>`);
          });
          $('#section_id').val(0);
          $('#section_id').selectpicker("refresh");
        }
      );
    });
  </script>
@endpush
