@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Show Process Purchase</a></li>
<li class="breadcrumb-item active">Show Process Purchase </li>
</ol>

<h1 class="page-header">Show Process Purchase <small></small></h1>


<div class="row">
 
   <!-- end breadcrumb -->
   <!-- begin page-header -->
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-book"></i></span>  Show Purchase</h4>
	  		<table class="table table-bordered">
	  			<tbody>
	  				<tr>
	  					<td colspan="2">ID : {{ $purchase->purchase_id }}</td>
	  				</tr>
	  				<tr>
	  					<td>Permit No : {{ $purchase->permitno }}</td>
	  					<td>Applicant : {{ $purchase->applicant }}</td>
	  				</tr>
	  				<tr>
	  					<td>Address : {{ $purchase->address }}</td>
	  					<td>Type of Approval : {{ $purchase->type_approval }}</td>
	  				</tr>
	  				<tr>
	  					<td>Units : {{ $purchase->units }}</td>
	  					<td>Freq. Proposed : {{ $purchase->freq_proposed }}</td>
	  				</tr>
	  				<tr>
	  					<td>Existing Freq. : {{ $purchase->existing_freq }}</td>
	  					<td>Freq. Range : {{ $purchase->freq_range }}</td>
	  				</tr>
	  				<tr>
	  					<td>Service Area. : {{ $purchase->service_area }}</td>
	  					<td>Or No. : {{ $purchase->orno }}</td>
	  				</tr>
	  				<tr>
	  					<td>Date Issued. : {{ $purchase->date_issued }}</td>
	  					<td>Amount. : {{ $purchase->amount }}</td>
	  				</tr>
	  				<tr>
	  					<td>Validity : {{ $purchase->validity }}</td>
	  					<td>Rated Power : {{ $purchase->rated_power }}</td>
	  				</tr>
	  				<tr>
	  					<td>Add Station : {{ $purchase->add_station }}</td>
	  					<td>Add Eqpt : {{ $purchase->add_eqpt }}</td>
	  				</tr>
	  				<tr>
	  					<td>Change Eqpt : {{ $purchase->change_eqpt }}</td>
	  					<td>Processor : {{ $purchase->processor }}</td>
	  				</tr>
	  				<tr>
	  					<td>Date Updated : {{ $purchase->date_updated }}</td>
	  					<td>New Station : {{ $purchase->new_station }}</td>
	  				</tr>
	  			</tbody>
	  		</table>

	  	</div>
	  </div>
	</div>
</div>
</div>


@endsection