
@extends('containt.layouts.forntend')
@section('main')

<div id="rs-team-2" class="rs-team-2 team-page sec-spacer">
    <div class="container">
        <div class="faculty_container text-justify">
            <div class="sec-title mb-50 text-center">
                <h1>Chairman</h1>
            </div>
            <div class="row">
                <div class="col-md-6 text-center p-5">
                    <img src="{{ asset('upload/authority/' . $chairman->photo) }}" width="200px">
                </div>
                <div class="col-md-6 text-left p-5">
                    <p>Name: {{$chairman->name}}</p>
                    <p>Contact: {{$chairman->contact}}</p>
                    <p>Email: {{$chairman->email}}</p>
                    <p>Address: {{$chairman->address}}</p>
                </div>
            </div>
        </div>

   
@endsection
