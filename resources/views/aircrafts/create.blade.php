@extends ('partials.app')
@section('content')
<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Aircraft</a></li>
<li class="breadcrumb-item active">New Aircraft </li>
</ol>

<h1 class="page-header">New Aircraft <small></small></h1>


<div class="row">
 
   <!-- end breadcrumb -->
   <!-- begin page-header -->

        <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-plane"></i></span>  Create Aircraft</h4>
      	  <form method="POST" action="/aircraft">
      	  	@csrf

      	  	<div class="row">
      	  		<div class="col-md-12">
      	  			<div class="form-group">
      	  				<label>License No:</label>
      	  				<input type="text" name="LicNo" class="form-control" value="">
      	  			</div>
      	  		</div>

      	  		<div class="col-md-12">
      	  			<div class="form-group">
      	  				<label>Mark of Aircraft:</label>
      	  				<input type="text" name="MarkOfAircraft" class="form-control" value="">
      	  			</div>
      	  		</div>

      	  		<div class="col-md-12">
      	  			<div class="form-group">
      	  				<label>Callsign:</label>
      	  				<input type="text" name="callsign" class="form-control" value="">
      	  			</div>
      	  		</div>

				<div class="col-md-12">
					<div class="form-group">
						<label>Type of Aircraft:</label>
						<textarea type="text" name="TypeOfAircraft" class="form-control"></textarea>
					</div>
				</div>
				<div class="col-md-12">
					<div class="form-group">
						<label>Company Owner:</label>
						<textarea type="text" name="CompanyOwner" class="form-control"></textarea>
					</div>
				</div>

				<div class="col-md-12">
					<div class="form-group">
						<hr>
						<h4>Equipment Details</h4>
					</div>
				</div>
				<div class="col-md-12">
					<div class="form-group">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th></th>
									<th>Particulars of Equipment</th>
									<th>Power (Watts)</th>
									<th>Class of Emission</th>
									<th>Frequency Bands or Assigned Frequencies</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>
										Main Transmitters : 
									</td>
									<td>
										<textarea type="text" class="form-control" name="PartiMTrans" >
											
											
										</textarea>
									</td>
									<td>
										<textarea type="text" class="form-control" name="PowMTrans" value="">
										
										</textarea>
									</td>
									<td>
										<input type="text" class="form-control" name="ClassMTrans" >
											 
									</td>
									<td>
										<textarea type="text" class="form-control" name="FreqMTrans" value="">
											
										</textarea>
									</td>
									<tr>
										<td>Survival Craft Transimitters</td>
										<td>
											<textarea type="text" class="form-control" name="PartiSur" value="">
											
											</textarea>
										</td>
										<td>
											<textarea type="text" class="form-control" name="PowSur">
												
											</textarea>
										</td>

										<td>
											<input type="text" class="form-control" name="ClassSur" >
												 
										</td>
										<td>
											<textarea type="text" class="form-control" name="FreqSur">
												
											</textarea>
										</td>

									</tr>
									<tr>
										<td>
											 Equipment 
										</td>
										<td colspan="4">
											<textarea class="form-control" name="PartiOtherEq"></textarea>
										</td>
									</tr>

								</tr>
							</tbody>
						</table>
 
							<div class="form-group">
								<label>OR No</label>
								<input type="" name="orno" class="form-control" >
							</div>
							<div class="form-group">
								<label>OR Date</label>
								<input type="" name="ordate" id="datepicker_ordate" class="form-control" value=""> 
							</div>
							<div class="form-group">
								<label>Amount</label>
								<input type="" name="amount" class="form-control" >
							</div>
							<div class="form-group">
								<label>Processor</label>
								<input type="" name="processor" class="form-control" value="{{ auth()->user()->name }}">
							</div>
							<div class="form-group">
								<label>Expiration</label>
								<input type="" name="expiration" id="datepicker_date_expired" class="form-control" >
							</div>
							<div class="form-group">
								<label>Date Issued</label>
								<input type="" name="dateissued" id="datepicker_date_issued" class="form-control" >
							</div>

							<div class="form-group">
								<label>Remarks</label>
								<input type="" name="remarks" class="form-control">
							</div>

							<div class="form-group"> 
								<button type="submit" class="btn btn-primary">Submit</button>
							</div>
						</form>

						</div>
					</div>
				</div>
						</div>
					</div>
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
		 
	</script>

 

@endsection

