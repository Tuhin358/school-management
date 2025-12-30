<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="https://fonts.cdnfonts.com/css/blackadder-itc" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/skeleton/2.0.4/skeleton.min.css" integrity="sha512-EZLkOqwILORob+p0BXZc+Vm3RgJBOe1Iq/0fiI7r/wJgzOFZMlsqTa29UEl6v6U6gsV4uIpsNZoV32YZqrCRCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
                
@import url('https://fonts.googleapis.com/css2?family=Lugrasimo&display=swap');
  @page {
    size: legal landscape;
    margin: 0;
  }

  body {
    font-family: Arial, sans-serif;
    padding: 20px;
    margin: 0;
    box-sizing: border-box;
  }

  .page-content {
    width: 100%;
    margin-top: 230px;
    max-width: 100%;
    padding: 20px;
    font-size: 30px;
    box-sizing: border-box;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    line-height: 28px;
    /*font-family: 'Lugrasimo', cursive;*/
    font-family: 'Blackadder ITC', sans-serif;
  }
  .page-content p {
      text-align: justify !important;
  }
  
  .page-content p .reg-text {
      text-transform: uppercase;
      font-family: sans-serif !important;
      font-size: 17px;
  }
  
  .left-part {
      font-size: 24px !important;
      width: 431px !important;
  }
   
  
  .left-part p .reg-text {
      font-size: 13px !important;
  }
  
  .right-part {
      margin-left: 95px !important;
      margin-right: -80px !important;
      width: 730px !important;
  }
  
  .right-part p {
      line-height: 32px !important;
  }
  
  strong {
      font-family: 'Times New Roman', sans-serif !important;
      font-size: 18px !important;
      font-weight: bolder !important;
  }
  
    @media print {
      .page-content {
        box-shadow: none;
        background-color: transparent;
      }
    
      .reg-text {
        font-weight: bold;
      }
    }
</style>
<title>{{ $testi->student_name ?? '' }}</title>
</head>
<body>
  <div class="page-content">
      <div class="row">
          <div class="four columns left-part">
              <p>
                  This is to certify that <span class="reg-text">{{$testi->student_name}}</span> son/daughter of <span class="reg-text">{{ $testi->father_name }} </span> & <span class="reg-text">{{ $testi->mother_name }}</span>  passed the  Secondary School Certificate Examination held in <strong>{{ $testi->year }}</strong> under the Board of Intermediate & Secondary Education, Dinajpur from this school. He/She had been a student of the <span>Science/Humanities/Business Studies group.</span>His/Her obtaining G.P.A. is <strong>{{number_format($testi->gpa, 2)}}</strong> out of <strong>5.00</strong> bearning Roll No <strong>{{$testi->roll_no}}</strong>, Registration No <strong>{{ $testi->registration_no }}</strong> Session <strong>{{ $testi->session }}</strong>. His/Her date of birth in the school register is <strong>{{ date('d/m/Y', strtotime($testi->dob)) }}</strong>. <br> <strong style="margin-top: -10px;">Mobile No:</strong> ......................
              </p>
              
          </div>
          <div class="seven columns right-part">
               <p>
                  This is to certify that <span class="reg-text">{{$testi->student_name}}</span> son/daughter of <span class="reg-text">{{ $testi->father_name }} </span> & <span class="reg-text">{{ $testi->mother_name }} </span> passed the  Secondary School Certificate Examination held in <strong>{{ $testi->year }}</strong> under the Board of Intermediate & Secondary Education, Dinajpur from this school. He/She had been a student of the <span>Science/Humanities/Business Studies group.</span> His/Her obtaining G.P.A. is <strong>{{number_format($testi->gpa, 2)}}</strong> out of <strong>5.00</strong> bearning Roll No <strong>{{$testi->roll_no}}</strong>, Registration No <strong>{{ $testi->registration_no }}</strong> Session <strong>{{ $testi->session }}</strong>. His/Her date of birth registered in the school is <strong>{{ date('d/m/Y', strtotime($testi->dob)) }}</strong>. His/Her conduct was satisfactory and he/she did not participate in any subversive activities of the State or discipline in the school.
                <p>
                <p>
                  I wish him/her every success in life
                </p>
              </p>
          </div>
      </div>
  </div>
  
  <script>
      window.print();
  </script>
</body>
</html>
