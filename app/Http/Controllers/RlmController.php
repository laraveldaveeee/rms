<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\IdGenerator;
use Yajra\DataTables\DataTables;
class RlmController extends Controller
{


    function breakAddress($address, $maxLength = 25) {
        $chunks = [];
        $words = explode(' ', $address);
        $currentChunk = '';
        foreach ($words as $word) {
            // Check if adding the word exceeds the max length
            if (strlen($currentChunk . ' ' . $word) <= $maxLength) {
                $currentChunk .= ($currentChunk ? ' ' : '') . $word;
            } else {
                // Push the current chunk and reset it
                $chunks[] = trim($currentChunk);
                $currentChunk = $word;
            }
        }
        // Push any remaining words as the last chunk
        if ($currentChunk) {
            $chunks[] = trim($currentChunk);
        }

        return $chunks;
    }

    public function index(Request $request)
    {

     if($request->ajax()) {
        $query = DB::table('ntc_rlm')->select('*');
 
        if ($request->has('or_number') && !empty($request->or_number)) {
            $query->where('or_number', $request->or_number);
        }

        return DataTables::of($query)
            ->addColumn('action', function ($rlm) {
                return view('rlm.partials.action', compact('rlm'));
            })->addColumn('status', function ($rlm) {
                $expired = Carbon::parse($rlm->date_expired)->isPast();

                if ($expired) {
                    return '<span class="badge badge-danger">Expired</span>';
                } else {
                    return '<span class="badge badge-success">Active</span>';
                }
            })
           ->addColumn('device', function ($rlm) {

                if ($rlm->ip_address === '10.3.40.2') {
                    return '<span class="badge bg-info"> DAD PC</span>';
                } elseif ($rlm->ip_address === '10.3.40.88') {
                    return '<span class="badge bg-info"> KDV PC</span>';
                } elseif ($rlm->ip_address === '10.3.40.29') {
                    return '<span class="badge bg-info">MFD PC</span>';
                }elseif ($rlm->ip_address === '10.3.40.139') {
                    return '<span class="badge bg-info">RJM PC</span>';
                }

                return '<span class="badge bg-danger">Unknown</span>
';
            })
            ->rawColumns(['status','action', 'device'])  
            ->make(true);
        }
        return view('rlm.index');
    }

    public function show($rlm)
    {
         $rlm = DB::table('ntc_rlm')->where('rlm_id', $rlm)
                ->first();
         return view('rlm.show', compact('rlm'));
    }

    public function process($rlm)
    {
         
        $rlm = DB::table('ntc_rlm')
                    ->where('rlm_id', $rlm)
                    ->first(); 

        return view('rlm.process', compact('rlm'));
    }

    public function update(Request $request, $rlm)
    {
        $this->validate(request(), [
            'last_name' => 'required',
            'first_name' => 'required',
            'licenseno' => 'required',
            // 'date_of_seminar' => 'required',
        ]);

        $firstname = $request->first_name;
        $middlename = $request->middle_name;
        $lastname =  $request->last_name;

        $ip_address = $request->ip();
        
        $rlm = DB::table('ntc_rlm')
                ->where('rlm_id',$rlm)
                ->update([
                    'licenseno' => request('licenseno'),
                    'last_name' => request('last_name'),
                    'first_name' => request('first_name'),
                    'middle_name' => request('middle_name'),
                    'birthdate' => request('birthdate'),
                    'address' => strip_tags(request('address')),
                    'height' => request('height') ?? 0,
                    'weight' => request('weight') ?? 0,
                    'sex' => request('sex'),
                    'date_of_seminar' => request('date_of_seminar') ?? 0,
                    'place_of_seminar' => request('place_of_seminar'),
                    'company_name' => request('company_name'),
                    'date_issued' => request('date_issued'),
                    'date_expired' => request('date_expired'),
                    'remarks' => request('remarks'),
                    'or_number' => request('or_number'),
                    'or_date' => request('or_date'),
                    'amount' => request('amount'),
                    'processor' => request('processor'),
                    'date_updated' => \Carbon\Carbon::now(),
                    'citizenship' => request('citizenship'),
                    'fullname' => $firstname . '' . $middlename . '' . $lastname,
                    'type' => request('type'),
                    'ip_address'    => $ip_address,
                ]);

      

        return back()->with('info', 'Process has been updated!');
    }

