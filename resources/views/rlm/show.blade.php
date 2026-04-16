@extends ('partials.app')
@section('content')


<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Show Restricted Land Mobile</a></li>
<li class="breadcrumb-item active">Show Restricted Land Mobile </li>
</ol>

<h1 class="page-header">Show Restricted Land Mobile <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file-text-o"></i></span>  Show Purchase</h4>
  	<div class="form-group">
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l120/pdf" class="btn btn-primary btn-sm" target="blank">L120 Print </a>
        <a href="/rlms/{{ $rlm->rlm_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
        <a href="/rlms/{{ $rlm->rlm_id }}/l3110/pdf" class="btn btn-danger btn-sm" target="blank">L3110 Print </a>
        <a href="/rlms/{{ $rlm->rlm_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
	</div>

  <div class="form-group">

  	<table class="table table-bordered">
  		<tbody>
  			<tr>
  				<td colspan="2">License No:  {{ $rlm->rlm_id }}</td>
  			</tr>
  			<tr>
  				<td>License No: {{ $rlm->licenseno }}</td>
  				<td>Fullname: {{ $rlm->first_name }} {{ $rlm->middle_name }} {{ $rlm->last_name }}</td>
  			</tr>
  			<tr>
  				<td>Birthdate: {{ $rlm->birthdate }}</td>
  				<td>Address: {{ $rlm->address }}</td>
  			</tr>

  			<tr>
  				<td>Height: {{ $rlm->height }}</td>
  				<td>Weight: {{ $rlm->weight }}</td>
  			</tr>
  			<tr>
  				<td>Sex: {{ $rlm->sex }}</td>
  				<td>Date of Seminar: {{ $rlm->date_of_seminar }}</td>
  			</tr>
  			<tr>
  				<td>Place of Seminar: {{ $rlm->place_of_seminar }}</td>
  				<td>Company Name: {{ $rlm->company_name }}</td>
  			</tr>
			<tr>
				<td>Date Issued: {{ $rlm->date_issued }}</td>
				<td>Date Expired: {{ $rlm->date_expired }}</td>
			</tr>
			<tr>
				<td>Remarks: {{ $rlm->remarks }}</td>
				<td>Or No: {{ $rlm->or_number }}</td>
			</tr>
			<tr>
				<td>Or Date: {{ $rlm->or_date }}</td>
				<td>Amount: {{ $rlm->amount }}</td>
			</tr>
			<tr>
				<td>Processor: {{ $rlm->processor }}</td>
				<td>Date Updated: {{ $rlm->date_updated }}</td>
			</tr>
			<tr>
				<td>Citizenship: {{ $rlm->citizenship }}</td>
				<td>Fullname: {{ $rlm->fullname }}</td>
			</tr>
			<tr>
				<td colspan="2">Type : {{ $rlm->type }}</td>
			</tr>

  		</tbody>
  	</table>

  </div>
</div>
</div>


  @endsection