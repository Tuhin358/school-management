@extends('layouts.backend.main')
@section('title','Behavour Index List')
@section('content') 

<div class="container-fluid" id="container-wrapper">
    <div class="card">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
              <h1 class="h3 mb-0 text-gray-800">
                {{ __('Behaviour Index List') }}
              </h1>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Behaviour Index List</li>
              </ol>
            </div>
            
            <div>
                <a class="btn btn-primary mb-3" href="{{ route('backend.pro-index.bi-index.create') }}">{{ __('Add New') }}</a>
            </div>
             
          <div class="table-responsive p-3">
            <table class="table align-items-center table-flush table-hover" id="dataTableHover">
              <thead class="">
                <tr>
                  <th>{{ __('SL') }}</th>
                  <th>{{ __('BI') }}</th>
                  <th>{{ __('Behaviour Index') }}</th>
                  <th>{{ __('Class') }}</th>
                  <th>{{ __('Subject') }}</th>
                  <th class="text-center">{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                 @foreach($items as $item)
                    @php
                        $class = DB::table('classes')->where('id', $item->class_id)->first();
                        $subjects = DB::table('subjects')
                            ->join('bi_subject', 'bi_subject.subject_id','subjects.id')
                            ->where('bi_subject.behaviour_index_id', $item->id)
                            ->pluck('subjects.name')
                            ->toArray();
                             
                            
                        $class = $class->name ?? '';

                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->point }}</td>
                        <td>{{ $item->index_name }}</td>
                        <td>{{ $class }}</td>
                        <td>
                            @foreach($subjects as $sub)
                                <span class="badge badge-primary">{{ $sub }}</span>
                            @endforeach
                        </td>
                        <td>
                           <div class="dropdown">
                              <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                              </button>
                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <form action="{{ route('backend.pro-index.bi-index.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item">Delete</a>                                
                                </form>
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

@php
    $sections = DB::table('sections')->get();
    $groups = DB::table('groups')->get();
@endphp
 

@endsection

@push('js')

    <script>
        const section = @json($sections);
        const group = @json($groups);

        $('#same_address').change(function(){
            if(this.checked) {
                $('#parmanent_district').prop('readonly', true);
                $('#parmanent_upozila').prop('readonly', true);
                $('#parmanent_post').prop('readonly', true);
                $('#parmanent_village').prop('readonly', true);
            }else{
                $('#parmanent_district').prop('readonly', false);
                $('#parmanent_upozila').prop('readonly', false);
                $('#parmanent_post').prop('readonly', false);
                $('#parmanent_village').prop('readonly', false);
            }
            
        });

        function getSection(id){
            if(id){
                $('#section_id').html(null);
                $('#section_id').append('<option value="" hidden>Select Section</option>');
                var i = 0;
                section.filter(function(item){
                    if((item.class_id == id)) {
                        return item;
                        
                    }
                }).map(function(item){
                    $('#section_id').append(`<option value="${item.id}">${item.name}</option>`);
                    i++;
                });
                
                if (i != 0) {
                    $('#section').css('display','block');
                }else{
                    $('#section').css('display','none');
                }
                $('#section_id').val(0);
                $('#section_id').selectpicker("refresh");


                $('#group_id').html(null);
                $('#group_id').append('<option value="" hidden>Select Group</option>');
                var j = 0;
                group.filter(function(item){
                    if((item.class_id == id)) {
                        return item;
                    }
                }).map(function(item){
                    $('#group_id').append(`<option value="${item.id}">${item.name}</option>`);
                    j++;
                });
                if (j != 0) {
                    $('#group').css('display','block');
                }else{
                    $('#group').css('display','none');
                }
                $('#group_id').val(0);
                $('#group_id').selectpicker("refresh");
            }
        }
    </script>
@endpush