    public function new2Store(Request $request, $rlm)
    {

        $firstname = $request->first_name;
        $middlename = $request->middle_name;
        $lastname =  $request->last_name;
        $data = DB::table('ntc_rlm')->where('rlm_id', $rlm)->first();
        //$number = $data->licenseno;
        $number = $data ? (intval(substr($data->licenseno, 9, 5)) + 1) : 1;
        $formattedNumber = str_pad($number, 5, '0', STR_PAD_LEFT);
        $year = date('y');
        // Construct the license number
        $licenseNo = "RLMP-CC-{$formattedNumber}-{$year}";

        $ip_address = $request->ip();

        $duplicate = DB::table('ntc_rlm')
                    ->where('rlm_id', $rlm)
                    ->insertGetId([
                        'licenseno' => $licenseNo,
                        // 'last_name' => $data->last_name ?? 0,
                        // 'first_name' => $data->first_name ?? 0,
                        // 'middle_name' => $data->middle_name ?? 0,
                        'birthdate' => $data->birthdate,
                        'address' => strip_tags($data->address),
                        'height' => $data->height,
                        'weight' => $data->weight,
                        // 'sex' => $data->sex,
                        'date_of_seminar' => $data->date_of_seminar,
                        'place_of_seminar' => $data->place_of_seminar,
                        'company_name' => $data->company_name,
                        'date_issued' => $data->date_issued,
                        'date_expired' => $data->date_expired,
                        'remarks' => $data->remarks,
                        'or_number' => $data->or_number,
                        'or_date' => $data->or_date,
                        'amount' => $data->amount,
                        'processor' => $data->processor,
                        'date_updated' => \Carbon\Carbon::now(),
                        'citizenship' => $data->citizenship,
                        'fullname' => $firstname . '' . $middlename . '' . $lastname,
                        'type' => $data->type,
                        'ip_address'    => $ip_address,
                ]);



        // Store the latest New 2 Processing Data 
       return redirect()->route('new2-rlm.new2RlmProcess', $duplicate)->with('success', 'Applicant has been added!');
     

    } 

    public function new2Update(Request $request, $rlm)
    {
         $this->validate(request(), [
            // 'licenseno' => 'required',
            'last_name' => 'required',
            'first_name' => 'required',
            'birthdate' => 'required',
            'address' => 'required',
            'sex' => 'required',
            'citizenship' => 'required',
            'date_issued' => 'required',
            'date_expired' => 'required',
            'remarks' => 'required',
            'or_number' => 'required',
            'or_date' => 'required',
            'amount' => 'required',
        ]);


        $firstname = $request->first_name;
        $middlename = $request->middle_name;
        $lastname =  $request->last_name;
        $ip_address = $request->ip();

        $data = DB::table('ntc_rlm')->where('rlm_id', $rlm)->first();

        $number = $data ? (intval(substr($data->licenseno, 10, 5)) + 1) : 1;

        $formattedNumber = str_pad($number, 5, '0', STR_PAD_LEFT);
        $year = date('y');

        // Construct the license number
        $licenseNo = "RLMP-CC-{$formattedNumber}-{$year}";

        $rlmId = $rlm; // Use the ID passed to the update query
        DB::table('ntc_rlm')
                    ->where('rlm_id', $rlm)
                    ->update([
                        'licenseno' => request('licenseno'),
                        'last_name' => request('last_name'),
                        'first_name' => request('first_name'),
                        'middle_name' => request('middle_name'),
                        'birthdate' => request('birthdate'),
                        'address' => strip_tags(request('address')),
                        'height' => request('height'),
                        'weight' => request('weight'),
                        'sex' => request('sex'),
                        'date_of_seminar' => request('date_of_seminar'),
                        'place_of_seminar' => request('place_of_seminar'),
                        'company_name' => request('company_name'),
                        'date_issued' => request('date_issued'),
                        'date_expired' => request('date_expired'),
                        'remarks' => request('remarks'),
                        'or_number' => request('or_number'),
                        'or_date' => request('or_date'),
                        'amount' => request('amount'),
                        'processor' => request('processor'),
                        'date_updated' => \Carbon\Carbon::now(),
                        'citizenship' => request('citizenship'),
                        'fullname' => $firstname . '' . $middlename . '' . $lastname,
                        'type' => request('type'),
                        'ip_address'    => $ip_address,
                ]);

           return redirect()->route('rlm.process', ['rlm' => $rlmId])->with('info', 'Record has been successfully updated!');

    }


