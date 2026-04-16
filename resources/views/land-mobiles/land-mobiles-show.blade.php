@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Radio Station License</a></li>
<li class="breadcrumb-item active">Radio Station License </li>
</ol>

<h1 class="page-header">Radio Station License <small></small></h1>


<div class="row">
 
<div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-list"></i></span>  Show Fx Land Mobile</h4>
  		<div class="form-group">
  		<a href="/land-mobiles/{{ $rsl->land_id }}/pdf" class="btn btn-primary btn-sm" target="blank">Printing</a>
  	</div> 
 
 
  
  <div class="form-group">
  	<table class="table table-striped table-td-valign-middle">
	 		 
	 		<tbody>
	 			<tr>
	 				<td colspan="2">ID : {{ $rsl->land_id }}</td>
	 			</tr>
	 			<tr>
	 				<td>Call Sign: {{ $rsl->callsign }}</td>
	 				<td>Control No: {{ $rsl->controlno }}</td>
	 			</tr>
	 			<tr>
	 				<td>Name of Company: {{ $rsl->name_of_company }}</td>
	 				<td>Mailing Address: {{ $rsl->mailing_address }}</td>
	 			</tr>
	 			<tr>
	 				<td>Freq Duplex : {{ $rsl->freq_duplex }}</td>
	 				<td>Freq Duplex : {{ $rsl->emission }}</td>
	 			</tr>
	 			<tr>
	 				<td>Service Area: {{ $rsl->service_area }}</td>
	 				<td>Station: {{ $rsl->station }}</td>
	 			</tr>
	 			<tr>
	 				<td>Class: {{ $rsl->class }}</td>
	 				<td>Service: {{ $rsl->service }}</td>
	 			</tr>
	 			<tr>
	 				<td>Status: {{ $rsl->status }}</td>
	 				<td>Note: {{ $rsl->note }}</td>
	 			</tr>
	 			<tr>
	 				<td>Possess: {{ $rsl->possess }}</td>
	 				<td>Date Issued: {{ $rsl->date_issued }}</td>
	 			</tr>
	 			<tr>
	 				<td>Effectivity From: {{ $rsl->effectivity_from }}</td>
	 				<td>Effectivity To: {{ $rsl->effectivity_to }}</td>
	 			</tr>
	 			<tr>
	 				<td>Remarks: {{ $rsl->remarks }}</td>
	 				<td>Equipment: {{ $rsl->equipment }}</td>
	 			</tr>
	 			<tr>
	 				<td>Serial No: {{ $rsl->serialno }}</td>
	 				<td>Freq Range: {{ $rsl->freq_range }}</td>
	 			</tr>
	 			<tr>
	 				<td>Directivity: {{ $rsl->directivity }}</td>
	 				<td>Hag: {{ $rsl->hag }}</td>
	 			</tr>
	 			<tr>
	 				<td>Gain: {{ $rsl->gain }}</td>
	 				<td>Antenna: {{ $rsl->antenna }}</td>
	 			</tr>
	 			<tr>
	 				<td>Power Output: {{ $rsl->power_output }}</td>
	 				<td>Location of Station: {{ $rsl->location_of_station }}</td>
	 			</tr>
	 			<tr>
	 				<td>Elong1: {{ $rsl->Elong1 }}</td>
	 				<td>Elong2: {{ $rsl->Elong2 }}</td>
	 			</tr>
	 			<tr>
	 				<td>Elong3: {{ $rsl->Elong3 }}</td>
	 				<td>Nlong1: {{ $rsl->Nlong1 }}</td>
	 			</tr>
	 			<tr>
	 				<td>Nlong2: {{ $rsl->Nlong2 }}</td>
	 				<td>Nlong3: {{ $rsl->Nlong3 }}</td>
	 			</tr>
	 			<tr>
	 				<td>Or No: {{ $rsl->or_number }}</td>
	 				<td>Or Date: {{ $rsl->or_date }}</td>
	 			</tr>
	 			<tr>
	 				<td>Amount: {{ $rsl->amount }}</td>
	 				<td>Processed By: {{ $rsl->processed_by }}</td>
	 			</tr>
	 			<tr>
	 				<td>Date Updated: {{ $rsl->date_updated }}</td>
	 				<td>Freq Duplex: {{ $rsl->freq_duplex2 }}</td>
	 			</tr>
	 			<tr>
	 				<td>lbls1: {{ $rsl->lbls1 }}</td>
	 				<td>lbls2: {{ $rsl->lbls2 }}</td>
	 			</tr>
	 			<tr>
	 				<td>lbls3: {{ $rsl->lbls3 }}</td>
	 				<td>lbls4: {{ $rsl->lbls4 }}</td>
	 			</tr>
	 			<tr>
	 				<td>lbls5: {{ $rsl->lbls5 }}</td>
	 				<td>lbls6: {{ $rsl->lbls6 }}</td>
	 			</tr>
	 			
	 		</tbody>
	 		</table>
  </div>
</div>
</div>
 







@endsection