<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PI Transcripts</title> 
   
    
     <style>
      :root {
        --green-color: #1b8d55;
        --blue-color: #2d27f1;
        --red-color: #f01b0f;
      }
      .clr-green {
        color: var(--green-color) !important;
      }

      .clr-blue {
        color: var(--blue-color) !important;
      }

      .clr-red {
        color: var(--red-color) !important;
      }
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      .page {
        width: 210mm;
        height: 297mm;
        padding: 20px 20px;
        /* border:1px solid black; */
        position: relative;
        margin: auto;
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
        font-size: 11px;
        border-collapse: collapse;
      }
      table th {
        padding: 3px;
      }
      table td {
        padding: 3px;
      }

      .footer_one {
        display: flex;
      }
      .final_gpa {
        text-align: center;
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
        border: 15px solid transparent;
        padding: 10;
        border-image: url(https://mysoft.afanullahhs.edu.bd/backend/img/logo/border.png) 30 stretch;
        -webkit-print-color-adjust: exact;
        /*border: 9px groove #e1e1e1;*/
        background-color: #e5e5f7;
        opacity: 1;
        background-image: linear-gradient(135deg, #ffffff 25%, transparent 25%), linear-gradient(225deg, #ffffff 25%, transparent 25%), linear-gradient(45deg, #ffffff 25%, transparent 25%), linear-gradient(315deg, #ffffff 25%,  #f1f1f1 25%);
        background-position:  10px 0, 10px 0, 0 0, 0 0;
        background-size: 10px 10px;
        background-repeat: repeat;
      }
      @page {
        size: A4;
        page-break-before: always;
      }

      @media print {
        html,
        body .page {
          width: 210mm;
          height: 297mm;
          padding: 20px 20px;
          page-break-before: always;
          overflow: hidden;
          background: #fff;
          -webkit-print-color-adjust: exact; 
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
      .pi_table,
      .main_table td,
      .pi_table td,
      .main_table th,
      .pi_table th {
        border: 1px solid;
        font-size: 11.5px;
      }

      .pi_table,
      .main_table {
        width: 103%;
        margin-left: -10px;
        border-collapse: collapse;
      }
      div.divFooter {
        display: none;
      }

      * {
        font-family: "Noto Sans Bengali", sans-serif;
      }
    </style>
  </head>

  <body>
    
    @if(isset($examId) && isset($classId) && isset($subjectId))
        @php
            $className = DB::table('classes')->where('id', $classId)->first()->name ?? 'N/A';
            $subjectName = DB::table('subjects')->where('id', $subjectId)->first()->name ?? 'N/A';

            $points = DB::table('exam_index')
                ->join('proficiency_indices', 'proficiency_indices.id', 'exam_index.index_id')
                    ->when($examId, function($q) use($examId) {
                        $q->where('exam_index.exam_id', $examId);
                    })
                    ->when($subjectId, function($q) use($subjectId) {
                        $q->where('exam_index.subject_id', $subjectId);
                    })
                    ->when($classId, function($q) use($classId) {
                        $q->where('exam_index.class_id', $classId);
                    })
                        ->pluck('proficiency_indices.point');
        @endphp
    
         @foreach($students as $student)
            <div class="page">
          <div class="heading_sector">
            <div class="" style="width: 20%; float: left">
              <img
                src="https://mysoft.afanullahhs.edu.bd/public/Image/Setting/1689078701.png"
                alt="logo"
                style="width: 80%"
              />
            </div>
            <div class="" style="width: 60%; float: left; text-align: center">
              <h3 class="clr-green" style="font-size: 32px">
                আফানউল্লাহ উচ্চ বিদ্যালয়
              </h3>
              <p style="font-size: 14px" class="clr-blue">
                মাহিগঞ্জ, রংপুর
              </p>
              <p style="font-size: 14px" class="clr-blue">
                বিদ্যালয় কোডঃ ৫২৫৬ , EIIN NO: ১২৭৩৬৫   </p>
              <p style="font-size: 14px" class="clr-blue">
                <!--<u>www.afanullahhs.edu.bd</u> Mobile: 01010101010-->
              </p>
            </div>
            <div class="" style="width: 20%; float: right; text-align: right">
              <!--<img-->
              <!--  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQYFWfjganrLzTWqB1rp_zJa4j-LW2niQR5W9RFJ6PhTZvaOgAYNi1BCLkRkwhnIW0rH8Y&usqp=CAU"-->
              <!--  alt="logo"-->
              <!--  style="width: 80%"-->
              <!--/>-->
            </div>
          </div>
          <p
            style="font-size: 20px; text-align: center; margin-bottom: 5px; margin-top: -40px;"
            class="clr-red"
          >
            ষাণ্মাসিক সামষ্টিক মূল্যায়নের বিষয়ভিত্তিক ট্রান্সক্রিপ্ট-২০২৩
          </p>
    
          <div style="width: 100%; display: inline-block">
            <table class="main_table">
              <thead>
                <tr class="bg-normal">
                  <th colspan="2">শিক্ষার্থীর তথ্য</th>
                  <th colspan="4">প্রতিষ্ঠানের তথ্য</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>শিক্ষার্থীর নাম</td>
                  <td><strong>{{ $student->name }}</strong></td> 
                  <td>শ্রেণী</td>
                  <td>{{ $className }}</td>
                </tr>
                <tr>
                  <td>রোল/শিক্ষার্থীর আইডি</td>
                  <td><strong>{{ $student->roll_number }}</strong></td>
                  
                                    <td>বিষয়:</td>
                  <td>{{ $subjectName }}</td>
                </tr>
                <tr>
                  <td>শাখা</td>
                  <td>
                      @php
                        $section_name = DB::table('sections')->where('id', $student->section_id)->first()->name ?? '';
                        $class_teacher_sign = DB::table('sections')->where('id', $student->section_id)->first()->class_teacher ?? '';
                      @endphp
                      @if($section_name == 'Shapla')
                        <span>শাপলা</span>
                      @elseif($section_name == 'Golap')
                      <span>গোলাপ</span>
                      @elseif($section_name == 'Joba')
                      <span>জবা</span>
                      @elseif($section_name == 'Tista')
                      <span>তিস্তা</span>
                      @elseif($section_name == 'Padma')
                        <span>পদ্মা</span>
                        @elseif($section_name == 'Surma')
                        <span>সুরমা</span
                         @elseif($section_name == 'Kortowa')
                        <span>করতোয়া</span
                      @endif
                      
                  </td>
                  <td>শিক্ষাবর্ষ</td>
                  <td>২০২৩</td>
                </tr>
                <tr>
                  <td>শিক্ষকের নাম</td>
                  <td colspan="3">  </td>

                  <!--<td>ফলাফল</td>-->
                  <!--<td>১১-০৭-২০২৩</td>-->
                </tr>
              </tbody>
            </table>
    
            <table class="pi_table" style="margin-top: 20px">
              <tr>
                <th colspan="4">পারদর্শিতার সূচকের মাত্রা</th>
              </tr>
              <tr>
                <td>পারদর্শিতার সূচক PI</td>
                <th colspan="3">শিক্ষার্থীর পারদর্শিতার মাত্রা</th>
              </tr>
              
              @php
                $items = DB::table('exam_index') 
                        ->where('exam_index.class_id', $classId)
                        ->where('exam_index.exam_id', $examId)
                        ->where('exam_index.subject_id', $subjectId)
                        ->join('proficiency_indices', 'proficiency_indices.id', 'exam_index.index_id')
                        ->select('proficiency_indices.*')
                        ->get();
              @endphp
            
              @foreach($items as $item)
                  @php
                    $valuation = DB::table('index_evaluate')
                        ->join('index_evaluate_items', 'index_evaluate_items.index_evaluate_id', 'index_evaluate.id')
                        ->where('index_evaluate.student_id', $student->id)
                        ->where('index_evaluate.exam_id', $examId)
                        ->where('index_evaluate.subject_id', $subjectId)
                        ->where('index_evaluate_items.index_id', $item->id )
                        ->select('index_evaluate_items.correct_column')
                        ->first();
                @endphp 
                
              <tr>
                <td rowspan="2">
                  <strong>{{ $item->point_copy }}</strong> {{ $item->index_name }}
                </td>
                <td class="text-center">
                    @if($valuation && $valuation->correct_column == 1)
                        <img src="/square_fill.png" alt="" width="13px" />
                    @else
                        <img src="/square_empty.png" alt="" width="13px" />
                    @endif
                </td>
                <td class="text-center">
                    @if($valuation && $valuation->correct_column == 2)
                        <img src="/circle_fill.png" alt="" width="13px" />
                    @else
                        <img src="/circle_empty.png" alt="" width="13px" />
                    @endif 
                </td> 
                <td class="text-center">
                    @if($valuation && $valuation->correct_column == 3)
                        <img src="/triangle_fill.png" alt="" width="13px" />
                    @else
                        <img src="/triangle_empty.png" alt="" width="13px" />
                    @endif
                </td>
              </tr>
              <tr>
                <td>
                    {{ $item->index_level_1 }}
                </td>
                <td>
                    {{ $item->index_level_2 }}  
                </td>
                <td>
                    {{ $item->index_level_3 }}  
                </td>
              </tr>
              @endforeach
              
            </table>
          </div>
          <div
            class="divFooter"
            style="width: 100%; display: inline-block; margin-top: 20px"
          >
            <div style="float: left; width: 33%; text-align: center; margin-top: -9px;">
              <img src="{{asset('public/Image/sign.png')}}" alt="signature" style="width:50%;margin:auto"/> 
              <hr style="width: 50%; margin: auto" />
              <h6>প্রধান শিক্ষকের স্বাক্ষর</h6>
            </div>
            <div style="float: left; width: 33%; text-align: center; margin-top: -10px;">
              <img src="{{asset('public/' . $class_teacher_sign)}}" alt="signature" style="width:50%;margin:auto; height: 42px; margin-bottom: -8px"/>
              <hr style="width: 50%; margin: auto" />
              <h6>শ্রেণী শিক্ষকের স্বাক্ষর</h6>
            </div>
            <div style="float: left; width: 33%; text-align: center; margin-top: 30px;">
              <hr style="width: 50%; margin: auto" />
              <h6>অভিভাবকের স্বাক্ষর</h6>
            </div>
          </div>
        </div>
        @endforeach
    @endif
     
  </body>
</html>
