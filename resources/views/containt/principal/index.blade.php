@extends('layouts.backend.main')
@section('title', 'Principal')
@section('content')


  <div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">
        Principal
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Principal</li>
      </ol>
    </div>
    <div class="container-fluid">
      <a href="{{ route('backend.principal.create') }}" class="btn btn-info"> <i class="fa fa-plus"></i>Add New </a>
    </div>
    <div class="row mt-3">
      <div class="col-lg-12">
        <div class="card mb-4">
          <div class="table-responsive p-3">
            <table class="table align-items-center table-flush table-hover table-striped" id="dataTableHover">
              <thead class="bg-primary text-light">
                <tr>
                  <th>Sl</th>
                  <th>Image</th>
                  <th>Name</th>
                  <th>Contact</th>
                  <th>Email</th>
                  <th>Address</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($principals as $key => $item)
                  <tr>
                    <th scope="row">{{ $key + 1 }}</th>
                    <td>
                      <img src="{{ asset('upload/authority/' . $item->photo) }}" width="50px">
                    </td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->contact }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->address }}</td>
                    @if ($item->is_active == 0)
                      <td><span class="badge bg-danger">Deactive</span></td>
                    @else
                      <td><span class="badge bg-info">Active</span></td>
                    @endif
                    <td>
                      <div class="dropdown">
                        <a class="dropdown-toggle btn btn-info" href="#" role="button" data-toggle="dropdown"
                          aria-expanded="false">
                          Action
                        </a>

                        <div class="dropdown-menu">
                          <a href="{{ route('backend.principal.edit', $item->id) }}" class="dropdown-item"><i
                              class="fas fa-edit mr-2"></i> Edit</a>
                          @if ($item->is_active == false)
                            <a href="{{ route('backend.principal.active', $item->id) }}" onclick="return confirm('Are you sure to active this Data. Other Data will be set as deactive.')" class="dropdown-item"><i
                                class="fas fa-set mr-2"></i> Active</a>
                          @endif
                          <a class="dropdown-item text-danger"
                            href="{{ route('backend.principal.delete', $item->id) }}"
                            onclick="return confirm('Are you sure to delete this data..??')"><i
                              class="fas fa-trash mr-2"></i>Delete</a>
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
  <script></script>
@endpush
