<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
class RocController extends Controller
{
    public function index()
    {
    	

         if (request()->ajax()) {
            $rocs = DB::table('ntc_roccom');
            return Datatables::of($rocs)
                ->addColumn('action', function ($roc) {
                    return view('roc.action.action', compact('roc'));
                })
                ->make(true);
        } 

    	return view('roc.index');
    }

    public function show($roc)
    {
    	$roc = DB::table('ntc_roccom')->where('roccom_id', $roc)->first();
    	 
    	return view('roc.show', compact('roc'));
    }

    public function process($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)->first();

        $recommending = DB::table('ntc_roccom')->pluck('recom_app', 'roccom_id');

        $recommending = DB::table('ntc_reccom')
                        ->join('ntc_roccom', 'ntc_reccom.id', '=', 'ntc_roccom.roccom_id')
                        ->select('ntc_reccom.rec')
                        ->get();

        return view('roc.process', compact('roc', 'recommending'));
    }

    public function update($roc, Request $request)
    {
        //

        $firstname = $request->fname;
        $middlename = $request->mname;
        $lastname =  $request->lname;

        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->update([

                    'RegNo' => request('RegNo'),
                    'TypeClass' => request('TypeClass'),
                    'fname' => $firstname,
                    'mname' => $middlename,
                    'lname' => $lastname,
                    'address' => request('address'),
                    'bdate' => request('bdate'),
                    'citizenship' => request('citizenship'),
                    'sex' => request('sex'),
                    'height' => request('height'),
                    'weight' => request('weight'),
                    'validity' => request('validity'),
                    'recom_app' => request('recom_app'),
                    'cc_no' => request('cc_no'),
                    'rating' => request('rating'),
                    'date_taken' => request('date_taken'),
                    'orno' => request('orno'),
                    'examplace' => request('examplace'),
                    'ordate' => request('ordate'),
                    'amount' => request('amount'),
                    'date_updated' => request('date_updated'),
                    'remarks' => request('remarks'),
                    'Exemp' => 0,
        ]);

                 return back()->with('info', 'Roc has been updated!');

    }

    public function create()
    {
        $recommending = DB::table('ntc_reccom')->get();
        return view('roc.create', compact('recommending'));
    }

    public function store(Request $request)
    {

        $this->validate(request(), [
            'RegNo' => 'required',
            'TypeClass' => 'required',
            'fname' => 'required',
            'lname' => 'required',
            'address' => 'required',
            'bdate' => 'required',
            'citizenship' => 'required',
            'sex' => 'required',

            'validity' => 'required',
            'recom_app' => 'required',
            'cc_no' => 'required',
            'orno' => 'required',
            'ordate' => 'required',
            'amount' => 'required',
            'remarks' => 'required',
            // 'height' => 'required',
            // 'weight' => 'required',
        ]);

        $roc = DB::table('ntc_roccom')->first();
        $firstname = $request->fname;
        $middlename = $request->mname;
        $lastname =  $request->lname;

        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->insertGetId([

                    'RegNo' => request('RegNo'),
                    'TypeClass' => request('TypeClass'),
                    'fname' => $firstname,
                    'mname' => $middlename,
                    'lname' => $lastname,
                    'address' => request('address'),
                    'bdate' => request('bdate'),
                    'citizenship' => request('citizenship'),
                    'sex' => request('sex'),
                    'height' => request('height'),
                    'weight' => request('weight'),
                    'date_taken' => request('date_taken'),
                    'examplace' => request('examplace'),
                    'rating' => request('rating'),
                    'validity' => request('validity'),
                    'recom_app' => request('recom_app'),
                    'cc_no' => request('cc_no'),
                    'orno' => request('orno'),
                    'ordate' => request('ordate'),
                    'amount' => request('amount'),
                    'date_updated' => request('date_updated'),
                    'remarks' => request('remarks'),
                    'Exemp' => 0,
        ]);

         return redirect()->route('roc.process', $roc)->with('info', 'Roc has been updated!');
    }

    public function new2($roc)
    {
        $roc = DB::table('ntc_roccom')
                    ->where('roccom_id', $roc)
                    ->latest('roccom_id')->first(); 

        $recommending = DB::table('ntc_reccom')->get();

        return view('roc.new2-roc-process', compact('roc', 'recommending'));
    }

    public function new2Store(Request $request, $roc)
    {
        $this->validate(request(), [
            'RegNo' => 'required',
            'TypeClass' => 'required',
            'fname' => 'required',
            'lname' => 'required',
            'address' => 'required',
            'bdate' => 'required',
            'citizenship' => 'required',
            'sex' => 'required',
            'validity' => 'required',
            'recom_app' => 'required',
            'cc_no' => 'required',
            'orno' => 'required',
            'ordate' => 'required',
            'amount' => 'required',
            'remarks' => 'required',
            // 'height' => 'required',
            // 'weight' => 'required',
        ]);

        $roc = DB::table('ntc_roccom')->first();
        $firstname = $request->fname;
        $middlename = $request->mname;
        $lastname =  $request->lname;

        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->insertGetId([
                    'RegNo' => request('RegNo'),
                    'TypeClass' => request('TypeClass'),
                    'fname' => $firstname,
                    'mname' => $middlename,
                    'lname' => $lastname,
                    'address' => request('address'),
                    'bdate' => request('bdate'),
                    'citizenship' => request('citizenship'),
                    'sex' => request('sex'),
                    'height' => request('height'),
                    'weight' => request('weight'),
                    'date_taken' => request('date_taken'),
                    'examplace' => request('examplace'),
                    'rating' => request('rating'),
                    'validity' => request('validity'),
                    'recom_app' => request('recom_app'),
                    'cc_no' => request('cc_no'),
                    'orno' => request('orno'),
                    'ordate' => request('ordate'),
                    'amount' => request('amount'),
                    'date_updated' => request('date_updated'),
                    'remarks' => request('remarks'),
                    'Exemp' => 0,
        ]);
                 
         return redirect()->route('roc.process', $roc)->with('info', 'Roc has been updated!');
    }

    public function destroy($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)->delete();

        return back()->with('error', 'ROC has been removed!');
    }

}
