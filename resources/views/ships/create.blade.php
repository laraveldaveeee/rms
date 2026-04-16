@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Ship</a></li>
<li class="breadcrumb-item active">New Ship </li>
</ol>

<h1 class="page-header">New Ship <small></small></h1>


<div class="row">
  <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-ship"></i></span>  Create Ship</h4>
   

<form action="/ships" method="POST">
  @csrf
  <div class="row">
  <div class="col-md-12">


  <div class="form-group{{ $errors->has('licenseno') ? 'has-error' : '' }} ">
    <label>License Number</label>
    <input type="text" name="licenseno" class="form-control" value="" >
    @if ($errors->has('licenseno'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('licenseno') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

  <div class="col-md-12">


  <div class="form-group{{ $errors->has('shipname') ? 'has-error' : '' }}">
    <label>Ship Name</label>
    <input type="text" name="shipname" class="form-control" value="">
    @if ($errors->has('shipname'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('shipname') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

   <div class="col-md-12">

  <div class="form-group {{ $errors->has('callsign') ? 'has-error' : '' }}">
    <label>CallSign</label>
    <input type="text" name="callsign" class="form-control" value="">
    @if ($errors->has('callsign'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('callsign') }}</strong>
      </span>
     @endif
  </div>  
  </div> 

   <div class="col-md-12">

  <div class="form-group {{ $errors->has('owner') ? 'has-error' : '' }}">
    <label>Company/Owner</label>
    <input type="text" name="owner" class="form-control" value="">
     @if ($errors->has('owner'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('owner') }}</strong>
      </span>
     @endif
  </div>  
  </div> 

    <div class="col-md-12">

  <div class="form-group {{ $errors->has('cat') ? 'has-error' : '' }}">
    <label>Public Corr. Cat</label>
    <input type="text" name="cat" class="form-control" value="">
    @if ($errors->has('owner'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('owner') }}</strong>
      </span>
     @endif
  </div>  
  </div> 

     <div class="col-md-12">

  <div class="form-group {{ $errors->has('class') ? 'has-error' : '' }}">
    <label>Class</label>
    <input type="text" name="class" class="form-control" value="">
    @if ($errors->has('class'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('class') }}</strong>
      </span>
     @endif
  </div>  
  </div> 

   <div class="col-md-12">
  <div class="form-group">
    <hr>
    <h4>VHF</h4>
  </div>  
  </div>


 {{--   <div class="col-md-12">
  <div class="form-group {{ $errors->has('type_of_equipment_main') ? 'has-error' : '' }}">
     <label>Type of Equipment</label>
    <select class="form-control" name="type_of_equipment_main" >
      <option value="VHF" selected>VHF</option>
    </select>
      @if ($errors->has('type_of_equipment_main'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('type_of_equipment_main') }}</strong>
      </span>
     @endif
  </div>  
  </div> --}}


  <div class="col-md-2">
  <div class="form-group {{ $errors->has('vhfeq') ? 'has-error' : '' }}">
     <label>Radio Equipment</label>
    <input type="" name="vhfeq" class="form-control">
    @if ($errors->has('vhfeq'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('vhfeq') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('vhfsn') ? 'has-error' : '' }}">
     <label>Serial No</label>
    <input type="" name="vhfsn" class="form-control">
     @if ($errors->has('vhfsn'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('vhfsn') }}</strong>
      </span>
     @endif
  </div>  
  </div>

 <div class="col-md-2">
  <div class="form-group {{ $errors->has('vhffreqrange') ? 'has-error' : '' }}">
     <label>Freq. Range</label>
    <input type="" name="vhffreqrange" class="form-control">
     @if ($errors->has('vhffreqrange'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('vhffreqrange') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('vhfpower') ? 'has-error' : '' }}">
     <label>Power</label>
    <input type="text" name="vhfpower" class="form-control">
     @if ($errors->has('vhfpower'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('vhfpower') }}</strong>
      </span>
     @endif
  </div>  
  </div>

   <div class="col-md-4">
  <div class="form-group {{ $errors->has('vhfclass') ? 'has-error' : '' }}">
     <label>Class of Emission</label>
    <input type="text" name="vhfclass" class="form-control">
    @if ($errors->has('vhfclass'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('vhfclass') }}</strong>
      </span>
     @endif
  </div>  
  </div>





<div class="col-md-12">
  <div class="form-group">
    <hr>
    <h4>HF/SSB</h4>
  </div>  
  </div>

{{-- 
 
 <div class="col-md-12">
  <div class="form-group {{ $errors->has('type_of_equipment_emergency') ? 'has-error' : '' }}">
     <label>Type of Equipment</label>
    <select class="form-control" name="type_of_equipment_emergency"> 
      <option value="HF">HF</option>
    </select>
    @if ($errors->has('type_of_equipment_emergency'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('type_of_equipment_emergency') }}</strong>
      </span>
     @endif
  </div>  
  </div> --}}


 <div class="col-md-2">
  <div class="form-group {{ $errors->has('ssbeq') ? 'has-error' : '' }}">
     <label>Radio Equipment</label>
    <input type="" name="ssbeq" class="form-control">
    @if ($errors->has('ssbeq'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ssbeq') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('ssbsn') ? 'has-error' : '' }}">
     <label>Serial No</label>
    <input type="" name="ssbsn" class="form-control">
     @if ($errors->has('ssbsn'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ssbsn') }}</strong>
      </span>
     @endif
  </div>  
  </div>

 <div class="col-md-2">
  <div class="form-group {{ $errors->has('ssbfreqrange') ? 'has-error' : '' }}">
     <label>Freq. Range</label>
    <input type="" name="ssbfreqrange" class="form-control">
     @if ($errors->has('ssbfreqrange'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ssbfreqrange') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('ssbpower') ? 'has-error' : '' }}">
     <label>Power</label>
    <input type="text" name="ssbpower" class="form-control">
    @if ($errors->has('ssbpower'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ssbpower') }}</strong>
      </span>
     @endif
  </div>  
  </div>

   <div class="col-md-4">
  <div class="form-group {{ $errors->has('ssbclass') ? 'has-error' : '' }}">
     <label>Class of Emission</label>
    <input type="text" name="ssbclass" class="form-control">
    @if ($errors->has('ssbclass'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ssbclass') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 
 
    {{-- <div class="col-md-12">
  <div class="form-group ">
    <label>Emergency Trasnmiter (Very High)</label>
    <hr>
  </div>  
  </div> --}}





    <div class="col-md-12">
  <div class="form-group">
    <hr>
    <h4>Other Equipments</h4>
  </div>  
  </div>

{{--      <div class="col-md-12">
    <div class="form-group {{ $errors->has('type_of_equipment_survival') ? 'has-error' : '' }}">
       <label>Type of Equipment</label>
      <select class="form-control" name="type_of_equipment_survival">
        <option value="" selected disabled>Select Class of Emission</option>
        <option value="VHF">VHF</option>
        <option value="HF">HF</option>
        <option value="N/A">N/A</option>
      </select>
      @if ($errors->has('type_of_equipment_survival'))
        <span class="help-block">
          <strong style="color: red;">{{ $errors->first('type_of_equipment_survival') }}</strong>
        </span>
       @endif
    </div>  
    </div> --}}
    
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('sureq') ? 'has-error' : '' }}">
     <label>Radio Equipment</label>
    <input type="" name="sureq" class="form-control">
    @if ($errors->has('sureq'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('sureq') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('sursn') ? 'has-error' : '' }}">
     <label>Serial No</label>
    <input type="" name="sursn" class="form-control">
     @if ($errors->has('sursn'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('sursn') }}</strong>
      </span>
     @endif
  </div>  
  </div>

 <div class="col-md-2 {{ $errors->has('surfreqrange') ? 'has-error' : '' }}">
  <div class="form-group">
     <label>Freq. Range</label>
    <input type="" name="surfreqrange" class="form-control">
     @if ($errors->has('surfreqrange'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('surfreqrange') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('surpower') ? 'has-error' : '' }}">
     <label>Power</label>
    <input type="text" name="surpower" class="form-control">
     @if ($errors->has('surpower'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('surpower') }}</strong>
      </span>
     @endif
  </div>  
  </div>

   <div class="col-md-4">
  <div class="form-group {{ $errors->has('surclass') ? 'has-error' : '' }}">
     <label>Class of Emission</label>
    <input type="text" name="surclass" class="form-control">
    @if ($errors->has('surclass'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('surclass') }}</strong>
      </span>
     @endif
  </div>  
  </div>



 <div class="col-md-12">
  <div class="form-group {{ $errors->has('note') ? 'has-error' : '' }}">
     <label>Notes</label>
      <textarea class="form-control" name="note">
     1. To communicate with any duly authorized ship and public stations. 
     2. The above-mentioned station is hereby required to maintain continous radio wath on all available distress channels during vessels navigation.
     3. The actual operation of this station shall be carried at all times by a duly licensed radio operator.
     4. This license is issued subject to inspection of the radio station at any responsible time.
     5. Any discrepancy(ies) found at the time of inspection will cause revocation of this license. 


      </textarea>
    @if ($errors->has('note'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('note') }}</strong>
      </span>
     @endif
  </div>  
  </div>
{{-- 
 <div class="col-md-12">
  <div class="form-group {{ $errors->has('others') ? 'has-error' : '' }}">
     <label>Others</label>
      <textarea class="form-control" name="others"></textarea>
    @if ($errors->has('others'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('others') }}</strong>
      </span>
     @endif
  </div>  
  </div> --}}


<div class="col-md-1">
  <div class="form-group {{ $errors->has('mmsi_01') ? 'has-error' : '' }}">
     <label>MMSI 001</label>
      <input type="text" class="form-control" name="mmsi_01">
    @if ($errors->has('mmsi_01'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('mmsi_01') }}</strong>
      </span>
     @endif
  </div>  
  </div>


<div class="col-md-1">
  <div class="form-group {{ $errors->has('mmsi_02') ? 'has-error' : '' }}">
     <label>MMSI 002</label>
      <input type="text" class="form-control" name="mmsi_02">
    @if ($errors->has('mmsi_02'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('mmsi_02') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-1 ">
  <div class="form-group {{ $errors->has('action_code') ? 'has-error' : '' }}">
     <label>Action Code:</label>
      <input class="form-control" name="action_code"> 
    @if ($errors->has('action_code'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('action_code') }}</strong>
      </span>
     @endif
  </div>  
  </div>

  <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('selective_call_numbers') ? 'has-error' : '' }}">
     <label>Selective Call Numbers:</label>
      <input class="form-control" name="selective_call_numbers"> 
    @if ($errors->has('selective_call_numbers'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('selective_call_numbers') }}</strong>
      </span>
     @endif
  </div>  
  </div>

  <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('satellite_numbers') ? 'has-error' : '' }}">
     <label>Satellite Numbers:</label>
      <input class="form-control" name="satellite_numbers"> 
    @if ($errors->has('satellite_numbers'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('satellite_numbers') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

  <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('ntlx_numbers_notifying_admin') ? 'has-error' : '' }}">
     <label>NTLX Number Notifying Administration :</label>
      <input class="form-control" name="ntlx_numbers_notifying_admin"> 
    @if ($errors->has('ntlx_numbers_notifying_admin'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ntlx_numbers_notifying_admin') }}</strong>
      </span>
     @endif
  </div>  
  </div>
    <div class="col-md-3 ">
  <div class="form-group {{ $errors->has('territory_geographical_area_code') ? 'has-error' : '' }}">
     <label>Territory or Geographical Area code :</label>
      <input class="form-control" name="territory_geographical_area_code"> 
    @if ($errors->has('territory_geographical_area_code'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('territory_geographical_area_code') }}</strong>
      </span>
     @endif
  </div>  
  </div>

   <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('life_boats ') ? 'has-error' : '' }}">
     <label>Life Boats :</label>
      <input class="form-control" name="life_boats"> 
    @if ($errors->has('life_boats'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('life_boats') }}</strong>
      </span>
     @endif
  </div>  
  </div>


   <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('radio_beacons') ? 'has-error' : '' }}">
     <label>Radio Beacons (EPIRBs)  :</label>
      <input class="form-control" name="radio_beacons"> 
    @if ($errors->has('radio_beacons'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('radio_beacons') }}</strong>
      </span>
     @endif
  </div>  
  </div>

     <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('general_classification') ? 'has-error' : '' }}">
     <label>General Classification FV :</label>
      <input class="form-control" name="general_classification"> 
    @if ($errors->has('general_classification'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('general_classification') }}</strong>
      </span>
     @endif
  </div>  
  </div>
     <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('individual_classification') ? 'has-error' : '' }}">
     <label>Individual Classification:</label>
      <input class="form-control" name="individual_classification"> 
    @if ($errors->has('individual_classification'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('individual_classification') }}</strong>
      </span>
     @endif
  </div>  
  </div>
     <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('nature_service') ? 'has-error' : '' }}">
     <label>Nature Service</label>
      <input class="form-control" name="nature_service"> 
    @if ($errors->has('nature_service'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('nature_service') }}</strong>
      </span>
     @endif
  </div>  
  </div>   

  <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('service_available') ? 'has-error' : '' }}">
     <label>Service Available</label>
      <input class="form-control" name="service_available"> 
    @if ($errors->has('service_available'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('service_available') }}</strong>
      </span>
     @endif
  </div>  
  </div>

  <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('service_hours') ? 'has-error' : '' }}">
     <label>Service Hours</label>
      <input class="form-control" name="service_hours"> 
    @if ($errors->has('service_hours'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('service_hours') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('telegraph_transmission_freq_bands') ? 'has-error' : '' }}">
     <label>Telegraph transmission frequency bands</label>
      <input class="form-control" name="telegraph_transmission_freq_bands"> 
    @if ($errors->has('telegraph_transmission_freq_bands'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('telegraph_transmission_freq_bands') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2 ">
  <div class="form-group {{ $errors->has('telephone_transmission_freq_bands') ? 'has-error' : '' }}">
     <label>Telephone transmission frequency bands</label>
      <input class="form-control" name="telephone_transmission_freq_bands"> 
    @if ($errors->has('telephone_transmission_freq_bands'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('telephone_transmission_freq_bands') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-3 ">
  <div class="form-group {{ $errors->has('accounting_authority_identification_code') ? 'has-error' : '' }}">
     <label>Accounting Authority Identification Code - (AAIC) </label>
      <input class="form-control" name="accounting_authority_identification_code"> 
    @if ($errors->has('accounting_authority_identification_code'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('accounting_authority_identification_code') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-3 ">
  <div class="form-group {{ $errors->has('aaic_satellite_communications') ? 'has-error' : '' }}">
     <label>AAIC used for Satellite Communications  </label>
      <input class="form-control" name="aaic_satellite_communications"> 
    @if ($errors->has('aaic_satellite_communications'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('aaic_satellite_communications') }}</strong>
      </span>
     @endif
  </div>  
  </div> 

  <div class="col-md-2">
  <div class="form-group {{ $errors->has('ex_ship_name') ? 'has-error' : '' }}">
     <label>Ex Ship Name </label>
      <input class="form-control" name="ex_ship_name"> 
    @if ($errors->has('ex_ship_name'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ex_ship_name') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-2">
  <div class="form-group {{ $errors->has('ex_callsign') ? 'has-error' : '' }}">
     <label>Ex Call Sign  </label>
      <input class="form-control" name="ex_callsign"> 
    @if ($errors->has('ex_callsign'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('ex_callsign') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-2">
  <div class="form-group {{ $errors->has('epirb_identification_code') ? 'has-error' : '' }}">
     <label>EPIRB Identification code  </label>
      <input class="form-control" name="epirb_identification_code"> 
    @if ($errors->has('epirb_identification_code'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('epirb_identification_code') }}</strong>
      </span>
     @endif
  </div>  
  </div>  
 <div class="col-md-3">
  <div class="form-group {{ $errors->has('emergency_contact_person_ashore') ? 'has-error' : '' }}">
     <label>Emergency Contact Person ashore (Name & Address) </label>
      <input class="form-control" name="emergency_contact_person_ashore"> 
    @if ($errors->has('emergency_contact_person_ashore'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('emergency_contact_person_ashore') }}</strong>
      </span>
     @endif
  </div>  
  </div>

  <div class="col-md-1">
  <div class="form-group {{ $errors->has('phone_number') ? 'has-error' : '' }}">
     <label>Phone Number </label>
      <input class="form-control" name="phone_number"> 
    @if ($errors->has('phone_number'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('phone_number') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

  <div class="col-md-2">
  <div class="form-group {{ $errors->has('fax_number_email') ? 'has-error' : '' }}">
     <label>Fax Number/Email </label>
      <input class="form-control" name="fax_number_email"> 
    @if ($errors->has('fax_number_email'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('fax_number_email') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

  <div class="col-md-3">
  <div class="form-group {{ $errors->has('alternative_emergency_telephone_number') ? 'has-error' : '' }}">
     <label>Alternative 24-hour emergency telephone number  </label>
      <input class="form-control" name="alternative_emergency_telephone_number"> 
    @if ($errors->has('alternative_emergency_telephone_number'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('alternative_emergency_telephone_number') }}</strong>
      </span>
     @endif
  </div>  
  </div>  
  <div class="col-md-2">
  <div class="form-group {{ $errors->has('capacity_persons_board') ? 'has-error' : '' }}">
     <label>Capacity for persons on board   </label>
      <input class="form-control" name="capacity_persons_board"> 
    @if ($errors->has('capacity_persons_board'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('capacity_persons_board') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

  <div class="col-md-7">
  <div class="form-group {{ $errors->has('epirb_hex_id_code_mmsi') ? 'has-error' : '' }}">
     <label>EPIRB HEX ID CODE (one or multiple) MMSI  assigned to craft associated with a parent ship (one or multiple) </label>
      <input class="form-control" name="epirb_hex_id_code_mmsi"> 
    @if ($errors->has('epirb_hex_id_code_mmsi'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('epirb_hex_id_code_mmsi') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-12">
  <div class="form-group {{ $errors->has('identifies_handheld_vhf_transceivers') ? 'has-error' : '' }}">
     <label>Identities for handheld VHF transceivers (one or multiple) </label>
      <input class="form-control" name="identifies_handheld_vhf_transceivers"> 
    @if ($errors->has('identifies_handheld_vhf_transceivers'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('identifies_handheld_vhf_transceivers') }}</strong>
      </span>
     @endif
  </div>  
  </div>

  <div class="col-md-12">
<div class="form-group">
    <hr>
    <h4>General Particulars</h4>
</div>
</div>
 <div class="col-md-4">
  <div class="form-group {{ $errors->has('type_of_ship') ? 'has-error' : '' }}">
     <label>Type of Ship </label>
      <input class="form-control" name="type_of_ship" required> 
    @if ($errors->has('type_of_ship'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('type_of_ship') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('trading_area') ? 'has-error' : '' }}">
     <label>Trading Area </label>
      <input class="form-control" name="trading_area" required> 
    @if ($errors->has('trading_area'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('trading_area') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-4">
  <div class="form-group {{ $errors->has('homeport') ? 'has-error' : '' }}">
     <label>Home Port </label>
      <input class="form-control" name="homeport" required> 
    @if ($errors->has('homeport'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('homeport') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-4">
  <div class="form-group {{ $errors->has('builder') ? 'has-error' : '' }}">
     <label>Builder </label>
      <input class="form-control" name="builder" required> 
    @if ($errors->has('builder'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('builder') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-4">
  <div class="form-group {{ $errors->has('place_built') ? 'has-error' : '' }}">
     <label>Place Built </label>
      <input class="form-control" name="place_built" required> 
    @if ($errors->has('place_built'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('place_built') }}</strong>
      </span>
     @endif
  </div>  
  </div> 
  <div class="col-md-4">
  <div class="form-group {{ $errors->has('year_built') ? 'has-error' : '' }}">
     <label>Year Built </label>
      <input class="form-control" name="year_built" required> 
    @if ($errors->has('year_built'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('year_built') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-4">
  <div class="form-group {{ $errors->has('converted_modified_altered_rebuilt_by') ? 'has-error' : '' }}">
     <label>Converted Modified Altered Rebuilt By </label>
      <input class="form-control" name="converted_modified_altered_rebuilt_by" required> 
    @if ($errors->has('converted_modified_altered_rebuilt_by'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('converted_modified_altered_rebuilt_by') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-4">
  <div class="form-group {{ $errors->has('former_ship_name') ? 'has-error' : '' }}">
     <label>Former Ship Name </label>
      <input class="form-control" name="former_ship_name" required> 
    @if ($errors->has('former_ship_name'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('former_ship_name') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('former_owner') ? 'has-error' : '' }}">
     <label>Former Owner </label>
      <input class="form-control" name="former_owner" required> 
    @if ($errors->has('former_owner'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('former_owner') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('number_masts') ? 'has-error' : '' }}">
     <label>Number Mast </label>
      <input class="form-control" name="number_masts" required> 
    @if ($errors->has('number_masts'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('number_masts') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('number_decks') ? 'has-error' : '' }}">
     <label>Number Deck </label>
      <input class="form-control" name="number_decks" required> 
    @if ($errors->has('number_decks'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('number_decks') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-4">
  <div class="form-group {{ $errors->has('hull_material') ? 'has-error' : '' }}">
     <label>Hull Material </label>
      <input class="form-control" name="hull_material" required> 
    @if ($errors->has('hull_material'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('hull_material') }}</strong>
      </span>
     @endif
  </div>  
  </div>

<div class="col-md-2">
  <div class="form-group {{ $errors->has('length_meter') ? 'has-error' : '' }}">
     <label>Length Meter </label>
      <input class="form-control" name="length_meter" required> 
    @if ($errors->has('length_meter'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('length_meter') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-2">
  <div class="form-group {{ $errors->has('breadth_meter') ? 'has-error' : '' }}">
     <label>Breadth Meter </label>
      <input class="form-control" name="breadth_meter" required> 
    @if ($errors->has('breadth_meter'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('breadth_meter') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-2">
  <div class="form-group {{ $errors->has('depth_meter') ? 'has-error' : '' }}">
     <label>Depth Meter </label>
      <input class="form-control" name="depth_meter" required> 
    @if ($errors->has('depth_meter'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('depth_meter') }}</strong>
      </span>
     @endif
  </div>  
  </div>

    <div class="col-md-2">
  <div class="form-group {{ $errors->has('gross_tonnage') ? 'has-error' : '' }}">
     <label>Gross Tonnage (no decimals) </label>
      <input class="form-control" name="gross_tonnage" required> 
    @if ($errors->has('gross_tonnage'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('gross_tonnage') }}</strong>
      </span>
     @endif
  </div>  
  </div>

 <div class="col-md-2">
  <div class="form-group {{ $errors->has('net_tonnage') ? 'has-error' : '' }}">
     <label>Net Tonnage </label>
      <input class="form-control" name="net_tonnage" required> 
    @if ($errors->has('net_tonnage'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('net_tonnage') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group {{ $errors->has('deadweight') ? 'has-error' : '' }}">
     <label>Dead Weight </label>
      <input class="form-control" name="deadweight" required> 
    @if ($errors->has('deadweight'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('deadweight') }}</strong>
      </span>
     @endif
  </div>  
  </div>



   <div class="col-md-12">
  <div class="form-group">
     <hr>
     <label>PAID UNDER</label>
  </div>  
  </div>

   <div class="col-md-3">
  <div class="form-group {{ $errors->has('orno') ? 'has-error' : '' }}">
     <label>Or Number</label>
     <input type="text" name="orno" class="form-control">
     @if ($errors->has('orno'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('orno') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-3">
  <div class="form-group {{ $errors->has('dateofpayment') ? 'has-error' : '' }}">
     <label>Date of Payment</label>
     <input type="date" name="dateofpayment" class="form-control">
      @if ($errors->has('dateofpayment'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('dateofpayment') }}</strong>
      </span>
     @endif
  </div>  
  </div>
<div class="col-md-3">
  <div class="form-group {{ $errors->has('amount') ? 'has-error' : '' }}">
     <label>Amount</label>
     <input type="text" name="amount" class="form-control">
     @if ($errors->has('amount'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('amount') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-3">
  <div class="form-group {{ $errors->has('expiration') ? 'has-error' : '' }}">
     <label>Expiration</label>
     <input type="date" name="expiration" class="form-control">
     @if ($errors->has('expiration'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('expiration') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-3">
  <div class="form-group {{ $errors->has('processor') ? 'has-error' : '' }}">
     <label>Processor</label>
     <input type="text" name="processor" class="form-control" value="{{ auth()->user()->name }}">
     @if ($errors->has('processor'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('processor') }}</strong>
      </span>
     @endif
  </div>  
  </div> 
  <div class="col-md-3">
  <div class="form-group {{ $errors->has('date_of_issuance') ? 'has-error' : '' }}">
     <label>Date of Issuance</label>
     <input type="date" name="date_of_issuance" class="form-control" value="">
      @if ($errors->has('date_of_issuance'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('date_of_issuance') }}</strong>
      </span>
     @endif
  </div>  
  </div>
  <div class="col-md-3">
  <div class="form-group {{ $errors->has('valid_until') ? 'has-error' : '' }}">
     <label>Valid Until</label>
     <input type="date" name="valid_until" class="form-control" value="">
     @if ($errors->has('valid_until'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('valid_until') }}</strong>
      </span>
     @endif
  </div>  
  </div>
 <div class="col-md-3">
  <div class="form-group {{ $errors->has('remarks') ? 'has-error' : '' }}">
     <label>Remarks</label>
     <select class="form-control" name="remarks">
      <option value="Select Remarks" selected disabled>Select Remarks</option>
      <option>NEW</option>
      <option>REN</option>
      <option>MOD</option>
      <option>REN/MOD</option>
      <option>REN/MOD/DUP</option>
      <option>DUP</option>
     </select>
     @if ($errors->has('remarks'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('remarks') }}</strong>
      </span>
     @endif
  </div>  
  </div>

  <div class="col-md-3">
  <div class="form-group">
     <button type="submit" class="btn btn-primary">Submit</button>
  </div>  
  </div>


@endsection