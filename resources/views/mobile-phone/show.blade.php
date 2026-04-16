@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;"> ShowMobile Phone</a></li>
<li class="breadcrumb-item active">Show Mobile Phone </li>
</ol>

<h1 class="page-header"> ShowMobile Phone <small></small></h1>


<div class="row">
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-th-list"></i></span>  Show Mobile Phone</h4>
	  	<div class="form-group">
	  		<a href="/mobile-phones/{{ $mobilePhone->mobile_id }}/pdf" class="btn btn-primary btn-sm" target="blank">Print Front</a>
	  		<a href="/mobile-phones/{{ $mobilePhone->mobile_id }}/back-pdf" class="btn btn-primary btn-sm" target="blank"> Print BackPage </a>
	  	</div>
	  <div class="form-group">

	  	<table class="table table-bordered">
	  		<tbody>
	  			<tr>
	  				<td colspan="2">Mobile ID : {{ $mobilePhone->mobile_id }}</td>
	  			</tr>
	  			<tr>
	  				<td>Permit Type: {{ $mobilePhone->permit_type }}</td>
	  				<td>Type: {{ $mobilePhone->type }}</td>
	  			</tr>
	  			<tr>
	  				<td>Permit No: {{ $mobilePhone->permitno }}</td>
	  				<td>Applicant Company: {{ $mobilePhone->applicant_company }}</td>
	  			</tr>
	  			<tr>
	  				<td>Owner: {{ $mobilePhone->owner }}</td>
	  				<td>Business Address: {{ $mobilePhone->business_address }}</td>
	  			</tr>
	  			<tr>
	  				<td>Province: {{ $mobilePhone->province }}</td>
	  				<td>Sec DTI No: {{ $mobilePhone->sec_dtino }}</td>
	  			</tr>
	  			<tr>
	  				<td>DTI Valid Until: {{ $mobilePhone->dti_valid_until }}</td>
	  				<td>Contact No: {{ $mobilePhone->contactno }}</td>
	  			</tr>
	  			<tr>
	  				<td>Note: {{ $mobilePhone->note }}</td>
	  				<td>Validity: {{ $mobilePhone->validity }}</td>
	  			</tr>
	  			<tr>
	  				<td>Remarks: {{ $mobilePhone->remarks }}</td>
	  				<td>Or No: {{ $mobilePhone->orno }}</td>
	  			</tr>
	  			<tr>
	  				<td>Or Date: {{ $mobilePhone->ordate }}</td>
	  				<td>Amount: {{ $mobilePhone->amount }}</td>
	  			</tr>
	  			<tr>
	  				<td>Processor: {{ $mobilePhone->processor }}</td>
	  				<td>Date Updated: {{ $mobilePhone->date_updated }}</td>
	  			</tr>
	  			<tr>
	  				<td>Tag1: {{ $mobilePhone->tag1 }}</td>
	  				<td>Type of License Method: {{ $mobilePhone->type_of_license_method }}</td>
	  			</tr>
	  			<tr> 
	  				<td colspan="2">Status: {{ $mobilePhone->status }}</td>
	  			</tr>
	  		</tbody>
	  	</table>
	</div>
  </div>
</div>








@endsection