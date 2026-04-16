<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
     <link rel="stylesheet" href="{{ asset('css/printing.css') }}" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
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
      margin-left: 50px;
    }   

  /*  .center {
      margin-left: auto;
      margin-right: auto;
    }*/
    table
    {
        table-layout: fixed;
        width: 100px;
    }
 
 
  </style>
</head>
<body >
  <p style="position:absolute; ">
    
    <img src="{{ asset('img/ntc.png') }}" style="width:500px; margin-top: 430px; margin-left: 200px; opacity: 0.1;" >
  </p>
 
  <table class="table table-borderless" style="margin-top: -10px;" >

          <tbody>
            <tr> 
              <td width="39%" >
                
                <img src="{{ asset('img/ntc.png') }}" style="width:12%; position:absolute; margin-left: 60px; margin-top: 9px; " align="right" >
              
              </td>
             <td >
                  <p  >
                    <h6 style="margin-left: -170px; ">
                            <strong>
                              Republic of the Philippines 
                              <h5><strong>NATIONAL TELECOMMUNICATIONS COMMISSION</strong></h5>
                             <h6 style="margin-top: -10px;"><small style="margin-top: 170px; "><strong> Regional Office No. 3, DMGC, Brgy. Maimpis, City of San Fernando, Pampanga <br>
                              Tel Nos: (045)861-7958 / 961-3743</strong></small></h6>
                            </strong>
                      </h6>
                  </p>
              </td> 
            </tr> 
            <tr>
              <td colspan="2"><center><strong>{{ $mobilePhone->remarks }} </strong> <hr width="10%" color="black" style="margin-top:-4px;"></center> 

              </td>
            </tr>
            <tr>
              <td colspan="2"><p style="margin-top: -60px; margin-left:600px; font-size: 18px;">Date Issued : <strong>{{ \Carbon\Carbon::parse($mobilePhone->ordate)->format('F d, Y') }}</strong></p></td>
            </tr>
            <tr>
              <td colspan="2"> <font face="Arial" size=5><center><strong>{{ $mobilePhone->permit_type }}</strong></center></font></td>
            </tr>
            <tr>
              <td colspan="2" ><font face="Arial" size=4 ><center style="margin-top: -22px;"><b>PERMIT NUMBER: {{ $mobilePhone->permitno   }}</b></center></font></td>
            </tr>
            <tr>
              <td colspan="2"></td>
            </tr>
            <tr>
              {{-- <td> <font face="Arial" size=3>Name of {{ $mobilePhone->type }}</font></td> --}}
              <td> <p><font face="Arial" size=4 style="margin-left: 50px; ">Name of   
          @if($mobilePhone->permit_type == "MOBILE PHONE RETAILER / RESELLER`S PERMIT")


                Retailer/Reseller
          @endif

              @if($mobilePhone->permit_type == "MOBILE PHONE SERVICE CENTER`S PERMIT")

                Service Center

              @endif

              @if($mobilePhone->permit_type == "MOBILE PHONE DEALERS PERMIT" || $mobilePhone->permit_type == "MOBILE PHONE DEALER`S PERMIT" || $mobilePhone->permit_type == "MOBILE PHONE DEALER'S PERMIT")

                Dealer

              @endif




              </font> 
            </p>

            </font></td>
              <td> <strong> <font face="Arial" size=4 ><p style="margin-left: -60px;">: {{ $mobilePhone->applicant_company }}</p></font></strong></td>
            </tr>
            
            <tr>
              <td> <font face="Arial" size=4 style="margin-left: 50px;">Owner</font> <br>

                   <font face="Arial" size=4 style="margin-left: 50px;">Business Address</font>

              </td>
              <td> <font face="Arial" size=4 style="margin-left: -60px;">: {{ $mobilePhone->owner }}</font> <br>

                   <font face="Arial" size=4 ><p style="margin-left: -60px;"> : {!! strip_tags($mobilePhone->business_address, '<br>')   !!}</p></font>
              </td>
            </tr> 
            <tr>
              <td><font face="Arial" size=4 style="margin-left: 50px;">SEC/DTI Registration</font> 

                  <font face="Arial" size=4 style="margin-left: 50px;">Contact No(s).</font>

              </td>
              <td> <font face="Arial" size=4 style="margin-left: -60px;">: {{ $mobilePhone->sec_dtino }}</font><br>
                  
                   <font face="Arial" size=4 style="margin-left: -60px;">: {{ $mobilePhone->contactno }}</font>

              </td>
            </tr>
         
            <tr>
              <td colspan="2">

              @if($mobilePhone->permit_type == "MOBILE PHONE SERVICE CENTER`S PERMIT")
                <font face="Arial" size=2><i style="margin-left:180px;">This is to certify that the above-named Service Center has complied with the minimum requirements of the </i><br>
                   <i style="margin-left:135px;">Commission and is hereby granted a Mobile Phone Service Center's Permit to engage in the repair, servicing, or <br> <i style="margin-left:135px;">maintenance of mobile phone units, parts and accessories thereof.</i>
                 </font>    
                @endif 


                @if($mobilePhone->permit_type == "MOBILE PHONE RETAILER / RESELLER`S PERMIT")
                 <font face="Arial" size=2><i style="margin-left:180px;">This is to certify that the above-named Retailer/Reseller has complied with the minimum requirements of the </i><br>
                   <i style="margin-left:135px;">Commission and is hereby granted a Mobile Phone Retailer/Reseller's Permit to buy mobile phones, including parts and <br> <i style="margin-left:135px;">accessories thereof from mobile phone dealer and engages in a limited scale in the buy and sell to end users/customers for a 
                   &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;limited period</i>
                 </font>
                 @endif


                 @if ($mobilePhone->permit_type == "MOBILE PHONE DEALER`S PERMIT" || $mobilePhone->permit_type == "MOBILE PHONE DEALERS PERMIT")    
                 <font face="Arial" size=2><i style="margin-left:180px;">This is to certify that the above-named Dealer has complied with the minimum requirements of the </i><br>
                   <i style="margin-left:135px;">Commission and is hereby granted a Mobile Phone Dealer's Permit to buy mobile phones, locally, including parts and <br> <i style="margin-left:135px;">accessories thereof from mobile phone supplier/distributor and engage  in the sale to end users/customers. 
                   </i>
                 </font>

                 @endif      


                </td>
            </tr>
            <tr>
              <td colspan="2">
                @if($mobilePhone->permit_type == "MOBILE PHONE SERVICE CENTER`S PERMIT")
                  <font face="Arial" size=2 st><i style="margin-left:180px; ">The grantee of the PERMIT shall be subject to the provisions of NTC Memo Circular No. 07-08-2004, and </i><br>
                     <i style="margin-left:135px;" >other rules and regulations, which may be promulgated thereafter by this Commission .</i>
                  </font>    
                @endif   

                @if($mobilePhone->permit_type == "MOBILE PHONE RETAILER / RESELLER`S PERMIT" || $mobilePhone->permit_type == "MOBILE PHONE DEALER`S PERMIT" || $mobilePhone->permit_type == "MOBILE PHONE DEALERS PERMIT")

                 <font face="Arial" size=2><i style="margin-left:180px;">The grantee of the PERMIT shall be subject to the provisions of NTC Memo Circular No. 08-08-2004A, and </i><br>
                     <i style="margin-left:135px;">other rules and regulations, which may be promulgated thereafter by this Commission .</i>
                  </font>  
                @endif
              </td>
            </tr>
            <tr>
              <td><font size="3" style="margin-left: 40px; ">Valid From: </font> <strong><font size="4">

                @if ($mobilePhone->dti_valid_until == NULL)
                      {{  $mobilePhone->dti_valid_until  }}
                    @else 
                      {{  \Carbon\Carbon::parse($mobilePhone->dti_valid_until)->format('F d, Y')  }}
                    @endif
                  </font>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<hr width="44%" color="black" style="margin-top:-2px; margin-left: 130px;"></strong> </td>
              <td align="right" ><font size="3">Valid Until:</font><font size="4" style="margin-right:85px;"> <strong>{{ \Carbon\Carbon::parse($mobilePhone->validity)->format('F d, Y') }}</font><hr width="25%" align="right" color="black" style="margin-top:-2px;margin-right:85px;"></strong></td>
            </tr>
            <tr>
              <td><i><strong style="margin-left: 50px; margin-top:-20px;">Paid Under:</strong></i><br>
                <div>
                O.R No. : {{ $mobilePhone->orno }} <br>
                Date    : {{ \Carbon\Carbon::parse($mobilePhone->ordate)->format('F d, Y') }} <br>
                Amount  : Php 
                @if (is_numeric($mobilePhone->amount))
                       {{ number_format($mobilePhone->amount, 2) }} 
                 @else 
                     {{ $mobilePhone->amount }}     
                  @endif
                <br>
              </div>
              </td>
              <td align="">
 
                <h5 style="margin-left: 185px;"><strong>By Authority of the Commissioner:</strong></h5>
                <br>

                <h5 style="margin-top: 90px; margin-left: 230px;"><strong>ENGR. WILSON O. LEJARDE</strong></h5>
                <hr width="44%" align="" color="black" style="margin-top:-2px; margin-left: 240px;"></h5>
                  <strong><p style="margin-right:35px; margin-top:-10px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OIC, Regional Director</p></strong>
              </td>
              <tr>
                <td colspan="2"><p style="margin-top: -50px; "><small >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $mobilePhone->tag1 }}</small>  <br>

                  <font face="Arial" size=3 style="margin-left: 50px; ">Processor : {{ $mobilePhone->processor }}</font>
                </p>
                </td>
              </tr>
              <tr>
                <td colspan="2"><p style="margin-top: -40px;"><font face="Arial" size=3 style="margin-left: 50px; "><strong>NOTE:</strong> </font> <br>

                   <ol>
                     <li style="margin-left: 50px; line-height: 12px; "><small>The 

                    @if($mobilePhone->permit_type == "MOBILE PHONE SERVICE CENTER`S PERMIT")

                      Service Center
                    @endif


                    @if($mobilePhone->permit_type == "MOBILE PHONE RETAILER / RESELLER`S PERMIT")

                      Retailer/Reseller
                    @endif
                    @if($mobilePhone->permit_type == "MOBILE PHONE DEALER`S PERMIT")

                      Dealer
                    @endif


                      is subject to ocular inspection at any reasonable time by the Authorized NTC representative(s). Any violations found <br>at the time of inspection will cause the Commission to charge the retailer/reseller for administrative case(s).</li>
                     <li style="margin-left: 50px; line-height: 12px;">All mobile phones 

                     @if($mobilePhone->permit_type == "MOBILE PHONE SERVICE CENTER`S PERMIT")
                     repaired by the Service Center 
                     @endif
                     @if($mobilePhone->permit_type == "MOBILE PHONE RETAILER / RESELLER`S PERMIT")
                     distributed by the Retailer/Reseller
                     @endif 
                     @if($mobilePhone->permit_type == "MOBILE PHONE DEALER`S PERMIT")
                     distributed by the Dealer
                     @endif

                   shall be NTC type-approved with genuine type approval labels/stickers persuant to provisions of NTC MC No. 02-01-2001.</li>
                     <li style="margin-left: 50px; line-height: 12px;">The Permit is not valid without any payment of the prescribed fees and official dry seal of this Commission.</li>
                     <li style="margin-left: 50px;">Renewal of this license should by filed Sixty (60) days before the expiry date.</li>
                     <li style="margin-left: 50px; line-height: 12px;">Strictly comply with other regulations indicated at the back hereof.</li>
                   </ol>
                   <p style="margin-left: 65px; line-height: 12px; margin-top: -16px;">
                   /1751#{{ $mobilePhone->permitno }}#MPSC#{{ $mobilePhone->orno }}/ <strong>***DOCUMENTARY STAMP TAX PAID***</small></strong></p></p>

                </td>
              </tr>
            </tr>
          </tbody>
        </table> 
      </div>
</body>
</html>