@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">New Mobile Phone</a></li>
<li class="breadcrumb-item active">New Mobile Phone </li>
</ol>

<h1 class="page-header">New Mobile Phone <small></small></h1>


<div class="row">
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-th-list"></i></span> Create Mobile Phone</h4>
    
         	<form method="POST" action="/mobile-phones">
         		 
         		@csrf
         	<div class="row">
         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('permit_type') ? 'has-error' : '' }}">
         			<label>Permit Type:</label>
         			{{-- <input type="text" name="permit_type" class="form-control" value=""> --}}
                  <select class="form-control" name="permit_type">
                     <option selected="" disabled="">Select Permit Type</option>
                     <option {{ old('permit_type') == 'MOBILE PHONE SERVICE CENTER`S PERMIT' ? "selected" : ""  }} value="MOBILE PHONE SERVICE CENTERS PERMIT">MOBILE PHONE SERVICE CENTER`S PERMIT</option>
                     <option {{ old('permit_type') == 'MOBILE PHONE RETAILER / RESELLERS PERMIT' ? "selected" : ""  }} value="MOBILE PHONE RETAILER / RESELLER`S PERMIT">MOBILE PHONE RETAILER / RESELLER`S PERMIT</option>
                     <option {{ old('permit_type') == 'MOBILE PHONE DEALER`S PERMIT' ? "selected" : ""  }} value="MOBILE PHONE DEALERS PERMIT">MOBILE PHONE DEALER`S PERMIT </option>
                  </select>
		          @if ($errors->has('permit_type'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('permit_type') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	<div class="col-md-12">
         		<div class="form-group  {{ $errors->has('permitno') ? 'has-error' : '' }}">
         			<label>Permit No:</label>
         			<input type="text" name="permitno" class="form-control" value="{{ old('permitno') }}">
         			@if ($errors->has('permitno'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('permitno') }}</strong>
			          </span>
		          @endif
         		</div>

         	</div>

         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('applicant_company') ? 'has-error' : '' }}">
         			<label>Applicant Company:</label>
         			<input type="text" name="applicant_company" class="form-control" value="{{ old('applicant_company') }}">
         			@if ($errors->has('applicant_company'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('applicant_company') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('owner') ? 'has-error' : '' }}">
         			<label>Owner:</label>
         			<input type="text" name="owner" class="form-control" value="{{ old('owner') }}">
         			@if ($errors->has('owner'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('owner') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('business_address') ? 'has-error' : '' }}">
         			<label>Business Address:</label>
         			<input type="text" name="business_address" class="form-control" value="{{ old('business_address') }}">
         			@if ($errors->has('business_address'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('business_address') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('tag1') ? 'has-error' : '' }}">
         			<label>MPRR Tag:</label>
         			{{-- <input type="text" name="tag1" class="form-control"> --}}
         			<select class="form-control" name="tag1">
         				<option selected="" disabled="">Select MPRR Tag</option>
         				<option {{ old('tag1') == '***MPSC ONLY***' ? "selected" : ""  }} value="***MPSC ONLY***" >***MPSC ONLY***</option>
         				<option {{ old('tag1') == '***WITH MPSC***' ? "selected" : ""  }} value="***WITH MPSC***" >***WITH MPSC***</option>
                     <option {{ old('tag1') == '***WITH MPRR***' ? "selected" : ""  }} value="***WITH MPRR***" >***WITH MPRR***</option>
                     <option {{ old('tag1') == '***WITH WDN***' ? "selected" : ""  }} value="***WITH WDN***" >***WITH WDN***</option>
                     <option {{ old('tag1') == '***MPRR ONLY***' ? "selected" : ""  }} value="***MPRR ONLY***" >***MPRR ONLY***</option>
                     <option {{ old('tag1') == '***WITH MPD***' ? "selected" : ""  }} value="***WITH MPD***" >***WITH MPD***</option>
                     <option {{ old('tag1') == '***MPD ONLY***' ? "selected" : ""  }} value="***MPD ONLY***" >***MPD ONLY***</option>
                     <option {{ old('tag1') == '***MPRR AND MPD ONLY***' ? "selected" : ""  }} value="***MPRR AND MPD ONLY***"  }}>***MPRR AND MPD ONLY***</option>
         			</select>
         			@if ($errors->has('tag1'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('tag1') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('province') ? 'has-error' : '' }}">
         			<label>Province:</label>
         			 <select class="form-control" name="province">
         				<option selected="" disabled="">Select Province</option>
         				<option {{ old('province') == 'AURORA' ? "selected" : ""  }} value="AURORA" >AURORA</option>
         				<option {{ old('province') == 'BATAAN' ? "selected" : ""  }} value="BATAAN"  >BATAAN</option>
         				<option {{ old('province') == 'BULACAN' ? "selected" : ""  }} value="BULACAN" >BULACAN</option>
         				<option {{ old('province') == 'NUEVA ECIJA' ? "selected" : ""  }} value="NUEVA ECIJA" >NUEVA ECIJA</option>
         				<option {{ old('province') == 'PAMPANGA' ? "selected" : ""  }} value="PAMPANGA" >PAMPANGA</option>
         				<option {{ old('province') == 'TARLAC' ? "selected" : ""  }} value="TARLAC"  >TARLAC</option>
         				<option {{ old('province') == 'ZAMBALES' ? "selected" : ""  }} value="ZAMBALES" >ZAMBALES</option>
         			</select>
         			@if ($errors->has('province'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('province') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('sec_dtino') ? 'has-error' : '' }}">
         			<label>SEC / DTI NO:</label>
         			<input type="text" name="sec_dtino" id="" class="form-control" value="{{ old('sec_dtino') }}">
         			@if ($errors->has('sec_dtino'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('sec_dtino') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

       
         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('contactno') ? 'has-error' : '' }}">
         			<label class="">Contact No:</label>
         			<input type="text" name="contactno" class="form-control" value="{{ old('contactno') }}">
         			@if ($errors->has('contactno'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('contactno') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>
         	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('note') ? 'has-error' : '' }}">
         			<label class=""> Notes: </label>
         			<textarea type="text" name="note" class="form-control" value="">{{ old('note') }}</textarea>
         			@if ($errors->has('note'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('note') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>

         	  	<div class="col-md-12">
         		<div class="form-group {{ $errors->has('dti_valid_until') ? 'has-error' : '' }}">
         			<label class="text-red"><strong>Valid From</strong></label>
         			<input type="date" name="dti_valid_until" id="" class="form-control" value="{{ old('dti_valid_until') }}">
         			@if ($errors->has('dti_valid_until'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('dti_valid_until') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>
         	
         	<div class="col-md-4">
         		<div class="form-group {{ $errors->has('orno') ? 'has-error' : '' }}">
         			<label class=""> OR No: </label>
         			<input type="text" name="orno" class="form-control" value="{{ old('orno') }}">
         			@if ($errors->has('orno'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('orno') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>
         	<div class="col-md-4">
         		<div class="form-group {{ $errors->has('ordate') ? 'has-error' : '' }}">
         			<label class=""> OR Date: </label>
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
         			<label class=""> Amount: </label>
         			<input type="text" name="amount" class="form-control" value="{{ old('amount') }}">
         			@if ($errors->has('amount'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('amount') }}</strong>
			          </span>
		          @endif
         		</div>
         	</div>
         	<div class="col-md-4">
         		<div class="form-group">
         			<label class=""> Processor: </label>
         			<input type="text" name="processor" class="form-control" value="{{ auth()->user()->name }}">
         		</div>
         	</div>

			<div class="col-md-4">
				<div class="form-group {{ $errors->has('validity') ? 'has-error' : '' }}">
					<label class=""> Validity: </label>
					<input type="text" name="validity" id="datepicker_date_expired" class="form-control" value="{{ old('validity') }}">
					@if ($errors->has('validity'))
			          <span class="help-block">
			          	<strong style="color: red;">{{ $errors->first('validity') }}</strong>
			          </span>
		          @endif
				</div>
			</div>

			<div class="col-md-4">
				<div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
					<label class=""> Remarks: </label>
						<select class="form-control" name="remarks">
						  		<option selected="" value="Select Remarks" disabled="">Select Remarks</option>
						  		
						  			<option {{ old('remarks') == 'NEW' ? "selected" : ""  }} value="NEW" >NEW</option>
						  			<option {{ old('remarks') == 'REN' ? "selected" : ""  }} value="REN" >REN</option>
						  			<option {{ old('remarks') == 'MOD' ? "selected" : ""  }} value="MOD" >MOD</option>
						  			<option {{ old('remarks') == 'DUP' ? "selected" : ""  }} value="DUP" >DUP</option>
						  			<option {{ old('remarks') == 'REN/MOD' ? "selected" : ""  }} value="REN/MOD" >REN/MOD</option>
						  			<option {{ old('remarks') == 'REN/DUP' ? "selected" : ""  }} value="REN/DUP" >REN/DUP</option>
						  			<option {{ old('remarks') == 'MOD/DUP' ? "selected" : ""  }} value="MOD/DUP" >MOD/DUP</option>
						  		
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
					 <button type="submit" class="btn btn-primary">Submit</button>
				</div>
			</div>


         </div>
     </div>
 </div>
</div>




<script>
    
	$( "#datepicker_ordate" ).datepicker();
	$( "#datepicker_date_expired" ).datepicker();
	$( "#datepicker_date_issued" ).datepicker();
	$( "#datepicker_date_sec" ).datepicker();
	 
</script>





@endsection