    public function new2Rlm($rlm)
    {
        $rlm = DB::table('ntc_rlm')
                    ->where('rlm_id', $rlm)
                    ->latest('rlm_id')->first(); 
        
        return view('rlm.new2-rlm', compact('rlm'));
    }  

    public function new2RlmProcess($rlm)
    {
        $rlm = DB::table('ntc_rlm')
                    ->where('rlm_id', $rlm)
                    ->latest('rlm_id')->first(); 
        
        return view('rlm.new2-rlm-process', compact('rlm'));
    }


    public function create()
    {
        return view('rlm.create');
    }

    // public function store(Request $request)
    // {
        
    //     $this->validate(request(), [ 
    //         'licenseno' => 'required|unique:ntc_rlm,licenseno',
    //         'last_name' => 'required',
    //         'first_name' => 'required',
    //         'birthdate' => 'required',
    //         'address' => 'required',
    //         'sex' => 'required',
    //         'citizenship' => 'required',
    //         'date_issued' => 'required',
    //         'date_expired' => 'required',
    //         'remarks' => 'required',
    //         'or_number' => 'required',
    //         'or_date' => 'required',
    //         'amount' => 'required',
    //     ]);

    //     $rlm = DB::table('ntc_rlm')->first(); 

    //     $ip_address = $request->ip();

    //     $firstname = $request->first_name;
    //     $middlename = $request->middle_name;
    //     $lastname =  $request->last_name;


    //     $rlm = DB::table('ntc_rlm')
    //                 ->where('rlm_id', $rlm)
    //                 ->insertGetId([
    //                     'licenseno' => request('licenseno'),
    //                     'last_name' => request('last_name'),
    //                     'first_name' => request('first_name'),
    //                     'middle_name' => request('middle_name'),
    //                     'birthdate' => request('birthdate'),
    //                     'address' => strip_tags(request('address')),
    //                     'height' => request('height'),
    //                     'weight' => request('weight'),
    //                     'sex' => request('sex'),
    //                     'date_of_seminar' => request('date_of_seminar') ?? 0,
    //                     'place_of_seminar' => request('place_of_seminar') ?? 0,
    //                     'company_name' => request('company_name') ?? 0,
    //                     'date_issued' => request('date_issued'),
    //                     'date_expired' => request('date_expired'),
    //                     'remarks' => request('remarks'),
    //                     'or_number' => request('or_number'),
    //                     'or_date' => request('or_date'),
    //                     'amount' => request('amount'),
    //                     'processor' => request('processor') ?? Null,
    //                     'date_updated' => \Carbon\Carbon::now(),
    //                     'citizenship' => request('citizenship'),
    //                     'fullname' => $firstname . '' . $middlename . '' . $lastname,
    //                     'type' => request('type'),
    //                     'ip_address'    => $ip_address,
    //             ]);

  

    //     return redirect()->route('rlm.process', $rlm)->with('info', 'Processing has been added!');

    // }


