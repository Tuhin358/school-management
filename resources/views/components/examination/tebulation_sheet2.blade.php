<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tebulation Sheet</title>

    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        .page {
            width: 275mm;
            height: 210mm;
            padding: 20px 20px;
            /* border:1px solid black; */
            position: relative;
        }
        #footer{
            /* position: absolute; */
            position: absolute;
            bottom: 0;
            width: 100%;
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
        
        tr:nth-child(even){background-color: #f2f2f2;}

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
        .print_button{
            margin: 20px auto;
            text-align:center;
        }
        .hidden-print{
            text-align:center;
        }
        .text-center{
            text-align:center;
        }
        table td {
            text-transform: uppercase;
        }
        @media print {
            
            .w-50{
                width:30px;
            }
            .w-150{
                width:130px;
            }
            .mt-150{
                margin-top:300px;
            }
            .w-180{
                width:180px;
            }
            .col-md-6{
                width:50%;
                display:block;
            }
            .p3{
                padding: 2px 3px;
            }
            .p2{
                padding: 2px 4px;
            }
            .col-md-4{
                width:30%;
            }
            .col-md-12{
                width:100%;
            }
            tr:nth-child(even){
                background-color: #f2f2f2;
                -webkit-print-color-adjust: exact;
            }
            td,th {padding: 2px 0;}
            .hidden-print {
                display: none !important;
            }
            .text-center{
                text-align:center;
            }
            .text-left{
                text-align:left !important;
            }
            .text-right{
                text-align:right !important;
            }
            #receipt-data{
                padding:20px;
            }
             div.divFooter {
                position: fixed;
                bottom: 10px;
              }
            @page { margin: 1cm .5cm; } body { margin: 0.5cm; margin-bottom:1.6cm; } 
        }
        .page-break {
         page-break-after: always;
       }
       .mb-3{
           margin-bottom:20px;
       }
    </style>
  </head>
<body>
@php
    $setting = DB::table('general_settings')->first();
    $exam = App\Models\Examination\Exam::find($details['exam_id']);
    $group = App\Models\Academic\Group::find($details['group_id']);
    $section = App\Models\Academic\Section::find($details['section_id']);
@endphp
<div style="max-width:100%;margin:0 auto">
    <div class="hidden-print">
        <button onclick="window.print();" class="print_button"> Print</button>
    </div>
    <div id="receipt-data" class="page-break">
        
        @php
            $subjects = subjects($details);
        @endphp
        <div class="text-center mb-3">
            <h1>{{$setting->name}}</h1>
            <h3>{{$exam->name ?? null}}</h3>
            @if($group)
            <h3 class="mb-3">{{$group->name ?? null}}</h3>
            @endif
            @if($section)
            <h3 class="mb-3">{{$section->name ?? null}}</h3>
            @endif
        </div>
        <table border="1">
            <tr>
                <th>Student Name</th>
                <th>Student Roll</th>
                @foreach ($subjects as $subject)
                    <th>{{ $subject->name }}</th>
                @endforeach
                <th>GPA</th>
            </tr>
            @foreach ($students as $key=>$student)
                @php
                    $marks = mark($student->id,$details['exam_id']);
                    $total_gpa = 0;
                    $total_subject = 0;
                    $student_fail = false;
                @endphp
                <tr class="text-center">
                    <td style="text-align:left !important">{{ $student->name }}</td>
                    <td>{{ $student->roll_number }}</td>
                    @foreach ($subjects as $sub)

                        @php
                            
                            $mark_invalid = true;
                        @endphp
                        @foreach ($marks as $mark)
                            @if ($sub->subject_code == $mark->subject_code)
                                <td>{{ $mark->gpa }} , {{ $mark->grade }}</td>
                                @php
                                    if ($mark->type != '2' && $mark->type != '3') {
                                        $total_gpa += $mark->gpa;
                                        $total_subject++;
                                        if ($mark->gpa == 0) {
                                            $student_fail = true;
                                        }
                                    }
                                    if ($mark->type == '2') {
                                        $total_gpa = $total_gpa + ($mark->gpa > 2 ? $mark->gpa - 2 : 0);
                                    }
                                    $mark_invalid = false;
                                @endphp
                            @endif
                        @endforeach
                        @if ($mark_invalid == true)
                            <td>-</td>
                        @endif
                    @endforeach
                    <td>
                        @php
                            $total_subject = $total_subject == 0 ? 1 : $total_subject;
                        @endphp
                        @if ($student_fail)
                            0.00
                        @elseif ($total_gpa / $total_subject > 5)
                            5.00
                        @else
                            {{ number_format($total_gpa / $total_subject,2) }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        <div class="divFooter" style="height:20px">
            
        </div>
        
    </div>
</div>

<script type="text/javascript">
    function auto_print() {     
        window.print()
    }
</script>

</body>
</html>
