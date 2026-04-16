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

 

.spacer {
    margin-left: 85px; /* Adjust the spacing between elements */
}


.info {
    display: inline-block; /* Keep the elements in the same line */
    margin-right: 45px; /* Adjust spacing between elements */
}


.address {
    display: inline-block; /* Ensures inline elements stay in one line */
    white-space: pre-wrap; /* Prevents collapsing of whitespaces and respects newlines */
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

 
  <table border="0" class="" style="margin-right: -20px;">
    <tbody>
          <tr>
          <td></td>
        </tr>
      <tr>
        <td width="36%"><center>{{ $rlm->date_of_seminar }}</center></td>
        <td><font size="2">&nbsp; <strong>{{ $rlm->licenseno }}</strong></font> <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>{{ $rlm->remarks }}</strong></font></td>
     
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
          <td></td>
        </tr>


        {{-- <tr>
          <td></td>
        </tr>  --}}

        <tr>
        <td ></td>
          <td width="22%">
             @php 
                $fullname = $rlm->first_name . ' ' . $rlm->middle_name . ' ' . $rlm->last_name;
              @endphp


                @if (substr($fullname, 25))
                  <font size="1" style="font-family: arial;"> <strong>

                       {{ $fullname }}

                  </strong></font>
              @else 

                 <font size="2" style="font-family: arial;"><strong>

                    {{ $fullname }}

                  </strong></font>

              @endif
           {{--  <font size="2">
            &nbsp;&nbsp;<strong style="font-family: arial;">{{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</strong></font> --}}




          </td>

            <td width="20%">


                @if (substr($fullname, 25))
                  <font size="1" style="font-family: arial;"> <strong>

                       {{ $fullname }}

                  </strong></font>
              @else 

                 <font size="2" style="font-family: arial;"><strong>

                    {{ $fullname }}

                  </strong></font>

              @endif


              {{-- <font size="2"><strong style="font-family: arial;">{{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</strong></font> --}}



            </td>
        
            <td width="">
             



               @if (substr($fullname, 25))
                  <font size="1" style="font-family: arial;"><center> <strong>

                       {{ $fullname }}

                  </strong></font></center>
              @else 

                 <font size="2" style="font-family: arial;"><center> <strong>

                    {{ $fullname }}

                  </strong></font></center>

              @endif


           {{--    @if (substr($fullname, 25))
                  <font size="1" style="font-family: arial;">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>

                       {{ $fullname }}

                  </strong></font>
              @else 

                 <font size="2" style="font-family: arial;">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>

                    {{ $fullname }}

                  </strong></font>

              @endif --}}

            </td>

          </tr>
        
        <tr>

         <td valign="top" height="55px"><font size="3"><center>{{ $rlm->place_of_seminar }}</center></font> 
          </td>
          <td valign="top"><center><font size="2" style="margin-left: -90px; display: inline-block;">

            @php 

                  function addBreaklineEvery7Words($text) {
                    $words = explode(' ', $text);  // Split the text into words
                    $chunks = array_chunk($words, 5);  // Break words into chunks of 7
                    $newText = [];

                    foreach ($chunks as $chunk) {
                        $newText[] = implode(' ', $chunk);  // Rebuild the text with line breaks
                    }

                    return implode('<br>', $newText);  // Join the chunks with a <br> after every 7 words
                }
            @endphp

            {!! addBreaklineEvery7Words($rlm->address) !!} </font></center></td>
          <td valign="top"><center><font size="2" style="margin-left: -31px; display: inline-block;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{!!  nl2br($rlm->address)  !!} </font></center></td>
          <td valign="top"><center><font size="2" style="margin-left: 15px; white-space: pre-wrap; display: inline-block;">{!!  nl2br($rlm->address)  !!}</font></center></td>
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


         {{--  @php 
            $dateString = $rlm->birthdate; 
            $birthdate = \Carbon\Carbon::parse(DateTime::createFromFormat('d-m-y', $dateString));
          @endphp --}}
            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $rlm->or_number }}</td>

           <td >  {{-- <font size="2">{{ \Carbon\Carbon::parse($rlm->birthdate)->format('d-M-Y')  }}

            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ $rlm->citizenship }}</font>  --}}


                <font size="2">
                    {{ \Carbon\Carbon::parse($rlm->birthdate)->format('d-M-Y')  }}
                    <span class="spacer"></span>
                    {{ $rlm->citizenship }}
                </font>



          </td>
          <td> {{-- <font size="2">
            {{ \Carbon\Carbon::parse($rlm->birthdate)->format('d-M-Y')  }}

         &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ $rlm->citizenship }}</font> --}}


              <font size="2">
                    {{ \Carbon\Carbon::parse($rlm->birthdate)->format('d-M-Y')  }}
                    <span class="spacer"></span>
                    {{ $rlm->citizenship }}
                </font>





          </td>

          <td>{{-- <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ \Carbon\Carbon::parse($rlm->birthdate)->format('d-M-Y')  }}

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ $rlm->citizenship }} </font>  --}}



              <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                    {{ \Carbon\Carbon::parse($rlm->birthdate)->format('d-M-Y')  }}
                    <span class="spacer"></span>
                    {{ $rlm->citizenship }}
                </font>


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
        <td></td>
        <td ><font size="2">{{ $rlm->sex }}</font>


       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <font size="2">{{ $rlm->height }}

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ $rlm->weight }}  </font> 


      </td>
      <td> <font size="2">{{ $rlm->sex }}</font>
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;<font size="2">{{ $rlm->height }}</font> 
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <font size="2"> {{ $rlm->weight }}   </font>


        </td>
        <td>  {{-- <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $rlm->sex }}</font> 

      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; <font size="2">{{ $rlm->height }}</font> 
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <font size="2"> {{ $rlm->weight }}  </font> --}}


            <font size="2">
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;                <span class="info">{{ $rlm->sex }}</span>
                <span class="info">&nbsp;{{ $rlm->height }}</span>
                <span class="info">&nbsp;&nbsp;&nbsp;&nbsp;{{ $rlm->weight }}</span>
            </font>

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
        <td valign="top"><p style="margin-top: -20px; margin-left: 244px;">Php {{ $rlm->amount }}</p></td>

        <td colspan=""><font size="2">{{ \Carbon\Carbon::parse($rlm->or_date)->format('d-M-Y') }}</font>

        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="2">{{ \Carbon\Carbon::parse($rlm->date_expired)->format('d-M-Y') }}</font>
      </td>
      <td><font size="2">{{ \Carbon\Carbon::parse($rlm->or_date)->format('d-M-Y') }}</font>

     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <font size="2">{{ \Carbon\Carbon::parse($rlm->date_expired)->format('d-M-Y') }}</font>
   </td>
   <td>

    <font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ \Carbon\Carbon::parse($rlm->or_date)->format('d-M-Y') }}</font> 

    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<font size="2">{{ \Carbon\Carbon::parse($rlm->date_expired)->format('d-M-Y') }}</font>
   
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
      &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;  {{ $rlm->or_date }}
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

        <td ><p style="margin-top: -20px;"><font size="1"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Doc. Stamp Tax Paid</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  {{ $rlm->processor }}</font></p></td>
      </tr>

    </tbody>
    
  </table> 
</body>
</html>