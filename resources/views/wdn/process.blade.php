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
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-book"></i></span>  Update WDN</h4>

            <div class="form-group">
               <a href="/wdn" target="blank" class="btn btn-inverse">Back to lists</a>
               <a href="/wdn/{{ $wdn->wdn_id }}/pdf" target="blank" class="btn btn-primary">Print</a>
            </div>

            <form method="POST" action="/wdn/{{ $wdn->wdn_id }}">
               @csrf
               {{ method_field('PATCH') }}
            <div class="form-group">
               <label>Permit Number:</label>
               <input type="text" class="form-control" name="permitno" value="{{ $wdn->permitno }}">
            </div> 
            <div class="form-group">
               <label>Applicant:</label>
               <input type="text" class="form-control" name="applicant" value="{{ $wdn->applicant }}">
            </div>
            <div class="form-group">
               <label>Bussiness Address:</label>
               <input type="text" class="form-control" name="bussiness_address" value="{{ $wdn->bussiness_address }}">
            </div>
            <div class="form-group">
               <label>Type of Permit: DTI / SEC</label> 
               <input type="" name="dti_num" class="form-control" value="{{ $wdn->dti_num }}">
            </div>
            <div class="form-group">
               <label>Remarks</label>
               <select class="form-control" name="remarks">
                  <option value="Select Remarks" selected="" disabled="">Select Remarks</option>
                  <option value="NEW" {{ $wdn->remarks == 'NEW' ? 'selected' : '' }}>NEW</option>
                   <option value="REN" {{ $wdn->remarks == 'REN' ? 'selected' : '' }}>REN</option>
                   <option value="REN\MOD" {{ $wdn->remarks == 'REN\MOD' ? 'selected' : '' }}>REN\MOD</option>
                   <option value="MOD" {{ $wdn->remarks == 'MOD' ? 'selected' : '' }}>MOD</option>
               </select>
            </div>
            <div class="form-group">
               <label>Supervicing ECE:</label>
               <input type="text" name="supervising_ece" class="form-control" value="{{ $wdn->supervising_ece }}">
            </div>
            <div class="form-group">
               <label>Or No:</label>
               <input type="text" name="orno" class="form-control" value="{{ $wdn->orno }}">
            </div> 
            <div class="form-group">
               <label>Date Issued:</label>
               <input type="text" name="date_issued" class="form-control" value="{{ $wdn->date_issued }}">
            </div>

            <div class="form-group">
               <label>Effectivity From:</label>
               <input type="text" name="from1" class="form-control" value="{{ $wdn->from1 }}">
            </div>

            <div class="form-group">
               <label>Validity:</label>
               <input type="text" name="expiration" class="form-control" value="{{ $wdn->expiration }}">
            </div>
            <div class="form-group">
               <label>Amount:</label>
               <input type="text" name="amount" class="form-control" value="{{ $wdn->amount }}">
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


@endsection