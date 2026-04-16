@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">WDN lists</a></li>
<li class="breadcrumb-item active">WDN lists </li>
</ol>

<h1 class="page-header">WDN lists <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file-text"></i></span>  WDN list</h4>

  	<table class="table table-bordered" id="wdn-table">
  		<thead>
  			<tr>
  				<th>ID</th>
  				<th>Permit No</th>
  				<th>Applicant</th>
  				<th>Date Issued</th>
  				<th>Or No</th>
  				<th>Expiration</th>
  				<th>Options</th>
  			</tr>
  		</thead>
  		<tbody>
  		{{-- 	@foreach ($wdns as $wdn)
  			<tr>
  				<td>{{ $wdn->wdn_id }}</td>
  				<td>{{ $wdn->permitno }}</td>
  				<td>{{ $wdn->applicant }}</td>
  				<td>{{ $wdn->date_issued }}</td>
  				<td>{{ $wdn->orno }}</td>
  				<td>{{ $wdn->expiration }}</td>
  				<td><a href="/wdn/{{ $wdn->wdn_id }}/view" class="btn btn-primary btn-sm">View</a></td>
  			</tr>
  			@endforeach --}}
  		</tbody>
  	</table>
  </div>
</div>
</div>



<script type="text/javascript">
	new DataTable('#example', {
	    order: [[3, 'desc']]
	});
 </script>
 

@endsection



@push ('scripts')
<script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('#wdn-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('wdn.index') !!}',
      columns: [
          { data: 'wdn_id'},
          { data: 'permitno'},  
          {
              data: 'applicant', // can be null but also one of your data field i.e. 'abs_hari'
              //render: myCustomRenderFunction
          },  
          { data: 'date_issued'}, 
          { data: 'orno'},  
          { data: 'expiration'},  
          { data: 'action', name: 'action', orderable: false, searchable: false },
      ]
    });
 });

 

</script>

@endpush