@extends ('partials.app')
@section('content')
 
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Process Radio Operator Certificate</a></li>
<li class="breadcrumb-item active">Process Radio Operator Certificate </li>
</ol>

<h1 class="page-header">Process Radio Operator Certificate <small></small></h1>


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
                    <a href="/roc/new-process" class="action-btn action-new">
                        <i class="fa fa-plus-circle"></i>
                        <span>New Process</span>
                    </a>
                    
                     <a href="/roc/{{ $roc->roccom_id }}/new2-process" class="action-btn action-duplicate" style="color: white;">
                        <i class="fa fa-copy"></i>
                        <span>Duplicate Process</span>
                    </a>
                </div>
            </div>

            <!-- Navigation Card -->
            <div class="nav-card">
                <a href="/roc" class="nav-link-back">
                    <i class="fa fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>
            </div>

            <!-- Info Card -->
            <div class="info-card-sidebar">
                <i class="fa fa-info-circle"></i>
                <div>
                    <strong>Application ID</strong>
                    <p>{{ $roc->roccom_id }}</p>
                </div>
            </div>
        </div>

  <div class="col-md-9">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-th"></i></span>  Radio Operator Certificate</h4>
	      <div class="form-group">
	      	

	      	@if ($roc->TypeClass == 'RMAP')
		  		<a href="/roc/rmap/{{ $roc->roccom_id }}/l120/pdf" class="btn btn-primary btn-sm" target="blank">L121 Print </a>

		  		@endif
		  		@if ($roc->TypeClass == '1PHN' || $roc->TypeClass == '2PHN' || $roc->TypeClass == '3PHN')
		  			<a href="/roc/phn/{{ $roc->roccom_id }}/l121/pdf" class="btn btn-primary btn-sm" target="blank">L121 Print </a>

		  		@endif

		  		@if ($roc->TypeClass == '1PHN' || $roc->TypeClass == '2PHN' || $roc->TypeClass == '3PHN')
		  			<a href="/roc/phn/{{ $roc->roccom_id }}/l360/pdf" class="btn btn-purple btn-sm" target="blank">L360 Print </a>

		  		@endif

		  		@if ($roc->TypeClass == '1PHN' || $roc->TypeClass == '2PHN' || $roc->TypeClass == '3PHN')
		  			<a href="/roc/phn/{{ $roc->roccom_id }}/l3110/pdf" class="btn btn-purple btn-sm" target="blank">L3110 Print </a>

		  		@endif

		  		 @if ($roc->TypeClass == '1RTG' || $roc->TypeClass == '2RTG' || $roc->TypeClass == '3RTG')
		  			<a href="/roc/rtg/{{ $roc->roccom_id }}/l360/pdf" class="btn btn-purple btn-sm" target="blank">L360 Print </a>

		  				<a href="/roc/rtg/{{ $roc->roccom_id }}/g3020/pdf" class="btn btn-purple btn-sm" target="blank">G3020 Print </a>


		  		@endif

		  		 @if ($roc->TypeClass == '1RTG' || $roc->TypeClass == '2RTG' || $roc->TypeClass == '3RTG')
		  			<a href="/roc/rtg/{{ $roc->roccom_id }}/l3110/pdf" class="btn btn-purple btn-sm" target="blank">L3110 Print </a>

		  		@endif


		  		 @if ($roc->TypeClass == '1RTG' || $roc->TypeClass == '2RTG' || $roc->TypeClass == '3RTG')
		  			<a href="/roc/rtg/{{ $roc->roccom_id }}/l121/pdf" class="btn btn-inverse btn-sm" target="blank">L121 Print </a>

		  		@endif

		  		@if ($roc->TypeClass == 'SROP-FB')
		  			<a href="/roc/srop/{{ $roc->roccom_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
		  		@endif



		  		@if ($roc->TypeClass == 'SROP-FB')
		  			<a href="/roc/srop/{{ $roc->roccom_id }}/l120/pdf" class="btn btn-info btn-sm" target="blank">L120 Print </a>
		  		@endif



		  		@if ($roc->TypeClass == 'RMAP')
		  			<a href="/roc/rmap/{{ $roc->roccom_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
		  		@endif
		  		
		  		@if ($roc->TypeClass == 'SROP-FB')
		  			<a href="/roc/srop/{{ $roc->roccom_id }}/l3110/pdf" class="btn btn-info btn-sm" target="blank">L3110 Print </a>
		  		@endif

			  	@if ($roc->TypeClass == 'SROP-FB')
		  		<a href="/roc/srop/{{ $roc->roccom_id }}/l3210/pdf" class="btn btn-danger btn-sm" target="blank">L3210 Print </a>
		  		@endif

		  		@if ($roc->TypeClass == 'RMAP')
		  			<a href="/roc/rmap/{{ $roc->roccom_id }}/l3110/pdf" class="btn btn-danger btn-sm" target="blank">L3110 Print </a>
		  		@endif


		  		@if ($roc->TypeClass == 'RMAP')
		  		<a href="/roc/rmap/{{ $roc->roccom_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
		  		@endif

		  		 <!-- Included 1RTG/2RTG/3RTG & 1PHN/2PHN/3PHN--->
		  		@if ($roc->TypeClass == '1RTG' || $roc->TypeClass == '1PHN' || $roc->TypeClass == '2PHN' || $roc->TypeClass == '3PHN')
		  			<a href="/roc/1rtg/{{ $roc->roccom_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
		  		@endif

		  		@if ($roc->TypeClass == '1PHN' || $roc->TypeClass == '2PHN' || $roc->TypeClass == '3PHN')
		  			<a href="/roc/phn/{{ $roc->roccom_id }}/g3020/pdf" class="btn btn-success btn-sm" target="blank">G3020 Print </a>
		  		@endif

		  		@if ($roc->TypeClass == 'GROC')
		  		<a href="/roc/groc/{{ $roc->roccom_id }}/l360/pdf" class="btn btn-info btn-sm" target="blank">L360 Print </a>
		  		@endif

		  		@if ($roc->TypeClass == 'GROC')
		  		<a href="/roc/groc/{{ $roc->roccom_id }}/l3110/pdf" class="btn btn-danger btn-sm" target="blank">L3110 Print </a>
		  		@endif


 				@if ($roc->TypeClass == 'GROC')
		  		<a href="/roc/groc/{{ $roc->roccom_id }}/l121/pdf" class="btn btn-inverse btn-sm" target="blank">L121 Print </a>
		  		@endif



		  		@if ($roc->TypeClass == 'GROC')
		  			<a href="/roc/groc/{{ $roc->roccom_id }}/l3210/pdf" class="btn btn-warning btn-sm" target="blank">L3210 Print </a>
		  		@endif

 
		  		@if ($roc->TypeClass == 'SROP-FB') 
		  			<a href="/roc/srop/{{ $roc->roccom_id }}/g3020/pdf" class="btn btn-success btn-sm" target="blank">G3020 Print </a> 
		  		@endif

		  		@if ($roc->TypeClass == 'GROC') 
		  			<a href="/roc/groc/{{ $roc->roccom_id }}/g3020/pdf" class="btn btn-success btn-sm" target="blank">G3020 Print </a> 
		  		@endif

		  		@if ($roc->TypeClass == 'RMAP') 
		  			<a href="/roc/rmap/{{ $roc->roccom_id }}/g3020/pdf" class="btn btn-success btn-sm" target="blank">G3020 Print </a> 
		  		@endif

			</div>


      	<form method="POST" action="/roc/{{ $roc->roccom_id }}">
      		@csrf
      		{{ method_field('PATCH') }}
      		<div class="row">
      		 <div class="col-md-12">
	         <div class="form-group">
	         	<label>Registration No:</label>
	         	<input type="text" name="RegNo" class="form-control" value="{{ $roc->RegNo }}">
	         </div>	
	         </div>	

	         <div class="col-md-12">
	         <div class="form-group">
	         	<label>Type/Class : </label>
	         	{{-- <input type="text" name="TypeClass" class="form-control" value="{{ $roc->TypeClass }}"> --}}

	         	<select class="form-control" name="TypeClass">
	         		<option selected="" disabled="">Select Type Class</option>
	         		<option value="1PHN" {{ $roc->TypeClass == '1PHN' ? 'selected' : '' }}>1PHN</option>
	         		<option value="2PHN" {{ $roc->TypeClass == '2PHN' ? 'selected' : '' }}>2PHN</option>
	         		<option value="3PHN" {{ $roc->TypeClass == '3PHN' ? 'selected' : '' }}>3PHN</option>
	         		<option value="1RTG" {{ $roc->TypeClass == '1RTG' ? 'selected' : '' }}>1RTG</option>
	         		<option value="2RTG" {{ $roc->TypeClass == '2RTG' ? 'selected' : '' }}>2RTG</option>
	         		<option value="3RTG" {{ $roc->TypeClass == '3RTG' ? 'selected' : '' }}>3RTG</option>
	         		<option value="SROP-FB" {{ $roc->TypeClass == 'SROP-FB' ? 'selected' : '' }}>SROP-FB</option>
	         		<option value="GROC" {{ $roc->TypeClass == 'GROC' ? 'selected' : '' }}>GROC</option>
	         		<option value="RMAP" {{ $roc->TypeClass == 'RMAP' ? 'selected' : '' }}>RMAP</option>
	         	</select>

	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Firstname: </label>
	         	<input type="text" name="fname" class="form-control" value="{{ $roc->fname }}">
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Lastname: </label>
	         	<input type="text" name="lname" class="form-control" value="{{ $roc->lname }}">
	         </div>
	         </div> 

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Middlename: </label>
	         	<input type="text" name="mname" class="form-control" value="{{ $roc->mname }}">
	         </div>
	         </div>

	         <div class="col-md-12">
	         <div class="form-group">
	         	<label>Address: </label>
	         	<textarea type="text" name="address" class="form-control"> {{ $roc->address }} </textarea>
	         </div>
	         </div> 

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Birthdate: </label>
	         	<input type="text" name="bdate" class="form-control" id="datepicker_birthdate" value="{{ $roc->bdate }}">
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Citizenship: </label>
	         	{{-- <input type="citizenship" name="citizenship" class="form-control"> --}}
	   <select class="form-control" name="citizenship">
  		<option selected="" value="Select Citizenship" disabled="">Select Citizenship</option>
  		
  			<option value="FIL "  {{ $roc->citizenship == 'FIL' ? 'selected' : '' }} > FIL</option>
  			<option value="AFG "  {{ $roc->citizenship == 'AFG' ? 'selected' : '' }} > AFG</option>
  			<option value="GER "  {{ $roc->citizenship == 'GER' ? 'selected' : '' }}> GER</option>
  			<option value="Belgian " {{ $roc->citizenship == 'Belgian' ? 'selected' : '' }}>Belgian </option>
  			<option value=" LEBANESE" {{ $roc->citizenship == 'LEBANESE' ? 'selected' : '' }}>LEBANESE </option>
  			<option value="Papuan " {{ $roc->citizenship == 'Papuan' ? 'selected' : '' }}>Papuan </option>
  			<option value="PAKISTAN " {{ $roc->citizenship == 'PAKISTAN' ? 'selected' : '' }}>PAKISTAN </option>
  			<option value="SWISS " {{ $roc->citizenship == 'SWISS' ? 'selected' : '' }}>SWISS </option>
  			<option value="KOREAN " {{ $roc->citizenship == 'KOREAN' ? 'selected' : '' }}>KOREAN </option>
  			<option value="US " {{ $roc->citizenship == 'US' ? 'selected' : '' }}>US </option>
  			<option value="P. N. Guinean " {{ $roc->citizenship == 'P. N. Guinean ' ? 'selected' : '' }}>P. N. Guinean </option>
  			<option value="SOUTH AFRICAN" {{ $roc->citizenship == 'SOUTH AFRICAN' ? 'selected' : '' }}>SOUTH AFRICAN</option>
  			<option value="INDIAN" {{ $roc->citizenship == 'INDIAN' ? 'selected' : '' }}>INDIAN</option>
  			<option value="Japanese" {{ $roc->citizenship == 'Japanese' ? 'selected' : '' }}>Japanese</option>
  			<option value="American" {{ $roc->citizenship == 'American' ? 'selected' : '' }}>American</option>
  			<option value="irish" {{ $roc->citizenship == 'irish' ? 'selected' : '' }}>irish</option>
  			<option value="British" {{ $roc->citizenship == 'British' ? 'selected' : '' }}>British</option>
  			<option value="Hungarian" {{ $roc->citizenship == 'Hungarian' ? 'selected' : '' }}>Hungarian</option>
  			<option value="TWN" {{ $roc->citizenship == 'TWN' ? 'selected' : '' }}>TWN</option>
  			<option value="Republic of China" {{ $roc->citizenship == 'Republic of China' ? 'selected' : '' }}>Republic of China</option>
  			<option value="Taiwanese" {{ $roc->citizenship == 'Taiwanese' ? 'selected' : '' }}>Taiwanese</option>
  			<option value="Chinese" {{ $roc->citizenship == 'Chinese' ? 'selected' : '' }}>Chinese</option>
  			<option value="Indonesian" {{ $roc->citizenship == 'Indonesian' ? 'selected' : '' }}>Indonesian</option>
  			<option value="S.Korean" {{ $roc->citizenship == 'S.Korean' ? 'selected' : '' }}>S.Korean</option>
  			<option value="P.N. Guinean" {{ $roc->citizenship == 'P.N. Guinean' ? 'selected' : '' }}>P.N. Guinean</option>
  			<option value="German" {{ $roc->citizenship == 'German' ? 'selected' : '' }}>German</option>
  			<option value="New Guinean" {{ $roc->citizenship == 'New Guinean' ? 'selected' : '' }}>New Guinean</option>
  			<option value="AUS" {{ $roc->citizenship == 'AUS' ? 'selected' : '' }}>AUS</option>
  			<option value="Fil-Am" {{ $roc->citizenship == 'Fil-Am' ? 'selected' : '' }}>Fil-Am</option>
  			<option value="Canadian" {{ $roc->citizenship == 'Canadian' ? 'selected' : '' }}>Canadian</option>
  			<option value="LIBYAN" {{ $roc->citizenship == 'LIBYAN' ? 'selected' : '' }}>LIBYAN</option>
  			<option value="Thai" {{ $roc->citizenship == 'Thai' ? 'selected' : '' }}>Thai</option>
  			<option value="SINGAPOREAN" {{ $roc->citizenship == 'SINGAPOREAN' ? 'selected' : '' }}>SINGAPOREAN</option>
  			<option value="Sri Lankan" {{ $roc->citizenship == 'Sri Lankan' ? 'selected' : '' }}>Sri Lankan</option>
  			<option value="Malaysian" {{ $roc->citizenship == 'Malaysian' ? 'selected' : '' }}>Malaysian</option>
  			<option value="Sudan" {{ $roc->citizenship == 'Sudan' ? 'selected' : '' }}>Sudan</option>
  			<option value="Dutch" {{ $roc->citizenship == 'Dutch' ? 'selected' : '' }}>Dutch</option>
  			<option value="Saudian" {{ $roc->citizenship == 'Saudian' ? 'selected' : '' }}>Saudian</option>
  		
  	</select>
	         </div>
	         </div>

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Sex: </label>
	         	<input type="text" name="sex" class="form-control" value="{{ $roc->sex }}">
	         </div>
	         </div>

	         <div class="col-md-6">
	         <div class="form-group">
	         	<label>Height: </label>
	         	<input type="text" name="height" class="form-control" value="{{ $roc->height }}">
	         </div>
	         </div>

	         <div class="col-md-6">
	         <div class="form-group">
	         	<label>Weight: </label>
	         	<input type="text" name="weight" class="form-control" value="{{ $roc->weight }}">
	         </div>
	         </div>
	    

	         <div class="col-md-4">
	         <div class="form-group">
	         	<label>Date Taken: </label>
	         	<input type="text" name="date_taken" id="datepicker_date_taken" class="form-control" value="{{ $roc->date_taken }}">
	         </div>
	         </div>



			<div class="col-md-4">
			 <div class="form-group">
			 	<label>Exam Place: </label>
			 	<input type="text" name="examplace" class="form-control" value="{{ $roc->examplace }}">
			 </div>
			 </div>

			<div class="col-md-4">
			 <div class="form-group">
			 	<label>Rating: </label>
			 	<input type="text" name="rating" class="form-control" value="{{ $roc->rating }}">
			 </div>
			 </div>

		 
			 <div class="col-md-4">
			 <div class="form-group">
			 	<label>Valid Until: </label>
			 	<input type="text" name="validity" class="form-control" id="datepicker_validity" value="{{ $roc->validity }}">
			 </div>
			 </div>

			 <div class="col-md-4">
			 <div class="form-group">
			 	<label>Recommending Approval: </label>
			 	<select class="form-control" name="recom_app">
			 		@foreach ($recommending as $recommend)
			 			<option value="{{ $recommend->rec }} " {{ $roc->recom_app == $recommend->rec ? 'selected' : '' }}>{{ $recommend->rec }}</option>
			 		@endforeach
 
			 	</select>
			 </div>
			 </div>

			 <div class="col-md-4">
			 <div class="form-group">
			 	<label>Certificate Control No: </label>
			 	<input type="text" name="cc_no" class="form-control" value="{{ $roc->cc_no }}">
			 </div>
			 </div>


			 <div class="col-md-4">
			 <div class="form-group">
			 	<label>Or No: </label>
			 	<input type="text" name="orno" class="form-control" value="{{ $roc->orno }}">
			 </div>
			 </div>

			 <div class="col-md-4">
			 <div class="form-group">
			 	<label>Or Date: </label>
			 	<input type="text" name="ordate" class="form-control" id="datepicker_ordate" value="{{ $roc->ordate }}">
			 </div>
			 </div>

			<div class="col-md-4">
			 <div class="form-group">
			 	<label>Amount: </label>
			 	<input type="text" name="amount" class="form-control" value="{{ $roc->amount }}">
			 </div>
			 </div>

			<div class="col-md-12">
	<div class="form-group">
		<label>Remarks</label>
		{{-- <input type="text" name="remarks" class="form-control" value="{{ $rlm->remarks }}"> --}} 
		<select class="form-control" name="remarks">
  		<option selected="" value="Select Remarks" disabled="">Select Remarks</option>
  		
  			<option value="NEW" {{ $roc->remarks == 'NEW' ? 'selected' : '' }}>NEW</option>
  			<option value="REN" {{ $roc->remarks == 'REN' ? 'selected' : '' }}>REN</option>
  			<option value="MOD" {{ $roc->remarks == 'MOD' ? 'selected' : '' }}>MOD</option>
  			<option value="DUP" {{ $roc->remarks == 'DUP' ? 'selected' : '' }}>DUP</option>
  			<option value="REN/MOD" {{ $roc->remarks == 'REN/MOD' ? 'selected' : '' }}>REN/MOD</option>
  			<option value="REN/DUP" {{ $roc->remarks == 'REN/DUP' ? 'selected' : '' }}>REN/DUP</option>
  			<option value="MOD/DUP" {{ $roc->remarks == 'MOD/DUP' ? 'selected' : '' }}>MOD/DUP</option>
  			<option value="REN/MOD/DUP" {{ $roc->remarks == 'REN/MOD/DUP' ? 'selected' : '' }}>REN/MOD/DUP</option>
  		
  	</select>
	</div>
	</div>

		<div class="col-md-12">
		<div class="form-group">
			<button type="submit" class="btn btn-primary">Update</button>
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
  

@endsection