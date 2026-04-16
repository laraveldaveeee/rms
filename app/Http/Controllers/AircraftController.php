<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
class AircraftController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
           $aircrafts = DB::table('ntc_aircraft');
            return Datatables::of($aircrafts)
                ->addColumn('action', function ($aircraft) {
                    return view('aircrafts.partials.action', compact('aircraft'));
                })
                ->make(true);
        } 
 
    	return view('aircrafts.index');
    }

    public function show($aircraft)
    {
    	$aircraft = DB::table('ntc_aircraft')->where('aircraft_id', $aircraft)->first();

    	return view('aircrafts.show', compact('aircraft'));
    }

    public function process($aircraft)
    {
        $aircraft = DB::table('ntc_aircraft')->where('aircraft_id', $aircraft)->first();
        return view('aircrafts.process', compact('aircraft'));
    }

    public function update($aircraft)
    {


         $aircraft = DB::table('ntc_aircraft')
                ->where('aircraft_id',$aircraft)
                ->update([
                    'LicNo' => request('LicNo'),
                    'MarkOfAircraft' => request('MarkOfAircraft'),
                    'callsign' => request('callsign'),
                    'TypeOfAircraft' => request('TypeOfAircraft'),
                    'CompanyOwner' => request('CompanyOwner'),
                    'PartiMTrans' => request('PartiMTrans'),
                    'PowMTrans' => request('PowMTrans'),
                    'ClassMTrans' => request('ClassMTrans'),
                    'FreqMTrans' => request('FreqMTrans'),
                    'PartiSur' => request('PartiSur'),
                    'PowSur' => request('PowSur'),
                    'ClassSur' => request('ClassSur'),
                    'FreqSur' => request('FreqSur'),
                    'PartiOtherEq' => request('PartiOtherEq'),
                    'PowOtherEq' => request('PowOtherEq'),
                    'ClassOtherEq' => request('ClassOtherEq'),
                    'FreqOtherEq' => request('FreqOtherEq'),
                    'orno' => request('orno'),
                    'ordate' => request('ordate'),
                    'amount' => request('amount'),
                    'processor' => request('processor'),
                    'expiration' => request('expiration'),
                    'dateissued' => request('dateissued'),
                    'remarks' => request('remarks'),
                    'date_updated' => request('date_updated'),
                ]);

        return back()->with('info', 'Aircraft has been updated!');
    }

    public function create()
    {
        return view('aircrafts.create');
    }

    public function store(Request $request)
    {

        $this->validate(request(), [
                'LicNo' => 'required',
                'MarkOfAircraft' => 'required',
                'callsign' => 'required',
            ]);

        $aircraft = DB::table('ntc_aircraft')->first(); 
        
         $aircraft = DB::table('ntc_aircraft')
                    ->where('aircraft_id', $aircraft)
                    ->insertGetId([

                        'LicNo' => request('LicNo'),
                        'MarkOfAircraft' => request('MarkOfAircraft'),
                        'callsign' => request('callsign'),
                        'TypeOfAircraft' => request('TypeOfAircraft'),
                        'CompanyOwner' => request('CompanyOwner'),
                        'PartiMTrans' => request('PartiMTrans'),
                        'PowMTrans' => request('PowMTrans'),
                        'ClassMTrans' => request('ClassMTrans'),
                        'FreqMTrans' => request('FreqMTrans'),
                        'PartiSur' => request('PartiSur'),
                        'PowSur' => request('PowSur'),
                        'ClassSur' => request('ClassSur'),
                        'FreqSur' => request('FreqSur'),
                        'PartiOtherEq' => request('PartiOtherEq'),
                        'PowOtherEq' => request('PowOtherEq'),
                        'ClassOtherEq' => request('ClassOtherEq'),
                        'FreqOtherEq' => request('FreqOtherEq'),
                        'orno' => request('orno'),
                        'ordate' => request('ordate'),
                        'amount' => request('amount'),
                        'processor' => request('processor'),
                        'expiration' => request('expiration'),
                        'dateissued' => request('dateissued'),
                        'remarks' => request('remarks'),
                        'date_updated' => request('date_updated'),

                    ]);

           return redirect()->route('aircraft.process', $aircraft)->with('success', 'Applicant has been added!');

    }

    public function destroy($aircraft)
    {
         $aircraft = DB::table('ntc_aircraft')
                    ->where('aircraft_id', $aircraft)->delete();

         return back()->with('error', 'Aircraft has been removed!');
    }
}