        public function store(Request $request)
        {
            $request->validate([ 
                'licenseno'   => 'required|unique:ntc_rlm,licenseno',
                'last_name'   => 'required',
                'first_name'  => 'required',
                'birthdate'   => 'required',
                'address'     => 'required',
                'sex'         => 'required',
                'citizenship' => 'required',
                'date_issued' => 'required',
                'date_expired'=> 'required',
                'remarks'     => 'required',
                'or_number'   => 'required',
                'or_date'     => 'required',
                'amount'      => 'required',
            ]);

            $ip_address = $request->ip();

            $fullname = trim(
                $request->first_name.' '.
                $request->middle_name.' '.
                $request->last_name
            );

            $rlmId = DB::table('ntc_rlm')->insertGetId([
                'licenseno'        => $request->licenseno,
                'last_name'        => $request->last_name,
                'first_name'       => $request->first_name,
                'middle_name'      => $request->middle_name,
                'birthdate'        => $request->birthdate,
                'address'          => strip_tags($request->address),
                'height'           => $request->height,
                'weight'           => $request->weight,
                'sex'              => $request->sex,
                'date_of_seminar'  => $request->date_of_seminar,
                'place_of_seminar' => $request->place_of_seminar,
                'company_name'     => $request->company_name,
                'date_issued'      => $request->date_issued,
                'date_expired'     => $request->date_expired,
                'remarks'          => $request->remarks,
                'or_number'        => $request->or_number,
                'or_date'          => $request->or_date,
                'amount'           => $request->amount,
                'processor'        => $request->processor,
                'citizenship'      => $request->citizenship,
                'fullname'         => $fullname,
                'type'             => $request->type,
                'ip_address'       => $ip_address,
                'date_updated'     => now(),
            ]);

            return redirect()
                ->route('rlm.process', $rlmId)
                ->with('info', 'Processing has been added!');
        }

    public function destroy($rlm)
    {
         $rlm = DB::table('ntc_rlm')
                    ->where('rlm_id', $rlm)
                    ->delete();

                    
       // $rlm->delete();

        return back()->with('error', 'RLM has been removed!');
    }


   // Search OR Number
    public function searchByOrNumber(Request $request)
    {
        $request->validate(['or_number' => 'required|string']);

        $records = DB::table('ntc_rlm')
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
            'new_validity' => 'required|date',
        ]);

        try {
            // Debugging: Check input values
            \Log::info('Updating OR Number for IDs:', $request->selected_ids);
            \Log::info('New OR Number:', [$request->new_or_number]);

            // Update query using Query Builder
            DB::table('ntc_rlm')
                ->whereIn('rlm_id', $request->selected_ids) // Ensure 'rlm_id' is the correct primary key
                ->update([
                    'or_number' => $request->new_or_number,
                    'or_date' => $request->new_or_date,
                    'amount' => $request->new_amount,
                    'remarks' => $request->remarks,
                    'date_expired' => $request->new_validity, // Fix column name
                    'date_updated' => now(),
                    'processor' => auth()->user()->name,
                ]);

            return response()->json(['success' => 'Records updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error updating records: ' . $e->getMessage()], 500);
        }
    }


    public function transferSelectedToRoc(Request $request)
    {
        $request->validate([
            'selected_ids' => 'required|array'
        ]);

        $selectedIds = $request->selected_ids;

        $rlmData = DB::table('ntc_rlm')->whereIn('rlm_id', $selectedIds)->get();

        $inserted = 0;

        DB::transaction(function() use ($rlmData, &$inserted) {
            foreach ($rlmData as $data) {
                // Avoid duplicate based on RegNo
                $exists = DB::table('ntc_roccom')->where('RegNo', $data->licenseno)->exists();
                if (!$exists) {
                    DB::table('ntc_roccom')->insert([
                        'RegNo' => $data->licenseno,
                        'TypeClass' => $data->type,
                        'fname' => $data->first_name,
                        'lname' => $data->last_name,
                        'mname' => $data->middle_name,
                        'address' => $data->address,
                        'bdate' => $data->birthdate,
                        'citizenship' => $data->citizenship,
                        'sex' => $data->sex,
                        'height' => $data->height,
                        'weight' => $data->weight,
                        'date_taken' => $data->date_of_seminar,
                        'examplace' => $data->place_of_seminar,
                        'remarks' => $data->remarks,
                        'orno' => $data->or_number,
                        'ordate' => $data->or_date,
                        'amount' => $data->amount,
                        'date_updated' => now(),
                        'rating' => null,
                        'validity' => null,
                        'recom_app' => null,
                        'cc_no' => null,
                        'Exemp' => null,
                    ]);
                    $inserted++;
                }
            }
        });

        return response()->json([
            'message' => "{$inserted} record(s) successfully transferred to ROC."
        ]);
    }

}