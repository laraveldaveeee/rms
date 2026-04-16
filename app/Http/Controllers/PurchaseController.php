<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;

class PurchaseController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $purchases = DB::table('ntc_purchase');
            return Datatables::of($purchases)
                ->addColumn('action', function ($purchase) {
                    return view('purchases.partials.action', compact('purchase'));
                })
                ->make(true);
        } 
 
        return view('purchases.index');
    }

    public function show($purchase)
    {
        $purchase = DB::table('ntc_purchase')->where('purchase_id', $purchase)->first();
        return view('purchases.show', compact('purchase'));
    }

    public function process($purchase)
    {
        $purchaseFreqRange = DB::table('cmb_freq_range')->get();

        $purchase = DB::table('ntc_purchase')->where('purchase_id', $purchase)->first();
        return view('purchases.process', compact('purchase', 'purchaseFreqRange'));
    }

      public function update(Request $request, $purchase_id) 
        {

             $purchase = DB::table('ntc_purchase')
                        ->where('purchase_id', $purchase_id)
                        ->first();

                if (!$purchase) {
                    return response()->json([
                        'message' => 'Purchase not found'
                    ], 404);
                }

                DB::table('ntc_purchase')
                    ->where('purchase_id', $purchase_id)
                    ->update([
                        'permitno'       => $request->permitno,
                        'amateur'        => $request->amateur ? 1 : 0,
                        'class'          => $request->class,
                        'applicant'      => $request->applicant,
                        'address'        => $request->address,
                        'type_approval'  => $request->type_approval,
                        'units'          => $request->units,
                        'freq_proposed'  => $request->freq_proposed,
                        'existing_freq'  => $request->existing_freq,
                        'freq_range'     => $request->freq_range,
                        'service_area'   => $request->service_area,
                        'orno'           => $request->orno,
                        'date_issued'    => $request->date_issued,
                        'amount'         => $request->amount,
                        'validity'       => $request->validity,
                        'rated_power'    => $request->rated_power,
                        'add_station'    => $request->add_station ? 1 : 0,
                        'add_eqpt'       => $request->add_eqpt ? 1 : 0,
                        'change_eqpt'    => $request->change_eqpt ? 1 : 0,
                        'new_station'    => $request->new_station ? 1 : 0,
                        'processor'      => $request->processor,
                        'date_updated'   => now(),
                    ]);

                return response()->json([
                    'message' => 'Purchase has been updated!'
                ]);

         }

    public function create()
    {
        $purchaseFreqRange = DB::table('cmb_freq_range')->get();
        return view('purchases.create',compact('purchaseFreqRange'));
    }

    public function store(Request $request)
    {

        $this->validate(request(), [
            'permitno'  => 'required',
            'applicant'  => 'required',
            'address'  => 'required',   
            'orno'  => 'required',
            'date_issued'  => 'required',
            'amount'  => 'required',
            'validity'  => 'required',
            'processor'  => 'required',
        ]); 

         // $purchase = DB::table('ntc_purchase')->first(); 
         // $purchase = DB::table('ntc_purchase')
         //         ->where('purchase_id', $purchase)
         //         ->insertGetId([
         //            'permitno'  => request('permitno'),
         //            'class'  => request('class'),
         //            'applicant'  => request('applicant'),
         //            'address'  => request('address'),
         //            'type_approval'  => request('type_approval'),
         //            'units'  => request('units'),
         //            'freq_proposed'  => request('freq_proposed') ,
         //            'existing_freq'  => request('existing_freq'),
         //            'freq_range'  => request('freq_range'),
         //            'service_area'  => request('service_area'),
         //            'orno'  => request('orno'),
         //            'date_issued'  => request('date_issued'),
         //            'amount'  => request('amount'),
         //            'validity'  => request('validity'),
         //            'rated_power'  => request('rated_power'),
         //            'add_station'  => request('add_station'),
         //            'add_eqpt'  => request('add_eqpt'),
         //            'change_eqpt'  => request('change_eqpt'),
         //            'processor'  => request('processor'),
         //            'new_station'  => request('new_station'),
         //            'date_updated'  => \Carbon\Carbon::now(),
         //         ]);

         //   return response()->json(['message' => 'Purchase created successfully']);


           // Insert and get new ID
                $purchaseId = DB::table('ntc_purchase')->insertGetId([
                    'permitno'  => $request->permitno,
                    'amateur'  => $request->amateur,
                    'class'  => $request->class,
                    'applicant'  => $request->applicant,
                    'address'  => $request->address,
                    'type_approval'  => $request->type_approval,
                    'units'  => $request->units,
                    'freq_proposed'  => $request->freq_proposed,
                    'existing_freq'  => $request->existing_freq,
                    'freq_range'  => $request->freq_range,
                    'service_area'  => $request->service_area,
                    'orno'  => $request->orno,
                    'date_issued'  => $request->date_issued,
                    'amount'  => $request->amount,
                    'validity'  => $request->validity,
                    'rated_power'  => $request->rated_power,
                    'add_station'  => $request->add_station,
                    'add_eqpt'  => $request->add_eqpt,
                    'change_eqpt'  => $request->change_eqpt,
                    'processor'  => $request->processor,
                    'new_station'  => $request->new_station,
                    'date_updated' => now(),
                ]);

                return response()->json([
                    'message' => 'Purchase created successfully',
                    'id' => $purchaseId
                ]);
                


    }

    public function new2($purchase) 
    {
        $purchase = DB::table('ntc_purchase')->where('purchase_id', $purchase)->first();

        return view('purchases.new2-process', compact('purchase'));
    }

 

    public function new2Store(Request $request, $purchase_id)
    {

        // $this->validate(request(), [
        //     'freq_proposed' => 'required',
        //     'existing_freq' => 'required',
        //     'type_approval' => 'required'
        // ]);


        //  $purchase = DB::table('ntc_purchase')
        //          ->where('purchase_id', $purchase)
        //          ->insertGetId([
        //             'permitno'  => request('permitno'),
        //             'applicant'  => request('applicant'),
        //             'address'  => request('address'),
        //             'type_approval'  => request('type_approval'),
        //             'units'  => request('units'),
        //             'freq_proposed'  => request('freq_proposed') ,
        //             'existing_freq'  => request('existing_freq'),
        //             'freq_range'  => request('freq_range'),
        //             'service_area'  => request('service_area'),
        //             'orno'  => request('orno'),
        //             'date_issued'  => request('date_issued'),
        //             'amount'  => request('amount'),
        //             'validity'  => request('validity'),
        //             'rated_power'  => request('rated_power'),
        //             'add_station'  => request('add_station'),
        //             'add_eqpt'  => request('add_eqpt'),
        //             'change_eqpt'  => request('change_eqpt'),
        //             'processor'  => request('processor'),
        //             'new_station'  => request('new_station'),
        //             'date_updated'  => \Carbon\Carbon::now(),
        //          ]);

        // return redirect()->route('purchase.process', $purchase)->with('info', 'Purchase has been updated!');


             $purchase = DB::table('ntc_purchase')
                        ->where('purchase_id', $purchase_id)
                        ->first();

                if (!$purchase) {
                    return response()->json([
                        'message' => 'Purchase not found'
                    ], 404);
                }

                DB::table('ntc_purchase')
                    ->where('purchase_id', $purchase_id)
                    ->insertGetId([
                        'permitno'       => $request->permitno,
                        'amateur'        => $request->amateur ? 1 : 0,
                        'class'          => $request->class,
                        'applicant'      => $request->applicant,
                        'address'        => $request->address,
                        'type_approval'  => $request->type_approval,
                        'units'          => $request->units,
                        'freq_proposed'  => $request->freq_proposed,
                        'existing_freq'  => $request->existing_freq,
                        'freq_range'     => $request->freq_range,
                        'service_area'   => $request->service_area,
                        'orno'           => $request->orno,
                        'date_issued'    => $request->date_issued,
                        'amount'         => $request->amount,
                        'validity'       => $request->validity,
                        'rated_power'    => $request->rated_power,
                        'add_station'    => $request->add_station ? 1 : 0,
                        'add_eqpt'       => $request->add_eqpt ? 1 : 0,
                        'change_eqpt'    => $request->change_eqpt ? 1 : 0,
                        'new_station'    => $request->new_station ? 1 : 0,
                        'processor'      => $request->processor,
                        'date_updated'   => now(),
                    ]);

                return response()->json([
                    'message' => 'Purchase has been updated!'
                ]);


    }

    public function destroy($purchase)
    {
         $purchase = DB::table('ntc_purchase')
                 ->where('purchase_id', $purchase)->delete();
         return back()->with('error', 'Purchase has been removed!');
    }
}