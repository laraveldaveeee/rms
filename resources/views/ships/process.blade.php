@extends ('partials.app')
@section('content')

<div id="content" class="content">

<ol class="breadcrumb pull-right">
<li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
<li class="breadcrumb-item"><a href="javascript:;">Ship</a></li>
<li class="breadcrumb-item active">Process Ship </li>
</ol>

<h1 class="page-header">Process Ship <small></small></h1>


<div class="row">
 
   <div class="col-md-12">
             <div class="panel p-20">
            <h4 class="form-header"><span class="icon text-primary"><i class="fa fa-ship"></i></span>  Process Ship</h4>
        <div class="form-group">
        <a href="/ships" class="btn btn-inverse btn-sm" >Back to lists </a> 
        <a href="/ships/{{ $ship->shipid }}/pdf" class="btn btn-primary btn-sm" target="blank">Print </a> 
         
    </div>
   

<form action="/ships/{{ $ship->shipid }}" method="POST">
  @csrf
  {{ method_field('PATCH') }}
  <div class="row">
  <div class="col-md-12">


  <div class="form-group">
    <label>License Number</label>
    <input type="text" name="licenseno" class="form-control" value="{{ $ship->licenseno }}">
  </div>  
  </div>  

  <div class="col-md-12">


  <div class="form-group">
    <label>Ship Name</label>
    <input type="text" name="shipname" class="form-control" value="{{ $ship->shipname }}">
  </div>  
  </div>  

   <div class="col-md-12">

  <div class="form-group">
    <label>CallSign</label>
    <input type="text" name="callsign" class="form-control" value="{{ $ship->callsign }}">
  </div>  
  </div> 

   <div class="col-md-12">

  <div class="form-group">
    <label>Company/Owner</label>
    <input type="text" name="owner" class="form-control" value="{{ $ship->owner }}">
  </div>  
  </div> 

    <div class="col-md-12">

  <div class="form-group">
    <label>Public Corr. Cat</label>
    <input type="text" name="cat" class="form-control" value="{{ $ship->cat }}">
  </div>  
  </div> 

     <div class="col-md-12">

  <div class="form-group">
    <label>Class</label>
    <input type="text" name="class" class="form-control" value="{{ $ship->class }}">
  </div>  
  </div> 

   <div class="col-md-12">
  <div class="form-group">
    <hr>
    <h4>VHF</h4>
  </div>  
  </div>

{{-- 
   <div class="col-md-12">
  <div class="form-group">
     <label>Type of Equipment</label>
    <select class="form-control" name="type_of_equipment_main">
      <option value="" selected disabled>Select Class of Emission</option>
      <option value="VHF" {{ $ship->type_of_equipment_main == 'VHF' ? 'selected' : '' }} >VHF</option>
    </select>
  </div>  
  </div> --}}



 <div class="col-md-2">
  <div class="form-group">
     <label>Radio Equipment</label>
    <input type="" name="vhfeq" class="form-control" value="{{ $ship->vhfeq }}">
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group">
     <label>Serial No</label>
    <input type="" name="vhfsn" class="form-control" value="{{ $ship->vhfsn }}">
  </div>  
  </div>

 <div class="col-md-2">
  <div class="form-group">
     <label>Freq. Range</label>
    <input type="" name="vhffreqrange" class="form-control" value="{{ $ship->vhffreqrange }}">
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group">
     <label>Power</label>
    <input type="text" name="vhfpower" class="form-control" value="{{ $ship->vhfpower }}">
  </div>  
  </div>

   <div class="col-md-4">
  <div class="form-group">
     <label>Class of Emission</label>
    <input type="text" name="vhfclass" class="form-control" value="{{ $ship->vhfclass }}">
  </div>  
  </div>




    <div class="col-md-12">
  <div class="form-group">
    <hr>
    <h4>HF/SSB</h4>
  </div>  
  </div>


