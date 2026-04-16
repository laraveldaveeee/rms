@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Duplicate Restricted Land Mobile</a></li>
<li class="breadcrumb-item active">Duplicate Restricted Land Mobile </li>
</ol>

<h1 class="page-header">Duplicate Restricted Land Mobile <small></small></h1>


<div class="row">
 
   <!-- end breadcrumb -->
   <!-- begin page-header -->
   <div class="col-md-3">
  <div class="panel panel-inverse">
<div class="panel-heading">
<div class="panel-heading-btn">
<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-white" data-click="panel-expand"><i class="fa fa-expand"></i></a>
<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-white" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-white" data-click="panel-remove"><i class="fa fa-times"></i></a>
</div>
<h4 class="panel-title">Duplicate Restricted Land Mobile </h4>
</div>

      <div class="table-responsive">
         <div class="panel-body">
        <div class="form-group">
          <a href="/rlms/new-process" class="btn btn-block btn-success ">New Process</a>
          <a href="/rlms/{{ $rlm->rlm_id }}/new2-process" class="btn btn-block btn-primary">Duplicate Process</a>
        </div>
      </div>
    </div>
       <a href="/rlms" class="btn btn-block btn-inverse">Back to lists</a>
   </div>
   </div>

   
   <!-- end breadcrumb -->
   <!-- begin page-header -->
   <div class="col-md-9">
  <div class="panel panel-inverse">
<div class="panel-heading">
<div class="panel-heading-btn">
<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-white" data-click="panel-expand"><i class="fa fa-expand"></i></a>
<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-white" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-white" data-click="panel-remove"><i class="fa fa-times"></i></a>
</div>
<h4 class="panel-title">Duplicate Restricted Land Mobile </h4>
</div>

      <div class="panel-body"> 
  		<div class="form-group">
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l120/pdf" class="btn btn-primary btn-sm" target="blank">L120 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l3110/pdf" class="btn btn-danger btn-sm" target="blank">L3110 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
	  		 
		</div>

