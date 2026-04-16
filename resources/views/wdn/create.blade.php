@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">WDN lists</a></li>
<li class="breadcrumb-item active">WDN lists </li>
</ol>

<h1 class="page-header">WDN lists <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-file-text"></i></span>  Create WDN</h4>
 

            <form method="POST" action="/wdn">
               @csrf
            <div class="form-group">
               <label>Permit Number:</label>
               <input type="text" class="form-control" name="permitno" >
            </div> 
            <div class="form-group">
               <label>Applicant:</label>
               <input type="text" class="form-control" name="applicant" >
            </div>
            <div class="form-group">
               <label>Bussiness Address:</label>
               <input type="text" class="form-control" name="bussiness_address" >
            </div>
           {{--  <div class="form-group">
               <label>Type of Permit:</label>
               <input type="checkbox"  name="dti_num" > DTI Permit
               <input type="checkbox"  name="sec_num" > SEC Permit
            </div>
 --}}
            <div class="form-group">
               <label>Type of Permit DTI / SEC:</label>
               <input type="" name="dti_num" class="form-control" value="">
            </div>


            <div class="form-group">
               <label>Remarks</label>
               <select class="form-control" name="remarks">
                  <option value="Select Remarks" selected="" disabled="">Select Remarks</option>
                  <option value="NEW">NEW</option>
                  <option value="RENEW">RENEW</option>
                  <option value="REN\MOD">REN\MOD</option>
                  <option value="MOD">MOD</option>
               </select>
            </div>
            <div class="form-group">
               <label>Supervicing ECE:</label>
               <input type="text" name="supervising_ece" class="form-control" value="">
            </div>
            <div class="form-group">
               <label>Or No:</label>
               <input type="text" name="orno" class="form-control" value="">
            </div> 
            <div class="form-group">
               <label>Date Issued:</label>
               <input type="text" name="date_issued" id="dateofpayment" class="form-control" value="">
            </div>
            <div class="form-group">
               <label>Validity:</label>
               <input type="text" name="expiration" class="form-control" id="datepicker_date_expired" >
            </div>
            <div class="form-group">
               <label>Effectivity From:</label>
               <input type="date" name="from1" class="form-control" id="" >
            </div>

            <div class="form-group">
               <label>Amount:</label>
               <input type="text" name="amount" class="form-control" value="">
            </div>
            <div class="form-group">
               <label>Processor:</label>
               <input type="text" name="processor" class="form-control" value="{{ auth()->user()->name }}">
            </div>

            <div class="form-group">
               <button type="submit" class="btn btn-primary">Submit </button>
            </div>
         </form>
         </div>
      </div>
   </div>
</div>



<script>
      
    $( "#dateofpayment" ).datepicker();
    $( "#datepicker_date_expired" ).datepicker();
    $( "#datepicker_date_issued" ).datepicker();
    $( "#datepicker_date_of_issuance" ).datepicker();
    $( "#datepicker_date_valid_until" ).datepicker();
     
  </script>



@endsection