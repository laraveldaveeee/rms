@extends ('partials.app')
@section('content')


<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Show Amateur</a></li>
<li class="breadcrumb-item active">Show Amateur </li>
</ol>

<h1 class="page-header">Show Amateur <small></small></h1>


<div class="row">
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file"></i></span>  Show Amateur</h4>
  	{{-- <div class="form-group">
	  		<a href="/mobile-phones/pdf" class="btn btn-primary btn-sm" target="blank"> Print </a>
	</div> --}}

 
  	<table class="table table-bordered">
  		<tbody>
  			<tr>
  				<td colspan="2">ID : {{ $amateur->amateur_id }}</td>
  			</tr>
  			<tr>
  				<td>CallSign : {{ $amateur->callsign }}</td>
  				<td>Control No : {{ $amateur->controlno }}</td>
  			</tr>
  			<tr>
  				<td>Fullname : {{ $amateur->first_name }} {{ $amateur->middle_name }} {{ $amateur->last_name }}</td>
  				<td>Address : {{ $amateur->address }}</td>
  			</tr>
  			<tr>
  				<td>Location Station : {{ $amateur->location_station }}</td>
  				<td>Province: {{ $amateur->province }}</td>
  			</tr>
  			<tr>
  				<td>Exam Date : {{ $amateur->exam_date }}</td>
  				<td>Exam Place: {{ $amateur->exam_place }}</td>
  			</tr>
  			<tr>
  				<td>Expiration : {{ $amateur->expiration }}</td>
  				<td>Date Issued: {{ $amateur->date_issued }}</td>
  			</tr>	
  			<tr>
  				<td>Remarks : {{ $amateur->remarks }}</td>
  				<td>Radio Qpt1: {{ $amateur->radio_qpt1 }}</td>
  			</tr>
  			<tr>
  				<td>Notes : {{ $amateur->notes }}</td>
  				<td>Processed By : {{ $amateur->processed_by }}</td>
  			</tr>
  			<tr>
  				<td>Or Number : {{ $amateur->or_number }}</td>
  				<td>Or Date : {{ $amateur->or_date }}</td>
  			</tr>
  			<tr>
  				<td>Amount : {{ $amateur->amount }}</td>
  				<td>Date Updated : {{ $amateur->date_updated }}</td>
  			</tr>
  			<tr>
  				<td colspan="2">Life Time : {{ $amateur->lifetime }}</td>
  			</tr>
  		</tbody>
  	</table>

  </div>
</div>
</div>



@endsection