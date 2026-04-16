<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
class ShipController extends Controller
{
    public function index()
    {

           //$rlms = DB::table('ntc_rlm')->get();
        if (request()->ajax()) {
            $ships = DB::table('ntc_tupa');
            return Datatables::of($ships)
                ->addColumn('action', function ($ship) {
                    return view('ships.actions.action', compact('ship'));
                })
                ->make(true);
        } 

    	
    	return view('ships.index');
    }

    public function show($ship)
    {
    	$ship = DB::table('ntc_tupa')->where('shipid', $ship)->first();
    	return view('ships.show', compact('ship'));
    }

    public function create()
    {
        return view('ships.create');
    }

    public function store()
    {

        $this->validate(request(), [
            'licenseno' => 'required',
            'shipname' => 'required',
            'callsign' => 'required',
            'owner' => 'required',
            'cat' => 'required',
            // 'class' => 'required',
            // 'ssbeq' => 'required',
            // 'ssbsn' => 'required',
            // 'ssbfreqrange' => 'required',
            // 'ssbpower' => 'required',
            // 'ssbclass' => 'required',
            // 'type_of_equipment_main' => 'required',
            // 'vhfeq' => 'required',
            // 'vhfsn' => 'required',
            // 'vhffreqrange' => 'required',
            // 'vhfpower' => 'required',
            // 'vhfclass' => 'required',
            // 'type_of_equipment_emergency' => 'required',
            // 'sureq' => 'required',
            // 'sursn' => 'required',
            // 'surfreqrange' => 'required',
            // 'surpower' => 'required',
            // 'surclass' => 'required',
            // 'type_of_equipment_survival' => 'required',
            'orno' => 'required',
            'dateofpayment' => 'required',
            'amount' => 'required',
            // 'expiration' => 'required',
            'processor' => 'required',
            'date_of_issuance' => 'required',
            'valid_until' => 'required',
            'remarks' => 'required',
             
        ]);

         $ship = DB::table('ntc_tupa')->first(); 

         $ship = DB::table('ntc_tupa')
                    ->where('shipid', $ship)
                    ->insertGetId([
                        'licenseno'  => request('licenseno'),
                        'shipname'  => request('shipname'),
                        'callsign'  => request('callsign'),
                        'owner'  => request('owner'),
                        'cat'  => request('cat'),
                        'class'  => request('class'),
                        'ssbeq'  => request('ssbeq'),
                        'ssbsn'  => request('ssbsn'),
                        'ssbfreqrange'  => request('ssbfreqrange'),
                        'ssbpower'  => request('ssbpower'),
                        'ssbclass'  => request('ssbclass'),
                        'type_of_equipment_main'  => request('type_of_equipment_main'),
                        'vhfeq'  => request('vhfeq'),
                        'vhfsn'  => request('vhfsn'),
                        'vhffreqrange'  => request('vhffreqrange'),
                        'vhfpower'  => request('vhfpower'),
                        'vhfclass'  => request('vhfclass'),
                        'type_of_equipment_emergency'  => request('type_of_equipment_emergency'),
                        'sureq'  => request('sureq'),
                        'sursn'  => request('sursn'),
                        'surfreqrange'  => request('surfreqrange'),
                        'surpower'  => request('surpower'),
                        'surclass'  => request('surclass'),
                        'note'  => request('note'),
                        'others'  => request('others'),
                        'type_of_equipment_survival'  => 'SRT',
                        'orno'  => request('orno'),
                        'dateofpayment'  => request('dateofpayment'),
                        'amount'  => request('amount'),
                        // 'expiration'  => request('expiration'),
                        'processor'  => request('processor'),
                        'date_of_issuance'  => request('date_of_issuance'),
                        'valid_until'  => request('valid_until'),
                        'remarks'  => request('remarks'),
                        'mmsi_01'  => request('mmsi_01'),
                        'mmsi_02'  => request('mmsi_02'),
                        'date_updated'  => \Carbon\Carbon::now(),
                        'action_code'   => request('action_code'),
                        'selective_call_numbers'   => request('selective_call_numbers'),
                        'satellite_numbers'   => request('satellite_numbers'),
                        'ntlx_numbers_notifying_admin'   => request('ntlx_numbers_notifying_admin'),
                        'territory_geographical_area_code'   => request('territory_geographical_area_code'),
                        'life_boats'   => request('life_boats'),
                        'radio_beacons'   => request('radio_beacons'),
                        'general_classification'   => request('general_classification'),
                        'individual_classification'   => request('individual_classification'),
                        'nature_service'   => request('nature_service'),
                        'service_available'   => request('service_available'),
                        'service_hours'   => request('service_hours'),
                        'telegraph_transmission_freq_bands'   => request('telegraph_transmission_freq_bands'),
                        'telephone_transmission_freq_bands'   => request('telephone_transmission_freq_bands'),
                        'accounting_authority_identification_code'   => request('accounting_authority_identification_code'),
                        'aaic_satellite_communications'   => request('aaic_satellite_communications'),
                        'ex_ship_name'   => request('ex_ship_name'),
                        'ex_callsign'   => request('ex_callsign'),
                        'epirb_identification_code'   => request('epirb_identification_code'),
                        'gross_tonnage'   => request('gross_tonnage'),
                        'emergency_contact_person_ashore'   => request('emergency_contact_person_ashore'),
                        'phone_number'   => request('phone_number'),
                        'fax_number_email'   => request('fax_number_email'),
                        'alternative_emergency_telephone_number'   => request('alternative_emergency_telephone_number'),
                        'capacity_persons_board'   => request('capacity_persons_board'),
                        'epirb_hex_id_code_mmsi'   => request('epirb_hex_id_code_mmsi'),
                        'identifies_handheld_vhf_transceivers'   => request('identifies_handheld_vhf_transceivers'),
                        'type_of_ship'   => request('type_of_ship'),
                        'trading_area'   => request('trading_area'),
                        'homeport'   => request('homeport'),
                        'builder'   => request('builder'),
                        'place_built'   => request('place_built'),
                        'year_built'   => request('year_built'),
                        'converted_modified_altered_rebuilt_by'   => request('converted_modified_altered_rebuilt_by'),
                        'place_converted_modified_altered_rebuilt'   => request('place_converted_modified_altered_rebuilt'),
                        'former_ship_name'   => request('former_ship_name'),
                        'number_masts'   => request('number_masts'),
                        'number_decks'   => request('number_decks'),
                        'hull_material'   => request('hull_material'),
                        'length_meter'   => request('length_meter'),
                        'breadth_meter'   => request('breadth_meter'),
                        'depth_meter'   => request('depth_meter'),
                        'net_tonnage'   => request('net_tonnage'),
                        'deadweight'   => request('deadweight'),
                        'former_owner'   => request('former_owner'),

                    ]);


                return redirect()->route('ships.process', $ship)->with('success','Ship has been added!');
    }


