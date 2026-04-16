@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;"> Mobile Phone</a></li>
<li class="breadcrumb-item active"> Mobile Phone </li>
</ol>

<h1 class="page-header"> Mobile Phone <small></small></h1>


<div class="row">
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-th-list"></i></span>  Mobile Phone</h4>
          
  	<table class="table table-bordered" id="mobilePhone-table">
  		<thead>
  			<tr>
  				<th>Mobile ID</th>
  				<th>Permit Type</th> 
  				<th>Permit No</th>
  				<th>Applicant Company</th> 
          <th>Address</th> 
          <th>Province</th> 
          <th>Owner</th> 
  				<th>OR No</th>
  				<th>OR Date</th>
  				<th>Options</th>
  			</tr>
  		</thead>
  		{{-- <tbody>
  			@foreach ($mobilePhones as $mobilePhone)
  			<tr>
  				<td>{{ $mobilePhone->mobile_id }}</td>
  				<td>{{ $mobilePhone->permit_type }}</td> 
  				<td>{{ $mobilePhone->permitno }}</td>
  				<td>{{ $mobilePhone->applicant_company }}</td> 
  				<td>{{ $mobilePhone->orno }}</td> 
  				<td>{{ $mobilePhone->ordate }}</td> 
  				<td><a href="/mobile-phones/{{ $mobilePhone->mobile_id }}/view" class="btn btn-primary btn-sm">View</td> 
  			</tr>
  			@endforeach
  		</tbody> --}}
  	</table>
  </div>
</div>
</div>

{{--  
 <script type="text/javascript">
new DataTable('#example', {
    order: [[3, 'desc']]
});
 </script>



 --}}



@endsection


@push ('scripts')
<script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('#mobilePhone-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('mobile-phones.index') !!}',
      columns: [
          { data: 'mobile_id'},
          { data: 'permit_type'},  
          {
              data: 'permitno', // can be null but also one of your data field i.e. 'abs_hari'
              //render: myCustomRenderFunction
          },  
          { data: 'applicant_company'}, 
          { data: 'business_address'}, 
          { data: 'province'}, 
          { data: 'owner'}, 
          
          { data: 'orno'},  
          { data: 'ordate'},   
          { data: 'action', name: 'action', orderable: false, searchable: false },
      ]
    });
 });

 
</script>

@endpush