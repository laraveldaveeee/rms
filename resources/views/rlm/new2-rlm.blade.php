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
        <!-- LEFT SIDEBAR - ACTIONS -->
        <div class="col-md-3">
            <!-- Quick Actions Card -->
            <div class="quick-actions">
                <div class="quick-actions-header">
                    <div class="quick-actions-icon">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <h3>Quick Actions</h3>
                    <p>Manage this application</p>
                </div>
                
                <div class="quick-actions-buttons">
                    <a href="/rlms/new-process" class="action-btn action-new">
                        <i class="fa fa-plus-circle"></i>
                        <span>New Process</span>
                    </a>
                    
                    <form method="POST" action="/rlms/{{ $rlm->rlm_id }}/new2-process">
                        @csrf
                        <button type="submit" class="action-btn action-duplicate">
                            <i class="fa fa-copy"></i>
                            <span>Duplicate Process</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Navigation Card -->
            <div class="nav-card">
                <a href="/rlms" class="nav-link-back">
                    <i class="fa fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>
            </div>

            <!-- Info Card -->
            <div class="info-card-sidebar">
                <i class="fa fa-info-circle"></i>
                <div>
                    <strong>Application ID</strong>
                    <p>{{ $rlm->rlm_id }}</p>
                </div>
            </div>
        </div>
   
   <div class="col-md-9">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file-text-o"></i></span>  Duplicate RLM</h4>
  		<div class="form-group">
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l120/pdf" class="btn btn-primary btn-sm" target="blank">L120 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l3110/pdf" class="btn btn-danger btn-sm" target="blank">L3110 Print </a>
	  		<a href="/rlms/{{ $rlm->rlm_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
	  		 
		</div>

<form action="/rlms/{{ $rlm->rlm_id }}/new2-process" method="POST">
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
  <div class="form-group{{ $errors->has('sex') ? 'has-error' : '' }}">
  	<label>Sex</label>
  	<input type="text" name="sex" value="{{ $rlm->sex }}" class="form-control">
  	{{-- <select class="form-control" name="sex" >
  		<option value="" selected disabled>Select Sex</option>
  		<option {{ $rlm->sex == 'Male' ? "selected" : "" }} value="Male">Male</option>
  		<option {{ $rlm->sex == 'Female' ? "selected" : "" }} value="Female">Female</option>
  		
  	</select> --}}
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
  	<input type="text" id="datepicker_date_of_seminar" name="date_of_seminar" class="form-control" value="{{ \Carbon\Carbon::parse($rlm->date_of_seminar)->toFormattedDateString() }}">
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

    <style>
    /* Modern Minimalist Design */
    * {
        box-sizing: border-box;
    }
    
    /* Quick Actions Sidebar */
    .quick-actions {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 20px;
        padding: 25px 20px;
        margin-bottom: 15px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .quick-actions-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .quick-actions-icon i {
        font-size: 28px;
        color: white;
    }
    
    .quick-actions h3 {
        color: white;
        font-size: 18px;
        margin: 0 0 5px;
        font-weight: 600;
    }
    
    .quick-actions p {
        color: rgba(255,255,255,0.8);
        font-size: 12px;
        margin: 0 0 20px;
    }
    
    .quick-actions-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .action-new {
        background: #10b981;
        color: white;
    }
    
    .action-new:hover {
        background: #059669;
        transform: translateY(-2px);
        color: white;
    }
    
    .action-duplicate {
        background: #3b82f6;
        color: white;
        width: 100%;
    }
    
    .action-duplicate:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }
    
    .nav-card {
        margin-bottom: 15px;
    }
    
    .nav-link-back {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #f3f4f6;
        padding: 12px;
        border-radius: 12px;
        text-decoration: none;
        color: #374151;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .nav-link-back:hover {
        background: #e5e7eb;
        text-decoration: none;
        color: #111827;
    }
    
    .info-card-sidebar {
        background: #fef9e3;
        border-left: 4px solid #f59e0b;
        padding: 15px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .info-card-sidebar i {
        font-size: 24px;
        color: #f59e0b;
    }
    
    .info-card-sidebar strong {
        display: block;
        font-size: 11px;
        color: #92400e;
        text-transform: uppercase;
    }
    
    .info-card-sidebar p {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #78350f;
    }
    
    /* Main Form Card */
    .main-form-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .form-header {
        padding: 25px 30px;
        background: white;
        border-bottom: 1px solid #eef2f6;
    }
    
    .form-header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
        background: #f3f4f6;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .header-icon i {
        font-size: 24px;
        color: #3b82f6;
    }
    
    .header-text h2 {
        font-size: 20px;
        margin: 0 0 5px;
        color: #111827;
    }
    
    .header-text p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }
    
    /* Print Documents */
    .print-documents {
        padding: 20px 30px;
        background: #fafbff;
        border-bottom: 1px solid #eef2f6;
    }
    
    .print-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        font-weight: 600;
        color: #374151;
    }
    
    .print-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .print-doc {
        padding: 8px 16px;
        background: white;
        border-radius: 10px;
        text-decoration: none;
        color: #4b5563;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid #e5e7eb;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .print-doc:hover {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
        text-decoration: none;
        transform: translateY(-2px);
    }
    
    /* Form Blocks */
    .form-block {
        padding: 25px 30px;
        border-bottom: 1px solid #f0f2f5;
    }
    
    .block-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .block-number {
        width: 45px;
        height: 45px;
        background: #3b82f6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 20px;
    }
    
    .block-title h4 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 600;
        color: #111827;
    }
    
    .block-title p {
        margin: 0;
        font-size: 12px;
        color: #6b7280;
    }
    
    /* Form Fields */
    .form-field {
        margin-bottom: 20px;
    }
    
    .form-field label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        font-size: 13px;
        color: #374151;
    }
    
    .required {
        color: #ef4444;
    }
    
    .field-input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
    }
    
    .field-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    
    .field-select {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        background: white;
        cursor: pointer;
    }
    
    .field-select:focus {
        outline: none;
        border-color: #3b82f6;
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 14px;
    }
    
    .input-icon .field-input {
        padding-left: 40px;
    }
    
    .field-readonly {
        background: #f9fafb;
        cursor: not-allowed;
    }
    
    /* Trix Editor */
    trix-editor {
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px;
        min-height: 100px;
    }
    
    trix-editor:focus {
        border-color: #3b82f6;
        outline: none;
    }
    
    /* Form Actions */
    .form-actions {
        padding: 25px 30px;
        background: #f9fafb;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }
    
    .btn-submit {
        background: #10b981;
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-submit:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.2);
    }
    
    .btn-reset {
        background: white;
        color: #6b7280;
        border: 1.5px solid #e5e7eb;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-reset:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-block {
            padding: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .print-buttons {
            flex-direction: column;
        }
        
        .print-doc {
            justify-content: center;
        }
        
        .block-header {
            flex-direction: column;
        }
    }
</style>

@endpush