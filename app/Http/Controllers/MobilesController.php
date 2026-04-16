<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
class MobilesController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
    	 
      if (request()->ajax()) {
            $mobilePhones = DB::table('ntc_mobile');
            return Datatables::of($mobilePhones)
                ->addColumn('action', function ($mobilePhone) {
                    return view('mobile-phone.partials.action', compact('mobilePhone'));
                })
                ->make(true);
        } 

    	return view('mobile-phone.index');
    }

    public function show($mobilePhone)
    {
    	$mobilePhone =  DB::table('ntc_mobile')
				->where('mobile_id', $mobilePhone)
				->first();
 		
 		return view('mobile-phone.show', [
 			'mobilePhone'	=> $mobilePhone
 		]);
    }

    public function process($mobilePhone)
    {
        $mobilePhone =  DB::table('ntc_mobile')
                ->where('mobile_id', $mobilePhone)
                ->first();
        
        return view('mobile-phone.process', compact('mobilePhone'));
    }

    public function update($mobilePhone)
    {
        
        $mobilePhone = DB::table('ntc_mobile')
                ->where('mobile_id',$mobilePhone)
                ->update([
                    'permit_type'   => request('permit_type'),
                    'type'   => request('type'),
                    'permitno'   => request('permitno'),
                    'applicant_company'   => request('applicant_company'),
                    'owner'   => request('owner'),
                    'business_address'   => request('business_address'),
                    'province'   => request('province'),
                    'sec_dtino'   => request('sec_dtino'),
                    'dti_valid_until'   => request('dti_valid_until') ?? NULL,
                    'contactno'   => request('contactno'),
                    'note'   => request('note'),
                    'validity'   => request('validity'),
                    'remarks'   => request('remarks'),
                    'orno'   => request('orno'),
                    'ordate'   => request('ordate'),
                    'amount'   => request('amount'),
                    'processor'   => request('processor'),
                    'processor'   => request('processor'),
                    'date_updated'   => request('date_updated'),
                    'tag1'   => request('tag1'),
                    'type_of_license_method'   => request('type_of_license_method'),
                    'status'   => request('status'),

                ]);


                return back()->with('info', 'Mobile Phone has been process!');
    }

    public function create()
    {

        return view('mobile-phone.create');
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'permit_type'   => 'required',
            // 'type'   => 'required',
            'permitno'   => 'required',
            'applicant_company'   => 'required',
            'owner'   => 'required',
            'business_address'   => 'required',
            'province'   => 'required',
            'validity'   => 'required',
            'remarks'   => 'required',
            'orno'   => 'required',
            'ordate'   => 'required',
            'contactno'   => 'required',
            'amount'   => 'required', 
        ]);

        $mobilePhone = DB::table('ntc_mobile')->first();

        $mobilePhone = DB::table('ntc_mobile')
                ->where('mobile_id',$mobilePhone)
                ->insertGetId([
                    'permit_type'   => request('permit_type'),
                    // 'type'   => request('type'),
                    'permitno'   => request('permitno'),
                    'applicant_company'   => request('applicant_company'),
                    'owner'   => request('owner'),
                    'business_address'   => request('business_address'),
                    'province'   => request('province'),
                    'sec_dtino'   => request('sec_dtino'),
                    'dti_valid_until'   => request('dti_valid_until'),
                    'contactno'   => request('contactno'),
                    'note'   => request('note'),
                    'validity'   => request('validity'),
                    'remarks'   => request('remarks'),
                    'orno'   => request('orno'),
                    'ordate'   => request('ordate'),
                    'amount'   => request('amount'),
                    'processor'   => request('processor'),
                    'date_updated'   => request('date_updated'),
                    'tag1'   => request('tag1'),
                    'type_of_license_method'   => request('type_of_license_method'),
                    

                ]);


            return redirect()->route('mobile-phones.process', $mobilePhone)->with('info', 'Mobile Phone has been process!');
    }

    public function new2($mobilePhone)
    {
        $mobilePhone =  DB::table('ntc_mobile')
                ->where('mobile_id', $mobilePhone)
                ->first();

        return view('mobile-phone.new2-process', compact('mobilePhone'));
    }

    public function new2Process($mobilePhone)
    {
        $mobilePhone =  DB::table('ntc_mobile')->first();

        $mobilePhone = DB::table('ntc_mobile')
                ->where('mobile_id',$mobilePhone)
                ->insertGetId([
                    'permit_type'   => request('permit_type'),
                    'type'   => request('type'),
                    'permitno'   => request('permitno'),
                    'applicant_company'   => request('applicant_company'),
                    'owner'   => request('owner'),
                    'business_address'   => request('business_address'),
                    'province'   => request('province'),
                    'sec_dtino'   => request('sec_dtino'),
                    'dti_valid_until'   => request('dti_valid_until'),
                    'contactno'   => request('contactno'),
                    'note'   => request('note'),
                    'validity'   => request('validity'),
                    'remarks'   => request('remarks'),
                    'orno'   => request('orno'),
                    'ordate'   => request('ordate'),
                    'amount'   => request('amount'),
                    'processor'   => request('processor'),
                    'date_updated'   => request('date_updated'),
                    'tag1'   => request('tag1'),
                    'type_of_license_method'   => request('type_of_license_method'),
                    'status'   => request('status'),

                ]);

              return redirect()->route('mobile-phones.process', $mobilePhone)->with('info', 'Mobile Phone has been process!');

    }

    public function destroy($mobilePhone)
    {
        $mobilePhone = DB::table('ntc_mobile')
                ->where('mobile_id',$mobilePhone)->delete();

        return back()->with('error', 'Mobile has been removed!');
    }
}
