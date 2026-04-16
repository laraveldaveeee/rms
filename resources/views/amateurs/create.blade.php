@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">New Amateur</a></li>
<li class="breadcrumb-item active">New Amateur </li>
</ol>

<h1 class="page-header">New Amateur <small></small></h1>


<div class="row">
 
   <!-- end breadcrumb -->
   <!-- begin page-header -->
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file"></i></span>  Create Amateur</h4>
      		 

	<form action="/amateur" method="POST">
		@csrf
	<div class="row">
 	<div class="col-md-12">

	  	<div class="form-group">

	  	 	<hr>
	  	<h4>General Details</h4>
	  	</div>
	  </div>


	  <div class="col-md-4">

	  	<div class="form-group {{ $errors->has('class') ? 'has-error' : '' }}">

	  	<label>Class:</label>
	  	<input type="text" name="class" class="form-control" value="{{ old('class') }}" >
	  	 @if ($errors->has('class'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('class') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('callsign') ? 'has-error' : '' }}">
	  	<label>CallSign:</label>
	  	<input type="text" name="callsign" class="form-control" value="{{ old('callsign') }}">
	  	 @if ($errors->has('callsign'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('callsign') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('controlno') ? 'has-error' : '' }}">
	  	<label>Control No:</label>
	  	<input type="text" name="controlno" class="form-control" value="{{ old('controlno') }}">
	  	@if ($errors->has('callsign'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('callsign') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('first_name') ? 'has-error' : '' }}">
	  	<label>Firstname:</label>
	  	<input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" >
	  	@if ($errors->has('first_name'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('first_name') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('last_name') ? 'has-error' : '' }}">
	  	<label>Lastname:</label>
	  	<input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
	  	@if ($errors->has('last_name'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('last_name') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>



	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('middle_name') ? 'has-error' : '' }}">
	  	<label>Middlname:</label>
	  	<input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
	  	@if ($errors->has('middle_name'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('middle_name') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>
	  

	  <div class="col-md-6">
	  	<div class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">
	  	<label>Address:</label>
	  	<input type="text" name="address" class="form-control" value="{{ old('address') }}">
	  	@if ($errors->has('address'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('address') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>
	  <div class="col-md-6">
	  	<div class="form-group {{ $errors->has('province') ? 'has-error' : '' }}">
	  	<label>Province:</label>
	  	<input type="text" name="province" class="form-control" value="{{ old('province') }}">
	  	@if ($errors->has('province'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('province') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-12">
	  	<div class="form-group {{ $errors->has('location_station') ? 'has-error' : '' }}">
	  	<label>Location Station:</label>
	  	<input type="text" name="location_station" class="form-control" value="{{ old('location_station') }}">
	  	@if ($errors->has('location_station'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('location_station') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-12">

	  	<div class="form-group">
	  	<hr>
	  	<h4>Exam Details</h4>
	  	 
	  	</div>
	  </div>


	   <div class="col-md-6">
	  	<div class="form-group">
	  	<label>Exam Date:</label>
	  	<input type="date" name="exam_date" class="form-control" value="{{ old('exam_date') }}">
	  	</div>
	  </div>

	  <div class="col-md-6">
	  	<div class="form-group">
	  	<label>Exam Place:</label>
	  	<input type="text" name="exam_place" class="form-control" value="{{ old('exam_place') }}">
	  	</div>
	  </div>



	   <div class="col-md-12">
	  	<div class="form-group">
	  	<label>NOTE (Kindly include RATING and CODE:</label>
	  	<textarea type="text" name="notes" class="form-control" value="">{{ old('notes') }}</textarea>
	  	</div>
	  </div>

	    <div class="col-md-12">
	  	<div class="form-group">
	  	<label>Radio Equipment</label>
	  	<textarea type="text" name="radio_qpt1" class="form-control" value="">***RADIO OPERATOR CERTIFICATE ONLY*** {{ old('radio_qpt1') }}</textarea>
	  	</div>
	  </div>

	  <div class="col-md-12">

	  	<div class="form-group">
	  	<hr>
	  	<h4>Validity</h4>

	  	 
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('expiration') ? 'has-error' : '' }}">
	  	<label>Expiration Date:</label>
	  	<input type="text" name="expiration" class="form-control"  id="datepicker_date_expired" value="{{ old('expiration') }}">
	  	@if ($errors->has('expiration'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('expiration') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('date_issued') ? 'has-error' : '' }}">
	  	<label> Date Issued:</label>
	  	<input type="text" name="date_issued" class="form-control"id="datepicker_date_issued" value="{{ old('date_issued') }}">
	  	@if ($errors->has('date_issued'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('date_issued') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
	  	<label> Remarks:</label>
	  	<select class="form-control" name="remarks">
  		<option selected="" value="Select Remarks" disabled="">Select Remarks</option>
  		
  			<option {{ old('remarks') == 'NEW' ? "selected" : ""  }} value="NEW" >NEW</option>
  			<option {{ old('remarks') == 'REN' ? "selected" : ""  }} value="REN" >REN</option>
  			<option {{ old('remarks') == 'MOD' ? "selected" : ""  }} value="MOD" >MOD</option>
  			<option {{ old('remarks') == 'DUP' ? "selected" : ""  }} value="DUP" >DUP</option>
  			<option {{ old('remarks') == 'REN/MOD' ? "selected" : ""  }} value="REN/MOD" >REN/MOD</option>
  			<option {{ old('remarks') == 'REN/DUP' ? "selected" : ""  }} value="REN/DUP" >REN/DUP</option>
  			<option {{ old('remarks') == 'MOD/DUP' ? "selected" : ""  }} value="MOD/DUP" >MOD/DUP</option>
  			<option {{ old('remarks') == 'REN/MOD/DUP' ? "selected" : ""  }} value="REN/MOD/DUP">REN/MOD/DUP</option>
  		
  	</select>
  	@if ($errors->has('remarks'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('remarks') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-4">
	  	<div class="form-group">
	  	<label> Lifetime:</label>
	  	<input type="checkbox" name="lifetime" >
	  	</div>
	  </div>

	  <div class="col-md-12">

	  	<div class="form-group">
	  	<hr>
	  	<h4>Paid Under</h4>
	  	 
	  	</div>
	  </div>

	   <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('or_number') ? 'has-error' : '' }}">
	  	<label> Or No:</label>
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
	  	<label> Or Date:</label>
	  	<input type="text" name="or_date" class="form-control" id="datepicker_ordate"  value="{{ old('or_date') }}" >
	  	@if ($errors->has('or_date'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('or_date') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	   <div class="col-md-4">
	  	<div class="form-group {{ $errors->has('amount') ? 'has-error' : '' }}">
	  	<label> Amount:</label>
	  	<input type="text" name="amount" class="form-control" value="{{ old('amount') }}"  >
	  		@if ($errors->has('amount'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('amount') }}</strong>
	          </span>
          @endif
	  	</div>
	  </div>

	  <div class="col-md-12">
	  	<div class="form-group">
	  	<label> Processed By:</label>
	  	<input type="text" name="processed_by" class="form-control" readonly value="{{ auth()->user()->name }}" >
	  	</div>
	  </div>


	  <div class="col-md-12">
	  	<div class="form-group">
	  	 	<button type="submit" class="btn btn-primary">Submit</button>
	  	</div>
	  </div>
</form>


 



	</div>


<script>
    
	$( "#datepicker_ordate" ).datepicker();
	$( "#datepicker_date_expired" ).datepicker();
	$( "#datepicker_date_issued" ).datepicker();
	$( "#datepicker_date_sec" ).datepicker();
	 
</script>




@endsection