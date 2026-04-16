@extends ('partials.app')
@section('content')

  
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Purchase</a></li>
<li class="breadcrumb-item active">Purchase </li>
</ol>

<h1 class="page-header">Purchase <small></small></h1>


<div class="row">
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-book"></i></span>  Purchase list</h4>

  	<table class="table table-bordered" id="purchase-table">
  		<thead>
        <tr>
          <th>ID</th>
          <th>Permit No</th>
          <th>Applicant</th>
          <th>Address</th>
          <th>Date Issued</th>
          <th>Or No</th>
          <th>Validity</th>
          <th>Options</th>
        </tr>
      </thead>
      <tbody>
       {{--  @foreach ($purchases as $purchase)
        <tr>
          <td>{{ $purchase->purchase_id  }}</td>
          <td>{{ $purchase->permitno   }}</td>
          <td>{{ $purchase->applicant   }}</td>
          <td>{{ $purchase->date_issued   }}</td>
          <td>{{ $purchase->orno   }}</td>
          <td>{{ $purchase->validity    }}</td>
          <td><a href="/purchase/{{ $purchase->purchase_id  }}/view" class="btn btn-primary btn-sm">View</a></td>
        </tr>
        @endforeach --}}
      </tbody>
    </table>
  </div>
</div>
</div>

{{-- <script type="text/javascript">
  new DataTable('#example', {
      order: [[3, 'desc']]
  });
 </script> --}} 


@endsection


@push ('scripts')
<script>
$(document).ready(function () {
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('#purchase-table').DataTable({
    "ordering":'true',
    "order": [0, 'desc'],
      processing: true,
      serverSide: true,
      ajax: '{!! route('purchase.index') !!}',
      columns: [
          { data: 'purchase_id'},
          { data: 'permitno'},  
          {
              data: 'applicant', 
          },  
          { data: 'address'}, 
          
          { data: 'orno'},  
          { data: 'date_issued'},   
          { data: 'validity'},   
          { data: 'action', name: 'action', orderable: false, searchable: false },
      ]
    });
 });

 
</script>

@endpush