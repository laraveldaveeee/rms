@extends ('partials.app')
@section('content')


<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Show WDN</a></li>
<li class="breadcrumb-item active">Show WDN </li>
</ol>

<h1 class="page-header">Show WDN <small></small></h1> 
<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file-text"></i></span> Show WDN</h4>
	  	<table class="table table-bordered">
	  		<tbody>
	  			<tr>
	  				<td colspan="2">ID : {{ $wdn->wdn_id }}</td>
	  			</tr>
	  			<tr>
	  				<td>Permit No : {{ $wdn->permitno }}</td>
	  				<td>Applicant : {{ $wdn->applicant }} </td>
	  			</tr>
	  			<tr>
	  				<td>Business Address: {{ $wdn->bussiness_address }}</td>
	  				<td>Form1 : {{ $wdn->from1 }} </td>
	  			</tr>
	  			<tr>
	  				<td>Expiration: {{ $wdn->expiration }}</td>
	  				<td>DTI Num : {{ $wdn->dti_num }} </td>
	  			</tr>
	  			<tr>
	  				<td>Sec Num: {{ $wdn->sec_num }}</td>
	  				<td>Or No : {{ $wdn->orno }} </td>
	  			</tr>
	  			<tr>
	  				<td>Date Issued: {{ $wdn->date_issued }}</td>
	  				<td>Amount : {{ $wdn->amount }} </td>
	  			</tr>
	  			<tr>
	  				<td>Date Updated: {{ $wdn->date_updated }}</td>
	  				<td>Remarks : {{ $wdn->remarks }} </td>
	  			</tr>
	  			<tr>
	  				<td>Processor: {{ $wdn->processor }}</td>
	  				<td>Supervising ECE : {{ $wdn->supervising_ece }} </td>
	  			</tr>
	  		</tbody>
	  	</table>
	  	</div>
	  </div>
	</div>
</div>
</div>

@endsection