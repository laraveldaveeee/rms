<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
use App\Rules\UniqueNormalizedCallSign;

class AmateursController extends Controller
{
    public function index(Request $request)
    {

           if (request()->ajax()) {
           $amateurs = DB::table('ntc_amateur');
             // ✅ Filter by callsign if provided
            if ($request->filled('callsign')) {
                $amateurs->where('callsign', 'like', '%' . $request->callsign . '%');
            }

            return Datatables::of($amateurs)
                ->addColumn('action', function ($amateur) {
                    return view('amateurs.actions.action', compact('amateur'));
                })
                ->make(true);
        } 
    	return view('amateurs.index');
    }

    public function show($amateur)
    {
    	$amateur = DB::table('ntc_amateur')->where('amateur_id', $amateur)->first();
    	return view('amateurs.show', compact('amateur'));
    }

    //Process
    public function process($amateur, Request $request)
    {
        $amateur = DB::table('ntc_amateur')->where('amateur_id', $amateur)->first();
        return view('amateurs.process', compact('amateur'));
    }

    public function update($amateur, Request $request)
    {
        $this->validate(request(), [

            'location_station'  => 'required'
        ]);
        $amateur = DB::table('ntc_amateur')
                ->where('amateur_id',$amateur)
                ->update([
                    'class'    => request('class'),
                    'callsign'    => request('callsign'),
                    'controlno'    => request('controlno'),
                    'last_name'    => request('last_name'),
                    'first_name'    => request('first_name'),
                      'middle_name'       => $this->formatMiddleName($request->input('middle_name')),
                    'address'    => request('address'),
                    'location_station'    => request('location_station'),
                    'province'    => request('province'),
                    'exam_date'    => request('exam_date'),
                    'exam_place'    => request('exam_place'),
                    'expiration'    => request('expiration'),
                    //'notes'    => request('notes'),
                    'date_issued'    => request('date_issued'),
                    'remarks'    => request('remarks'),
                    'radio_qpt1'    => request('radio_qpt1'),
                    'notes'    => request('notes') ?? NULL,
                    'processed_by'    => auth()->user()->name,
                    'or_number'    => request('or_number'),
                    'or_date'    => request('or_date'),
                    'amount'    => request('amount'),
                    'date_updated'    => request('date_updated'),
                    'lifetime'    => request('lifetime'),
                    'date_updated'    => \Carbon\Carbon::now(),
                ]);

             return back()->with('info', 'Process has been updated!');
    }

    public function new2($amateur)
    {
        $amateur = DB::table('ntc_amateur')->where('amateur_id', $amateur)->first();
        return view('amateurs.new2-amateur-process', compact('amateur'));
    }

    public function new2Store(Request $request, $amateur)
    {
         $this->validate(request(), [

            'class' => 'required',
            'callsign' => 'required',
            'controlno' => 'required',
            'last_name' => 'required',
            'first_name' => 'required',
            'address' => 'required',
            'location_station' => 'required',
            'province' => 'required',
            'expiration' => 'required',
            'date_issued' => 'required',
            'remarks' => 'required',
            'notes' => 'required',
            'or_number' => 'required',
            'or_date' => 'required',
            'amount' => 'required',
        ]);


        $amateur = DB::table('ntc_amateur')
                     ->where('amateur_id', $amateur)
                     ->insertGetId([
                        'class'    => request('class'),
                        'callsign'    => request('callsign'),
                        'controlno'    => request('controlno'),
                        'last_name'    => request('last_name'),
                        'first_name'    => request('first_name'),
                          'middle_name'       => $this->formatMiddleName($request->input('middle_name')),
                        'address'    => request('address'),
                        'location_station'    => request('location_station'),
                        'province'    => request('province'),
                        'exam_date'    => request('exam_date'),
                        'exam_place'    => request('exam_place'),
                        'expiration'    => request('expiration'),
                        'date_issued'    => request('date_issued'),
                        'remarks'    => request('remarks'),
                        'radio_qpt1'    => request('radio_qpt1'),
                        'notes'    => request('notes'),
                        'processed_by'    => auth()->user()->name,
                        'or_number'    => request('or_number'),
                        'or_date'    => request('or_date'),
                        'amount'    => request('amount'),
                        'date_updated'    => request('date_updated'),
                        'lifetime'    => request('lifetime'),
                        'date_updated'    => \Carbon\Carbon::now(),

                     ]);


            return redirect()->route('amateurs.new2Process', $amateur);
    }

    public function new2Process($amateur, Request $request)
    {
        $amateur = DB::table('ntc_amateur')->where('amateur_id', $amateur)->first();
        return view('amateurs.new2-process', compact('amateur'));
    }

    public function create()
    {
        return view('amateurs.create');
    }

    private function formatMiddleName($value)
    {
        if (!$value) return null;

        $value = trim($value);

        // Split by spaces
        $parts = preg_split('/\s+/', $value);

        // If more than one word, get initials
        if (count($parts) > 1) {
            $initials = '';
            foreach ($parts as $part) {
                $initials .= strtoupper(substr($part, 0, 1));
            }
            return $initials . '.';
        }

        // If already initials (DG), keep as is
        if (strlen($value) <= 2) {
            return strtoupper($value) . '.';
        }

        // Single full name → single initial
        return strtoupper(substr($value, 0, 1)) . '.';
    }

    public function store(Request $request)
    {
        $this->validate(request(), [

            'callsign' => ['required', new UniqueNormalizedCallSign],
            'class' => 'required', 
            'controlno' => 'required',
            'last_name' => 'required',
            'first_name' => 'required',
            'address' => 'required',
            'location_station' => 'required',
            'province' => 'required',
            'expiration' => 'required',
            'date_issued' => 'required',
            'remarks' => 'required',
            'or_number' => 'required',
            'or_date' => 'required',
            'amount' => 'required',
        ]);

        $amateur = DB::table('ntc_amateur')->first();
        $amateur = DB::table('ntc_amateur')
                    ->where('amateur_id', $amateur)
                    ->insertGetId([
                        'class'    => request('class'),
                        'callsign'    => request('callsign'),
                        'controlno'    => request('controlno'),
                        'last_name'    => request('last_name'),
                        'first_name'    => request('first_name'),
                        'middle_name'       => $this->formatMiddleName($request->input('middle_name')),
                        'address'    => request('address'),
                        'location_station'    => request('location_station'),
                        'province'    => request('province'),
                        'exam_date'    => request('exam_date'),
                        'exam_place'    => request('exam_place'),
                        'expiration'    => request('expiration'),
                        'date_issued'    => request('date_issued'),
                        'remarks'    => request('remarks'),
                        'radio_qpt1'    => request('radio_qpt1'),
                        'notes'    => request('notes'),
                        'processed_by'    => auth()->user()->name,
                        'or_number'    => request('or_number'),
                        'or_date'    => request('or_date'),
                        'amount'    => request('amount'),
                        // 'date_updated'    => request('date_updated'),
                        'lifetime'    => request('lifetime'),
                        'date_updated'    => \Carbon\Carbon::now(),
                    ]); 

              return redirect()->route('amateurs.process', $amateur)->with('info', 'Processing has been added!');

    }

    public function destroy($amateur)
    { 
           $amateur = DB::table('ntc_amateur')
                    ->where('amateur_id', $amateur)->delete();

        return back()->with('error', 'Amateur has been removed!');
    }
}
