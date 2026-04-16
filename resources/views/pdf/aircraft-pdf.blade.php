<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title> 
 {{-- <link rel="stylesheet" href="{{ asset('css/printing.css') }}" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">   --}}
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">    
 <style>

		 body {
		font-family:arial;
		}

		div {
		  width: 230px;
		  border: 1px solid;
		  padding: 5px;
		  margin: 15px;
		  margin-top: -55px;
		}  

		/*table
		{
			table-layout: fixed ;
			width: 100%;

		}*/

		  table.borderless td,table.borderless th{
		     border: none !important;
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
	<table class="table table borderless" border="0" style="margin-top: -55px; margin-right: -10px;">
		<tbody>
			<tr>
				<td></td>
				<td></td>
			</tr>
			<tr> 
				<td colspan="5"><p style="margin-top: 30px; margin-left: 280px; font-size: 120%"><strong><i>{{ $aircraft->LicNo }}  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $aircraft->remarks }}</i></strong></p> 
				</td> 
			</tr>
			<tr>
				<td colspan="5"><p style="margin-top: -29px; text-align: center; font-size: 120%"><strong><i>VALID UNTIL {{ \Carbon\Carbon::parse($aircraft->expiration)->format('F d, Y') }}</i></strong></p></td>
			</tr>
			<tr>
				<td height="210px" colspan="5" ></td>
			</tr>
			<tr>
				<td></td>
			</tr>
			<tr>
				<td width="20%" height="100px"><small><center><p style="font-size: 13px;"><strong>{{ $aircraft->MarkOfAircraft }}</strong></p></center></small></td>

				<td width="20%"><small><center><p style="margin-left: 30px; font-size: 13px;"><strong>{{ $aircraft->callsign }}</strong></p></center></small></td>

				<td width="35%"><small><center><p style="font-size: 13px;"><strong>{!! nl2br($aircraft->TypeOfAircraft) !!}</strong></p></center></small></td>

				<td colspan="2"><small><p style="margin-left:11px;font-size: 13px;"><strong>{{ $aircraft->CompanyOwner }}</strong></p></small></td>
			</tr>
		</tbody>
	</table>
	<table class="table table borderless">
		<tbody>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td style="width: 40%;" height="110px"><small><center><strong><p style="margin-top: 15px; margin-left: 80px; font-size: 13px; text-align: justify;">{!! nl2br($aircraft->PartiMTrans) !!}</p></strong></center></small></td>
				<td height="100px"><small><center><p style="text-align: right;margin-top: 40px; " ><strong>{{ $aircraft->PowMTrans }}</strong></p></center></small></td>
				<td style="width: 10%;" height="100px"><small><center><p style="margin-top: 40px; font-size: 13px; "><strong>{{ $aircraft->ClassMTrans }}</strong></p></center></small></td> 
				<td style="width: 25%;" height="100px"><small><center><p style="margin-top: 40px; font-size: 13px; margin-left: -20px; "><strong>{{ $aircraft->FreqMTrans }}</strong></p></center></small></td>
			</tr>
		</tbody>

		</table>
		<table class="table table borderless">
			<tbody>

				<tr>
					<td></td>
					<td></td>
					<td></td>
					<td style="width: 40%;" height="100px"><small><center><strong><p style="margin-top: -10px; margin-left: -10px; font-size: 13px; ">{!! nl2br($aircraft->PartiSur) !!}</p></strong></center></small></td>
					<td height="100px"><small><center><p style="text-align: right;margin-top: -10px; font-size: 13px;"  ><strong>{{ $aircraft->PowSur }}</strong></p></center></small></td>
					<td style="width: 10%;" height="100px"><small><center><p style="margin-top: -10px;font-size: 13px; "><strong>{{ $aircraft->ClassSur }}</strong></p></center></small></td> 
					<td style="width: 25%;" height="100px"><small><center><p style="margin-top: -10px;font-size: 13px; "><strong>{{ $aircraft->FreqSur }}</strong></p></center></small></td>
				</tr>
			</tbody>
		</table>

		<table class="table table borderless">
			<tbody>

				<tr>
					<td></td>
					<td></td>
					<td></td>
					<td></td>

					<td colspan="4" height="110px"><p style="margin-top:-65px; margin-left: 125px; font-size: 13px;"><strong>{!! nl2br($aircraft->PartiOtherEq) !!}</strong></p></td>
				</tr>
				<tr>
					<td colspan="5"><center><i><strong><p style="margin-top:-55px; "></p></strong></i></center></td>
				</tr>
				<tr>
					<td height="30px"></td>
				</tr>
				<tr>
					<td colspan="5"><strong><p style="margin-left: 250px; margin-top: -100px; ">{{ \Carbon\Carbon::parse($aircraft->ordate)->format('F d, Y') }}</p></strong></td>
				</tr>
				<tr>
					<td colspan="5">
						<div>
							O.R No. : {{ $aircraft->orno }} <br>
							Date    : {{ \Carbon\Carbon::parse($aircraft->ordate)->toFormattedDateString() }} <br>
							Amount  : Php {{ number_format($aircraft->amount, 2) }} <br> 
							<i>Documentary Stamp Tax Paid</i>
						</div>

					</td>
					<tr>
						<td colspan="5"><h4 style="margin-left: 530px; margin-top: -60px;"><strong>ENGR. WILSON O. LEJARDE</strong></h4> <br>
							<h5 style="margin-left: 590px; margin-top: -25px;"><strong>OIC, Regional Director</strong></h5>
						</td>
						<tr>
							<td colspan="5"><p style="margin-top:-25px;">&nbsp;&nbsp;&nbsp;&nbsp;Processor :{{ $aircraft->processor }}</p></td>
						</tr>
					</tr>
				</tr>
		</tbody>
	</table>


</body>
</html>