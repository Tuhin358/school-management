
@extends('containt.layouts.forntend')
@section('main')

<div id="rs-team-2" class="rs-team-2 team-page sec-spacer">
    <div class="container">
        <div class="faculty_container text-justify">
            <div class="sec-title mb-50 text-center">
                <h1>Principal</h1>
            </div>
            <div class="row">
                <div class="col-md-6 text-center p-5">
                    <img src="{{ asset('upload/authority/' . $principal->photo) }}" width="200px">
                </div>
                <div class="col-md-6 text-left p-5">
                    <p>Name: {{$principal->name}}</p>
                    <p>Contact: {{$principal->contact}}</p>
                    <p>Email: {{$principal->email}}</p>
                    <p>Address: {{$principal->address}}</p>
                </div>
            </div>
        </div>

   
@endsection
