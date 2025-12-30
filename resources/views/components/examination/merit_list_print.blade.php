<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merit List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

  
        tr:nth-child(even){
            background-color: #f2f2f2;
         }
        .page {
            width: 275mm;
            padding: 20px 20px;
            margin:auto;
            /* border:1px solid black; */
            position: relative;
        }
        #footer{
            /* position: absolute; */
            position: absolute;
            bottom: 0;
            width: 210mm;
            height: 2.5rem; 
            display: flex;
            justify-content: space-between;
            bottom: 0;
            left: 0;
            padding:0px 10px;
        }
        #footer p{
            
            display: inline-block;
            border-top: 1px solid black;
            padding-top: 5px;
            font-size: 13px;
            font-weight: bold;

        }

        .school_title {
            font-size: 20px;
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 5px;
            margin-top: 10px;
        }

        .school_title span {
            font-size: 18px;
            font-weight: 400;
            text-transform: capitalize;
        }

        #page_header {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
        }

        .page_header p {
            font-size: 18px;
        }
        .school_title p{
            font-size: 12px;
        }
        table{
            font-size: 13px;
            width:100%;
            border-collapse: collapse;
        }
         table th{
            padding:4px;
        }
         table td{
            padding:4px;
        }

        .footer_one{
            display: flex;
        }
        .final_gpa{
            text-align: center;
            font-weight: bold;
        }
        .text-center{
            text-align:center;
        }
        .mb-3{
            margin-bottom:15px;
        }

        @page {
                size: A4;
                margin: 20px auto;
                 page-break-before:always;
            }

        @media print {
            html, body .page{
                width: 210mm;
                margin:auto;
                padding: 20px 10px;
                page-break-before:always;
                overflow: hidden;
            }
            tr:nth-child(even){
                background-color: #f2f2f2;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
@php
    $setting = DB::table('general_settings')->first();
    $exam = App\Models\Examination\Exam::find($details['exam_id']);
    $group = App\Models\Academic\Group::find($details['group_id']);
    $section = App\Models\Academic\Section::find($details['section_id']);
@endphp
<body>
    <div class="page">
        <div class="text-center mb-3">
            <h2 class="mb-3">{{$setting->name}}</h2>
            <h5 class="mb-3">{{$exam->name ?? null}}</h5>
            @if($group)
            <h5 class="mb-3">{{$group->name ?? null}}</h5>
            @endif
            @if($section)
            <h5 class="mb-3">{{$section->name ?? null}}</h5>
            @endif
        </div>
        <table border="1" style="font-size:15px">
            <tr>
                <th>Sl No</th>
                <th>Student Name</th>
                <th>Student Roll</th>
                <th>Section</th>
                <th>GPA</th>
                <th>Total Mark</th>
                <th>Position</th>
            </tr>
            @php
                $key = 1
            @endphp
            @foreach ($final_result as $student)
                @php
                    $std = App\Models\Student\Student::find($student['student_id']);
                @endphp
                <tr>
                    <td class="text-center">{{ $key++ }}</td>
                    <td>{{ $student['name'] }}</td>
                    <td class="text-center">{{ $student['roll'] }}</td>
                    <td class="text-center">{{ $std->section->name ?? null }}</td>
                    <td class="text-center">{{ $student['gpa'] == 0 ? 'F':$student['gpa'] }}</td>
                    <td class="text-center">{{ $student['total_mark'] }}</td>
                    <td class="text-center">{{ getOrdinalNumber($loop->iteration) }}</td>
                </tr>
            @endforeach
        </table>
    </div>   
</body>

</html>