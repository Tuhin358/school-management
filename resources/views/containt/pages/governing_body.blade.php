
@extends('containt.layouts.forntend')
@section('main')
<style>
    .card-img-top{
        height:350px;
    }
    p{
        margin:10px 0 0 0;
    }
    .card-body{
        min-height:250px;
    }
</style>

<div id="rs-team-2" class="rs-team-2 team-page sec-spacer">
    <div class="container">
        <div class="faculty_container text-justify">
            <div class="sec-title mb-5 text-center">
                <h1>Governing Body</h1>
            </div>
            <div class="row">
                @foreach($teachers as $teacher)
                <div class="col-md-4 mb-3">
                  <div class="card">
                    @if($teacher->photo)
                        <img src="{{ asset('upload/authority/' . $teacher->photo) }}" class="card-img-top" alt="{{$teacher->name}}">
                    @else
                        <img src="{{ asset('upload/authority/default.png') }}" class="card-img-top" alt="Teacher">
                    @endif
                    <div class="card-body">
                      <h5 class="card-title">Governing Body Details</h5>
                      <p class="card-text">Name: {{$teacher->name}}</p>
                      <p class="card-text">Contact: {{$teacher->phone}}</p>
                      <p class="card-text">Email: {{$teacher->email}}</p>
                      <p class="card-text">Designation: {{$teacher->designation}}</p>
                      <p class="card-text">Address: {{$teacher->address}}</p>
                    </div>
                  </div>
                </div>
                @endforeach
            </div>
        </div>

   
@endsection
