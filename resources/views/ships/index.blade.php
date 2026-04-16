@extends ('partials.app')
@section('content')


<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;"> Ship</a></li>
<li class="breadcrumb-item active"> Ship</li>
</ol>

<h1 class="page-header"> Ship <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-ship"></i></span>  Ship</h4>
  <div class="form-group">
  	<table class="table table-bordered" id="ship-table">
  		<thead>
  			<tr>
  				<th>Ship ID</th>
  				<th>License No</th>
  				<th>CallSign</th>
  				<th>Owner</th>
          <th>Name of Ship</th>
          <th>MMSI 001</th>
          <th>MMSI 002</th>
  				<th>Or No</th>
  				<th>Or Date</th>
  				<th>Valid Until</th>
  				<th>Options</th>
  			</tr>
  		</thead>
  		<tbody>
  			{{-- @foreach ($ships as $ship)
  			<tr>
  				<td>{{ $ship->shipid }}</td>
  				<td>{{ $ship->licenseno }}</td>
  				<td>{{ $ship->callsign }}</td>
  				<td>{{ $ship->owner }}</td>
  				<td>{{ $ship->orno }}</td>
  				<td>{{ $ship->dateofpayment }}</td>
  				<td>{{ $ship->valid_until }}</td>	
  				<td><a href="/ships/{{ $ship->shipid }}/view" class="btn btn-primary btn-xs">View</a>

              <a href="/ships/{{ $ship->shipid }}/process" class="btn btn-primary btn-xs">Process</a>
          </td>
  			</tr>
  			@endforeach --}}
  		</tbody>
  		
  	</table>
  </div>
</div>

 

@endsection


@push ('scripts')
<script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('#ship-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('ships.index') !!}',
      columns: [
          { data: 'shipid'},
          { data: 'licenseno'},  
          {
              data: 'callsign', // can be null but also one of your data field i.e. 'abs_hari'
              //render: myCustomRenderFunction
          },  
          { data: 'owner'}, 
          { data: 'shipname'}, 
          { data: 'mmsi_01'}, 
          { data: 'mmsi_02'}, 
          { data: 'orno'}, 
          
          { data: 'dateofpayment'},  
          { data: 'valid_until'},  
          { data: 'action', name: 'action', orderable: false, searchable: false },
      ]
    });
 });

// define a render function
function myCustomRenderFunction(data, type, row, meta) {
    if(type === 'display') {
        return row['first_name'] + " " + row['last_name'] // this is used to display in the table
    } else { 
        return data; // original data of the cell from your source. this is used for functionalities other than display (like sorting, odering)
    }
}


</script>

@endpush