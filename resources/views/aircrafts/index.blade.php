@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Aircraft</a></li>
<li class="breadcrumb-item active">Aircraft </li>
</ol>

<h1 class="page-header">Aircraft<small></small></h1>


<div class="row">
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-plane"></i></span>   Aircraft</h4>

  	<table class="table table-bordered" id="aircraft-table">
  		<thead>
  			<tr>
		  		<th>ID</th>
		  		<th>Licensed No</th> 
          <th>Mark of Aircraft</th> 
          <th>CallSign</th> 
		  		<th>Type of Aircraft</th> 
          <th>Company Owner</th> 
		  		<th>Or Date</th>
		  		<th>Or No</th>
		  		<th>Expiration</th>
		  		<th>Options</th>
  			</tr>
  		</thead>
  		{{-- <tbody>
        @foreach ($aircrafts as $aircraft)
        <tr>
          <td>{{ $aircraft->aircraft_id }}</td>
          <td>{{ $aircraft->LicNo }}</td>
          <td>{{ $aircraft->MarkOfAircraft }}</td>
          <td>{{ $aircraft->callsign }}</td>
          <td>{{ $aircraft->TypeOfAircraft }}</td>
          <td>{{ $aircraft->CompanyOwner }}</td>
          <td>{{ $aircraft->ordate }}</td>
          <td>{{ $aircraft->orno }}</td>
          <td>{{ $aircraft->expiration }}</td>
          <td><a href="/aircraft/{{ $aircraft->aircraft_id }}/show" class="btn btn-primary btn-sm">View</a></td>
        </tr>
        @endforeach
      </tbody> --}}
    </table>
  </div>
</div>
</div>
</div>

      
{{-- <script type="text/javascript">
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

  $('#aircraft-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('aircraft.index') !!}',
      columns: [
          { data: 'aircraft_id'},
          { data: 'LicNo'},  
          {
              data: 'MarkOfAircraft', // can be null but also one of your data field i.e. 'abs_hari'
              //render: myCustomRenderFunction
          },  
          { data: 'callsign'}, 
          { data: 'TypeOfAircraft'}, 
          { data: 'CompanyOwner'}, 
          
          
          { data: 'ordate'},   
          { data: 'orno'},  
          { data: 'expiration'},  
          { data: 'action', name: 'action', orderable: false, searchable: false },
      ]
    });
 });

 
</script>

@endpush