@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Radio Operator Certificate </a></li>
<li class="breadcrumb-item active">Radio Operator Certificate  </li>
</ol>
<h1 class="page-header">Radio Operator Certificate  <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-book"></i></span> Radio Operator Certificate</h4>
         <div class="form-group">
  	<table class="table table-bordered" id="roc-table">
  		<thead>
  			<tr>
		  		<th>ID</th>
		  		<th>Reg. No</th> 
		  		<th>Type Class</th>
          <th>Lastname</th>
		  		<th>Firstname</th>
          <th>Middlename</th>
		  		<th>Or No</th>
		  		<th>Or Date</th>
		  		<th>Validity</th>
		  		<th>Options</th>
  			</tr>
  		</thead>
  	{{-- 	<tbody>
  			@foreach ($rocs as $roc)
  			<tr>
  				<td>{{ $roc->roccom_id }}</td>
  				<td>{{ $roc->RegNo }}</td>
  				<td>{{ $roc->TypeClass }}</td>
  				<td>{{ $roc->fname }} {{ $roc->mname }} {{ $roc->lname }}</td>
  				<td>{{ $roc->orno }}</td>
  				<td>{{ $roc->ordate }}</td>
  				<td>{{ $roc->validity }}</td>
  				<td><a href="/roc/{{ $roc->roccom_id }}/view" class="btn btn-primary btn-sm">View</a></td>
  			</tr>
  			@endforeach
  		</tbody> --}}
  	</table>

	</div>
  </div>
</div>
</div> 

@push ('scripts')
<script>
  $(document).ready(function () {
    $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    $('#roc-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('roc.index') !!}',
      columns: [
          { data: 'roccom_id'},
          { data: 'RegNo'},  
          { data: 'TypeClass'},  
          { data: 'lname',},  
          { data: 'fname'}, 
          { data: 'mname'}, 
          { data: 'orno'},  
          { data: 'ordate'},  
          { data: 'validity'},  
          { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
  }); 
</script>
@endpush
@endsection 


