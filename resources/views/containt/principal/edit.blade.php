@extends('layouts.backend.main')
@section('title', 'Edit Principal')
@section('content')


  <div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">
        Edit Principal
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Principal</li>
      </ol>
    </div>
    <div class="row mt-3">
      <div class="col-lg-12">
        <div class="card mb-4 p-3">
          <form action="{{ route('backend.principal.update',$principal->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <x-input-group name="name" value="{{ $principal->name }}" />
                <x-input-group name="contact" value="{{ $principal->contact }}" />
                <x-input-group name="email" value="{{ $principal->email }}" />
                <x-input-group name="photo" type="file" />
                <x-text-area name="address" value="{{ $principal->address }}" />
                <x-submit value="submit" />
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>



@endsection

@push('js')
  <script></script>
@endpush
