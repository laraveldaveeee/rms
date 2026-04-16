<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
class WdnController extends Controller
{
    public function index()
    {
    	

        if (request()->ajax()) {
           $wdns = DB::table('ntc_wdn');
            return Datatables::of($wdns)
                ->addColumn('action', function ($wdn) {
                    return view('wdn.action.action', compact('wdn'));
                })
                ->make(true);
        } 
 

    	return view('wdn.index');
    }

    public function create()
    {
        return view('wdn.create');
    }

    public function store(Request $request)
    {
        //Validations 
        // $this->validate(request(),[

        // ]);

         $wdn = DB::table('ntc_wdn')->first();

         $wdn = DB::table('ntc_wdn')
                ->where('wdn_id',$wdn)
                ->insertGetId([
                    'permitno'  => request('permitno'),
                    'applicant'  => request('applicant'),
                    'bussiness_address'  => request('bussiness_address'),
                    'expiration'  => request('expiration'),
                    'dti_num'  => request('dti_num'),
                    'orno'  => request('orno'),
                    'date_issued'  => request('date_issued'),
                    'from1'  => request('from1'),
                    'amount'  => request('amount'),
                    'date_updated'  => \Carbon\Carbon::now(),
                    'remarks'   => request('remarks'),
                    'processor'   => request('processor'),
                    'supervising_ece'   => request('supervising_ece'),
                ]);

        return redirect()->route('wdn.process', $wdn)->with('info', 'WDN has been updated!');
    }

    public function show($wdn)
    {
    	$wdn = DB::table('ntc_wdn')->where('wdn_id', $wdn)->first();
    	return view('wdn.show', compact('wdn'));
    }

    public function process($wdn)
    {
        $wdn = DB::table('ntc_wdn')->where('wdn_id', $wdn)->first();
        return view('wdn.process', compact('wdn'));
    }

    public function update($wdn)
    {
        //

         $wdn = DB::table('ntc_wdn')
                ->where('wdn_id',$wdn)
                ->update([
                    'permitno'  => request('permitno'),
                    'applicant'  => request('applicant'),
                    'bussiness_address'  => request('bussiness_address'),
                    'expiration'  => request('expiration'),
                    'dti_num'  => request('dti_num'),
                    'orno'  => request('orno'),
                    'date_issued'  => request('date_issued'),
                    'from1'  => request('from1'),
                    'amount'  => request('amount'),
                    'date_updated'  => \Carbon\Carbon::now(),
                    'remarks'   => request('remarks'),
                    'processor'   => request('processor'),
                    'supervising_ece'   => request('supervising_ece'),
                ]);

        return back()->with('info', 'WDN has been updated!');
    }

    public function destroy($wdn)
    {
        $wdn = DB::table('ntc_wdn')
                ->where('wdn_id',$wdn)->delete();

        return back()->with('error', 'WDN has been removed!');
    }
}
