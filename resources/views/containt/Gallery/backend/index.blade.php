
@extends('containt.layouts.forntend')
@section('main')

<div id="rs-team-2" class="rs-team-2 team-page sec-spacer">
    <div class="container">
        <div class="faculty_container">
            <div class="sec-title mb-50 text-center">
                <h1>School Gallery</h1>
            </div>
            <div class="row">
                  @foreach ($gallerys as  $gallery)
                <!-- Gallery -->
                  <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                    
                    <img
                      src="{{asset('uploads/gallerys/'.$gallery->photo)}}"
                      class="w-100 shadow-1-strong rounded mb-4"
                      alt="Images"
                    />
                  </div>
                <!-- Gallery -->
                  @endforeach
            </div>
        </div>

   
@endsection
