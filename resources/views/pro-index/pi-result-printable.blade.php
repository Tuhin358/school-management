<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link href="https://arikacademy.org/uploads/logos/logo_1686329558.jpeg" rel="icon">
  <title>Arik Academy</title>
  <link href="{{asset('backend/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
  <link href="{{asset('backend/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
  <link href="{{asset('backend/css/ruang-admin.min.css')}}" rel="stylesheet">
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" integrity="sha512-xmGTNt20S0t62wHLmQec2DauG9T+owP9e6VU8GigI0anN7OXLip9i7IwEhelasml2osdxX71XcYm6BQunTQeQg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  @stack('css')
  <style>
    .active{
      background-color: #0000000e !important;
    }
    .label-info{
        background-color: teal;
        color: white;
        padding:2px;
    }
    .bootstrap-tagsinput{
        display: block;
    }
    a:hover{
      text-decoration: none;
    }
  </style>

</head>
<body>
    
    @if(isset($examId) && isset($classId) && isset($subjectId))
        <div class="card">
        <div class="card-body">
            <h3>Student's List</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Roll</th>
                        <th>Student</th>
                        @php
                            $points = DB::table('exam_index')
                                ->join('proficiency_indices', 'proficiency_indices.id', 'exam_index.index_id')
                                    ->when($examId, function($q) use($examId) {
                                        $q->where('exam_index.exam_id', $examId);
                                    })
                                    ->when($subjectId, function($q) use($subjectId) {
                                        $q->where('exam_index.subject_id', $subjectId);
                                    })
                                    ->when($classId, function($q) use($classId) {
                                        $q->where('exam_index.class_id', $classId);
                                    })
                                        ->pluck('proficiency_indices.point');
                        @endphp
                        @foreach($points as $point)
                            <th>{{ $point }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->roll_number }}</td>
                            <td>{{ $student->name }}</td>
                            @php
                                $studentsQuery = DB::table('index_evaluate');
                                $items = $studentsQuery->when($examId, function($q) use($examId) {
                                    $q->where('index_evaluate.exam_id', $examId);
                                })->when($examId, function($q) use($subjectId) {
                                    $q->where('index_evaluate.subject_id', $subjectId);
                                })
                                    ->join('index_evaluate_items', 'index_evaluate_items.index_evaluate_id', 'index_evaluate.id')  
                                    ->join('proficiency_indices', 'index_evaluate_items.index_id', 'proficiency_indices.id')
                                    ->where('index_evaluate.student_id', $student->id)
                                    ->select('proficiency_indices.*', 'index_evaluate.student_id', 'index_evaluate_items.correct_column')
                                    ->get();
                            @endphp 
                            @foreach($items as $item)
                                @if($item->correct_column == 1)
                                    <td><i class="fa fa-square"></i></td>
                                @elseif($item->correct_column == 2)
                                    <td><i class="fa fa-circle"></i></td>
                                @else                           
                                    <td><span class="mdi mdi-triangle"></span></td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    
    
  <script src="{{asset('backend/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('backend/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('backend/vendor/jquery-easing/jquery.easing.min.js')}}"></script>
  <script src="{{asset('backend/js/ruang-admin.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
  <!-- Page level plugins -->
  <script src="{{asset('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js" integrity="sha512-9UR1ynHntZdqHnwXKTaOm1s6V9fExqejKvg5XMawEMToW4sSw+3jtLrYfZPijvnwnnE8Uol1O9BcAskoxgec+g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 
  <script src="https://cdn.tiny.cloud/1/oh0oxov036v7vc05i8narmybl501kjignpweu4gqv8zhkf7e/tinymce/6/tinymce.min.js"></script>
  
    @php
    $notifTypes = ['success', 'warning', 'error', 'info'];
    @endphp
    
    @foreach ($notifTypes as $notifType)
      @if (session($notifType))
        <script>
          iziToast.{{ $notifType }}({
            title: '{{ ucfirst($notifType) }}',
            message: '{{ session($notifType) }}',
          });
        </script>
      @endif
    @endforeach



  <script>
    $(document).ready(function () {
      $('#dataTable').DataTable(); // ID From dataTable
      $('#dataTableHover').DataTable(); // ID From dataTable with Hover
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });



    $(document).ready(function() {
        toastr.options.timeOut = 3000;
        @if (Session::has('error'))
            toastr.error('{{ Session::get('error') }}');
        @elseif(Session::has('success'))
            toastr.success('{{ Session::get('success') }}');

        @elseif(Session::has('warning'))
            toastr.warning('{{ Session::get('warning') }}');
        @elseif(Session::has('info'))
            toastr.info('{{ Session::get('info') }}');
        @endif
    });

    $('.show_confirm').click(function(event) {
        var form =  $(this).closest("form");
        var name = $(this).data("name");
        event.preventDefault();
        swal({
            title: `Are you sure you want to delete this record?`,
            text: "If you delete this, it will be gone forever.",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            form.submit();
          }
        });
    });





  </script>



  @stack('js')
</body>
</html>
