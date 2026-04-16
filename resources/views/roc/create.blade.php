@extends ('partials.app')
@section('content')
 
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Radio Operator Certificate </a></li>
<li class="breadcrumb-item active">New Radio Operator Certificate  </li>
</ol>
<h1 class="page-header">New Radio Operator Certificate  <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-th"></i></span> New Radio Operator Certificate</h4>

      	<form method="POST" action="/roc">
      		@csrf
      		<div class="row">
      		 <div class="col-md-12">
	         <div class="form-group {{ $errors->has('RegNo') ? 'has-error' : '' }}">
	         	<label>Registration No:</label>
	         	<input type="text" name="RegNo" class="form-control" value="{{ old('RegNo') }}">
	         	@if ($errors->has('RegNo'))
	          <span class="help-block">
	          	<strong style="color: red;">{{ $errors->first('RegNo') }}</strong>
	          </span>
          @endif
	         </div>	
	         </div>	

	         <div class="col-md-12">
	         <div class="form-group {{ $errors->has('TypeClass') ? 'has-error' : '' }} ">
	         	<label>Type/Class : </label>
	         	{{-- <input type="text" name="TypeClass" class="form-control" value=""> --}}

	         	<select class="form-control" name="TypeClass">
	         		<option selected="" disabled="">Select Type Class</option>
	         		<option {{ old('TypeClass') == '1PHN' ? "selected" : ""  }}  value="1PHN">1PHN</option>
	         		<option {{ old('TypeClass') == '2PHN' ? "selected" : ""  }} value="2PHN">2PHN</option>
	         		<option {{ old('TypeClass') == '3PHN' ? "selected" : ""  }} value="3PHN">3PHN</option>
	         		<option {{ old('TypeClass') == '1RTG' ? "selected" : ""  }} value="1RTG">1RTG</option>
	         		<option {{ old('TypeClass') == '2RTG' ? "selected" : ""  }} value="2RTG">2RTG</option>
	         		<option {{ old('TypeClass') == '3RTG' ? "selected" : ""  }} value="3RTG">3RTG</option>
	         		<option {{ old('TypeClass') == 'SROP-FB' ? "selected" : ""  }} value="SROP-FB">SROP-FB</option>
	         		<option {{ old('TypeClass') == 'GROC' ? "selected" : ""  }} value="GROC">GROC</option>
	         		<option {{ old('TypeClass') == 'RMAP' ? "selected" : ""  }} value="RMAP">RMAP</option>
	         	</select>
		         @if ($errors->has('TypeClass'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('TypeClass') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group {{ $errors->has('fname') ? 'has-error' : '' }}">
	         	<label>Firstname: </label>
	         	<input type="text" name="fname" class="form-control" value="{{ old('fname') }}">
	         	@if ($errors->has('fname'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('fname') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group {{ $errors->has('lname') ? 'has-error' : '' }}">
	         	<label>Lastname: </label>
	         	<input type="text" name="lname" class="form-control" value="{{ old('lname') }}">
	         	@if ($errors->has('lname'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('lname') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div> 

	         <div class="col-md-4">
	         <div class="form-group {{ $errors->has('mname') ? 'has-error' : '' }}">
	         	<label>Middlename: </label>
	         	<input type="text" name="mname" class="form-control" value="{{ old('mname') }}">
	         	@if ($errors->has('mname'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('mname') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div>

	         <div class="col-md-12">
	         <div class="form-group  {{ $errors->has('address') ? 'has-error' : '' }}">
	         	<label>Address: </label>
	         	<textarea type="text" name="address" class="form-control"> {{ old('address') }}</textarea>
	         	@if ($errors->has('address'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('address') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div> 

	         <div class="col-md-4">
	         <div class="form-group {{ $errors->has('bdate') ? 'has-error' : '' }}">
	         	<label>Birthdate: </label>
	         	<input type="text" name="bdate" class="form-control" id="datepicker_birthdate" value="{{ old('bdate') }}">
	         	@if ($errors->has('bdate'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('bdate') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group {{ $errors->has('citizenship') ? 'has-error' : '' }}">
	         	<label>Citizenship: </label>
	         	{{-- <input type="citizenship" name="citizenship" class="form-control"> --}}
	   <select class="form-control" name="citizenship">
  		<option selected="" value="Select Citizenship" disabled="">Select Citizenship</option>
  		<option {{ old('citizenship') == 'FIL' ? "selected" : "" }} value="FIL "  > FIL</option>
  		<option {{ old('citizenship') == 'AFG' ? "selected" : "" }} value="AFG "  > AFG</option>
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
	         <div class="form-group">
	         	<label>Height: </label>
	         	<input type="text" name="height" class="form-control" value="{{ old('height') }}">
	         </div>
	         </div>

	         <div class="col-md-6">
	         <div class="form-group">
	         	<label>Weight: </label>
	         	<input type="text" name="weight" class="form-control" value="{{ old('weight') }}">
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group {{ $errors->has('date_taken') ? 'has-error' : '' }}">
	         	<label>Date Taken: </label>
	         	<input type="text" name="date_taken" id="datepicker_date_taken" class="form-control" value="{{ old('date_taken') }}">
	         	@if ($errors->has('date_taken'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('date_taken') }}</strong>
		          </span>
	           @endif
	         </div>
	         </div>

			<div class="col-md-4">
			 <div class="form-group {{ $errors->has('examplace') ? 'has-error' : '' }}">
			 	<label>Exam Place: </label>
			 	<input type="text" name="examplace" class="form-control" value="{{ old('examplace') }}">
			 	@if ($errors->has('examplace'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('examplace') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>

			<div class="col-md-4">
			 <div class="form-group {{ $errors->has('rating') ? 'has-error' : '' }}">
			 	<label>Rating: </label>
			 	<input type="text" name="rating" class="form-control" value="{{ old('rating') }}">
			 		@if ($errors->has('rating'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('rating') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>
 		
			 <div class="col-md-4">
			 <div class="form-group {{ $errors->has('validity') ? 'has-error' : '' }}">
			 	<label>Valid Until: </label>
			 	<input type="text" name="validity" class="form-control" id="datepicker_validity" value="{{ old('validity') }}">
			 	@if ($errors->has('validity'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('validity') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>

			 <div class="col-md-4">
			 <div class="form-group {{ $errors->has('recom_app') ? 'has-error' : '' }}">
			 	<label>Recommending Approval: </label>
			 	<select class="form-control" name="recom_app">
			 		<option value="Select Recommending Approval" disabled selected>Select Recommending Approval</option>
			 		@foreach ($recommending as $recommend)
			 			<option value="{{ $recommend->rec }}" {{ $recommend->id == $recommend->id ? 'selected' : '' }}>{{ $recommend->rec }}</option>
			 		@endforeach
			 	</select>
			 	@if ($errors->has('recom_app'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('recom_app') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>

			 <div class="col-md-4">
			 <div class="form-group  {{ $errors->has('cc_no') ? 'has-error' : '' }}">
			 	<label>Certificate Control No: </label>
			 	<input type="text" name="cc_no" class="form-control" value="{{ old('cc_no') }}">
			 	@if ($errors->has('cc_no'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('cc_no') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>


			 <div class="col-md-4">
			 <div class="form-group {{ $errors->has('orno') ? 'has-error' : '' }}">
			 	<label>Or No: </label>
			 	<input type="text" name="orno" class="form-control" value="{{ old('orno') }}">
			 	@if ($errors->has('orno'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('orno') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>

			 <div class="col-md-4">
			 <div class="form-group  {{ $errors->has('ordate') ? 'has-error' : '' }}">
			 	<label>Or Date: </label>
			 	<input type="text" name="ordate" class="form-control" id="datepicker_ordate" value="{{ old('ordate') }}">
			 	@if ($errors->has('ordate'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('ordate') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>

			<div class="col-md-4">
			 <div class="form-group {{ $errors->has('amount') ? 'has-error' : '' }}">
			 	<label>Amount: </label>
			 	<input type="text" name="amount" class="form-control" value="{{ old('amount') }}">
			 	@if ($errors->has('amount'))
		          <span class="help-block">
		          	<strong style="color: red;">{{ $errors->first('amount') }}</strong>
		          </span>
	           @endif
			 </div>
			 </div>

			<div class="col-md-12">
	<div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
		<label>Remarks</label>
		{{-- <input type="text" name="remarks" class="form-control" value="{{ $rlm->remarks }}"> --}} 
		<select class="form-control" name="remarks">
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

		<div class="col-md-12">
		<div class="form-group">
			<button type="submit" class="btn btn-primary">Submit</button>
		</div>
		</div>
 		 

       </form>
         
     </div>
 </div>


<script>

	$( "#datepicker_ordate" ).datepicker();
	$( "#datepicker_date_expired" ).datepicker();
	$( "#datepicker_validity" ).datepicker();
	$( "#datepicker_date_taken" ).datepicker();
	$( "#datepicker_birthdate" ).datepicker();
	 
</script>

  

@endsection