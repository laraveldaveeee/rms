@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;"> Export Land Mobile</a></li>
<li class="breadcrumb-item active"> Export Land Mobile</li>
</ol>

<h1 class="page-header"> Export Land Mobile <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-ship"></i></span>  Export Land Mobile</h4>
  <div class="form-group">


        <!-- Search Form -->
     <form action="{{ route('landmobile.index') }}" method="GET" class="row g-3 mb-4">
      <div class="col-auto">
          <input type="text" name="callsign_from" value="{{ $callsignFrom }}" class="form-control" placeholder="From Callsign">
      </div>
      <div class="col-auto">
          <input type="text" name="callsign_to" value="{{ $callsignTo }}" class="form-control" placeholder="To Callsign">
      </div>
      <div class="col-auto">
          <button type="submit" class="btn btn-primary">Search</button>
          <a href="{{ route('landmobile.index') }}" class="btn btn-secondary">Reset</a>
      </div>
      <div class="col-auto">
          <a href="{{ route('landmobile.export', ['callsign_from' => $callsignFrom, 'callsign_to' => $callsignTo]) }}" 
             class="btn btn-success">
              Export to Excel
          </a>
      </div>
  </form>

    <!-- Results Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Land ID</th>
                <th>Callsign</th>
                <th>Control No</th>
                <th>Company</th>
                <th>Station</th>
                <th>Status</th>
                <th>Date Issued</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $row)
                <tr>
                    <td>{{ $row->land_id }}</td>
                    <td>{{ $row->callsign }}</td>
                    <td>{{ $row->controlno }}</td>
                    <td>{{ $row->name_of_company }}</td>
                    <td>{{ $row->station }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->date_issued }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div>
        {{ $records->withQueryString()->links() }}
    </div>






  @endsection