<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mark sheet</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Charm:wght@700&display=swap');

        * {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            box-sizing: border-box;
        }


        .page {
            width: 210mm;
            height: 297mm;
            padding: 20px 20px;
            /* border:1px solid black; */
            position: relative;
            margin: auto;
            background-color: red;

        }

        #footer {
            /* position: absolute; */
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 2.5rem;
            display: flex;
            justify-content: space-between;
            bottom: 0;
            left: 0;
            padding: 0px 10px;
        }

        #footer p {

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

        .school_title p {
            font-size: 12px;
        }

        table {
            font-size: 13px;
            border-collapse: collapse;
        }

        table th {
            padding: 4px;
        }

        table td {
            padding: 4px;
        }

        .footer_one {
            display: flex;
        }

        .final_gpa {
            text-align: center;
            font-weight: bold;
        }

        .row {
            width: 100%;
            display: block;
        }

        .col-md-3 {
            width: 25%;
            float: left;
            display: block;
        }

        .col-md-6 {
            width: 50%;
            float: left;
            display: block;
        }

        .col-md-4 {
            width: 33%;
            float: left;
            display: block;
        }

        .text-center {
            text-align: center;
        }

        .page {
            width: 210mm;
            height: 275mm;
            padding: 20px 20px;
            /* border:1px solid black; */
            position: relative;
            background: #fff;
            border: 25px solid transparent;
            padding: 15px;
            /*border-image: url({{ URL::asset('backend/img/logo/border.png') }}) 30 stretch;*/
            border-image: url('https://www.w3schools.com/css/border.png') 30% round;
            border-image: url('https://img.freepik.com/free-vector/decorative-frame-background-blue-vintage-flower-design-vector_53876-157569.jpg?w=740&t=st=1689598909~exp=1689599509~hmac=0728a5ec45e1e4082df0509ca0d5415e306da89c4dc1f763f44c835b7b388957') 5% round;
            /*border: 4px double #000;*/
            background-color: #e5e5f7;
            opacity: 1;
            background-image: linear-gradient(135deg, #ffffff 25%, transparent 25%), linear-gradient(225deg, #ffffff 25%, transparent 25%), linear-gradient(45deg, #ffffff 25%, transparent 25%), linear-gradient(315deg, #ffffff 25%, #efefef 25%);
            background-position: 10px 0, 10px 0, 0 0, 0 0;
            background-size: 10px 10px;
            background-repeat: repeat;
        }

        @page {
            size: A4;
            page-break-before: always;
        }

        @media print {
            .hide_from_print {
                display: none !important;
                visibility: hidden !important;
            }

            html,
            body .page {
                width: 210mm;
                height: 297mm;
                padding: 20px 20px;
                page-break-before: always;
                overflow: hidden;
                background: #fff;
                -webkit-print-color-adjust: exact;
                background-color: #e5e5f7;
                opacity: 1;
                background-image: linear-gradient(135deg, #ffffff 25%, transparent 25%), linear-gradient(225deg, #ffffff 25%, transparent 25%), linear-gradient(45deg, #ffffff 25%, transparent 25%), linear-gradient(315deg, #ffffff 25%, #efefef 25%);
                background-position: 10px 0, 10px 0, 0 0, 0 0;
                background-size: 10px 10px;
                background-repeat: repeat;
            }

            div.divFooter {
                display: block;
                position: fixed;
                bottom: 80px;
                right: 0px;
            }
        }


        .heading_sector {
            width: 100%;
            display: inline-block;
        }

        .main_table,
        .main_table td,
        .main_table th {
            border: 1px solid;
        }

        .main_table {
            width: 100%;
            border-collapse: collapse;
        }

        div.divFooter {
            display: none;
        }

        .student_table {
            width: 100%;
            border: 1;
            border-collapse: collapse;
            margin-bottom: 13px;
        }

        .student_table td,
        .student_table th {
            border: 1px solid #000;
        }
    </style>

</head>

<body>

    <div class="hide_from_print">

    </div>

    @foreach ($students as $student)
        @php
            $position_in_class = positionInClass($details['exam_id'], $student->class_id, null, null, null, $student->id);
            $position_in_group = positionInClass($details['exam_id'], $student->class_id, null, $student->group_id, null, $student->id);
        @endphp
        <div class="page">
            @php
                $marks = App\Models\Examination\Mark::where('student_id', $student->id)
                    ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
                    ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
                    ->where('subjects.type', '!=', 3)
                    ->where('exam_setups.exam_id', $details['exam_id'])
                    ->select('marks.*', 'exam_setups.title_name as title', 'subjects.type as subject_type', 'exam_setups.exam_mark')
                    ->orderBy('subjects.id', 'asc')
                    ->get();
                $constant_gpa = App\Models\Examination\Mark::where('student_id', $student->id)
                    ->join('grades', 'grades.id', 'marks.grade_id')
                    ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
                    ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
                    ->where('subjects.type', '!=', 3)
                    ->where('subjects.type', '!=', 2)
                    ->select('grades.gpa as constant_gpa')
                    ->sum('gpa');
                $optional_gpa = App\Models\Examination\Mark::where('student_id', $student->id)
                    ->join('grades', 'grades.id', 'marks.grade_id')
                    ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
                    ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
                    ->where('subjects.type', 2)
                    ->select('grades.gpa as constant_gpa')
                    ->sum('gpa');

                $optional_subject = App\Models\Examination\Mark::where('student_id', $student->id)
                    ->join('grades', 'grades.id', 'marks.grade_id')
                    ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
                    ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
                    ->where('subjects.type', 2)
                    ->select('grades.gpa as constant_gpa')
                    ->count();
                if ($optional_gpa > 2) {
                    $optional_gpa -= $optional_subject * 2;
                }
                $final_gpa = $constant_gpa + $optional_gpa;

                $aditional_subjects = App\Models\Examination\Mark::where('student_id', $student->id)
                    ->join('exam_setups', 'exam_setups.id', 'marks.exam_setup_id')
                    ->join('subjects', 'subjects.id', 'exam_setups.subject_id')
                    ->where('subjects.type', 3)
                    ->select('marks.*', 'exam_setups.title_name as title', 'exam_setups.exam_mark')
                    ->get();
                $total_subject = 0;
                $total_subject -= $optional_subject;
                $student_fail = false;
                $general_setting = DB::table('general_settings')->where('id', 1)->first();
            @endphp
            <div class="heading_sector">
                <div class="" style="width:20%;float:left">
                    <img src="{{ asset('public/Image/Setting/' . $general_setting->logo) }}" alt="logo"
                        style="width:70%" />
                </div>
                <div class="" style="width:60%;float:left; text-align:center">
                    <h3 class="style-font font-weight-bold font-22"
                        style="font-family: 'Charm', cursive;font-size: 26px;">{{ $general_setting->name }}</h3>
                    <h5 class="font-weight-bold">{{ $general_setting->address }}</h5>
                    <h5 class="font-weight-bold" style="font-size: 17px; margin-bottom: 3px;">
                        {{ examination($details['exam_id']) }}</h5>
                    <p class="font-weight-bold" style="margin-bottom:0px; font-size: 13px !important; font-weight: bold;">
                        School Code : {{ $general_setting->code }}</p>
                    <p class="font-weight-bold" style="margin-bottom:0px; font-size: 13px !important; font-weight: bold;">
                        EIIN No : {{ $general_setting->eiin_no }}</p>
                </div>
                <div class="" style="width:20%;float:left">

                </div>
            </div>
            <div style="display:inline-block;width:100%">
                <div class="" style="width:60%;float:left">
                    <table style="font-size:16px">
                        <tr>
                            <td><b>Name of Student</b></td>
                            <td>:</td>
                            <td class="font-weight-bold" style="text-transform: uppercase;">{{ $student->name }}</td>
                        </tr>
                        <tr>
                            <td><b>Class</b></td>
                            <td>:</td>
                            <td class="font-weight-bold">{{ $student->class->name }}</td>
                        </tr>
                        <tr>
                            <td><b>Academic Roll</b></td>
                            <td>:</td>
                            <td class="font-weight-bold">{{ $student->roll_number }}</td>
                        </tr>
                        @if ($student->section_id)
                            <tr>
                                <td><b>Section</b></td>
                                <td>:</td>
                                <td class="font-weight-bold">{{ $student->section->name ?? null }}</td>
                            </tr>
                        @else
                            <tr>
                                <td><b>Group</b></td>
                                <td>:</td>
                                <td class="font-weight-bold">{{ $student->group->name ?? null }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td><b>ID</b></td>
                            <td>:</td>
                            <td class="font-weight-bold">{{ $student->student_unique_id }}</td>
                        </tr>
                        <tr>
                            <td><b>Session</b></td>
                            <td>:</td>
                            <td class="font-weight-bold">{{ $student->session->name }}</td>
                        </tr>
                    </table>
                </div>
                <div class="">

                </div>
                <div class="" style="width:25%;float:right">
                    <table class="main_table">
                        <tbody>
                            <tr>
                                <th class="p-n">Class Interval</th>
                                <th class="p-n">Letter Grade</th>
                                <th class="p-n">Grade Point</th>
                            </tr>
                            @foreach (App\Models\Examination\Grade::orderBy('gpa', 'desc')->get() as $examtitle)
                                <tr>
                                    <th class="text-center" style="padding: 2px 5px">
                                        {{ $examtitle->persent_from }} - {{ $examtitle->persent_upto }}</th>
                                    <th class="text-center" style="padding: 2px 5px">{{ $examtitle->name }}</th>
                                    <th class="text-center" style="padding: 2px 5px">
                                        {{ number_format($examtitle->gpa, 2) }}</th>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div style="width:100%;display:inline-block">
                <div style="width: 100%; text-align: center; display:inline-block;float:left;position:absolute;top:350px">
                    <p class="style-font text-center" style="font-size: 22px; margin-bottom: 15px;">
                        <u><b><i>Academic Transcript</i></b></u></p>
                </div>
                <div style="width: 40%; display:inline-block;float:left">

                </div>
            </div>

            @php
                $titles = examsetuptitle();
            @endphp
            <div style="width: 100%;display:inline-block">
                <table class="main_table" style="font-size:15px">
                    <thead>
                        <tr class="bg-normal">
                            <th>Subject Name</th>
                            <th>Full Mark</th>
                            @foreach ($titles as $title)
                                <th>{{ $title->name }}</th>
                            @endforeach
                            <th>Total</th>
                            <th>Grade</th>
                            <th>GP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_marks = 0;
                            $total_gp = 0;
                        @endphp
                        @foreach ($marks as $mark)
                            @php
                                $subject_mark = explode(',', trim($mark->marks, ','));
                                $exam_titles = explode(',', trim($mark->title, ','));
                                $array_length = count($exam_titles);
                                $total_subject++;
                                if ($mark->subject_type != 2) {
                                    if ($mark->grade->gpa == 0) {
                                        $student_fail = true;
                                    }
                                }
                                // Removed the dd() which caused the previous error:
                                // if (count($subject_mark) != count($exam_titles)) {
                                //     dd(count($exam_titles), $subject_mark, $student);
                                // }
                            @endphp
                            <tr>
                                <td>{{ $mark->subject->subject->name }}</td>
                                <td class="text-center">{{ $mark->exam_mark }}</td>
                                @php
                                    $count = 0;
                                @endphp
                                @foreach ($titles as $key => $title)
                                    @php
                                        $second = true;
                                        $count2 = 0;
                                    @endphp
                                    @if ($count < $array_length)
                                        @if ($title->id == $exam_titles[$count])
                                            {{-- PRIMARY FIX: Added isset() check here --}}
                                            <td class="text-center">
                                                @if (isset($subject_mark[$count]))
                                                    {{ $subject_mark[$count] == 0 ? 'A' : $subject_mark[$count] }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            @php
                                                $count++;
                                            @endphp
                                        @else
                                            @foreach ($exam_titles as $exam_title)
                                                @if ($count2 < $array_length)
                                                    @if ($title->id == $exam_title)
                                                        {{-- SECONDARY FIX: Added isset() check here --}}
                                                        <td class="text-center">
                                                            @if (isset($subject_mark[$count2]))
                                                                {{ $subject_mark[$count2] == 0 ? 'A' : $subject_mark[$count2] }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        @php
                                                            $second = false;
                                                        @endphp
                                                    @endif
                                                @endif
                                                @php
                                                    $count2++;
                                                @endphp
                                            @endforeach
                                            @if ($second == true)
                                                <td></td>
                                            @endif
                                        @endif
                                    @else
                                        <td></td>
                                    @endif

                                @endforeach
                                <td class="text-center">{{ $mark->total_marks }}</td>
                                <td class="text-center">{{ $mark->grade->name }}</td>
                                <td class="text-center">{{ number_format($mark->grade->gpa, 2) }}</td>
                                @php
                                    $total_marks += $mark->total_marks;
                                    $total_gp += $mark->grade->gpa ?? 0;
                                @endphp
                            </tr>
                        @endforeach
                        @php
                            $final_result = $final_gpa / ($total_subject <= 0 ? 1 : $total_subject);
                        @endphp
                        <tr>
                            <td style="text-align: right;" colspan="7">Total Marks</td>
                            <td>{{ $total_marks }}</td>
                            <td>Total GP</td>
                            <td>
                                {{ number_format($total_gp, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td style="text-align: right;" colspan="7">GPA</td>
                            <td colspan="2">
                                @if ($student_fail == true)
                                    0.00
                                @elseif($final_result > 5)
                                    5.00
                                @else
                                    {{ number_format($final_result, 2) }}
                                @endif
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="text-center">Comment </td>
                            <td colspan="9"></td> {{-- Added colspan for comment row --}}
                        </tr>
                        <tr class="bg-normal text-dark">
                            <td colspan="10" class="text-center font-weight-bold"><b>Additional Subject</b> </td>
                        </tr>
                        @foreach ($aditional_subjects as $mark)
                            @php
                                $subject_mark = explode(',', trim($mark->marks, ','));
                                $exam_titles = explode(',', trim($mark->title, ','));
                                $array_length = count($exam_titles);
                            @endphp
                            <tr>
                                <td>{{ $mark->subject->subject->name }}</td>
                                <td class="text-center">{{ $mark->exam_mark }}</td>
                                @php
                                    $count = 0;
                                @endphp
                                @foreach ($titles as $key => $title)
                                    @php
                                        $second = true;
                                        $count2 = 0;
                                    @endphp
                                    @if ($count < $array_length)
                                        @if ($title->id == $exam_titles[$count])
                                            {{-- FIX: Added isset() check here --}}
                                            <td class="text-center">
                                                @if (isset($subject_mark[$count]))
                                                    {{ $subject_mark[$count] == 0 ? 'A' : $subject_mark[$count] }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            @php
                                                $count++;
                                            @endphp
                                        @else
                                            @foreach ($exam_titles as $exam_title)

                                                @if ($title->id == $exam_title)
                                                    {{-- FIX: Added isset() check here --}}
                                                    <td class="text-center">
                                                        @if (isset($subject_mark[$count2]))
                                                            {{ $subject_mark[$count2] == 0 ? 'A' : $subject_mark[$count2] }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    @php
                                                        $second = false;
                                                    @endphp
                                                @endif
                                                @php
                                                    $count2++;
                                                @endphp
                                            @endforeach
                                            @if ($second == true)
                                                <td></td>
                                            @endif
                                        @endif
                                    @else
                                        <td></td>
                                    @endif

                                @endforeach
                                <td class="text-center">{{ $mark->total_marks }}</td>
                                <td class="text-center">{{ $mark->grade->name }}</td>
                                <td class="text-center">{{ number_format($mark->grade->gpa, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="divFooter" style="width: 100%;display:inline-block;font-size:22px">
                <div style="float: left;width:33%;text-align:center">
                    <img src="" alt="" style="min-width:70%;margin:auto; margin-top: 100px;" />
                    <hr style="width: 50%;margin:auto">
                    <h6 class="font-weight-bold">Head Teacher</h6>
                </div>
                <div style="float: left;width:33%;text-align:center">
                    <p style="height:100px"></p>
                    <hr style="width: 50%;margin:auto">
                    <h6 class="font-weight-bold">Class Teacher</h6>
                </div>
                <div style="float: left;width:33%;text-align:center">
                    <p style="height:100px"></p>
                    <hr style="width: 50%;margin:auto">
                    <h6 class="font-weight-bold">Guardian</h6>
                </div>
            </div>
        </div>

    @endforeach


</body>

</html>