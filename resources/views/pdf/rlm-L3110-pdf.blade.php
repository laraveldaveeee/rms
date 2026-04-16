<!DOCTYPE html>
<html>
<head>
  <title></title>
   {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
{{--  <style type="text/css">
  .myTable {
      transform:rotate(270deg);
  }
  </style> --}}

   <meta http-equiv="content-type" content="text/html; charset=UTF-8">
 
{{-- 
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">  --}}
 <style type="text/css">
  /*.myTable {
      transform:rotate(270deg);
  }*/



  table {
      table-layout: fixed;

/*      width: 100%;*/

/*   border-collapse: collapse;*/
}

div.a {
text-wrap: nowrap;
margin-left:49px;
}


/*  td {
           word-wrap: normal;
    }
*/
   

  .cover {
    object-fit: cover;
    width:50%;
    margin-bottom: -12%; 
    text-align: center;  
    overflow: hidden;
  }

  .rotate {
  /* FF3.5+ */
  -moz-transform: rotate(-90.0deg);
  /* Opera 10.5 */
  -o-transform: rotate(-90.0deg);
  /* Saf3.1+, Chrome */
  -webkit-transform: rotate(-90.0deg);
  /* IE6,IE7 */
  filter: progid: DXImageTransform.Microsoft.BasicImage(rotation=0.083);
  /* IE8 */
  -ms-filter: "progid:DXImageTransform.Microsoft.BasicImage(rotation=0.083)";
  /* Standard */
  transform: rotate(-90.0deg);
}

  </style>   
</head>
<body>
 
 
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
  <br>  
 
 
  <table border="0" class="" style="margin-right: -20px;">
    <tbody>
      <tr>
        <td width="36%"></td>
        <td><font size="2">&nbsp;<strong> {{ $rlm->licenseno }}</strong></font> <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>{{ $rlm->remarks }}</strong></font></td>
     
         <td><font size="2">&nbsp;<strong>{{ $rlm->licenseno }}</strong></font> <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>{{ $rlm->remarks }}</strong></font></td>  

          
         <td ><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>{{ $rlm->licenseno }}</strong></font> <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>{{ $rlm->remarks }}</strong></font></td>

      </tr>

        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td> 
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr>
        <tr>
          <td></td>
        </tr> 
         <tr>
          <td></td>
        </tr> 
         <tr>
          <td></td>
        </tr> 

        <tr>
          <td></td>
        </tr> 

        <tr>
        <td ></td>
         @php 
                $fullname = $rlm->first_name . ' ' . $rlm->middle_name . ' ' . $rlm->last_name;
              @endphp
          <td width="23%">


             @if (substr($fullname, 25))
             <font size="1">
              <center><strong style="font-family: arial;">{{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</strong></font></center>
              @else 
                 <center><font size="2">
                <strong style="font-family: arial;">{{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</strong></font></center>

            @endif



          </td>

            <td width="20%">
                @if (substr($fullname, 25))

                <center><font size="1"><strong style="font-family: arial;">{{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</strong></font></center>

              @else 
              <center><font size="2"><strong style="font-family: arial;">{{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</strong></font></center>
              @endif
            </td>
        
            <td width="">
             

              @if (substr($fullname, 25))
                 <center> <font size="1" style="font-family: arial;"><strong>

                       {{ $fullname }}

                  </strong></font></center>
              @else 

                <center> <font size="2" style="font-family: arial;"> <strong>

                    {{ $fullname }}

                  </strong></font></center>

              @endif

            </td>

          </tr>
        
        <tr>

        <td valign="top" height="55px"><font size="3"><center>{{ $rlm->place_of_seminar }}</center></font> 
          </td>
          <td valign="top"><center><font size="2" style="margin-left: -31px; display: inline-block;"><strong>{!!  $rlm->address  !!}</strong></font></center></td>
          <td valign="top"><center><font size="2" style="margin-left: -31px; display: inline-block;"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{!!  $rlm->address  !!}</strong></font></center></td>
          <td valign="top"><center><font size="2" style="margin-left: 1px; display: inline-block;"><strong>{!!  $rlm->address  !!}</strong></font></center></td>
        </tr>

      {{--   <tr>
          <td></td>
        </tr>
        <tr>
        <td></td>
      </tr> --}}
      {{--  <tr>
        <td></td>
      </tr> --}}
      {{--  <tr>
        <td></td>
      </tr>
       <tr>
        <td></td>
      </tr> --}}
      {{-- <tr>
        <td></td>
      </tr> --}}
      {{-- <tr>
        <td></td>
      </tr> --}}
    {{--  <tr>
        <td></td>
      </tr> --}}
     {{--  <tr>
        <td></td>
      </tr>  --}}
    {{--  <tr>
        <td></td>
      </tr> --}}
        <tr>
            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $rlm->or_number }}</td>

           <td >  <font size="2"><strong>{{ $rlm->birthdate }}</strong>

            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           <strong> {{ $rlm->citizenship }}</strong></font> 

          </td>
          <td> <strong><font size="2">{{ $rlm->birthdate }}</strong>

         &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <strong>{{ $rlm->citizenship }}</strong></font>
          </td>

          <td><strong><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $rlm->birthdate }}

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      
            {{ $rlm->citizenship }} </font> </strong>
           </td>
        </tr>

      <tr>
        <td></td>
      </tr>
       <tr>
        <td></td>
      </tr>
     {{--  <tr>
        <td></td>
      </tr>
      <tr>
        <td></td>
      </tr> --}}
      

      <tr>
        <td></td>
        <td ><strong><font size="2">{{ $rlm->sex }}</font>


       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; <font size="2">{{ $rlm->height }}

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ $rlm->weight }}  </font> </strong>


      </td>
      <td><strong> <font size="2">{{ $rlm->sex }}</font>
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <font size="2">{{ $rlm->height }}</font> 
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <font size="2"> {{ $rlm->weight }}   </font></strong>


        </td>
        <td> <strong> <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $rlm->sex }}</font> 

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="2">{{ $rlm->height }}</font> 
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <font size="2"> {{ $rlm->weight }}  </font></strong>
          </td>
      </tr>

      <tr>
        <td></td>
      </tr>

      <tr>
        <td></td>
      </tr> 
         <tr>
        <td></td>
      </tr> 
         <tr>
        <td></td>
      </tr> 

      <tr> 
        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Php {{ $rlm->amount }}</td>

        <td colspan=""><strong><font size="2">{{ \Carbon\Carbon::parse($rlm->or_date)->toFormattedDateString() }}</font></strong>

        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="2">{{ \Carbon\Carbon::parse($rlm->date_expired)->toFormattedDateString() }}</font>
      </td>
      <td><strong><font size="2">{{ \Carbon\Carbon::parse($rlm->or_date)->toFormattedDateString() }}</font>

     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <font size="2">{{ \Carbon\Carbon::parse($rlm->date_expired)->toFormattedDateString() }}</font></strong>
   </td>
   <td>

    <strong><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ \Carbon\Carbon::parse($rlm->or_date)->toFormattedDateString() }}</font> 

    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="2">{{ \Carbon\Carbon::parse($rlm->date_expired)->toFormattedDateString() }}</font></strong>
   
   </td> 
      </tr> 
   {{--  <tr>
      <td></td>
    </tr>
    <tr>
      <td></td>
    </tr> --}}
   {{--  <tr>
      <td></td>
    </tr>
    <tr>
      <td></td>
    </tr>
    <tr>
      <td></td>
    </tr>
 --}}   
  
      <td> 
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      
      &nbsp;  {{ $rlm->date_issued }}
    </td>
  <td><p style="margin-top: -30px;">
       <img src="{{ asset('/img/wol.png') }}" style="size: 100px; margin-left: -65px; height: 100px; margin-top: -7px; width: 100%;" class="cover">    

  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <strong>Engr. WILSON O. LEJARDE</strong> <br>
         &nbsp;&nbsp;&nbsp;  <small>OIC, Regional Director</small></p>


    </td> 
      <td> 
       <img src="{{ asset('/img/wol.png') }}" style="size: 100px; margin-left: -26px; height: 100px; margin-top: -37px; width: 100%;" class="cover">
         <strong>Engr. WILSON O. LEJARDE</strong><br>
         &nbsp;&nbsp;&nbsp;  <small>OIC, Regional Director</small>

       </p>

    </td>
    <td > 
      &nbsp; <img src="{{ asset('/img/wol.png') }}" style="size: 100px; height: 100px; margin-top: -37px; width: 100%;" class="cover"> 
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  
        <strong><p style="margin-top:-35px;" align="center">Engr. WILSON O. LEJARDE</strong> <br>
           <small>OIC, Regional Director</small>
        </p>

      </td> 

      <td> </td>
    </tr>
    
      <tr>
     
        <td></td>
        <td ><p style="margin-top: -20px;"><font size="1"><strong>Doc. Stamp Tax Paid</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $rlm->processor }}</font></p></td>

        <td > <p style="margin-top: -20px;"><font size="1"><strong>Doc. Stamp Tax Paid</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $rlm->processor }}</font></p></td>

        <td ><p style="margin-top: -20px;"><font size="1"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Doc. Stamp Tax Paid</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $rlm->processor }}</font></p></td>
      </tr>

    </tbody>
    
  </table> 
</body>
</html>