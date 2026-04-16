<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
   <link rel="stylesheet" href="{{ asset('css/printingver.css') }}" >     



  <style type="text/css">
    body {
      font-family:arial;
    }


  .cover {
    object-fit: cover;
    width:50%;
    margin-bottom: -5%;   
    overflow: hidden;
    margin-right: -50px;
  }

    div {
      width: 150px;
      border: 1px solid;
      padding: 7px;
      margin: -10px;
      margin-left : 370px;
    }
    table {
      table-layout:fixed;
    } 
  </style>

</head>


<body>

<br>
  <table class="" width="100%">
    <thead>
      <tr>
        <th colspan="2" height="100px"><p style="margin-top: 15px; text-align: center;"><small>XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX</small><br>
         D.M.G.C, Brgy. Maimpis City of San Fernando Pampanga</p>
       </th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td colspan="2"> </td>
      </tr>
      <tr>
        <td colspan="2"> </td>
      </tr>
      <tr>
        <td colspan="2"> </td>
      </tr>
      <tr>
        <td colspan="2"> </td>
      </tr>  
     {{--  <tr>
        <td colspan="2"> </td>
      </tr>
      <tr>
        <td colspan="2"> </td>
      </tr> --}}

      <tr>
        <td align="" height="" width="45%"><strong ><font SIZE=3 ><p style="margin-left: 120px;  margin-top: 15px; ">{{ $amateur->first_name }} {{ $amateur->middle_name }}  {{ $amateur->last_name }}</p></font></strong></td>
        <td rowspan="2" align="" height="140px"><p style="margin-left:130px; margin-top: -20px; line-height:1;"><font SIZE=3 ><strong>{{ $amateur->address }}</strong></font></p></td>
      </tr>
      <tr>
        <td ><p style="margin-left: 134px; margin-top: -42px;"><strong>{{ str_replace('-', '',$amateur->callsign) }}</strong><font style="margin-left:200px"><strong> {{ $amateur->class }}</strong></font></p>
        </td>
      </tr>
      <tr>
        <td height="110px" style="line-height: 1.2; word-wrap: break-word;"><small>
          <p style="line-height: 100%; margin-top:-82px;"><font size="2">{!! nl2br($amateur->radio_qpt1) !!}</font></p></small>
        </td>
        <td><p align="center" style="margin-left: 90px; margin-top: -85px; ">{{ $amateur->location_station }}</p></td>
      </tr>
      <tr>
        <td></td>
      </tr>
      @if (!$amateur->lifetime == 'on') 
    <tr>

      <td>
          <p align="right" style="margin-top: -35px;">

           <strong>{{ \Carbon\Carbon::parse($amateur->expiration)->format('F d, Y') }}</strong> 

        </p>
      </td>
    </tr>
    @endif

        @if ($amateur->lifetime == 'on') 
        <tr>
            <td colspan="2">

                <p style="margin-left: 250px; margin-top:-35px;">
                  <strong><small>LIFETIME AMATEUR RADIO STATION LICENSE AND ROC</small></strong>
               </p>

          </td>
        </tr>
      @endif
      <tr>
        <td><p align="center" style="margin-top:5px;"><strong>{{ \Carbon\Carbon::parse($amateur->date_issued)->format('F d, Y') }}</strong></p></td>
      </tr> 
      <tr>
        <td height="40px"></td>
      </tr>
      <tr>
        <td  colspan="2">
          
          <div>
            <small> OR Number : {{ $amateur->or_number }} <br>
             OR Date : {{ $amateur->or_date}} <br>
             Amount :  
                  @if (is_numeric($amateur->amount))
                     {{ number_format($amateur->amount, 2) }} 
                  @else 
                   {{ $amateur->amount }}     
                  @endif
             <br>
             <br></small>
          </div>


          <p align="right" style="margin-top: -114px; margin-right: 73px;"><strong> <img src="{{ asset('/img/wol.png') }}" style="size: 100px; margin-left: -65px; height: 100px; width: 40%;" class="cover">    </strong></p>

          <p align="right" style="margin-top: -34px; margin-right: 73px; font-size: 18px;"><strong>ENGR. WILSON O. LEJARDE</strong></p>
          <p align="right" style="margin-top: -18px; margin-right: 113px; font-size: 17px;"><strong>Officer in Charge</strong></p>

        </td>
      </tr>



      <tr>
        <td height="100px"><p style="margin-top: -125px; line-height: 90%"><strong><small>{!! nl2br($amateur->notes) !!}</small></strong></p></td> 
            </tr> 
        <tr>
        <td><p style="margin-top:-110px;"><small><strong>Passed on : {{ \Carbon\Carbon::parse($amateur->exam_date)->format('F d Y') }} in {{ $amateur->exam_place }}</strong></small>
          <br>

          <strong><small><i>*** DOCUMENTARY STAMP PAID ***</i></small></strong></p>
        </td>
        <td><small><strong><p style="margin-left: 230px; margin-top: -85px; line-height: 0.8;">PROCESSED BY: {{ $amateur->processed_by }}</p></strong></small> <br>
          <p style="margin-left: 200px; margin-top: -20px;"><strong>{{ $amateur->controlno }}</strong> <strong>( {{ $amateur->remarks }} )</strong></p>
        </td>
        </tr>
        <tr>
        <td><p style="margin-top: -75px;"><strong><small>Record ID : {{ $amateur->amateur_id }}</small></strong></p></td>
        </tr>
          </tbody>
        </table>

</body>
</html>