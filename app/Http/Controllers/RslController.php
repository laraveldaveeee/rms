<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use DB;
class RslController extends Controller
{
    public function index(Request $request)
    {
         
        // if (request()->ajax()) {
        //   $ntc_land_mobiles = DB::table('ntc_land_mobile');
        //     return Datatables::of($ntc_land_mobiles)
        //         ->addColumn('action', function ($rsl) {
        //             return view('land-mobiles.partials.action', compact('rsl'));
        //         })
        //         ->make(true);
        // } 



        if ($request->ajax()) {
            $query = DB::table('ntc_land_mobile');

            // 📌 If OR Number filter is provided, apply it
            if ($request->has('or_number') && !empty($request->or_number)) {
                $query->where('or_number', $request->or_number);
            }

                return DataTables::of($query)
                    ->addColumn('action', function ($rsl) {
                        return view('land-mobiles.partials.action', compact('rsl'));
                    })
                    ->rawColumns(['action']) // ✅ Ensure HTML buttons render properly
                    ->make(true);
            }




        return view('land-mobiles.land-mobiles');
    }
    public function show($rsl)
    {

        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)
                ->first();



        return view('land-mobiles.land-mobiles-show', compact('rsl'));
    }

    public function process($rsl)
    {

        $classes = DB::table('cmb_class')
                        ->join('ntc_land_mobile', 'cmb_class.id', '=', 'ntc_land_mobile.land_id')
                        ->select('cmb_class.class')
                        ->get();
      

        $stations = DB::table('cmb_station')
                    ->join('ntc_land_mobile', 'cmb_station.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_station.station')
                    ->get();

        $emissions = DB::table('cmb_emission')
                    ->join('ntc_land_mobile', 'cmb_emission.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_emission.emission')
                    ->get();

        $freqRanges = DB::table('cmb_freq_range')
                        ->join('ntc_land_mobile', 'cmb_freq_range.id', '=', 'ntc_land_mobile.land_id')
                        ->select('cmb_freq_range.freq_range')
                        ->get();


        $hags = DB::table('cmb_hag')
                    ->join('ntc_land_mobile', 'cmb_hag.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_hag.hag')
                    ->get();

        $gains = DB::table('cmb_gain')
                    ->join('ntc_land_mobile', 'cmb_gain.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_gain.gain')
                    ->get();


    
        $antennas = DB::table('cmb_antenna')
                    ->join('ntc_land_mobile', 'cmb_antenna.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_antenna.antenna')
                    ->get();


        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)
                ->first();

        return view('land-mobiles.process', [

            'rsl'   => $rsl,
            'classes' => $classes,
            'stations' => $stations,
            'emissions' => $emissions,
            'freqRanges' => $freqRanges,
            'hags' => $hags,
            'gains' => $gains,
            'antennas' => $antennas,

        ]);
    }

    public function update($rsl)
    {   
        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)
                ->update([
                    'callsign'  => request('callsign'),
                    'controlno'  => request('controlno'),
                    'name_of_company'  => request('name_of_company'),
                    'mailing_address'  => request('mailing_address'),
                    'freq_duplex'  => request('freq_duplex'),
                    'emission'  => request('emission'),
                    'service_area'  => request('service_area'),
                    'station'  => request('station'),
                    'class'  => request('class'),
                    'service'  => request('service'),
                    'status'  => request('status'),
                    'note'  => request('note'),
                    'possess'  => request('possess'),
                    'date_issued'  => request('date_issued'),
                    'effectivity_from'  => request('effectivity_from'),
                    'effectivity_to'  => request('effectivity_to'),
                    'remarks'  => request('remarks'),
                    'equipment'  => request('equipment'),
                    'serialno'  => request('serialno'),
                    'freq_range'  => request('freq_range'),
                    'directivity'  => request('directivity'),
                    'hag'  => request('hag'),
                    'gain'  => request('gain'),
                    'antenna'  => request('antenna'),
                    'power_output'  => request('power_output'),
                    'location_of_station'  => request('location_of_station'),
                    'Elong1'  => request('Elong1'),
                    'Elong2'  => request('Elong2'),
                    'Elong3'  => request('Elong3'),
                    'Nlong1'  => request('Nlong1'),
                    'Nlong2'  => request('Nlong2'),
                    'Nlong3'  => request('Nlong3'),
                    'or_number'  => request('or_number'),
                    'or_date'  => request('or_date'),
                    'amount'  => request('amount'),
                    'processed_by'  => auth()->user()->name,
                    'date_updated'  => request('date_updated'),
                    'freq_duplex2'  => request('freq_duplex2'),
                    'lbls1'  => request('lbls1'),
                    'lbls2'  => request('lbls2'),
                    'lbls3'  => request('lbls3'),
                    'lbls4'  => request('lbls4'),
                    'lbls5'  => request('lbls5'),
                    'lbls6'  => request('lbls6'),
                ]);
        return back()->with('info', 'RSL has been updated!');

    }

    public function create()
    {

        $class = DB::table('cmb_class')
                ->pluck('class', 'id');
 
        $stations = DB::table('cmb_station')
                        ->pluck('station', 'id'); 
        $emissions = DB::table('cmb_emission')
                        ->pluck('emission', 'id'); 
        $freqRanges = DB::table('cmb_freq_range')
                        ->pluck('freq_range', 'id'); 
        $hags = DB::table('cmb_hag')
                    ->pluck('hag', 'id'); 
        $gains = DB::table('cmb_gain')
                    ->pluck('gain', 'id'); 
        $antennas = DB::table('cmb_antenna')
                    ->pluck('antenna', 'id');  

        //$landMobiles = DB::table('ntc_land_mobile')->get()->groupBy('name_of_company');
        return view('land-mobiles.create', [
            'class' => $class,
            //'landMobiles' => $landMobiles,
            'stations' => $stations,
            'emissions' => $emissions,
            'freqRanges' => $freqRanges,
            'hags' => $hags,
            'gains' => $gains,
            'antennas' => $antennas,
        ]);
    }

    public function store(Request $request)
    {

        $this->validate(request(), [
            'callsign'  => 'required',
            'controlno'  => 'required',
            'name_of_company'  => 'required',
            'mailing_address'  => 'required',
            'date_issued'  => 'required', 
            'effectivity_from'  => 'required', 
            'effectivity_to'  => 'required', 
            'remarks'  => 'required', 
            'equipment'  => 'required', 
            'freq_range'  => 'required', 
            'directivity'  => 'required', 
            'hag'  => 'required', 
            'gain'  => 'required', 
            'antenna'  => 'required', 
            'power_output'  => 'required', 
            'location_of_station'  => 'required',  
            'or_number'  => 'required', 
            'or_date'  => 'required', 
            'amount'  => 'required',  
            'emission'  => 'required'
        ]);
        $rsl = DB::table('ntc_land_mobile')->first(); 

       $emissionId = request('emission');
       $emission = DB::table('cmb_emission')->where('emission', $emissionId)->first();

       $classId = request('class');
       $class = DB::table('cmb_class')->where('class', $classId)->first();

       $stationId = request('station');
       $station = DB::table('cmb_station')->where('station', $stationId)->first();

       $freqRangeId = request('freq_range');
       $freqRange = DB::table('cmb_freq_range')->where('freq_range', $freqRangeId)->first();

       $hagId = request('hag');
       $hag = DB::table('cmb_hag')->where('hag', $hagId)->first();

       $gainId = request('gain');
       $gain = DB::table('cmb_gain')->where('gain', $gainId)->first();

       $antennaId = request('antenna');
       $antenna = DB::table('cmb_antenna')->where('antenna', $antennaId)->first();
        
        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)
                ->insertGetId([ 
                    'callsign'  => request('callsign'),
                    'controlno'  => request('controlno'),
                    'name_of_company'  => request('name_of_company'),
                    'mailing_address'  => request('mailing_address'),
                    'freq_duplex'  => request('freq_duplex'),
                    'emission'  => request('emission'),
                    'service_area'  => request('service_area'),
                    'station'  => $station->station,
                    'class'  => $class->class,
                    'service'  => request('service'),
                    'status'  => request('status'),
                    'note'  => request('note'),
                    'possess'  => request('possess'),
                    'date_issued'  => request('date_issued'),
                    'effectivity_from'  => request('effectivity_from'),
                    'effectivity_to'  => request('effectivity_to'),
                    'remarks'  => request('remarks'),
                    'equipment'  => request('equipment'),
                    'serialno'  => request('serialno'),
                    'freq_range'  => $freqRange->freq_range,
                    'directivity'  => request('directivity'),
                    'hag'  => request('hag'),
                    'gain'  => request('gain'),
                    'antenna'  => request('antenna'),
                    'power_output'  => request('power_output'),
                    'location_of_station'  => request('location_of_station'),
                    'Elong1'  => request('Elong1'),
                    'Elong2'  => request('Elong2'),
                    'Elong3'  => request('Elong3'),
                    'Nlong1'  => request('Nlong1'),
                    'Nlong2'  => request('Nlong2'),
                    'Nlong3'  => request('Nlong3'),
                    'or_number'  => request('or_number'),
                    'or_date'  => request('or_date'),
                    'amount'  => request('amount'),
                    'processed_by'  => auth()->user()->name,
                    'date_updated'  => request('date_updated'),
                    'freq_duplex2'  => request('freq_duplex2'),
                    'lbls1'  => request('lbls1'),
                    'lbls2'  => request('lbls2'),
                    'lbls3'  => request('lbls3'),
                    'lbls4'  => request('lbls4'),
                    'lbls5'  => request('lbls5'),
                    'lbls6'  => request('lbls6'),
                    'contact_no'  => request('contact_no'),
                ]);


        return redirect()->route('land-mobiles.process', $rsl)->with('info', 'RSL has been updated!');
    }

    public function new2($rsl)
    {

        $classes = DB::table('cmb_class')
                        ->join('ntc_land_mobile', 'cmb_class.id', '=', 'ntc_land_mobile.land_id')
                        ->select('cmb_class.class')
                        ->get();
      

        $stations = DB::table('cmb_station')
                    ->join('ntc_land_mobile', 'cmb_station.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_station.station')
                    ->get();

        $emissions = DB::table('cmb_emission')
                    ->join('ntc_land_mobile', 'cmb_emission.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_emission.emission')
                    ->get();

        $freqRanges = DB::table('cmb_freq_range')
                        ->join('ntc_land_mobile', 'cmb_freq_range.id', '=', 'ntc_land_mobile.land_id')
                        ->select('cmb_freq_range.freq_range')
                        ->get();


        $hags = DB::table('cmb_hag')
                    ->join('ntc_land_mobile', 'cmb_hag.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_hag.hag')
                    ->get();

        $gains = DB::table('cmb_gain')
                    ->join('ntc_land_mobile', 'cmb_gain.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_gain.gain')
                    ->get();


    
        $antennas = DB::table('cmb_antenna')
                    ->join('ntc_land_mobile', 'cmb_antenna.id', '=', 'ntc_land_mobile.land_id')
                    ->select('cmb_antenna.antenna')
                    ->get();


        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)
                ->first();

        return view('land-mobiles.new2-land-mobiles', compact('rsl', 'antennas', 'gains', 'hags', 'freqRanges', 'emissions', 'stations', 'classes'));
    }


    public function new2Store($rsl)
    {

        
        // $this->validate(request(), [
        //     'callsign'  => 'required',
        //     'controlno'  => 'required',
        //     'name_of_company'  => 'required',
        //     'mailing_address'  => 'required',
        //     'freq_duplex'  => 'required',
        //     'emission'  => 'required',
        //     'service_area'  => 'required',
        //     'station'  => 'required',
        //     'class'  => 'required', 
        //     'service'  => 'required', 
        //     'status'  => 'required', 
        //     'possess'  => 'required', 
        //     'date_issued'  => 'required', 
        //     'effectivity_from'  => 'required', 
        //     'effectivity_to'  => 'required', 
        //     'remarks'  => 'required', 
        //     'equipment'  => 'required', 
        //     //'serialno'  => 'required', 
        //     'freq_range'  => 'required', 
        //     'directivity'  => 'required', 
        //     'hag'  => 'required', 
        //     'gain'  => 'required', 
        //     'antenna'  => 'required', 
        //     'power_output'  => 'required', 
        //     'location_of_station'  => 'required', 
        //     'Elong1'  => 'required', 
        //     'Elong2'  => 'required', 
        //     'Elong3'  => 'required', 
        //     'Nlong1'  => 'required', 
        //     'Nlong2'  => 'required', 
        //     'Nlong3'  => 'required', 
        //     'or_number'  => 'required', 
        //     'or_date'  => 'required', 
        //     'amount'  => 'required',  
        //     'emission'  => 'required'
        // ]);

        $emissionId = request('emission');
        $emission = DB::table('cmb_emission')->where('emission', $emissionId)->first();

        $classId = request('class');
        $class = DB::table('cmb_class')->where('class', $classId)->first();

        $stationId = request('station');
        $station = DB::table('cmb_station')->where('station', $stationId)->first();

        $freqRangeId = request('freq_range');
        $freqRange = DB::table('cmb_freq_range')->where('freq_range', $freqRangeId)->first();

        $hagId = request('hag');
        $hag = DB::table('cmb_hag')->where('hag', $hagId)->first();

        $gainId = request('gain');
        $gain = DB::table('cmb_gain')->where('gain', $gainId)->first();

        $antennaId = request('antenna');
        $antenna = DB::table('cmb_antenna')->where('antenna', $antennaId)->first();

        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)
                ->insertGetId([
                      'callsign'  => request('callsign'),
                    'controlno'  => request('controlno'),
                    'name_of_company'  => request('name_of_company'),
                    'mailing_address'  => request('mailing_address'),
                    'freq_duplex'  => request('freq_duplex'),
                    'emission'  => request('emission'),
                    'service_area'  => request('service_area'),
                    'station'  => $station->station,
                    'class'  => $class->class,
                    'service'  => request('service'),
                    'status'  => request('status'),
                    'note'  => request('note'),
                    'possess'  => request('possess'),
                    'date_issued'  => request('date_issued'),
                    'effectivity_from'  => request('effectivity_from'),
                    'effectivity_to'  => request('effectivity_to'),
                    'remarks'  => request('remarks'),
                    'equipment'  => request('equipment'),
                    'serialno'  => request('serialno'),
                    'freq_range'  => request('freq_range'),
                    'directivity'  => request('directivity'),
                    'hag'  => request('hag'),
                    'gain'  => request('gain'),
                    'antenna'  => $antenna->antenna ?? NULL,
                    'power_output'  => request('power_output'),
                    'location_of_station'  => request('location_of_station'),
                    'Elong1'  => request('Elong1'),
                    'Elong2'  => request('Elong2'),
                    'Elong3'  => request('Elong3'),
                    'Nlong1'  => request('Nlong1'),
                    'Nlong2'  => request('Nlong2'),
                    'Nlong3'  => request('Nlong3'),
                    'or_number'  => request('or_number'),
                    'or_date'  => request('or_date'),
                    'amount'  => request('amount'),
                    'processed_by'  => auth()->user()->name,
                    'date_updated'  => request('date_updated'),
                    'freq_duplex2'  => request('freq_duplex2'),
                    'lbls1'  => request('lbls1'),
                    'lbls2'  => request('lbls2'),
                    'lbls3'  => request('lbls3'),
                    'lbls4'  => request('lbls4'),
                    'lbls5'  => request('lbls5'),
                    'lbls6'  => request('lbls6'),
                ]);


        return redirect()->route('land-mobiles.process', $rsl)->with('info', 'RSL has been updated!');
    }

    public function destroy($rsl)
    {
        $rsl = DB::table('ntc_land_mobile')
                ->where('land_id', $rsl)->delete();

        return back()->with('error', 'Land Mobile has been removed!');
    }

     // Search OR Number
    public function searchByOrNumber(Request $request)
    {
        $request->validate(['or_number' => 'required|string']);

        $records = DB::table('ntc_land_mobile')
            ->where('or_number', $request->or_number)
            ->get();

        if ($records->isEmpty()) {
            return response()->json(['message' => 'No records found.'], 404);
        }

        return response()->json(['data' => $records]);
    }
     // Update Multiple Records
   public function updateMultiple(Request $request)
    {
        $request->validate([
            'selected_ids' => 'required|array',
            'new_or_number' => 'required|string',
            'new_or_date' => 'required|date',
            'new_amount' => 'required|numeric', 
        ]);

        try {
            // Debugging: Check input values
            \Log::info('Updating OR Number for IDs:', $request->selected_ids);
            \Log::info('New OR Number:', [$request->new_or_number]);

            // Update query using Query Builder
            DB::table('ntc_land_mobile')
                ->whereIn('land_id', $request->selected_ids) // Ensure 'rlm_id' is the correct primary key
                ->update([
                    'or_number' => $request->new_or_number,
                    'or_date' => $request->new_or_date,
                    'amount' => $request->new_amount,
                    'remarks' => $request->remarks,
                    'effectivity_to' => $request->new_validity_to, // Fix column name
                    'effectivity_from' => $request->new_validity_from, // Fix column name
                    'date_updated' => now(),
                    'processed_by' => auth()->user()->name,
                ]);

            return response()->json(['success' => 'Records updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error updating records: ' . $e->getMessage()], 500);
        }
    }

}
