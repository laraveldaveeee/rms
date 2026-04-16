
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
      {{-- <link rel="stylesheet" href="{{ asset('css/printing.css') }}" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">  --}}
     {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">   --}}
  <title></title>
  <style type="text/css">


    body {
      width:100%;
      margin: 0;
    padding: 0;
      font-family:arial;
    }
    div {
      width: 250px;
      border: 1px solid;
      padding: 10px;
      margin: 10px;
    }   



  /*  .center {
      margin-left: auto;
      margin-right: auto;
    }*/
table
    {
        table-layout: fixed;
            width: 100%;

    }

.underline {
  border-bottom: 2px  solid black;
}

.underline-address  {
  border-botton: 2px solid black;
}


  </style>
</head>
<body >
  <p style="position:absolute; ">
    
    <img src="{{ asset('img/ntc.png') }}" style="width:500px; margin-top: 250px; margin-left: 394px; opacity: 0.1;" >
  </p>
  <br>
 
  <table class="table table-borderless" >

          <tbody>
            <tr> 
              <td width="30%" >
                
                <img src="{{ asset('img/ntc.png') }}" style="width:9%; position:absolute; margin-left: 250px; margin-top: -50px; "  >
              
              </td>
             <td colspan="2" >
                  <p >
                     
                        <strong>
                          Republic of the Philippines <br> 
                          <h5 style="margin-top:-16px;"><strong> NATIONAL TELECOMMUNICATIONS COMMISSION </strong></h5>
                         <h5 style="margin-top:-24px;"><strong> Regional Office No. 3, DMGC, Maimpis, City of San Fernando, Pampanga </h5></strong> <br>
                         <h5 style="margin-top:-41px;"><strong> Tel Nos: (045)861-7958 / 961-3743</strong> </h5>
                        </strong>
                  </p>
              </td> 

            </tr>

          </tbody>
        </table>

        <table class="table table-borderless">
          <tbody> 
            <tr>
              <td align="" colspan="4"><p style="margin-top:-12px; margin-left:800px;font-size: 19px;" >Permit Number : <strong>{{ $wdn->permitno }} - {{ $wdn->remarks  }}</strong></p></td>
            </tr>
            <tr>
              <td colspan="4"><h1 align="center"><strong>DEALER'S PERMIT</strong></h1></td>
            </tr>
            <tr>
              <td colspan="4"><h3 align="center" style="margin-top:-25px;"><u>FOR WIRELESS DATA NETWORK DEVICES</u></h3></td>
            </tr>
            <tr>
              <td><p align="right" style="font-size: 20px;">This is to certify</p></td>
              <td colspan="2"><p align="center" class="underline" style="font-size: 22px;"><strong> {{ $wdn->applicant }} </strong>  </td>
              <td><p style="font-size: 20px;">with shop located at</p></td>
            </tr>
            <tr>
              <td colspan="4"><p class="underline-address" align="center" style="margin-top:-15px;font-size: 20px;"><strong>{{ $wdn->bussiness_address }} <hr style="background: black; width: 78%; margin-top: -20px;"></strong></p></td>
            </tr>

            <tr>
              <td colspan="4" align="center"><p style="font-size: 18px; margin-top:12px;">has been granted this PERMIT to engage in the buying and selling of wireless data network devices, which shall be effective from</p></td>
            </tr>
            <tr>
            <td colspan="4">
              <p style="margin-left: 136px; margin-top:-20px; font-size: 19px; text-align: justify;">
                  <u><strong>{{ Carbon\Carbon::parse($wdn->from1)->format('F d, Y') }}</strong></u>
                  to 
                 <u> <strong>{{ Carbon\Carbon::parse($wdn->expiration)->format('F d, Y') }}</strong> </u>
                  unless sooner suspended, cancelled, or revoked.
              </p>
          </td>


            <tr>
              <td colspan="4" align="center"><p style="margin-top: -2px; font-size: 18px;">The grantee of this <strong>PERMIT</strong> shall be subject to the provisions of ACT 3846, as amended, NTC Memorandum Circular</p></td>
            </tr>
              <td colspan="4" ><p style="margin-top: -16px; margin-left: 136px; font-size: 19px;">No. 09-09-2003, and other rules and regulations, which may be promulgated thereafter by this Commission.</p></td>
            </tr>

            <tr>
              <td colspan="4" ><p style="margin-left: 850px;">By the Authority of the Commissioner: </p><br> 
                    <p style="margin-left: 850px; font-size: 19px;"><strong><u>ENGR. WILSON O. LEJARDE</u></strong></p>
                    <h5 style="margin-left: 890px; margin-top: -20px; font-size: 14px;">OIC, Regional Director</h5>
              </td>
            </tr>
            <tr>
              <td colspan="4"><p style="margin-left: 190px; margin-top: -20px;">Notes: 

                <ol style="margin-left: 190px;">
                  <small ><li>The grantee is subject to ocular inspection at any reasonable time by the authorized NTC representative(s). Any violations found at the time of inspection<br> will cause the Commission to charge the same for administrative fines and penalties.</li></small>
                  <small><li>Renewal of this permit should be filed sixty (60) days before the expiry date</li></small>
                  <small><li>All wireless data network devices and accessories distributed by the grantee shall be NTC type-approved with genuine type-approval labels/stickers.</li></small>
                  <small><li>This Permit is not valid without payment of the prescribed fees and official dry seal of this Commission.</li></small>
                  <small><li>Issuance of this Permit is without prejudice to any or all administrative cases filed against the grantee.</li></small>
                  <small><li>Supervicing ECE: {{ $wdn->supervising_ece }}</li></small>
                  <small><li>Submit religously a monthly Sales and Stock report using the prescribed NTC format.</li></small>
                  <small><li>Paid O.R No.: {{ $wdn->orno }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR Date: {{ \Carbon\Carbon::parse($wdn->date_issued)->toFormattedDateString() }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Amount: P 

                     @if (is_numeric($wdn->amount))
                       <small>{{ number_format($wdn->amount, 2) }}</small> 
                 @else 
                     <small>{{ $wdn->amount }}</small>     
                  @endif

                  </li></small>
                </ol>
              </p>
              </td>
            </tr>
          </tbody>
        </table>
             
      </div>
</body>
</html>