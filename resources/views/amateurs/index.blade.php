@extends ('partials.app')
@section('content')


<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Amateur</a></li>
<li class="breadcrumb-item active">Amateur </li>
</ol>

<h1 class="page-header">Amateur <small></small></h1>


<div class="row">
 <div class="col-md-12">

  <div class="panel p-20">
    <h4 class="form-header">
        <span class="icon text-primary"><i class="fa fa-search"></i></span> Search CallSign
    </h4>

    <form id="search-form" class="form-inline">
        <div class="form-row align-items-end col-md-12">
            <div class="form-group mb-2 col-md-12">
                <label for="callsign" class="sr-only">Search CallSign</label>
                <input type="text" class="form-control w-100" id="callsign" name="callsign" placeholder="Search  CallSign">
            </div>

            <div class="form-group mb-2 col-md-auto">
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="button" class="btn btn-secondary ml-1" id="reset-search">Reset</button>
            </div>
        </div>
    </form>
</div>
</div>
   <div class="col-md-12">


             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file"></i></span>  Amateur</h4>
    <table class="table table-bordered" id="amateur-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Class</th> 
          <th>CallSign</th>
          <th>Control No</th>
          <th>Lastname</th> 
                <th>Firstname</th> 
                <th>Middlname</th> 
          <th>Or Date</th>
          <th>Or No</th>
          <th>Expiration</th>
          <th>Options</th>
        </tr>
      </thead>
      <tbody> 

      
 
</table>
@endsection



@push ('scripts')
{{-- <script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('#amateur-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('amateur.index') !!}',
      columns: [
          { data: 'amateur_id'},
          { data: 'class'},  
          { data: 'callsign'},  
          { data: 'controlno'},  
          {
              data: 'last_name', // can be null but also one of your data field i.e. 'abs_hari'
              //render: myCustomRenderFunction
          },  
          { data: 'first_name'}, 
          { data: 'middle_name'}, 
          
          { data: 'or_date'},  
          { data: 'or_number'}, 
          { data: 'expiration'},  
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


</script> --}}


<script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  let table = $('#amateur-table').DataTable({
    processing: true,
    serverSide: true,
    ordering: true,
    order: [[0, 'desc']],
    ajax: {
      url: '{!! route('amateur.index') !!}',
      data: function (d) {
        d.callsign = $('#callsign').val(); // <-- send callsign to controller
      }
    },
    columns: [
      { data: 'amateur_id' },
      { data: 'class' },
      { data: 'callsign' },
      { data: 'controlno' },
      { data: 'last_name' },
      { data: 'first_name' },
      { data: 'middle_name' },
      { data: 'or_date' },
      { data: 'or_number' },
      { data: 'expiration' },
      { data: 'action', orderable: false, searchable: false },
    ]
  });

  // 🔍 Submit the CallSign search
  $('#search-form').on('submit', function (e) {
    e.preventDefault();
    table.draw();
  });

  // 🔄 Reset button
  $('#reset-search').on('click', function () {
    $('#callsign').val('');
    table.draw();
  });
});
</script>


@endpush