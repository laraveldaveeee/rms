@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Restricted Land Mobile</a></li>
<li class="breadcrumb-item active">New Restricted Land Mobile </li>
</ol>

<h1 class="page-header">New Restricted Land Mobile <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file-text-o"></i></span>  Create RLM</h4>
  	{{-- 	<div class="form-group">
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l120/pdf" class="btn btn-primary btn-sm" target="blank">L120 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l3110/pdf" class="btn btn-danger btn-sm" target="blank">L3110 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
	  		 
		</div> --}}

<form action="/rlms" method="POST">
	@csrf
  <div class="row">
  <div class="col-md-12">


  <div class="form-group {{ $errors->has('licenseno') ? 'has-error' : '' }}">
  	<label>License No.</label>
  	<input type="text" name="licenseno" class="form-control" value="{{ old('licenseno', 'RLMP-CC-00000-24') }}">
          @if ($errors->has('licenseno'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('licenseno') }}</strong>
	          </span>
          @endif
  </div>  


  </div>  
  <div class="col-md-4">
  <div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
  	<label>Lastname</label>
  	<input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
	  @if ($errors->has('last_name'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('last_name') }}</strong>
	      </span>
	  @endif
  </div>
  </div>
  <div class="col-md-4">
 <div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
  	<label>Firstname</label>
  	<input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}">
	  @if ($errors->has('first_name'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('first_name') }}</strong>
	      </span>
	  @endif
  </div> 
  </div>
  <div class="col-md-4"> 
  <div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
  	<label>M.I</label>
  	<input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
  	 @if ($errors->has('middle_name'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('middle_name') }}</strong>
	      </span>
	  @endif
  </div>
  </div>
  <div class="col-md-12">
  <div class="form-group {{ $errors->has('birthdate') ? 'has-error' : '' }}">
  	<label>Birthdate</label>
  	<input type="text" id="datepicker_birthdate" name="birthdate" class="form-control" value="{{ old('birthdate') }}">
  	@if ($errors->has('birthdate'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('birthdate') }}</strong>
	      </span>
	  @endif
  </div>
  </div>
  <div class="col-md-12">
  {{-- <div class="form-group">
  	<label>Address</label> 
    <textarea class="form-control" name="address">{{ $rlm->address }}</textarea>
  </div>  --}}

    <div class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">
    	<label>Address</label>
         <input id="x"  type="hidden" name="address"  value="{{ old('address') }}">
        <trix-editor input="x" placeholder="Address" value="{{ old('address') }}"> </trix-editor>
        @if ($errors->has('address'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('address') }}</strong>
	      </span>
	  @endif
    </div>

  </div>  

  <div class="col-md-6">
	  <div class="form-group">
	  	<label>Height</label>
	  	<input type="text" name="height" class="form-control" value="{{ old('height') }}">
	  </div>
  </div>
  <div class="col-md-6">
  <div class="form-group">
  	<label>Weight</label>
  	<input type="text" name="weight" class="form-control" value="{{ old('weight') }}">
  </div>
  </div> 
  <div class="col-md-6">
  <div class="form-group {{ $errors->has('sex') ? 'has-error' : '' }}">
  	<label>Sex</label>
  	<select class="form-control" name="sex" >
  		<option value="" selected disabled>Select Sex</option>
  		<option {{ old('sex') == 'Male' ? "selected" : "" }} value="Male">Male</option>
  		<option {{ old('sex') == 'Female' ? "selected" : "" }} value="Female">Female</option>
  		
  	</select>
  	@if ($errors->has('sex'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('sex') }}</strong>
	      </span>
	  @endif
  </div>
  </div> 
  <div class="col-md-6">
  <div class="form-group {{ $errors->has('citizenship') ? 'has-error' : '' }}">
  	<label>Citizenship</label>
  {{-- 	<input type="text" name="citizenship" class="form-control" value="{{ $rlm->citizenship }}"> --}}
  	<select class="form-control" name="citizenship" value="{{ old('sex') }}">
  		<option selected="" value="Select Citizenship" disabled="">Select Citizenship</option>
  		
  			<option {{ old('citizenship') == 'FIL' ? "selected" : "" }} value="FIL "  > FIL</option>
  			<option {{ old('citizenship') == 'GER' ? "selected" : "" }} value="GER " > GER</option>
  			<option {{ old('citizenship') == 'Belgian' ? "selected" : "" }} value="Belgian ">Belgian </option>
  			<option {{ old('citizenship') == 'LEBANESE' ? "selected" : "" }} value=" LEBANESE" >LEBANESE </option>
  			<option {{ old('citizenship') == 'Papuan' ? "selected" : "" }} value="Papuan " >Papuan </option>
  			<option {{ old('citizenship') == 'PAKISTAN' ? "selected" : "" }} value="PAKISTAN " >PAKISTAN </option>
  			<option {{ old('citizenship') == 'SWISS' ? "selected" : "" }} value="SWISS " >SWISS </option>
  			<option {{ old('citizenship') == 'KOREAN' ? "selected" : "" }} value="KOREAN ">KOREAN </option>
  			<option {{ old('citizenship') == 'US' ? "selected" : "" }} value="US " >US </option>
  			<option {{ old('citizenship') == 'P. N. Guinean ' ? "selected" : "" }} value="P. N. Guinean " >P. N. Guinean </option>
  			<option {{ old('citizenship') == 'SOUTH AFRICAN' ? "selected" : "" }} value="SOUTH AFRICAN" >SOUTH AFRICAN</option>
  			<option {{ old('citizenship') == 'INDIAN' ? "selected" : "" }} value="INDIAN">INDIAN</option>
  			<option {{ old('citizenship') == 'Japanese' ? "selected" : "" }} value="Japanese" >Japanese</option>
  			<option {{ old('citizenship') == 'American' ? "selected" : "" }} value="American">American</option>
  			<option {{ old('citizenship') == 'irish' ? "selected" : "" }} value="irish">irish</option>
  			<option {{ old('citizenship') == 'British' ? "selected" : "" }} value="British" >British</option>
  			<option {{ old('citizenship') == 'Hungarian' ? "selected" : "" }} value="Hungarian">Hungarian</option>
  			<option {{ old('citizenship') == 'TWN' ? "selected" : "" }} value="TWN" >TWN</option>
  			<option {{ old('citizenship') == 'Republic of China' ? "selected" : "" }} value="Republic of China">Republic of China</option>
  			<option {{ old('citizenship') == 'Taiwanese' ? "selected" : "" }} value="Taiwanese">Taiwanese</option>
  			<option {{ old('citizenship') == 'Chinese' ? "selected" : "" }} value="Chinese" >Chinese</option>
  			<option {{ old('citizenship') == 'Indonesian' ? "selected" : "" }} value="Indonesian">Indonesian</option>
  			<option {{ old('citizenship') == 'S.Korean' ? "selected" : "" }} value="S.Korean" >S.Korean</option>
  			<option {{ old('citizenship') == 'P.N. Guinean' ? "selected" : "" }} value="P.N. Guinean">P.N. Guinean</option>
  			<option {{ old('citizenship') == 'German' ? "selected" : "" }} value="German">German</option>
  			<option {{ old('citizenship') == 'New Guinean' ? "selected" : "" }} value="New Guinean" >New Guinean</option>
  			<option {{ old('citizenship') == 'AUS' ? "selected" : "" }} value="AUS">AUS</option>
  			<option {{ old('citizenship') == 'Fil-Am' ? "selected" : "" }} value="Fil-Am">Fil-Am</option>
  			<option {{ old('citizenship') == 'Canadian' ? "selected" : "" }} value="Canadian">Canadian</option>
  			<option {{ old('citizenship') == 'LIBYAN' ? "selected" : "" }} value="LIBYAN">LIBYAN</option>
  			<option {{ old('citizenship') == 'Thai' ? "selected" : "" }} value="Thai" >Thai</option>
  			<option {{ old('citizenship') == 'SINGAPOREAN' ? "selected" : "" }} value="SINGAPOREAN">SINGAPOREAN</option>
  			<option {{ old('citizenship') == 'Sri Lankan' ? "selected" : "" }} value="Sri Lankan">Sri Lankan</option>
  			<option {{ old('citizenship') == 'Malaysian' ? "selected" : "" }} value="Malaysian">Malaysian</option>
  			<option {{ old('citizenship') == 'Sudan' ? "selected" : "" }} value="Sudan">Sudan</option>
  			<option {{ old('citizenship') == 'Dutch' ? "selected" : "" }} value="Dutch" >Dutch</option>
  			<option {{ old('citizenship') == 'Saudian' ? "selected" : "" }} value="Saudian">Saudian</option>
  		
  	</select>
  	@if ($errors->has('citizenship'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('citizenship') }}</strong>
	      </span>
	  @endif
  </div>
  </div>
 <div class="col-md-4">
  <div class="form-group">
  	<label>Date of Seminar</label>
  	<input type="text" id="datepicker_date_of_seminar" name="date_of_seminar" class="form-control" value="{{ old('date_of_seminar') }}">
  </div>
  </div>
	<div class="col-md-4">
	<div class="form-group">
		<label>Place of Seminar</label>
		<input type="text" name="place_of_seminar" class="form-control" value="{{ old('place_of_seminar') }}">
	</div>	
	</div>	
	<div class="col-md-4">
	<div class="form-group">
		<label>Company Name</label>
		<input type="text" name="company_name" class="form-control"  value="{{ old('company_name') }}">
	</div>
	</div>
	<div class="col-md-6">
	<div class="form-group {{ $errors->has('date_issued') ? 'has-error' : '' }}">
		<label>Date Issued</label>
		<input type="" name="date_issued" id="datepicker_date_issued" class="form-control" value="{{ old('date_issued') }}">
		@if ($errors->has('date_issued'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('date_issued') }}</strong>
	      </span>
	  @endif
	</div>
	</div>
	<div class="col-md-6">
	<div class="form-group {{ $errors->has('date_expired') ? 'has-error' : '' }}">
		<label>Expiration Date</label>
		<input type="text" id="datepicker_date_expired" name="date_expired" class="form-control" value="{{ old('date_expired') }}">
		@if ($errors->has('date_expired'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('date_expired') }}</strong>
	      </span>
	  @endif
	</div>
	</div>
	<div class="col-md-12">
	<div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
		<label>Remarks</label>
		{{-- <input type="text" name="remarks" class="form-control" value="{{ $rlm->remarks }}"> --}} 
		<select class="form-control" name="remarks"  >
  		<option selected="" value="Select Remarks" disabled="">Select Remarks</option>
  		
  			<option {{ old('remarks') == 'NEW' ? "selected" : "" }} value="NEW" >NEW</option>
  			<option {{ old('remarks') == 'REN' ? "selected" : "" }} value="REN" >REN</option>
  			<option {{ old('remarks') == 'MOD' ? "selected" : "" }} value="MOD" >MOD</option>
  			<option {{ old('remarks') == 'DUP' ? "selected" : "" }} value="DUP" >DUP</option>
  			<option {{ old('remarks') == 'REN/MOD' ? "selected" : "" }} value="REN/MOD">REN/MOD</option>
  			<option {{ old('remarks') == 'REN/DUP' ? "selected" : "" }} value="REN/DUP">REN/DUP</option>
  			<option {{ old('remarks') == 'MOD/DUP' ? "selected" : "" }} value="MOD/DUP" >MOD/DUP</option>
  			<option {{ old('remarks') == 'REN/MOD/DUP' ? "selected" : "" }} value="REN/MOD/DUP" >REN/MOD/DUP</option>
  		
  	</select>
  	@if ($errors->has('remarks'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('remarks') }}</strong>
	      </span>
	  @endif
	</div>
	</div>
	<div class="col-md-4">
	<div class="form-group {{ $errors->has('or_number') ? 'has-error' : '' }}">
		<label>Or Number</label>
		<input type="text" name="or_number" class="form-control" value="{{ old('or_number') }}" >
			@if ($errors->has('or_number'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('or_number') }}</strong>
	      </span>
	  @endif
	</div>
	</div>

	<div class="col-md-4">
	<div class="form-group {{ $errors->has('or_date') ? 'has-error' : '' }}">
		<label>Or Date</label>
		<input   type="text" id="datepicker_ordate"  name="or_date" class="form-control" value="{{ old('or_date') }}">
		@if ($errors->has('or_date'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('or_date') }}</strong>
	      </span>
	  @endif
	</div>
	</div>
	<div class="col-md-4">
	<div class="form-group {{ $errors->has('amount') ? 'has-error' : '' }}">
		<label>Amount</label>
		<input type="text" name="amount" class="form-control" value="{{ old('amount') }}">
		@if ($errors->has('amount'))
	      <span class="help-block">
	      	<strong style="color: red;">{{ $errors->first('amount') }}</strong>
	      </span>
	  @endif
	</div>
	</div>
	<div class="col-md-12">
	<div class="form-group">
		<label>Processor</label>
		<input type="text" name="processor" class="form-control" readonly value="{{ auth()->user()->name }}" >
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