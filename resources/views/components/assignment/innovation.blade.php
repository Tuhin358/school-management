@extends('layouts.backend.main')
@section('title', 'Innovation')
@section('content')


  <div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">
        Innovation
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item" aria-current="page">Innovation</li>
      </ol>
    </div>


    <div class="row mt-3">
      <div class="col-md-12 mb-3">
        <form action="{{ route('backend.home_work.innovation.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="card card-body">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>SL</th>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Mark</th>
                    <th>Homework</th>
                  </tr>
                </thead>
                @foreach ($students as $key => $item)
                  <tr>
                    <td>{{ ++$key }}</td>
                    <td>{{ $item->student->name }}</td>
                    <td>{{ $item->homework->subject->name }}</td>
                    <td> <input class="p-1" type="text" value="{{ $item->mark }}" name="mark[{{ $item->id }}]" id="mark"
                        placeholder="enter mark"> </td>
                    <td>
                      @php
                        $documents = explode(',', $item->documents);
                      @endphp
                      @foreach ($documents as $file)
                        <a href="{{ route('backend.home_work.pdf.show2', $file) }}"> <i class="fa fa-file-pdf"></i>
                          {{ $file }}</a><br>
                      @endforeach
                    </td>
                  </tr>
                @endforeach
              </table>
              <div class="mb-3">
                <input type="submit" class="mt-3 btn btn-primary" value="Save">
              </div>
            </div>
          </div>
        </form>
      </div>

    </div>

  </div>

@endsection

@push('js')
  <script>
    const mark = parseFloat(@json($homework->mark));
    $('#mark').on('input', function() {
      var input = parseFloat($(this).val());
      if (mark < input) {
        alert(`Out of Range. You can enter maximum ${mark}`);
        $(this).val(0);
      }
    });
  </script>
@endpush
