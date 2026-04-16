@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Radio Station License</a></li>
<li class="breadcrumb-item active">Radio Station License </li>
</ol>

<h1 class="page-header">Radio Station License <small></small></h1>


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
                    <a href="/land-mobiles/new-process" class="action-btn action-new">
                        <i class="fa fa-plus-circle"></i>
                        <span>New Process</span>
                    </a>
                    
                     <a href="/land-mobiles/{{ $rsl->land_id }}/new2-process" class="action-btn action-duplicate" style="color: white;">
                        <i class="fa fa-copy"></i>
                        <span>Duplicate Process</span>
                    </a>
                </div>
            </div>

            <!-- Navigation Card -->
            <div class="nav-card">
                <a href="/rsl" class="nav-link-back">
                    <i class="fa fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>
            </div>

            <!-- Info Card -->
            <div class="info-card-sidebar">
                <i class="fa fa-info-circle"></i>
                <div>
                    <strong>Application ID</strong>
                    <p>{{ $rsl->land_id }}</p>
                </div>
            </div>
        </div>

<div class="col-md-9">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-list"></i></span> Update Fx Land Mobile</h4>
            <div class="form-group">
            <a href="/land-mobiles/{{ $rsl->land_id }}/pdf" class="btn btn-primary " target="blank">Print</a>
        </div>

            <form method="POST" action="/land-mobiles/{{ $rsl->land_id }}">
               @csrf
               {{ method_field('PATCH') }}
               <div class="row">
                  <div class="col-md-12">
                     <div class="form-group">
                        <label>Control Number</label>
                        <input type="text" name="controlno" class="form-control" value="{{ $rsl->controlno }}">
                     </div>
                  </div>

                   <div class="col-md-12">
                     <div class="form-group">
                        <label>CallSign</label>
                        <input type="text" name="callsign" class="form-control" value="{{ $rsl->callsign }}">
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="form-group">
                        <label>Name of Company</label>
                        <input type="text" name="name_of_company" class="form-control" value="{{ $rsl->name_of_company }}">
                     </div>
                  </div>
                  <div class="col-md-12">
                     <div class="form-group">
                        <label>Mailing Address</label>
                        <input type="text" name="mailing_address" class="form-control" value="{{ $rsl->mailing_address }}">
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="form-group">
                        <label>Frequency Assign</label>
                        <textarea type="text" name="freq_duplex" class="form-control" value="">{{ $rsl->freq_duplex }}</textarea>
                     </div>
                  </div>

                  {{-- <div class="col-md-12">
                     <div class="form-group">
                        <label>Emission</label>
                        <input type="text" name="emission" class="form-control" value="{{ $rsl->emission }}">  
                         <select class="form-control" name="emission">
                                <option disabled selected>Select Emission</option>
                                @foreach ($emissions as $emissionId => $emission)
                                 <option value="{{ $emissionId }}" {{ $emission == $emissionId ? 'selected' : '' }}>{{ $emission }}</option>
                                @endforeach
                         </select>  
                     </div>
                  </div> --}}

                   <div class="col-md-12">
                     <div class="form-group {{ $errors->has('emission') ? 'has-error' : '' }}">
                        <label>Emission</label>
                        <input type="text" name="emission" class="form-control" value="{{ $rsl->emission }} {{ old('emission') }}">  
                        {{-- <select class="form-control" name="emission">
                                <option disabled selected>Select Emission</option>
                                @foreach ($emissions as $data)
                                    @foreach ($data as $emission)
                                          <option value="{{ $emission }}" {{ $rsl->emission == $emission ? 'selected' : '' }}>{{ $emission }}</option>
                                    @endforeach
                                @endforeach
                         </select> --}}
                          @if ($errors->has('emission'))
                               <span class="help-block">
                                 <strong style="color: red;">{{ $errors->first('emission') }}</strong>
                               </span>
                            @endif
                     </div>
                  </div>


                  <div class="col-md-12">
                     <div class="form-group">
                        <label>Location of Station</label>
                        <input type="text" name="location_of_station" class="form-control" value="{{ $rsl->location_of_station }}">
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label>E longitude 1</label>
                        <input type="text" name="Elong1" class="form-control" value="{{ $rsl->Elong1 }}">
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        <label>E longitude 2 </label>
                        <input type="text" name="Elong2" class="form-control" value="{{ $rsl->Elong2 }}">
                     </div>
                  </div>

               <div class="col-md-4">
                  <div class="form-group">
                     <label>E longitude 3</label>
                     <input type="text" name="Elong3" class="form-control" value="{{ $rsl->Elong3 }}">
                  </div>
               </div>

                <div class="col-md-4">
                  <div class="form-group">
                     <label>N Latitude 1</label>
                     <input type="text" name="Nlong1" class="form-control" value="{{ $rsl->Nlong1 }}">
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group">
                     <label>N Latitude 2</label>
                     <input type="text" name="Nlong2" class="form-control" value="{{ $rsl->Nlong2 }}">
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group">
                     <label>N Latitude 3</label>
                     <input type="text" name="Nlong3" class="form-control" value="{{ $rsl->Nlong3 }}">
                  </div>
               </div>
              {{--  <div class="col-md-12">
                  <div class="form-group">
                     <label>Station</label>
                     <input type="text" name="station" class="form-control" value="{{ $rsl->station }}">
                  </div>
               </div> --}}

                <div class="col-md-12">
                  <div class="form-group {{ $errors->has('station') ? 'has-error' : '' }}">
                     <label>Station</label>
                      <input type="text" name="station" class="form-control" value="{{ $rsl->station }}">  
                   {{--  <select class="form-control" name="station">
                            <option disabled selected>Select Station</option>
                           @foreach ($stations as $data)
                              @foreach ($data as $station)
                                    <option value="{{ $station }}" {{ $rsl->station == $station ? 'selected' : '' }}>{{ $station }}</option>
                              @endforeach
                           @endforeach
                     </select>
 --}}
                     @if ($errors->has('station'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('station') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>
               



               {{-- <div class="col-md-12">
                  <div class="form-group">
                     <label>Class</label>
                     <input type="text" name="class" class="form-control" value="{{ $rsl->class }}">
                  </div>
               </div> --}}

                <div class="col-md-12">
                  <div class="form-group {{ $errors->has('class') ? 'has-error' : '' }}">
                     <label>Class</label>
                     {{-- <input type="text" name="class" class="form-control" value="{{ old('class') }}"> --}}
                     <select class="form-control" name="class">
                        <option disabled selected>Select Class</option>
                           @foreach ($classes as $data)
                              @foreach ($data as $class)
                                    <option value="{{ $class }}" {{ $rsl->class == $class ? 'selected' : '' }}>{{ $class }}</option>
                              @endforeach
                           @endforeach
                     </select>
                     @if ($errors->has('class'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('class') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>

               <div class="col-md-12">
                  <div class="form-group">
                     <label>Service</label>
                     <input type="text" name="service" class="form-control" value="{{ $rsl->service }}">
                  </div>
               </div>

               <div class="col-md-12">
               <div class="form-group">
                  <label>Status</label>
                  <input type="text" name="status" class="form-control" value="{{ $rsl->status }}">
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group">
                  <label>Service Area</label>
                  <input type="text" name="service_area" class="form-control" value="{{ $rsl->service_area }}">
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group">
                  <label>Date Issued</label>
                  <input type="text" name="date_issued" id="datepicker_date_issued" class="form-control" value="{{ $rsl->date_issued }}">
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group">
                  <label>Effectivity From</label>
                  <input type="text" name="effectivity_from" id="datepicker_date_of_effectivity_from" class="form-control" value="{{ $rsl->effectivity_from }}">
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group">
                  <label>Effectivity To</label>
                  <input type="text" name="effectivity_to" id="datepicker_date_of_effectivity_to" class="form-control" value="{{ $rsl->effectivity_to }}">
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group">
                  <labe9l>Remarks</label>
                  <select class="form-control" name="remarks">
                     <option value="Select Remarks" selected="" disabled="">Select Remarks</option>
                     <option value="NEW" {{ $rsl->remarks == 'NEW' ? 'selected' : '' }}>NEW</option>
                     <option value="REN" {{ $rsl->remarks == 'REN' ? 'selected' : '' }}>REN</option>
                     <option value="MOD" {{ $rsl->remarks == 'MOD' ? 'selected' : '' }}>MOD</option>
                     <option value="DUP" {{ $rsl->remarks == 'DUP' ? 'selected' : '' }}>DUP</option>
                     <option value="REN/MOD" {{ $rsl->remarks == 'REN/MOD' ? 'selected' : '' }}>REN/MOD</option>
                     <option value="REN/DUP" {{ $rsl->remarks == 'REN/DUP' ? 'selected' : '' }}>REN/DUP</option>
                     <option value="MOD/DUP" {{ $rsl->remarks == 'MOD/DUP' ? 'selected' : '' }}>MOD/DUP</option>
                     <option value="REN/MOD/DUP" {{ $rsl->remarks == 'REN/MOD/DUP' ? 'selected' : '' }}>REN/MOD/DUP</option>
                  </select>
               </div>
               </div> 


                <div class="col-md-12">
               <div class="form-group">
                  <label>Equipment </label>
                  <input type="text" name="equipment" class="form-control" value="{{ $rsl->equipment }}">
               </div>
               </div>


              {{--   <div class="col-md-12">
               <div class="form-group">
                  <label>Frequency Range </label>
                   <input type="text" name="freq_range" class="form-control" value="{{ $rsl->freq_range }}">  
                   <select class="form-control" name="emission">
                          <option disabled selected>Select Frequency Range</option>
                          @foreach ($freqRanges as $frequencyId => $freqRange)
                           <option value="{{ $frequencyId }}" {{ $freqRange == $frequencyId ? 'selected' : '' }}>{{ $freqRange }}</option>
                          @endforeach
                   </select> - 
               </div>
               </div> --}}


                <div class="col-md-12">
               <div class="form-group {{ $errors->has('freq_range') ? 'has-error' : '' }}">
                  <label>Frequency Range </label>
                  <input type="text" name="freq_range" class="form-control" value="{{ $rsl->freq_range }}">   
            {{--     <select class="form-control" name="freq_range">
                                <option disabled selected>Select Frequency Range</option>
                           @foreach ($freqRanges as $data)
                              @foreach ($data as $freqRange)
                                    <option value="{{ $freqRange }}" {{ $rsl->freq_range == $freqRange ? 'selected' : '' }}>{{ $freqRange }}</option>
                              @endforeach
                           @endforeach
                         </select>  
 --}}
                   @if ($errors->has('freq_range'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('freq_range') }}</strong>
                      </span>
                  @endif
               </div>
               </div>


               <div class="col-md-12">
               <div class="form-group">
                  <label>Directivity</label>
                  <input type="text" name="directivity" class="form-control" value="{{ $rsl->directivity }}">
               </div>
               </div>

               {{-- <div class="col-md-12">
               <div class="form-group">
                  <label>Hag</label>
                  <input type="text" name="hag" class="form-control" value="{{ $rsl->hag }}">
               </div>
               </div> --}}

                <div class="col-md-12">
               <div class="form-group {{ $errors->has('hag') ? 'has-error' : '' }}">
                  <label>Hag</label>

                   {{-- <select class="form-control" name="hag">
                        <option disabled selected>Select Hag</option>
                        @foreach ($hags as $data)
                           @foreach ($data as $hag)
                                 <option value="{{ $hag }}" {{ $rsl->hag == $hag ? 'selected' : '' }}>{{ $hag }}</option>
                           @endforeach
                        @endforeach
                 </select> --}}

                  <input type="text" name="hag" class="form-control" value="{{ $rsl->hag }}">  
                  @if ($errors->has('hag'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('hag') }}</strong>
                      </span>
                  @endif
               </div>
               </div>



                {{-- <div class="col-md-12">
               <div class="form-group">
                  <label>Gain</label>
                  <input type="text" name="gain" class="form-control" value="{{ $rsl->gain }}">
               </div>
               </div> --}}

                <div class="col-md-12">
               <div class="form-group {{ $errors->has('gain') ? 'has-error' : '' }}">
                  <label>Gain</label>
                    <input type="text" name="gain" class="form-control" value="{{ $rsl->gain }}"> 

                  {{--  <select class="form-control" name="gain">
                        <option disabled selected>Select Gain</option>
                        @foreach ($gains as $data)
                           @foreach ($data as $gain)
                                 <option value="{{ $gain }}" {{ $rsl->gain == $gain ? 'selected' : '' }}>{{ $gain }}</option>
                           @endforeach
                        @endforeach
                 </select> --}}

                    @if ($errors->has('gain'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('gain') }}</strong>
                      </span>
                  @endif
               </div>
               </div>


              {{--  <div class="col-md-12">
               <div class="form-group">
                  <label>Antenna</label>
                  <input type="text" name="antenna" class="form-control" value="{{ $rsl->antenna }}">
               </div>
               </div> --}}

                <div class="col-md-12">
               <div class="form-group {{ $errors->has('antenna') ? 'has-error' : '' }}">
                  <label>Antenna</label>
{{-- 
                   <select class="form-control" name="antenna">
                        <option disabled selected>Select Antenna</option>
                        @foreach ($antennas as $data)
                           @foreach ($data as $antenna)
                                 <option value="{{ $antenna }}" {{ $rsl->antenna == $antenna ? 'selected' : '' }}>{{ $antenna }}</option>
                           @endforeach
                        @endforeach
                 </select> --}}
                   <input type="text" name="antenna" class="form-control" value="{{ $rsl->antenna }}"> 
                  @if ($errors->has('antenna'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('antenna') }}</strong>
                      </span>
                  @endif
               </div>
               </div>



               <div class="col-md-12">
               <div class="form-group">
                  <label>Power Output</label>
                  <input type="text" name="power_output" class="form-control" value="{{ $rsl->power_output }}">
               </div>
               </div>


                <div class="col-md-6">
               <div class="form-group">
                  <label>Note</label>
                  <textarea class="form-control" name="note">{{ $rsl->note }}</textarea>
               </div>
               </div>

                <div class="col-md-6">
               <div class="form-group">
                  <label>Possess / Construction</label>
                  <textarea class="form-control" name="possess">{{ $rsl->possess }}</textarea>
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group">
                  <label>Or No</label>
                  <input type="text" name="or_number" class="form-control" value="{{ $rsl->or_number }}">
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group">
                  <label>Or Date</label>
                  <input type="text" name="or_date" id="datepicker_ordate" class="form-control" value="{{ $rsl->or_date }}">
               </div>
               </div>
               <div class="col-md-4">
               <div class="form-group">
                  <label>Amount</label>
                  <input type="text" name="amount" class="form-control" value="{{ $rsl->amount }}">
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group">
                  <label>Serial No's</label>
                  <textarea type="text" name="serialno" class="form-control" style="height: 300px;">{{ $rsl->serialno }}</textarea>
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group">
                  <label>Contact No.</label>
                  <input type="number" name="contact_no" class="form-control" value="{{ $rsl->contact_no }}">
               </div>
               </div>

                <div class="col-md-12">
               <div class="form-group">
                  <button type="submit" class="btn btn-primary">Update</button>
               </div>
               </div>
                </div>
             </form>
         </div>
      </div>
   </div>



      <script>
       
      $( "#datepicker_ordate" ).datepicker();
      $( "#datepicker_date_expired" ).datepicker();
      $( "#datepicker_date_issued" ).datepicker();
      $( "#datepicker_date_of_effectivity_from" ).datepicker();
      $( "#datepicker_date_of_effectivity_to" ).datepicker();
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