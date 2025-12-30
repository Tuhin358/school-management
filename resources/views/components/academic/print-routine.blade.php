<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap"
    rel="stylesheet">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
    }
  </style>
</head>

<body>

  @php
    use Carbon\Carbon;
    $days = DB::table('days')->get();
    $className = DB::table('classes')
        ->where('id', $class_id)
        ->first()->name ?? '';

    $secitonName =
        DB::table('sections')
            ->where('id', $section_id)
            ->first()->name ?? '';

    function fTime($time)
    {
        return Carbon::createFromFormat('H:i:s', $time)->format('h:i A');
    }
  @endphp

  <div class="card" style="padding: 12px;">
    <div class="d-flex justify-content-between">
      <div>
        <h2>Class Routine</h2>
        <p>Class: {{ $className }}, Section: {{ $secitonName }}</p>
      </div>
      <div>
        <h2>{{ $settings->school_name ?? 'School Name' }}</h2>
        <p>{{ $settings->address ?? 'School Address' }}</p>
      </div>
    </div>
    <table class="table table-bordered table-sm">

      @foreach ($days as $day)
        @php
          $routines = DB::table('routines')
              ->join('subjects', 'subjects.id', 'routines.subject_id')
              ->join('teachers', 'teachers.id', 'routines.teacher_id')
              ->join('rooms', 'rooms.id', 'routines.room_id')
              ->select('routines.*', 'subjects.name as subject', 'teachers.name as teacher', 'rooms.room_number as room')
              ->where('day_id', $day->id)
              ->where('class_id', $class_id)
              ->where('section_id', $section_id)
              ->orderBy('routines.start_time')
              ->get();
        @endphp
        <tr>
          <th>{{ $day->name }}</th>
          @foreach ($routines as $routine)
            <td>
              {{ $routine->subject }} ({{ $routine->teacher }})
              <br>
              {{ fTime($routine->start_time) }}
              -
              {{ fTime($routine->end_time) }}
              <br>
              Room: {{ $routine->room }}
            </td>
          @endforeach
        </tr>
      @endforeach
    </table>
  </div>


</body>

</html>