{{--    <div class="col-md-12">
  <div class="form-group">
     <label>Type of Equipment</label>
    <select class="form-control" name="type_of_equipment_emergency">
      <option value="" selected disabled>Select Class of Emission</option> 
      <option value="HF" {{ $ship->type_of_equipment_emergency == 'HF' ? 'selected' : '' }}>HF/SSB</option>
    </select>
  </div>  
  </div> --}}


 <div class="col-md-2">
  <div class="form-group">
     <label>Radio Equipment</label>
    <input type="" name="ssbeq" class="form-control" value="{{ $ship->ssbeq }}">
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group">
     <label>Serial No</label>
    <input type="" name="ssbsn" class="form-control" value="{{ $ship->ssbsn }}">
  </div>  
  </div>

 <div class="col-md-2">
  <div class="form-group">
     <label>Freq. Range</label>
    <input type="" name="ssbfreqrange" class="form-control" value="{{ $ship->ssbfreqrange }}">
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group">
     <label>Power</label>
    <input type="text" name="ssbpower" class="form-control"  value="{{ $ship->ssbpower }}">
  </div>  
  </div>

   <div class="col-md-4">
  <div class="form-group">
     <label>Class of Emission</label>
    <input type="text" name="ssbclass" class="form-control"  value="{{ $ship->ssbclass }}">
  </div>  
  </div>





    <div class="col-md-12">
  <div class="form-group">
    <hr>
    <h4>Other Equipments</h4>
  </div>  
  </div>


  {{--  <div class="col-md-12">
  <div class="form-group">
     <label>Type of Equipment</label>
    <select class="form-control" name="type_of_equipment_survival">
      <option value="" selected disabled>Select Class of Emission</option>
      <option value="VHF" {{ $ship->type_of_equipment_survival == 'VHF' ? 'selected' : '' }}>VHF</option>
      <option value="HF" {{ $ship->type_of_equipment_survival == 'HF' ? 'selected' : '' }}>HF</option>
      <option value="N/A" {{ $ship->type_of_equipment_survival == 'N/A' ? 'selected' : '' }}>N/A</option>
    </select>
  </div>  
  </div>
 --}}

 <div class="col-md-2">
  <div class="form-group">
     <label>Radio Equipment</label>
    <input type="" name="sureq" class="form-control" value="{{ $ship->sureq }}">
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group">
     <label>Serial No</label>
    <input type="" name="sursn" class="form-control" value="{{ $ship->sursn }}">
  </div>  
  </div>

 <div class="col-md-2">
  <div class="form-group">
     <label>Freq. Range</label>
    <input type="" name="surfreqrange" class="form-control" value="{{ $ship->surfreqrange }}">
  </div>  
  </div>
 <div class="col-md-2">
  <div class="form-group">
     <label>Power</label>
    <input type="text" name="surpower" class="form-control" value="{{ $ship->surpower }}">
  </div>  
  </div>

   <div class="col-md-4">
  <div class="form-group">
     <label>Class of Emission</label>
    <input type="text" name="surclass" class="form-control"  value="{{ $ship->surclass }}">
  </div>  
  </div>




 <div class="col-md-12">
  <div class="form-group {{ $errors->has('note') ? 'has-error' : '' }}">
     <label>Notes</label>
      <textarea class="form-control" name="note">{{ $ship->note }}</textarea>
    @if ($errors->has('note'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('note') }}</strong>
      </span>
     @endif
  </div>  
  </div>

