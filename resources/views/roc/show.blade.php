@extends ('partials.app')
@section('content')


<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Radio Operator Certificate </a></li>
<li class="breadcrumb-item active">Show Radio Operator Certificate  </li>
</ol>
<h1 class="page-header">Show Radio Operator Certificate  <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-th"></i></span>  Show Radio Operator Certificate</h4>
	  	<div class="form-group">
	  {{-- 		<a href="/mobile-phones/{{ $roc->roccom_id }}/pdf" class="btn btn-primary btn-sm" target="blank">Print Front</a>
	  		<a href="/pdf-back" class="btn btn-warning btn-sm" target="blank">Print Back</a> --}}
	  	</div>
	  <div class="form-group">

	  	<table class="table table-bordered">
	  		<tbody>
	  			<tr>
	  				<td colspan="2">ID : {{ $roc->roccom_id }}</td>
	  			</tr>
	  			<tr>
	  				<td>Reg No : {{ $roc->RegNo }}</td>
	  				<td>Reg No : {{ $roc->TypeClass }}</td>
	  			</tr>
	  			<tr>
	  				<td>Fullname : {{ $roc->fname }} {{ $roc->mname }} {{ $roc->lname }}</td>
	  				<td>Address : {{ $roc->address }}</td>
	  			</tr>
	  			<tr>
	  				<td>Birthdate : {{ $roc->bdate }} </td>
	  				<td>Citizenship : {{ $roc->citizenship }}</td>
	  			</tr>
				<tr>
					<td>Sex : {{ $roc->sex }} </td>
					<td>Height : {{ $roc->height }}</td>
				</tr>
				<tr>
					<td>Weight : {{ $roc->weight }}</td>
					<td>Date Taken : {{ $roc->date_taken }}</td>
				</tr>	
				<tr>
					<td>Exam Place : {{ $roc->examplace }}</td>
					<td>Rating : {{ $roc->rating }}</td>
				</tr>
				<tr>
					<td>Validity : {{ $roc->validity }}</td>
					<td>Recom App : {{ $roc->recom_app }}</td>
				</tr>
				<tr>
					<td>CC No : {{ $roc->cc_no }}</td>
					<td>Or No: {{ $roc->orno }}</td>
				</tr>
				<tr>
					<td>Or Date : {{ $roc->ordate }}</td>
					<td>Amount : {{ $roc->amount }}</td>
				</tr>
				<tr>
					<td>Date Updated : {{ $roc->date_updated }}</td>
					<td>Remarks : {{ $roc->remarks }}</td>
				</tr>
	  		</tbody>
	  	</table>

	  </div>
	</div>
</div>
</div>
 





@endsection