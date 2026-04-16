<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="{{ asset('css/printing.css') }}" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">  
     {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">   --}}
  <title></title>
  <style type="text/css">
    body {
      width:100%; 
    }
    div {
      width: 250px;
      border: 1px solid;
      padding: 10px;
      margin: 10px;
    }   

    .word {}
    .word::before {
      content:"";
      position: absolute;
      border-bottom:1px solid black; /*use this to adjust underlin color and size*/
      width:58%;  /*use this to adjust underline width*/
      height:1.4em; /*use this to adjust underline position*/
    }

  /*  .center {
      margin-left: auto;
      margin-right: auto;
    }*/

 
 
  </style>
</head>
<body >
  <p style="position:absolute; ">
    
    <img src="{{ asset('img/ntc.png') }}" style="width:500px; margin-top: 430px; margin-left: 218px; opacity: 0.1;" >
  </p>
 
  <table class="table table-borderless">

          <tbody>
            <tr> 
              <td width="30%" >
                
                <img src="{{ asset('img/ntc.png') }}" style="width:12%; position:absolute; margin-left: 150px; margin-top: 1px; " align="right" >
              
              </td>
             <td colspan="4">
                  <p >
                    <h6>
                            <strong>
                              Republic of the Philippines <br> 
                              <h5><strong>NATIONAL TELECOMMUNICATIONS COMMISSION</strong></h5>
                             <h6 style="margin-top: -10px;"><small><strong> Regional Office No. 3, DMGC, Brgy. Maimpis, City of San Fernando, Pampanga <br>
                              Tel Nos: (045)861-7958 / 961-3743</strong></small></h6>
                            </strong>
                      </h6>
                  </p>
              </td> 
            </tr>
            <tr>
              <td></td>
            </tr>
            <tr>
              <td colspan="4"><center><h4><strong>PERMIT TO PURCHASE RADIO TRANSMITTER(S)/TRANSCEIVER(S)</strong></h4><hr width="85%" color="black" style="margin-top:-4px;"></center></td>
            </tr>
            <tr>
              <td colspan="4" align="center"><h5><strong><i>Permit No. </i>: {{ $purchase->permitno }}</strong></h5></td>
            </tr>
            
          </tbody>
        </table>


        <table class="table">

          <thead>
              <tr>
                <td width="100px"><h5 style="width: 200px;">This is to certify that</h5> </td>
                <td><center><font size="4"><strong style="width:100px;" class="word">{{ $purchase->applicant }}</strong></center> </font></td>
                <td style="width: 140px;"><h5>with postal</h5></td>
            </tr>
            <tr>
              <td ><h5 style="margin-top:-30px;">address at &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h5></td>
              <td ><h5 style="margin-top:-29px;" class="word"><center><strong><font size="4"> {{ $purchase->address }}</strong> </h5></font></center></td>
              <td> <h5 style="margin-top:-25px;">is hereby</h5></td>
            </tr>
          </thead>
        </table>

        <table>
          <thead>
            <tr>
              <td colspan="4"><h5 style="margin-top:-30px;">granted this PERMIT TO PURCHASE transmitter(s)/transceiver(s) with the following particulars:</h5></td>
            </tr>
            <tr>
              <td colspan="4">
                <br>

                <h5>Make/Type/Model: <strong> AMATEUR  Type-Approved Radio Communication Equipment <br></strong> 
                              Number of Units: <strong>

                              @php
                                $fmt = new NumberFormatter('en', NumberFormatter::SPELLOUT);
                                $words = strtoupper($fmt->format($purchase->units));
                              @endphp


                                {{ $words }} ({{ $purchase->units }}) unit/s Portable/Mobile/Base  <br></strong>


                            @if ($purchase->class == 'A')
                              Frequency Range: <strong>{{ $purchase->freq_range }} HF/144-146 MHz / 420 - 450 MHz<br></strong>

                               Output Power     : <strong>Not to exceed 1 kW on CW or 2kW PEP on SSB and state of the art on VHF/UHF, fixed, mobile or portable station 
                            @elseif($purchase->class == 'B')

                              Frequency Range: <strong>{{ $purchase->freq_range }} HF/144-146 MHz / 420 - 450 MHz<br></strong>

                              Output Power     : <strong>Not to exceed 500W on CW or 1kW PEP on SSB and state of the art on VHF/UHF, fixed, mobile or portable station 

                            @elseif($purchase->class == 'C')

                              Frequency Range: <strong>{{ $purchase->freq_range }} HF/144-146 MHz / 420 - 450 MHz <br></strong>

                              Output Power   : <strong>Not to exceed 100W on CW or 200W PEP on SSB and 100W on VHF/UHF, fixed, mobile or portable station
                            @elseif($purchase->class == 'D')

                              Frequency Range: <strong>{{ $purchase->freq_range }} 144-146 MHz <br></strong>

                               Output Power    : <strong>Not to exceed 50W on VHF fixed radio and 10W to mobile/portable

                            @endif
                              


                              <h5>

                              </strong>

                              <br>
              </td>

            </tr>
            <tr>
              <td colspan="4"><h5>This PERMIT shall be valid as Provisional Permit to Possess for (6) months unless sooner revoked or cancelled.</h5></td>
            </tr>
            <tr>
              <td><font size="4"> <strong>Valid Until: {{ \Carbon\Carbon::parse($purchase->validity)->format('F d, Y') }}</strong></font> <br>
               <div>
                O.R No. : {{ $purchase->orno }} <br>
                Amount  : Php  
                  @if (is_numeric($purchase->amount))
                     {{ number_format($purchase->amount, 2) }} 
                  @else 
                   {{ $purchase->amount }}     
                  @endif

                 <br>
                Date    : {{ \Carbon\Carbon::parse($purchase->date_issued)->format('F d, Y') }} <br>
              </div>
              </td>
               <td colspan="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="4"> <strong>BY AUTHORITY OF THE COMMISSIONER:</strong></font>  <br>
                <br>
                <br>
                <br>
                <br>
               &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="4" ><strong> ENGR. WILSON O. LEJARDE</strong></font> <br>
               &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="4"><strong>OIC, Regional Director</strong></font>
               </td>
            </tr>
            <tr>
              <td colspan="4">
                <br>
                <br>
                <h5>Proposed Frequency (MHz): 


                @if ($purchase->class == 'A')
                  <strong>Please refer to NTC Memorandum Circular 02-06-2019 for the authorized frequencies applicable to Class A</strong>  </h5>
                @endif

                @if ($purchase->class == 'B')
                  <strong>Please refer to NTC Memorandum Circular 02-06-2019 for the authorized frequencies applicable to Class B</strong>  </h5>
                @endif

                @if ($purchase->class == 'C')
                  <strong>Please refer to NTC Memorandum Circular 02-06-2019 for the authorized frequencies applicable to Class C</strong>  </h5>
                @endif

                @if ($purchase->class == 'D')
                  <strong>144-146 MHz </strong>  </h5>
                @endif
 
              </td>
              <tr>
                <td colspan="4" style="text-align: justify;">
  <p>Processor : {{ $purchase->processor }}</p> 
  <ol>
    <li><strong>Failure to submit the application for Permit to Possess, Radio Construction Permit for land station and / or application for radio license for land mobile within the effectivity for this PERMIT shall cause its cancellation and /or recall of the proposed frequency(ies). (Application for Permit to Possess and Radio Station License shall be filed only at NTC-Region 3 with corresponding invoice/source of equipment/stock report).</strong></li>

    <li><strong>Installation and/or operation of the above equipment without authority from the National Telecommunications Commission <br>
    is penalized by law and the rules and regulations of the Commission.</strong></li>

    <li><strong>This PERMIT is not valid without evidence of payment and the official seal of this office.</strong></li>
  </ol>

  <br>
  <p align="center" style="margin-top:-30px;">
    <strong>***DOCUMENTARY STAMP TAX PAID***</strong>
  </p>
</td>

              </tr>
            </tr>
          </thead>
        </table>

            {{-- <tr>
              <td colspan="2"></td>
            </tr> --}}
           {{--  <tr>
              <td colspan="2"></td>
            </tr> --}}
         {{--    <tr>
              <td colspan="2"></td>
            </tr> --}}
 
</body>
</html>