    public function process($ship) 
    {
        $ship = DB::table('ntc_tupa')->where('shipid', $ship)->first();

        return view('ships.process', compact('ship'));
    }

    public function update($ship)
    {

          // $this->validate(request(), [
          //   'type_of_equipment_main'    => 'required',
          // ]);

          $ship = DB::table('ntc_tupa')
                    ->where('shipid', $ship)
                    ->update([
                        'licenseno'  => request('licenseno'),
                        'shipname'  => request('shipname'),
                        'callsign'  => request('callsign'),
                        'owner'  => request('owner'),
                        'cat'  => request('cat'),
                        'class'  => request('class'),
                        'ssbeq'  => request('ssbeq'),
                        'ssbsn'  => request('ssbsn'),
                        'ssbfreqrange'  => request('ssbfreqrange'),
                        'ssbpower'  => request('ssbpower'),
                        'ssbclass'  => request('ssbclass'),
                        'type_of_equipment_main'  => request('type_of_equipment_main'),
                        'vhfeq'  => request('vhfeq'),
                        'vhfsn'  => request('vhfsn'),
                        'vhffreqrange'  => request('vhffreqrange'),
                        'vhfpower'  => request('vhfpower'),
                        'vhfclass'  => request('vhfclass'),
                        'type_of_equipment_emergency'  => request('type_of_equipment_emergency'),
                        'sureq'  => request('sureq'),
                        'sursn'  => request('sursn'),
                        'surfreqrange'  => request('surfreqrange'),
                        'surpower'  => request('surpower'),
                        'surclass'  => request('surclass'),
                        'note'  => request('note'),
                        'others'  => request('others'),
                        
                        'type_of_equipment_survival'  => 'SRT',
                        'orno'  => request('orno'),
                        'dateofpayment'  => request('dateofpayment'),
                        'amount'  => request('amount'),
                        // 'expiration'  => request('expiration'),
                        'processor'  => request('processor'),
                        'date_of_issuance'  => request('date_of_issuance'),
                        'valid_until'  => request('valid_until'),
                        'remarks'  => request('remarks'),
                        'mmsi_01'  => request('mmsi_01'),
                        'mmsi_02'  => request('mmsi_02'),
                        'action_code'   => request('action_code'),
                        'selective_call_numbers'   => request('selective_call_numbers'),
                        'satellite_numbers'   => request('satellite_numbers'),
                        'ntlx_numbers_notifying_admin'   => request('ntlx_numbers_notifying_admin'),
                        'territory_geographical_area_code'   => request('territory_geographical_area_code'),
                        'life_boats'   => request('life_boats'),
                        'radio_beacons'   => request('radio_beacons'),
                        'general_classification'   => request('general_classification'),
                        'individual_classification'   => request('individual_classification'),
                        'nature_service'   => request('nature_service'),
                        'service_available'   => request('service_available'),
                        'service_hours'   => request('service_hours'),
                        'telegraph_transmission_freq_bands'   => request('telegraph_transmission_freq_bands'),
                        'telephone_transmission_freq_bands'   => request('telephone_transmission_freq_bands'),
                        'accounting_authority_identification_code'   => request('accounting_authority_identification_code'),
                        'aaic_satellite_communications'   => request('aaic_satellite_communications'),
                        'ex_ship_name'   => request('ex_ship_name'),
                        'ex_callsign'   => request('ex_callsign'),
                        'epirb_identification_code'   => request('epirb_identification_code'),
                        'gross_tonnage'   => request('gross_tonnage'),
                        'emergency_contact_person_ashore'   => request('emergency_contact_person_ashore'),
                        'phone_number'   => request('phone_number'),
                        'fax_number_email'   => request('fax_number_email'),
                        'alternative_emergency_telephone_number'   => request('alternative_emergency_telephone_number'),
                        'capacity_persons_board'   => request('capacity_persons_board'),
                        'epirb_hex_id_code_mmsi'   => request('epirb_hex_id_code_mmsi'),
                        'identifies_handheld_vhf_transceivers'   => request('identifies_handheld_vhf_transceivers'),
                        'type_of_ship'   => request('type_of_ship'),
                        'trading_area'   => request('trading_area'),
                        'homeport'   => request('homeport'),
                        'builder'   => request('builder'),
                        'place_built'   => request('place_built'),
                        'year_built'   => request('year_built'),
                        'converted_modified_altered_rebuilt_by'   => request('converted_modified_altered_rebuilt_by'),
                        'place_converted_modified_altered_rebuilt'   => request('place_converted_modified_altered_rebuilt'),
                        'former_ship_name'   => request('former_ship_name'),
                        'number_masts'   => request('number_masts'),
                        'number_decks'   => request('number_decks'),
                        'hull_material'   => request('hull_material'),
                        'length_meter'   => request('length_meter'),
                        'breadth_meter'   => request('breadth_meter'),
                        'depth_meter'   => request('depth_meter'),
                        'net_tonnage'   => request('net_tonnage'),
                        'deadweight'   => request('deadweight'),
                        'former_owner'   => request('former_owner'),

                    ]);


                return back()->with('info','Ship has been updated!');
    }

    public function destroy($ship)
    {
          $ship = DB::table('ntc_tupa')
                    ->where('shipid', $ship)
                    ->delete(); 

        return back()->with('error', 'Ship has been removed!');
    }
}
