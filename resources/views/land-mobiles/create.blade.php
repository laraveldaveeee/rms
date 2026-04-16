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
 <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-list"></i></span>  Create FX LAND MOBILE</h4>
            <form method="POST" action="/land-mobiles">
               @csrf 
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-group {{ $errors->has('controlno') ? 'has-error' : '' }}">
                        <label>Control Number</label>
                        <input type="text" name="controlno" class="form-control" value="{{ old('controlno') }}" >
                             @if ($errors->has('controlno'))
                               <span class="help-block">
                                 <strong style="color: red;">{{ $errors->first('controlno') }}</strong>
                               </span>
                            @endif
                     </div>
                  </div>

                   <div class="col-md-6">
                     <div class="form-group {{ $errors->has('callsign') ? 'has-error' : '' }}">
                        <label>CallSign</label>
                        <input type="text" name="callsign" class="form-control" value="{{ old('callsign') }}">
                         @if ($errors->has('callsign'))
                               <span class="help-block">
                                 <strong style="color: red;">{{ $errors->first('callsign') }}</strong>
                               </span>
                            @endif
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="form-group {{ $errors->has('name_of_company') ? 'has-error' : '' }}">
                        <label>Name of Company</label>
                         <input type="text" name="name_of_company" class="form-control" value="{{ old('name_of_company') }}">  
                        {{-- <select class="form-control default-select2" name="name_of_company">
                            @foreach ($landMobiles as $name => $group)
                                <h2>{{ $name }}</h2> 
                                 <option {{ old('name_of_company') == $name ? "selected" : ""  }} value="{{ $name }}">{{ $name }}</option>
                            @endforeach
                        </select> --}}
                        @if ($errors->has('name_of_company'))
                               <span class="help-block">
                                 <strong style="color: red;">{{ $errors->first('name_of_company') }}</strong>
                               </span>
                            @endif
                     </div>
                  </div>
                  <div class="col-md-12">
                     <div class="form-group {{ $errors->has('mailing_address') ? 'has-error' : '' }}">
                        <label>Mailing Address</label>
                        <input type="text" name="mailing_address" class="form-control" value="{{ old('mailing_address') }}">
                        @if ($errors->has('mailing_address'))
                               <span class="help-block">
                                 <strong style="color: red;">{{ $errors->first('mailing_address') }}</strong>
                               </span>
                            @endif
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="form-group {{ $errors->has('freq_duplex') ? 'has-error' : '' }}">
                        <label>Frequency Assign</label>
                        <textarea type="text" name="freq_duplex" class="form-control" value="">{{ old('freq_duplex') }}</textarea>
                         @if ($errors->has('freq_duplex'))
                               <span class="help-block">
                                 <strong style="color: red;">{{ $errors->first('freq_duplex') }}</strong>
                               </span>
                            @endif
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="form-group {{ $errors->has('emission') ? 'has-error' : '' }}">
                        <label>Emission</label>
                         <input type="text" name="emission" class="form-control" value="{{ old('emission') }}">
                       {{--  <select class="form-control" name="emission">
                                <option disabled selected>Select Emission</option>
                                @foreach ($emissions as $keyId => $emission)
                                 <option {{ old('emission') == $emission ? "selected" : ""  }}>{{ $emission }}</option>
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
                     <div class="form-group {{ $errors->has('location_of_station') ? 'has-error' : '' }}">
                        <label>Location of Station</label>
                        <input type="text" name="location_of_station" class="form-control" value="{{ old('location_of_station') }}">
                        @if ($errors->has('location_of_station'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('location_of_station') }}</strong>
                            </span>
                        @endif
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group {{ $errors->has('Elong1') ? 'has-error' : '' }}">
                        <label>E longitude 1</label>
                        <input type="text" name="Elong1" class="form-control" value="{{ old('Elong1') }}">
                         @if ($errors->has('Elong1'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('Elong1') }}</strong>
                            </span>
                        @endif
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group {{ $errors->has('Elong2') ? 'has-error' : '' }}">
                        <label>E longitude 2 </label>
                        <input type="text" name="Elong2" class="form-control" value="{{ old('Elong2') }}">
                        @if ($errors->has('Elong2'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('Elong2') }}</strong>
                            </span>
                        @endif
                     </div>
                  </div>

               <div class="col-md-4">
                  <div class="form-group {{ $errors->has('Elong3') ? 'has-error' : '' }}">
                     <label>E longitude 3</label>
                     <input type="text" name="Elong3" class="form-control" value="{{ old('Elong3') }}">
                     @if ($errors->has('Elong3'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('Elong3') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>

                <div class="col-md-4">
                  <div class="form-group {{ $errors->has('Nlong1') ? 'has-error' : '' }}">
                     <label>N Latitude 1</label>
                     <input type="text" name="Nlong1" class="form-control" value="{{ old('Nlong1') }}">
                     @if ($errors->has('Nlong1'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('Nlong1') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group {{ $errors->has('Nlong2') ? 'has-error' : '' }}">
                     <label>N Latitude 2</label>
                     <input type="text" name="Nlong2" class="form-control" value="{{ old('Nlong2') }}">
                     @if ($errors->has('Nlong2'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('Nlong2') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group {{ $errors->has('Nlong3') ? 'has-error' : '' }}">
                     <label>N Latitude 3</label>
                     <input type="text" name="Nlong3" class="form-control" value="{{ old('Nlong3') }}">
                     @if ($errors->has('Nlong3'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('Nlong3') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group {{ $errors->has('station') ? 'has-error' : '' }}">
                     <label>Station</label>
                     {{-- <input type="text" name="station" class="form-control" value="{{ old('station') }}"> --}}
                    <select class="form-control" name="station">
                            <option disabled selected>Select Station</option>
                            @foreach ($stations as $keyId => $station)
                             <option {{ old('station') == $station ? "selected" : ""  }}>{{ $station }}</option>
                            @endforeach
                     </select>

                     @if ($errors->has('station'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('station') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>
               
               <div class="col-md-6">
                  <div class="form-group {{ $errors->has('class') ? 'has-error' : '' }}">
                     <label>Class</label>
                     {{-- <input type="text" name="class" class="form-control" value="{{ old('class') }}"> --}}
                     <select class="form-control" name="class">
                        <option disabled selected>Select Class</option>
                        @foreach ($class as $keyId => $classLandMobile)
                         <option  {{ old('class') == $classLandMobile ? "selected" : ""  }}>{{ $classLandMobile }}</option>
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
                  <div class="form-group {{ $errors->has('service') ? 'has-error' : '' }}">
                     <label>Service</label>
                     <input type="text" name="service" class="form-control" value="{{ old('service') }}" >
                      @if ($errors->has('service'))
                            <span class="help-block">
                              <strong style="color: red;">{{ $errors->first('service') }}</strong>
                            </span>
                        @endif
                  </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('status') ? 'has-error' : '' }}">
                  <label>Status</label>
                  <input type="text" name="status" class="form-control" value="{{ old('status') }}">
                  @if ($errors->has('status'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('status') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('service_area') ? 'has-error' : '' }}">
                  <label>Service Area</label>
                  <input type="text" name="service_area" class="form-control" value="{{ old('service_area') }}">
                  @if ($errors->has('service_area'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('service_area') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group {{ $errors->has('date_issued') ? 'has-error' : '' }}">
                  <label>Date Issued</label>
                  <input type="date" name="date_issued" id="" class="form-control" value="{{ old('date_issued') }}" >
                   @if ($errors->has('date_issued'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('date_issued') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group {{ $errors->has('effectivity_from') ? 'has-error' : '' }}">
                  <label>Effectivity From</label>
                  <input type="date" name="effectivity_from" id="" class="form-control" value="{{ old('effectivity_from') }}" >
                   @if ($errors->has('effectivity_from'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('effectivity_from') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group {{ $errors->has('effectivity_to') ? 'has-error' : '' }}">
                  <label>Effectivity To</label>
                  <input type="date" name="effectivity_to" id="" class="form-control" value="{{ old('effectivity_to') }}" >
                    @if ($errors->has('effectivity_to'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('effectivity_to') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
                  <labe9l>Remarks</label>
                  <select class="form-control" name="remarks">
                     <option value="Select Remarks" selected="" disabled="">Select Remarks</option>
                     <option {{ old('remarks') == 'NEW' ? "selected" : ""  }} value="NEW" >NEW</option>
                     <option {{ old('remarks') == 'REN' ? "selected" : ""  }} value="REN">REN</option>
                     <option {{ old('remarks') == 'MOD' ? "selected" : ""  }} value="MOD">MOD</option>
                     <option {{ old('remarks') == 'DUP' ? "selected" : ""  }} value="DUP">DUP</option>
                     <option {{ old('remarks') == 'REN/MOD' ? "selected" : ""  }} value="REN/MOD">REN/MOD</option>
                     <option {{ old('remarks') == 'REN/DUP' ? "selected" : ""  }} value="REN/DUP">REN/DUP</option>
                     <option {{ old('remarks') == 'MOD/DUP' ? "selected" : ""  }} value="MOD/DUP">MOD/DUP</option>
                     <option {{ old('remarks') == 'REN/MOD/DUP' ? "selected" : ""  }} value="REN/MOD/DUP">REN/MOD/DUP</option>
                  </select>
                  @if ($errors->has('remarks'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('remarks') }}</strong>
                      </span>
                  @endif
               </div>
               </div> 


                <div class="col-md-12">
               <div class="form-group {{ $errors->has('equipment') ? 'has-error' : '' }}">
                  <label>Equipment </label>
                  <input type="text" name="equipment" class="form-control" value="{{ old('equipment') }}">
                   @if ($errors->has('equipment'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('equipment') }}</strong>
                      </span>
                  @endif
               </div>
               </div>


                <div class="col-md-12">
               <div class="form-group {{ $errors->has('freq_range') ? 'has-error' : '' }}">
                  <label>Frequency Range </label>
                  {{-- <input type="text" name="freq_range" class="form-control" value="{{ old('freq_range') }}"> --}}
                  <select class="form-control" name="freq_range">
                                <option disabled selected>Select Frequency Range</option>
                                @foreach ($freqRanges as $keyId => $freqRange)
                                 <option {{ old('freq_range') == $freqRange ? "selected" : ""  }}>{{ $freqRange }}</option>
                                @endforeach
                         </select>

                   @if ($errors->has('freq_range'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('freq_range') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('directivity') ? 'has-error' : '' }}">
                  <label>Directivity</label>
                  <input type="text" name="directivity" class="form-control" value="{{ old('directivity') }}">
                  @if ($errors->has('directivity'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('directivity') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('hag') ? 'has-error' : '' }}">
                  <label>Hag</label>

                   {{-- <select class="form-control" name="hag">
                        <option disabled selected>Select Hag</option>
                        @foreach ($hags as $keyId => $hag)
                         <option {{ old('hag') == $hag ? "selected" : ""  }}>{{ $hag }}</option>
                        @endforeach
                 </select>
 --}}
                  <input type="text" name="hag" class="form-control" value="{{ old('hag') }}"> 
                  @if ($errors->has('hag'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('hag') }}</strong>
                      </span>
                  @endif
               </div>
               </div>


                <div class="col-md-12">
               <div class="form-group {{ $errors->has('gain') ? 'has-error' : '' }}">
                  <label>Gain</label>
                    <input type="text" name="gain" class="form-control" value="{{ old('gain') }}">  

                  {{--  <select class="form-control" name="gain">
                        <option disabled selected>Select Gain</option>
                        @foreach ($gains as $keyId => $gain)
                         <option {{ old('gain') == $gain ? "selected" : ""  }}>{{ $gain }}</option>
                        @endforeach
                 </select> --}}

                    @if ($errors->has('gain'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('gain') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('antenna') ? 'has-error' : '' }}">
                  <label>Antenna</label>

                 {{--   <select class="form-control" name="antenna">
                        <option disabled selected>Select Antenna</option>
                        @foreach ($antennas as $keyId => $antenna)
                         <option {{ old('antenna') == $antenna ? "selected" : ""  }}>{{ $antenna }}</option>
                        @endforeach
                 </select> --}}
                    <input type="text" name="antenna" class="form-control" value="{{ old('antenna') }}">  
                  @if ($errors->has('antenna'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('antenna') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-12">
               <div class="form-group {{ $errors->has('power_output') ? 'has-error' : '' }}">
                  <label>Power Output</label>
                  <input type="text" name="power_output" class="form-control" value="{{ old('power_output') }}">
                    @if ($errors->has('power_output'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('power_output') }}</strong>
                      </span>
                  @endif
               </div>
               </div>


                <div class="col-md-6">
               <div class="form-group">
                  <label>Note</label>
                  <textarea class="form-control" name="note">{{ old('note') }}</textarea>
               </div>
               </div>

                <div class="col-md-6">
               <div class="form-group {{ $errors->has('possess') ? 'has-error' : '' }}">
                  <label>Possess / Construction</label>
                  <textarea class="form-control" name="possess">{{ old('possess') }}</textarea>
                   @if ($errors->has('possess'))
                      <span class="help-block">
                        <strong style="color: red;">{{ $errors->first('possess') }}</strong>
                      </span>
                  @endif
               </div>
               </div>

               <div class="col-md-4">
               <div class="form-group {{ $errors->has('or_number') ? 'has-error' : '' }}">
                  <label>Or No</label>
                  <input type="text" name="or_number" class="form-control" value="{{ old('or_number') }}">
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
                  <input type="date" name="or_date" id="" class="form-control" value="{{ old('or_date') }}">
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
                  <label>Serial No's</label>
                  <textarea type="text" name="serialno" class="form-control" style="height: 300px;">{{ old('serialno') }}</textarea>
               </div>
               </div>

                 <div class="col-md-12">
               <div class="form-group">
                  <label>Contact No.</label>
                  <input type="number" name="contact_no" class="form-control" value="{{ old('contact_no') }}">
               </div>
               </div>

                <div class="col-md-12">
               <div class="form-group">
                  <button type="submit" class="btn btn-primary">Submit</button>
               </div>
               </div>
                </div>
             </form>
         </div>
      </div>
   </div>

     <script type="text/javascript">
        $(document).ready(function() {
            $(".default-select2").select2();
        });
     </script>

      <script>
       
      $( "#datepicker_ordate" ).datepicker();
      $( "#datepicker_date_expired" ).datepicker();
      $( "#datepicker_date_issued" ).datepicker();
      $( "#datepicker_date_of_effectivity_from" ).datepicker();
      $( "#datepicker_date_of_effectivity_to" ).datepicker();
      $( "#datepicker_birthdate" ).datepicker();
       
   </script>

  
   @endsection