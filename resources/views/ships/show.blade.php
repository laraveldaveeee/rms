@extends ('partials.app')
@section('content')



<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;"> Ship</a></li>
<li class="breadcrumb-item active"> Show Ship</li>
</ol>

<h1 class="page-header"> Show Ship <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-ship"></i></span>  Show Ship</h4>
  	<div class="form-group">
	  		<a href="/ships/{{ $ship->shipid }}/pdf" class="btn btn-primary btn-sm" target="blank"> Print </a>
	  	 
	</div>

  <div class="form-group">
  		<table class="table table-bordered">
  		<tbody>
  			<tr>
  				<td colspan="2">Ship ID:  {{ $ship->shipid }}</td>
  				
  			</tr>
  			<tr>
  				<td>CallSign : {{ $ship->callsign }}</td>
  				<td>License No:  {{ $ship->licenseno }}</td>
  			</tr>
  			<tr>
  				<td>Owner : {{ $ship->owner }}</td>
  				<td>SSBEQ : {{ $ship->ssbeq }}</td>
  			</tr>
  			<tr>
  				<td>SSB Freq. Range : {{ $ship->ssbfreqrange }}</td>
  				<td>SSB Power : {{ $ship->ssbpower }}</td>
  			</tr>
  			<tr>
  				<td>SSB Class : {{ $ship->ssbclass }}</td>
  				<td>SSB SN : {{ $ship->ssbsn }}</td>
  			</tr>
  			<tr>
  				<td>VHFSN : {{ $ship->vhfsn }}</td>
  				<td>VHF Freq. Range : {{ $ship->vhffreqrange }}</td>
  			</tr>
  			<tr>
  				<td>VHF POWER : {{ $ship->vhfpower }}</td>
  				<td>VHF Class: {{ $ship->vhfclass }}</td>
  			</tr>
  			<tr>
  				<td>Or No : {{ $ship->orno }}</td>
  				<td>Date of Payment: {{ $ship->dateofpayment }}</td>
  			</tr>
        <tr>
          <td colspan="2">Amount : {{ $ship->amount }}</td>
         {{--  <td>Expiration: {{ $ship->expiration }}</td> --}}
        </tr>
        <tr>
          <td>Date of Issuance : {{ $ship->date_of_issuance }}</td>
          <td>Valid Until: {{ $ship->valid_until }}</td>
        </tr>
        <tr>
          <td>Remarks: {{ $ship->remarks }}</td>
          <td>Processor: {{ $ship->processor }}</td>
        </tr> 
        <tr>
          <td>Date Updated: {{ $ship->date_updated }}</td>
          <td>Ship Name: {{ $ship->shipname }}</td>
        </tr>
        <tr>
          <td>Class: {{ $ship->class }}</td>
          <td>Cat: {{ $ship->cat }}</td>
        </tr> 
        <tr>
          <td>Type of Equipment Main: {{ $ship->type_of_equipment_main }}</td>
          <td>Type of Equipment Emergency: {{ $ship->type_of_equipment_emergency }}</td>
        </tr>
        <tr>
          <td>Type of Equipment Survival: {{ $ship->type_of_equipment_survival }}</td>
          <td>Sureq: {{ $ship->sureq }}</td>
        </tr> 
        <tr>
          <td>Sursn: {{ $ship->sursn }}</td>
          <td>Sur Freq Range: {{ $ship->surfreqrange }}</td>
        </tr>
        <tr>
          <td>Sur Power: {{ $ship->surpower }}</td>
          <td>Sur Class: {{ $ship->surclass }}</td>
        </tr>
        <tr>
          <td colspan="2">Note: {{ $ship->note }}</td>
        </tr>
        <tr>
          <td colspan="2">Others: {{ $ship->others }}</td>
        </tr>
  		</tbody>
  	</table>

  </div>
</div>
</div>


@endsection