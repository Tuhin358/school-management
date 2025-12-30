
@extends('containt.layouts.forntend')
@section('main')

<div id="rs-team-2" class="rs-team-2 team-page sec-spacer">
    <div class="container">
        <div class="faculty_container text-justify">
            <div class="sec-title mb-50 text-center">
                <h1>Vission</h1>
            </div>
            <div class="row">
                {!! $vission->details !!}
            </div>
        </div>

   
@endsection