{{--  <div class="col-md-12">
  <div class="form-group {{ $errors->has('others') ? 'has-error' : '' }}">
     <label>Others</label>
      <textarea class="form-control" name="others">{{ $ship->others }}</textarea>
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
      <input type="text"
       value="{{ $ship->mmsi_01 }}"
       class="form-control"
       name="mmsi_01"
       {{ !empty($ship->mmsi_01) ? 'disabled' : '' }}>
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
      <input type="text"
       value="{{ $ship->mmsi_02 }}"
       class="form-control"
       name="mmsi_02"
       {{ !empty($ship->mmsi_02) ? 'disabled' : '' }}>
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
      <input class="form-control" name="action_code"  value="{{ $ship->action_code }}"> 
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
      <input class="form-control" name="selective_call_numbers" value="{{ $ship->selective_call_numbers }}"> 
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
      <input class="form-control" name="satellite_numbers" value="{{ $ship->satellite_numbers }}"> 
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
      <input class="form-control" name="ntlx_numbers_notifying_admin" value="{{ $ship->ntlx_numbers_notifying_admin }}"> 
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
      <input class="form-control" name="territory_geographical_area_code" value="{{ $ship->territory_geographical_area_code }}"> 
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
      <input class="form-control" name="life_boats" value="{{ $ship->life_boats }}"> 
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
      <input class="form-control" name="radio_beacons" value="{{ $ship->radio_beacons }}"> 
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
      <input class="form-control" name="general_classification"  value="{{ $ship->general_classification }}"> 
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
      <input class="form-control" name="individual_classification" value="{{ $ship->individual_classification }}"> 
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
      <input class="form-control" name="nature_service"  value="{{ $ship->nature_service }}"> 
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
      <input class="form-control" name="service_available"  value="{{ $ship->service_available }}"> 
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
      <input class="form-control" name="service_hours" value="{{ $ship->service_hours }}"> 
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
      <input class="form-control" name="telegraph_transmission_freq_bands" value="{{ $ship->telegraph_transmission_freq_bands }}"> 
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
      <input class="form-control" name="telephone_transmission_freq_bands" value="{{ $ship->telephone_transmission_freq_bands }}"> 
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
      <input class="form-control" name="accounting_authority_identification_code" value="{{ $ship->accounting_authority_identification_code }}"> 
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
      <input class="form-control" name="aaic_satellite_communications" value="{{ $ship->aaic_satellite_communications }}"> 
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
      <input class="form-control" name="ex_ship_name" value="{{ $ship->ex_ship_name }}"> 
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
      <input class="form-control" name="ex_callsign" value="{{ $ship->ex_callsign }}"> 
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
      <input class="form-control" name="epirb_identification_code" value="{{ $ship->epirb_identification_code }}"> 
    @if ($errors->has('epirb_identification_code'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('epirb_identification_code') }}</strong>
      </span>
     @endif
  </div>  
  </div> 
  
 <div class="col-md-7">
  <div class="form-group {{ $errors->has('emergency_contact_person_ashore') ? 'has-error' : '' }}">
     <label>Emergency Contact Person ashore (Name & Address) </label>
      <input class="form-control" name="emergency_contact_person_ashore"  value="{{ $ship->emergency_contact_person_ashore }}"> 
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
      <input class="form-control" name="phone_number"  value="{{ $ship->phone_number }}"> 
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
      <input class="form-control" name="fax_number_email" value="{{ $ship->fax_number_email }}"> 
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
      <input class="form-control" name="alternative_emergency_telephone_number"  value="{{ $ship->alternative_emergency_telephone_number }}"> 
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
      <input class="form-control" name="capacity_persons_board"  value="{{ $ship->capacity_persons_board }}"> 
    @if ($errors->has('capacity_persons_board'))
      <span class="help-block">
        <strong style="color: red;">{{ $errors->first('capacity_persons_board') }}</strong>
      </span>
     @endif
  </div>  
  </div>  

  <div class="col-md-5">
  <div class="form-group {{ $errors->has('epirb_hex_id_code_mmsi') ? 'has-error' : '' }}">
     <label>EPIRB HEX ID CODE (one or multiple) MMSI  assigned to craft associated with a parent ship (one or multiple) </label>
      <input class="form-control" name="epirb_hex_id_code_mmsi" value="{{ $ship->epirb_hex_id_code_mmsi }}"> 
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
      <input class="form-control" name="identifies_handheld_vhf_transceivers" value="{{ $ship->identifies_handheld_vhf_transceivers }}"> 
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
      <input class="form-control" name="type_of_ship" value="{{ $ship->type_of_ship }}">  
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
      <input class="form-control" name="trading_area" value="{{ $ship->trading_area }}">  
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
      <input class="form-control" name="homeport" value="{{ $ship->homeport }}"> 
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
      <input class="form-control" name="builder" value="{{ $ship->builder }}"> 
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
      <input class="form-control" name="place_built" value="{{ $ship->place_built }}"> 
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
      <input class="form-control" name="year_built" value="{{ $ship->year_built }}"> 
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
      <input class="form-control" name="converted_modified_altered_rebuilt_by" value="{{ $ship->converted_modified_altered_rebuilt_by }}"> 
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
      <input class="form-control" name="former_ship_name" value="{{ $ship->former_ship_name }}"> 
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
      <input class="form-control" name="former_owner" value="{{ $ship->former_owner }}"> 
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
      <input class="form-control" name="number_masts" value="{{ $ship->number_masts }}"> 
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
      <input class="form-control" name="number_decks" value="{{ $ship->number_decks }}"> 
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
      <input class="form-control" name="hull_material" value="{{ $ship->hull_material }}"> 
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
      <input class="form-control" name="length_meter" value="{{ $ship->length_meter }}"> 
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
      <input class="form-control" name="breadth_meter" value="{{ $ship->breadth_meter }}"> 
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
      <input class="form-control" name="depth_meter" value="{{ $ship->depth_meter }}"> 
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
      <input class="form-control" name="gross_tonnage"  value="{{ $ship->gross_tonnage }}"> 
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
      <input class="form-control" name="net_tonnage" value="{{ $ship->net_tonnage }}"> 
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
      <input class="form-control" name="deadweight" value="{{ $ship->deadweight }}"> 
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
  <div class="form-group">
     <label>Or Number</label>
     <input type="text" name="orno" class="form-control" value="{{ $ship->orno }}"> 
  </div>  
  </div>
  <div class="col-md-4">
  <div class="form-group">
     <label>Date of Payment</label>
     <input type="text" id="dateofpayment" name="dateofpayment" class="form-control" value="{{ Carbon\Carbon::parse($ship->dateofpayment)->toFormattedDateString()}}">
  </div>  
  </div>
<div class="col-md-5">
  <div class="form-group">
     <label>Amount</label>
     <input type="text" name="amount" class="form-control" value="{{ $ship->amount }}">
  </div>  
  </div>
 {{--  <div class="col-md-3">
  <div class="form-group">
     <label>Expiration</label>
     <input type="text" id="datepicker_date_expired" name="expiration" class="form-control" value="{{ Carbon\Carbon::parse($ship->expiration)->toFormattedDateString() }}">
  </div>  
  </div> --}}
  <div class="col-md-3">
  <div class="form-group">
     <label>Processor</label>
     <input type="text" name="processor" class="form-control" value="{{ auth()->user()->name }}">
  </div>  
  </div> 
  <div class="col-md-3">
  <div class="form-group">
     <label>Date of Issuance</label>
     <input type="text" name="date_of_issuance" id="datepicker_date_of_issuance" class="form-control" value="{{ Carbon\Carbon::parse($ship->date_of_issuance)->toFormattedDateString() }}">
  </div>  
  </div>
  <div class="col-md-3">
  <div class="form-group">
     <label>Valid Until</label>
     <input type="text" name="valid_until" class="form-control" id="datepicker_date_valid_until" value="{{ Carbon\Carbon::parse($ship->valid_until)->toFormattedDateString() }}">
  </div>  
  </div>
 <div class="col-md-3">
  <div class="form-group">
     <label>Remarks</label>
     <select class="form-control" name="remarks">
      <option value="Select Remarks" selected disabled>Select Remarks</option>
     {{--   <option>NEW</option>
      <option>REN</option>
      <option>MOD</option>
      <option>REN/MOD</option>
      <option>REN/MOD/DUP</option>
      <option>DUP</option> --}}
      <option value="NEW" {{ $ship->remarks == 'NEW' ? 'selected' : '' }}>NEW</option>
        <option value="REN" {{ $ship->remarks == 'REN' ? 'selected' : '' }}>REN</option>
        <option value="MOD" {{ $ship->remarks == 'MOD' ? 'selected' : '' }}>MOD</option>
        <option value="DUP" {{ $ship->remarks == 'DUP' ? 'selected' : '' }}>DUP</option>
        <option value="REN/MOD" {{ $ship->remarks == 'REN/MOD' ? 'selected' : '' }}>REN/MOD</option>
        <option value="REN/MOD/DUP" {{ $ship->remarks == 'REN/MOD/DUP' ? 'selected' : '' }}>REN/MOD/DUP</option>
     </select>
  </div>  
  </div>

  <div class="col-md-3">
  <div class="form-group">
     <button type="submit" class="btn btn-primary">Update</button>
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


 