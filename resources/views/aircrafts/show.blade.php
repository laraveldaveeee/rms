@extends ('partials.app')
@section('content')


<br>
<br>
<div class="container">
	<!-- begin breadcrumb -->
<h1 class="page-header">Show Aircraft </h1>
 	<div class="row"> 
	<div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-plane"></i></span>  Show Aircraft</h4>
	  		<table class="table table-bordered">
	  			<tbody>
	  				<tr>
	  					<td colspan="2">ID {{ $aircraft->aircraft_id }}</td>
	  				</tr>
	  				<tr>
	  					<td>Licensed No : {{ $aircraft->LicNo }}</td>
	  					<td>Mark of Aircraft : {{ $aircraft->MarkOfAircraft }}</td>
	  				</tr>
	  				<tr>
	  					<td>CallSign : {{ $aircraft->callsign }}</td>
	  					<td>Type of Aircraft : {{ $aircraft->TypeOfAircraft }}</td>
	  				</tr>
	  				<tr>
	  					<td>Company Owner : {{ $aircraft->CompanyOwner }}</td>
	  					<td>PartiMTrans : {{ $aircraft->PartiMTrans }}</td>
	  				</tr>
	  				<tr>
	  					<td>PowMTrans: {{ $aircraft->PowMTrans }}</td>
	  					<td>ClassMTrans : {{ $aircraft->ClassMTrans }}</td>
	  				</tr>
	  				<tr>
	  					<td>FreqMTrans: {{ $aircraft->FreqMTrans }}</td>
	  					<td>PartiSur : {{ $aircraft->PartiSur }}</td>
	  				</tr>
	  				<tr>
	  					<td>PowSur: {{ $aircraft->PowSur }}</td>
	  					<td>Class Sur : {{ $aircraft->ClassSur }}</td>
	  				</tr> 
	  				<tr>
	  					<td>FreqSur: {{ $aircraft->FreqSur }}</td>
	  					<td>PartiOtherEq : {{ $aircraft->PartiOtherEq }}</td>
	  				</tr> 
	  				<tr>
	  					<td>PowOtherEq: {{ $aircraft->PowOtherEq }}</td>
	  					<td>ClassOtherEq : {{ $aircraft->ClassOtherEq }}</td>
	  				</tr> 
	  				<tr>
	  					<td>Or No: {{ $aircraft->orno }}</td>
	  					<td>Or Date : {{ $aircraft->ordate }}</td>
	  				</tr> 
	  				<tr>
	  					<td>Amount: {{ $aircraft->amount }}</td>
	  					<td>Processor : {{ $aircraft->processor }}</td>
	  				</tr> 
	  				<tr>
	  					<td>Expiration : {{ $aircraft->expiration }}</td>
	  					<td>Date Issued : {{ $aircraft->dateissued }}</td>
	  				</tr>
	  				<tr>
	  					<td>Remarks : {{ $aircraft->remarks }}</td>
	  					<td>Date Updated : {{ $aircraft->date_updated }}</td>
	  				</tr>
	  			</tbody>

			</table>
		</div>
	</div>
	</div>
</div>

@endsection