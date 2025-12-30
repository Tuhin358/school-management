@extends('layouts.backend.main')
@section('title', 'Edit Governing Body')
@section('content')


  <div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">
        Edit Governing Body
      </h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Governing Body</li>
      </ol>
    </div>
    <div class="row mt-3">
      <div class="col-lg-12">
        <div class="card mb-4 p-3">
          <form action="{{ route('backend.governing_body.update',$chairman->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <x-input-group name="name" value="{{ $chairman->name }}" />
                <x-input-group name="contact" value="{{ $chairman->contact }}" />
                <x-input-group name="email" type="email" value="{{ $chairman->email }}" />
                <x-input-group name="designation" value="{{ $chairman->designation }}" />
                <x-input-group name="photo" type="file" />
                <x-text-area name="address" value="{{ $chairman->address }}" />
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