<form action="/rlms/{{ $rlm->rlm_id }}/process" method="POST">
	@csrf
	@method('PATCH')
  <div class="row">
  <div class="col-md-12">


  <div class="form-group">
  	<label>License No.</label>
  	<input type="text" name="licenseno" class="form-control" value="{{ $rlm->licenseno }}">
  </div>  


  </div>  
  <div class="col-md-4">
  <div class="form-group">
  	<label>Lastname</label>
  	<input type="text" name="last_name" class="form-control" value="{{ $rlm->last_name }}">
  </div>
  </div>
  <div class="col-md-4">
  <div class="form-group">
  	<label>Firstname</label>
  	<input type="text" name="first_name" class="form-control" value="{{ $rlm->first_name }}">
  </div> 
  </div>
  <div class="col-md-4"> 
  <div class="form-group">
  	<label>M.I</label>
  	<input type="text" name="middle_name" class="form-control" value="{{ $rlm->middle_name }}">
  </div>
  </div>
  <div class="col-md-12">
  <div class="form-group">
  	<label>Birthdate</label>
  	<input type="text" id="datepicker_birthdate" name="birthdate" class="form-control" value="{{ $rlm->birthdate }}">
  </div>
  </div>
  <div class="col-md-12">
  {{-- <div class="form-group">
  	<label>Address</label> 
    <textarea class="form-control" name="address">{{ $rlm->address }}</textarea>
  </div>  --}}

    <div class="form-group">
         <input id="x"  type="hidden" name="address"  value="{!! $rlm->address !!}">
        <trix-editor input="x" placeholder="Body" value=""> </trix-editor>
    </div>

  </div> 

  <div class="col-md-6">
	  <div class="form-group">
	  	<label>Height</label>
	  	<input type="text" name="height" class="form-control" value="{{ $rlm->height }}">
	  </div>
  </div>
  <div class="col-md-6">
  <div class="form-group">
  	<label>Weight</label>
  	<input type="text" name="weight" class="form-control" value="{{ $rlm->weight }}">
  </div>
  </div> 
  <div class="col-md-6">
  <div class="form-group">
  	<label>Sex</label>
  	<input type="text" name="sex" class="form-control" value="{{ $rlm->sex }}">
  </div>
  </div> 
  <div class="col-md-6">
  <div class="form-group">
  	<label>Citizenship</label>
  {{-- 	<input type="text" name="citizenship" class="form-control" value="{{ $rlm->citizenship }}"> --}}
  	<select class="form-control" name="citizenship">
  		<option selected="" value="Select Citizenship" disabled="">Select Citizenship</option>
  		
  			<option value="FIL "  {{ $rlm->citizenship == 'FIL' ? 'selected' : '' }} > FIL</option>
  			<option value="GER "  {{ $rlm->citizenship == 'GER' ? 'selected' : '' }}> GER</option>
  			<option value="Belgian " {{ $rlm->citizenship == 'Belgian' ? 'selected' : '' }}>Belgian </option>
  			<option value=" LEBANESE" {{ $rlm->citizenship == 'LEBANESE' ? 'selected' : '' }}>LEBANESE </option>
  			<option value="Papuan " {{ $rlm->citizenship == 'Papuan' ? 'selected' : '' }}>Papuan </option>
  			<option value="PAKISTAN " {{ $rlm->citizenship == 'PAKISTAN' ? 'selected' : '' }}>PAKISTAN </option>
  			<option value="SWISS " {{ $rlm->citizenship == 'SWISS' ? 'selected' : '' }}>SWISS </option>
  			<option value="KOREAN " {{ $rlm->citizenship == 'KOREAN' ? 'selected' : '' }}>KOREAN </option>
  			<option value="US " {{ $rlm->citizenship == 'US' ? 'selected' : '' }}>US </option>
  			<option value="P. N. Guinean " {{ $rlm->citizenship == 'P. N. Guinean ' ? 'selected' : '' }}>P. N. Guinean </option>
  			<option value="SOUTH AFRICAN" {{ $rlm->citizenship == 'SOUTH AFRICAN' ? 'selected' : '' }}>SOUTH AFRICAN</option>
  			<option value="INDIAN" {{ $rlm->citizenship == 'INDIAN' ? 'selected' : '' }}>INDIAN</option>
  			<option value="Japanese" {{ $rlm->citizenship == 'Japanese' ? 'selected' : '' }}>Japanese</option>
  			<option value="American" {{ $rlm->citizenship == 'American' ? 'selected' : '' }}>American</option>
  			<option value="irish" {{ $rlm->citizenship == 'irish' ? 'selected' : '' }}>irish</option>
  			<option value="British" {{ $rlm->citizenship == 'British' ? 'selected' : '' }}>British</option>
  			<option value="Hungarian" {{ $rlm->citizenship == 'Hungarian' ? 'selected' : '' }}>Hungarian</option>
  			<option value="TWN" {{ $rlm->citizenship == 'TWN' ? 'selected' : '' }}>TWN</option>
  			<option value="Republic of China" {{ $rlm->citizenship == 'Republic of China' ? 'selected' : '' }}>Republic of China</option>
  			<option value="Taiwanese" {{ $rlm->citizenship == 'Taiwanese' ? 'selected' : '' }}>Taiwanese</option>
  			<option value="Chinese" {{ $rlm->citizenship == 'Chinese' ? 'selected' : '' }}>Chinese</option>
  			<option value="Indonesian" {{ $rlm->citizenship == 'Indonesian' ? 'selected' : '' }}>Indonesian</option>
  			<option value="S.Korean" {{ $rlm->citizenship == 'S.Korean' ? 'selected' : '' }}>S.Korean</option>
  			<option value="P.N. Guinean" {{ $rlm->citizenship == 'P.N. Guinean' ? 'selected' : '' }}>P.N. Guinean</option>
  			<option value="German" {{ $rlm->citizenship == 'German' ? 'selected' : '' }}>German</option>
  			<option value="New Guinean" {{ $rlm->citizenship == 'New Guinean' ? 'selected' : '' }}>New Guinean</option>
  			<option value="AUS" {{ $rlm->citizenship == 'AUS' ? 'selected' : '' }}>AUS</option>
  			<option value="Fil-Am" {{ $rlm->citizenship == 'Fil-Am' ? 'selected' : '' }}>Fil-Am</option>
  			<option value="Canadian" {{ $rlm->citizenship == 'Canadian' ? 'selected' : '' }}>Canadian</option>
  			<option value="LIBYAN" {{ $rlm->citizenship == 'LIBYAN' ? 'selected' : '' }}>LIBYAN</option>
  			<option value="Thai" {{ $rlm->citizenship == 'Thai' ? 'selected' : '' }}>Thai</option>
  			<option value="SINGAPOREAN" {{ $rlm->citizenship == 'SINGAPOREAN' ? 'selected' : '' }}>SINGAPOREAN</option>
  			<option value="Sri Lankan" {{ $rlm->citizenship == 'Sri Lankan' ? 'selected' : '' }}>Sri Lankan</option>
  			<option value="Malaysian" {{ $rlm->citizenship == 'Malaysian' ? 'selected' : '' }}>Malaysian</option>
  			<option value="Sudan" {{ $rlm->citizenship == 'Sudan' ? 'selected' : '' }}>Sudan</option>
  			<option value="Dutch" {{ $rlm->citizenship == 'Dutch' ? 'selected' : '' }}>Dutch</option>
  			<option value="Saudian" {{ $rlm->citizenship == 'Saudian' ? 'selected' : '' }}>Saudian</option>
  		
  	</select>
  </div>
  </div>
 <div class="col-md-4">
  <div class="form-group">
  	<label>Date of Seminar</label>
  	<input type="text" id="datepicker_date_of_seminar" name="date_of_seminar" class="form-control" value="{{ $rlm->date_of_seminar }}">
  </div>
  </div>
	<div class="col-md-4">
	<div class="form-group">
		<label>Place of Seminar</label>
		<input type="text" name="place_of_seminar" class="form-control" value="{{ $rlm->place_of_seminar }}">
	</div>	
	</div>	
	<div class="col-md-4">
	<div class="form-group">
		<label>Company Name</label>
		<input type="text" name="company_name" class="form-control"  value="{{ $rlm->company_name }}">
	</div>
	</div>
	<div class="col-md-6">
	<div class="form-group">
		<label>Date Issued</label>
		<input type="" name="date_issued" id="datepicker_date_issued" class="form-control" value="{{ Carbon\Carbon::parse($rlm->date_issued)->toFormattedDateString() }}">
	</div>
	</div>
	<div class="col-md-6">
	<div class="form-group">
		<label>Expiration Date</label>
		<input type="text" id="datepicker_date_expired" name="date_expired" class="form-control" value="{{ Carbon\Carbon::parse($rlm->date_expired)->toFormattedDateString() }}">
	</div>
	</div>
	<div class="col-md-12">
	<div class="form-group">
		<label>Remarks</label>
		{{-- <input type="text" name="remarks" class="form-control" value="{{ $rlm->remarks }}"> --}} 
		<select class="form-control" name="remarks">
  		<option selected="" value="Select Remarks" disabled="">Select Remarks</option>
  		
  			<option value="NEW" {{ $rlm->remarks == 'NEW' ? 'selected' : '' }}>NEW</option>
  			<option value="REN" {{ $rlm->remarks == 'REN' ? 'selected' : '' }}>REN</option>
  			<option value="MOD" {{ $rlm->remarks == 'MOD' ? 'selected' : '' }}>MOD</option>
  			<option value="DUP" {{ $rlm->remarks == 'DUP' ? 'selected' : '' }}>DUP</option>
  			<option value="REN/MOD" {{ $rlm->remarks == 'REN/MOD' ? 'selected' : '' }}>REN/MOD</option>
  			<option value="REN/DUP" {{ $rlm->remarks == 'REN/DUP' ? 'selected' : '' }}>REN/DUP</option>
  			<option value="MOD/DUP" {{ $rlm->remarks == 'MOD/DUP' ? 'selected' : '' }}>MOD/DUP</option>
  			<option value="REN/MOD/DUP" {{ $rlm->remarks == 'REN/MOD/DUP' ? 'selected' : '' }}>REN/MOD/DUP</option>
  		
  	</select>
	</div>
	</div>
	<div class="col-md-4">
	<div class="form-group">
		<label>Or Number</label>
		<input type="text" name="or_number" class="form-control" value="{{ $rlm->or_number }}">
	</div>
	</div>

	<div class="col-md-4">
	<div class="form-group">
		<label>Or Date</label>
		<input   type="text" id="datepicker_ordate"  name="or_date" class="form-control" value="{{ Carbon\Carbon::parse($rlm->or_date)->toFormattedDateString() }}">
	</div>
	</div>
	<div class="col-md-4">
	<div class="form-group">
		<label>Amount</label>
		<input type="text" name="amount" class="form-control" value="{{ $rlm->amount }}">
	</div>
	</div>
	<div class="col-md-12">
	<div class="form-group">
		<label>Processor</label>
		<input type="text" name="processor" class="form-control" value="{{ auth()->user()->name }}" >
	</div>
	</div>

	<div class="col-md-12">
	<div class="form-group">
		<button type="submit" class="btn btn-primary btn-sm">Submit</button>
	</div>
	</div>
</form>


</div>
</div>
</div>
</div> 

	<script>
	    
		$( "#datepicker_ordate" ).datepicker();
		$( "#datepicker_date_expired" ).datepicker();
		$( "#datepicker_date_issued" ).datepicker();
		$( "#datepicker_date_of_seminar" ).datepicker();
		$( "#datepicker_birthdate" ).datepicker();
		 
	</script> 

@endsection

@push ('scripts')


 <link href="{{ asset('css/trix.css') }}" rel="stylesheet"> 
    <script src="{{ asset('js/trix.js') }}"></script>
@endpush