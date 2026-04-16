<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">    -->
    <link rel="stylesheet" href="{{ asset('css/printing.css') }}" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style type="text/css">
      div {
        width: 220px;
        border: 1px solid;
        padding: 5px;
        margin: 15px;
      }

      .word {}

      .word::before {
        content: "";
        position: absolute;
        border-bottom: 1px solid black;
        /*use this to adjust underlin color and size*/
        width: 27%;
        /*use this to adjust underline width*/
        height: 1.4em;
        /*use this to adjust underline position*/
      }

      @media print {

        table,
        tr,
        td {
          page-break-inside: avoid;
        }
    </style>
  </head>
  <body>
    <br>
    <table class="table table-borderless" border="1">
      <tbody>
        <tr>
          <td colspan="6"></td>
        <tr>
        <tr>
          <td colspan="6"></td>
        <tr>
          <td colspan="6"></td>
        </tr>
        <tr>
          <td colspan="6">
            <div><small> O.R No. : {{ $ship->orno }}</small>
              <br> Date : {{ \Carbon\Carbon::parse($ship->dateofpayment)->format('F d, Y') }}
              <br> Amount : Php @if (is_numeric($ship->amount)) {{ number_format($ship->amount, 2) }} @else {{ $ship->amount }} @endif <br> Doc. Stamp Tax Paid
            </div>
            <h5 style="margin-top: -10px; margin-right: -90px;text-align: center;">
              <strong>
                <i>{{ $ship->licenseno }}({{ $ship->remarks }})</i>
              </strong>
              <br>
              <p style="margin-top: 10px;">&nbsp;&nbsp;&nbsp; <strong>
                  <i>{{ \Carbon\Carbon::parse($ship->date_of_issuance)->format('F d, Y') }} to {{ \Carbon\Carbon::parse($ship->valid_until)->format('F d, Y') }}
              </p>
              </i>
              </strong>
            </h5>
          </td>
        </tr>
        <tr>
          <td height="200px" colspan="6"></td>
        </tr>
        <tr>
          <td height="50px" align="center" width="260px">
            <strong>{{ $ship->shipname }}</strong>
          </td>
          <td align="center" width="150px">
            <strong>&nbsp;&nbsp;&nbsp;{{ $ship->callsign }}</strong>
          </td>
          <td align="center" width="340px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>{{ $ship->owner }}</strong>
          </td>
          <td colspan="3" align="center">
            <strong>{{ $ship->cat }}</strong>
          </td>
        </tr>
        <tr>
          <td colspan="6" align="right">
            <p style="margin-top: -18px;">
              <strong> TRADING AREA: {{ $ship->class }}</strong>
            </p>
          </td>
        </tr>
        <tr>
          <td colspan="6"></td>
        </tr>
      </tbody>
    </table>
    <table class="table table-borderless">
      <tbody>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <!-- Considered VHF -->
        <!-- Considered HF --> @if ($ship->vhfeq) <tr>
          <td width="50px" height="70px"></td>
          <td></td>
          <td>
            <p style="margin-top: -20px;line-height: 95%;">
              <strong>{{ $ship->vhfeq }}
                <br> SN : {{ $ship->vhfsn }}
                <br> FREQ RANGE : {{ $ship->vhffreqrange }}
              </strong>
            </p>
          </td>
          <td>
            <center>
              <strong>
                <p style="margin-left:-40px;">{{ $ship->vhfpower }}</p>
              </strong>
          </td>
          <td>
            <center>
              <strong>{{ $ship->vhfclass }}</strong>
            </center>
          </td>
          <td>
            <p style="margin-top: -30px; line-height: 90%; word-wrap: normal; margin-left: 25px;">
              <small>
                <strong>
                  <span> 156.300 INTERSHIP </span>
                  <span> 156.600: PCG/</span>
                  <span> HARBORMASTER </span>
                  <br>
                  <span>156.650: PILOTAGE</span>
                  <br>
                  <span> 156.800: SAFETY/ DISTRESS</span>
                </strong>
              </small>
            </p>
          </td>
        </tr> @else <tr>
          <td width="50px" height="70px"></td>
          <td></td>
          <td>
            <p style="margin-top: -20px;line-height: 90%;">
              {{-- <strong>{{ $ship->vhfeq }}
              <br> SN : {{ $ship->vhfsn }}
              <br> FREQ RANGE : {{ $ship->vhffreqrange }}
              </strong> --}}
            </p>
          </td>
          <td>
            {{-- <center>
                                                                           <strong>{{ $ship->vhfpower }}</strong> --}}
          </td>
          <td>
            {{-- <center>
                                                                              <strong>{{ $ship->vhfclass }}</strong>
            </center> --}}
          </td>
          <td>
            <p style="margin-top: -30px;line-height: 90%; margin-left: 40px;"></p>
          </td>
        </tr> @endif 
        @if ($ship->ssbeq) <tr>
          <td width="50px" height="90px"></td>
          <td width="185px"></td>
          <td width="380px">
            <p style="margin-top: -20px;line-height: 90%;">
              <strong>{{ $ship->ssbeq }}
                <br> SN : {{ $ship->ssbsn }}
                <br> FREQ RANGE : {{ $ship->ssbfreqrange }}
              </strong>
            </p>
          </td>
          <td>
            <strong style="margin-right: 1px;">{{ $ship->ssbpower }}</strong>
          </td>
          <td>
            <strong>{{ $ship->ssbclass }}</strong>
          </td>
          <td>
            <!-- <strong>156.300: INTERSHIP <br>
                              156.600: PCG/HARDBORMASTER <br>
                              156.650: PILOTAGE <br>
                              156.800: SAFETY/DISTRESS -->
            {{-- <strong>
                           2182/4125/6215 Safety/Distress
                           2635 (2336.4-Internship)
                           2638 (2639.4-Internship)
                  </strong>
                                                                              </p>
 --}}
            {{-- @if ($ship->type_of_equipment_survival == 'VHF')


                
                                                                              <p style="margin-top: -15px;line-height: 90%; margin-left: 23px;">
                                                                                 <STRONG>
                     156.300 INTERSHIP
                     156.600: PCG/HARBORMASTER 
                                                                                    <br>
                              156.650: PILOTAGE 
                                                                                       <br>
                              156.800: SAFETY/DISTRESS 
                           
                                                                                       </STRONG>
                                                                                    </p> --}} @if ($ship->ssbeq) <p style="margin-top: -15px;line-height: 90%; margin-left: 23px;">
              <strong> 2182,4125,6215 <br> (SAFETY/DISTRESS) <br> 6501,8722 <br> (CALLING/WORKING) <br>
              </strong>
            </p> @endif
          </td>
        </tr> @else <tr>
          <td width="50px" height="70px"></td>
          <td width="185px"></td>
          <td width="400px">
            <p style="margin-top: -20px;line-height: 90%;">
              {{-- <strong>{{ $ship->ssbeq }}
              <br> SN : {{ $ship->ssbsn }}
              <br> FREQ RANGE : {{ $ship->ssbfreqrange }}
              </strong> --}}
            </p>
          </td>
          <td></td>
          <td></td>
          <td>
            <p style="margin-top: -15px;line-height: 90%; margin-left: 40px;">
              {{-- <strong>156.300: INTERSHIP 
                                                                                                            <br>
                              156.600:
                              PCG/HARDBORMASTER 
                                                                                                               <br>
                              156.650: PILOTAGE 
                                                                                                                  <br>
                              156.800: SAFETY/DISTRESS
                  
                                                                                                                  </strong> --}}
            </p>
          </td>
        </tr> @endif
        <!--- Optional including VHF & HF so it depends on selection--> @if ($ship->sureq) <tr>
          <td width="50px" height="45px"></td>
          <td></td>
          <td>
             <p style="margin-top: -20px;line-height: 90%;">
              <strong>{{ $ship->sureq }}
                <br> SN : {{ $ship->sursn }}
                {{-- <br> FREQ RANGE : {{ $ship->surfreqrange }} --}}
              </strong>
            </p>
          </td>
          <td>
            <p style="margin-left:-25px;">
                <strong>{{ $ship->surpower }}</strong>
            </p>
          </td>
          <td>
            <center>
              <strong>{{ $ship->surclass }}</strong>
            </center>
          </td>
          <td> @if ($ship->type_of_equipment_survival == 'VHF') <p style="margin-top: -30px;line-height: 90%; margin-left: 40px;">
              <STRONG> 156.300 INTERSHIP 156.600: PCG/HARBORMASTER <br> 156.650: PILOTAGE <br> 156.800: SAFETY/DISTRESS </STRONG>
            </p> @endif 
          </td>

        </tr> @elseif ($ship->type_of_equipment_survival == 'HF' || $ship->type_of_equipment_survival == NULL) <tr>
          <td width="50px" height="70px"></td>
          <td></td>
          <td>
            <p style="margin-top: -20px;line-height: 90%;">
              <strong>{{ $ship->sureq }} 
                <br> SN : {{ $ship->sursn }}
                <br> FREQ RANGE : {{ $ship->surfreqrange }}
              </strong>
            </p>
          </td>
          <td>
            <center>
              <strong>{{ $ship->surpower }}</strong>
          </td>
          <td>
            <center>
              <strong>{{ $ship->surclass }}</strong>
            </center>
          </td>
          <td> 

         @if ($ship->type_of_equipment_survival == 'HF' || $ship->type_of_equipment_survival == NULL) 
            <p style="margin-top: -30px;line-height: 90%; margin-left: 40px;">
              <strong> 2182,4125,6215 <br> (SAFETY/DISTRESS) <br> 6501,8722 <br> (CALLING/WORKING) <br>
              </strong>
            </p>
             @endif 
          </td>
        </tr> 
        @endif 

        {{-- @if ($ship->type_of_equipment_survival == 'N/A' || $ship->type_of_equipment_survival == NULL)  --}}
        <tr>
          @if ($ship->sureq) 
           <td><p style="margin-top: -100px;">&nbsp;</p></td>
          @else
          <td width="50px" height="70px"></td>
          @endif
          <td></td>
          <td>
            <p style="margin-top: -50px;line-height: 90%;">
              <strong>&nbsp; <br> &nbsp; <br> &nbsp; </strong>
            </p>
          </td>
          <td>
            <center>
              <strong>&nbsp;</strong>
          </td>
          <td>
            <center>
              <strong>&nbsp;</strong>
            </center>
          </td>
          <td> 
            @if ($ship->type_of_equipment_survival == 'N/A' || $ship->type_of_equipment_survival == NULL) 
            <p style="margin-top: -80px;line-height: 90%; margin-left: 40px;">
              <strong> &nbsp; <br> &nbsp; <br> &nbsp; <br> &nbsp; <br>
              </strong>
            </p> @endif 
         </td>
        </tr> 
        {{-- @endif  --}}

        <tr>
          <td width="50px" height="70px"></td>
          <td></td>
          <td colspan="5">
            <p style="margin-top: -105px;line-height: 90%; text-align: justify;">
              <strong>
                <br> {!! nl2br($ship->others) !!} </strong>
            </p>
          </td>
        </tr>
        <tr>
          <td width="50px" height="50px"></td>
          <td></td>
          <td colspan="5">
            <p style="letter-spacing: -1px; line-height: 90%; margin-left: 100px; margin-top: -150px;">
              <br>
              <small> 1. To communicate with any duly authorized ships and public stations. <br> 2. The above-mentioned station is hereby required to maintain continuous radio watch on all available distress channels during vessel`s navigation. <br> 3. The actual operation of this station shall be carried out at all times by a duly licensed radio operator. <br> 4. This license is issued subject to inspection of the radio station at any responsible time. <br> 5. Any discrepancy(ies) found at the time of inspection will cause revocation of this license. <br>
              </small>
              <strong>
                <small> {!! nl2br($ship->note) !!} </small>
              </strong>
            </p>
            <!--   <p style="margin-top: -11px; margin-left: 100px; line-height: 70%;">&nbsp; <small>Modification due to deletion of Portable radio unit({{ $ship->ssbeq }} SN: {{ $ship->ssbsn }}) 
                     <br>***NOTHING FOLLOWS***</small></p> -->
          </td>
        <tr>
          <td colspan="5">
            <p style="margin-left: 270px; margin-top: -60px;">
              <strong>
                <font size="4">{{ \Carbon\Carbon::parse($ship->dateofpayment)->format('F d, Y') }}
              </strong>
              </font>
            </p>
          </td>
        </tr>
        </tr>
      </tbody>
    </table>
    <p style="margin-left: 110px; margin-top:-20px; position: absolute;">
      <i>{{ $ship->shipid }} {{ $ship->licenseno }} {{ $ship->processor }}</i>
    </p>
    <h5 style="margin-left: 610px; margin-top:10px; ">
      <strong class="word">Engr. WILSON O. LEJARDE</strong>
      <br>
      <strong>
        <small>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OIC, Regional Director</small>
      </strong>
    </h5>
  </body>
</html>