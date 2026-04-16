<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
   {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">   --}}
 <link rel="stylesheet" href="{{ asset('css/printing.css') }}" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">     
	 <style type="text/css">
		.div {
		  width: 290px;
		  border: 1px solid;
		  padding: 5px;
		  margin: 15px;
		  margin-top:65px;
		}  

		table
		{
		    table-layout: fixed;
		    width: 100%;
		}
	 </style>
</head>
<body>
	<br>
	<table class="table table">
		<tbody>
			<tr>
				<td></td>
				<td></td> 
			</tr>
			<tr>
				<td height="100px">

					<div class="div">
	                O.R No. : {{ $rsl->or_number }} <br>
	                Date    : {{ \Carbon\Carbon::parse($rsl->or_date)->format('F d, Y') }} <br>
	                Amount  : Php
	                @if (is_numeric($rsl->amount))
                       {{ number_format($rsl->amount, 2) }} 
                 @else 
                     {{ $rsl->amount }}     
                  @endif


	                <br>
	                {{-- Cashier : <hr width="50%" color="black" style="margin-top:-2px;"> --}}
	              </div>

				</td>
				<td>
					<strong><h5 align="right" style="margin-top: 35px; margin-right: 30px;">{{ $rsl->controlno }}</h5></strong>
					<h5 align="right"  style="margin-top: 14px; margin-right: 35px;"><strong>{{ $rsl->remarks }}</strong></h5>
					<br>
					<p  style="margin-top: -10px; margin-right: 72px;" align="right"><font size="4">{{ \Carbon\Carbon::parse($rsl->or_date)->format('F d, Y') }}</font></p>

				</td>
			</tr>

		</tbody>
	</table>
	<table class="table table table-fixed">
		<tbody>
			<tr>
				<td height="80px;"></td>
			</tr>
			<tr>
				<td colspan=""><h6 align="center" style="margin-top:-130px; margin-left: 180px;"><strong>{{ $rsl->name_of_company }}</strong></h6></td>
				{{-- <tr>
					<td></td>
				</tr> --}}
			</tr>
			</tbody>
		</table>
		<table class="table table">
			<tbody>
				<tr>

					@if (substr($rsl->station, 40))
						<td width="775px"><h6 style="margin-top: -130px;"><font size="2" style="margin-left: 300px; ">A</font> <font size="2" style="margin-left: -2px; ">{{ $rsl->station }}</font></h6></td>
						<td><h6 style="margin-top: -130px;">Station(s)</h6></td>
					@else
					<td width="775px"><h6 style="margin-top: -135px;"><font style="margin-left: 290px; ">A</font> <font style="margin-left: 20px; ">{{ $rsl->station }}</font></h6></td>
					<td><h6 style="margin-top: -135px;">Station(s)</h6></td>

				  @endif
				</tr>
				<tr>
					<td colspan="2"><h6 align="center" style="margin-top:-130px; margin-left: 150px;">{{ $rsl->location_of_station }}</h6></td>
				</tr>
				 <tr>
					<td><p style="margin-top: -63px;"><font style="margin-left: 95px;">{{ $rsl->Elong1 }}° &nbsp; &nbsp;  {{ $rsl->Elong2 }}' &nbsp;  &nbsp;  {{ $rsl->Elong3 }}'' </font></p><br> 

						<p style="margin-top:-38px;"><font style="margin-left: 95px;">{{ $rsl->Nlong1 }}° &nbsp;  &nbsp; {{ $rsl->Nlong2 }}'  &nbsp;  &nbsp; {{ $rsl->Nlong3 }}''</font></p>
					</td>

					<td height="50px"><p style="margin-top:-93px; margin-left: -120px;">{{ $rsl->class }} </p><br>
						<p style="margin-top:-38px; margin-left: -120px;">{{ $rsl->service }} </p><br>
						<p style="margin-top:-34px; margin-left: -120px;">{{ $rsl->callsign }}</p>
						<p style="margin-top:-13px; margin-left: -120px;">HX</p>
					</td>
				</tr>
			</tbody>
		</table>
		<table class="table table" style="margin-top:-20px; width: 90%;">
			<tbody>
				<tr>
					<td colspan="2" height="100px" >
						<p style="margin-top: -30px; margin-left: 290px; text-align:center; ">{{ $rsl->service_area }}</p>
					</td>
				</tr>
				<tr>
					<td colspan="2" align="center"></td>
				</tr>
			</tr>
		</tbody>
	</table>

	<table class="table table" style="margin-top:-58px;">
		<tbody>
			<tr>
				<td width="280px" style="height: 195px;">
					<font style="margin-left: 80px;"><strong>(Tx/Rx) MHz</strong></font> <br>
					<font ><center><strong><p class="text-wrap" style="margin: 0; line-height: 1;">{!! nl2br($rsl->freq_duplex) !!}</p></strong></center></font>
				</td>
				<td width="85px"><p style="margin-left:-50px;">{{ $rsl->emission }}  </p></td>
				<td width="100px"><p style="margin-left: -15px"> {{ $rsl->power_output }}</p></td>
				<td width="195px">

					<p style="margin-left:-20px;">Directivity: {{ $rsl->directivity }} </p>
					<p style=" line-height: 2px; margin-top: -13px;margin-left:-20px;">Hag: {{ $rsl->hag }} </p> 
					<p style=" line-height: -160px; margin-top: -13px;margin-left:-20px;">Gain: {{ $rsl->gain }}</p> <br>
					<p style="line-height: -300px; margin-top: -45px;margin-left:-20px;">Type: {{ $rsl->antenna }}</p>
				</td>
				<td height="150px"><p style="margin-left:20px; line-height: 14px;" >-Issued per Office Order No. <br>
					14-03-93 <br>
					-Frequency sharing and <br>
					non-interference basis(NIB)<br>
					-Operation requires CTCSS </p>
					<p style="margin-left:30px; margin-top:-13px; line-height: 14px;" >{!! nl2br($rsl->note) !!}</p>
				</td>
			</tr>
			{{-- <tr>
				<td></td>
			</tr> --}}
			{{-- <tr>
				<td></td>
			</tr>
		  --}}
		  <tr>
		  	<td></td>
		  </tr>
			<tr>
				<td colspan="5" align="center">
					<font size="3"><p  style="margin-top: -80px;">Make/Type/Model: {{ $rsl->equipment }} </p><br> 
								<p style="margin-top: -46px;" >Frequency Range: {{ $rsl->freq_range }}</p>
							</font>
						<p style="margin-top:-19px;text-align: center;"><strong>Serial No(s):</p> 
				</td>
			</tr>
			<tr>
				<td colspan="5"  height="165px"><font size="3" >

					 <p style="margin-top:-52px;">
						<div class="row" style="margin-left: 120px;"> 
							@php
								$count = count($serialNumbersCollection); // Get the total number of items
							@endphp
                
							@foreach ($serialNumbersCollection->chunk(5) as $chunk)
		 					@if ($count > 100)
										<div class="col-3">
											@foreach ($chunk as $item)
											    <p class="" style="line-height: 2px;"><strong>{{ $item }}</strong></p>
											@endforeach
										</div>
										<br> 
								@elseif($count > 10)
									<div class="col-2">
										@foreach ($chunk as $item)
										    <p class="" style="line-height: 2px;"><strong><small>{{ $item }}</small></strong></p>
										@endforeach
									</div>
									<br> 
								@else 
									<div class="col-4">
										@foreach ($chunk as $item)
										    <p class="" style="line-height: 2px;"><strong>{{ $item }}</strong></p>
										@endforeach
									</div>
									<br> 
								@endif
							@endforeach  
						</div>  
					</strong> 

				</p>
				</font>
				</td>
			</tr>
			{{-- <tr>
				<td></td>
			</tr>
			  --}}
			<tr>
				<td></td>
				<td></td>
				<td colspan="3"><p style="margin-top:-125px; margin-left: 30px; font-size: 17px;"><strong>{{ \Carbon\Carbon::parse($rsl->effectivity_from)->format('F d, Y')  }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ \Carbon\Carbon::parse($rsl->effectivity_to)->format('F d, Y')  }}</strong></p></td>
			</tr>
			{{-- <tr>
				<td></td>
			</tr>
			<tr>
				<td></td>
			</tr> --}}
			<tr>
				<td colspan="5" >

					@if ($rsl->possess)
						<p style="margin-top:-15px">{{ $rsl->possess }}</p>
					 @else 
					 	<p style="margin-top:-15px">&nbsp;</p>
					@endif

				</td>
			</tr>
			<tr>
				<td><p  style="margin-top: -40px;"> <small><strong>PROCESSOR: {{ $rsl->processed_by }} || RECORD ID : {{ $rsl->land_id }}</strong></small></p> <br>
				</td>
				<td></td>
				<td colspan="3"><p style="margin-left:180px; margin-top: -15px; font-size: 19px;"><strong>ENGR. WILSON O. LEJARDE <br>
					OIC, Regional Director</strong></p>
				</td>
			</tr>
			<tr>
				<td colspan="3">
					<p style="line-height: 12px;  margin-top: -100px;"><small >This radio station is subject for inspection anytime. Any discrepancy</p> 
					<p style="line-height: 12px; margin-top: -17px;">found during the inspection will cause for penalty and/or revocation </p>
					 <p style="line-height: 12px; margin-top: -17px;"> of this license. The actual operation of this radio station shall be</p> 
					<p style="line-height: 12px; margin-top: -17px;"> carried only at all times by a duty licensed radio operator</small></p></td>
			</tr>
			<tr> 
				<td colspan="5" align="center"><p  style="margin-top: -55px;">***DOCUMENTARY STAMP TAX PAID*** </p></td>
			</tr>
			
			<tr>
				{{-- <td colspan="4"  align="center"><p  style="margin-top: -35px;">***DOCUMENTARY STAMP TAX PAID*** RECORD ID</p> </td> --}}
			</tr>
		</tbody>
	</table>


 
				 

</body>
</html>