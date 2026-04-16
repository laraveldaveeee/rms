<?php

 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\LandMobileExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Pagination\LengthAwarePaginator;
class ExportsController extends Controller
{
   
    // public function landmobile(Request $request)
    // {
    //     // Kunin raw input galing sa form (halimbawa: "DUBE-6008" at "6025")

    //     $rawFrom = trim($request->input('callsign_from')); // e.g. "DUBE-6008"
    //     $rawTo   = trim($request->input('callsign_to'));   // e.g. "6025" or "DUBE-6025"

    //     // Kunin lang ang numbers mula sa input (regex para makuha digits)
    //     // "DUBE-6008" -> 6008, "6025" -> 6025
    //     preg_match('/\d+/', $rawFrom, $m1);
    //     preg_match('/\d+/', $rawTo,   $m2);


    //     $numFrom = isset($m1[0]) ? (int)$m1[0] : null;
    //     $numTo   = isset($m2[0]) ? (int)$m2[0] : null;

    //     $prefix = null;
    //     if (preg_match('/^([A-Za-z0-9]+)-/', $rawFrom, $mp)) {
    //         $prefix = strtoupper($mp[1]); // DUBE
    //     } elseif (preg_match('/^([A-Za-z0-9]+)-/', $rawTo, $mp2)) {
    //         $prefix = strtoupper($mp2[1]);
    //     }

    //      // LIKE pattern para sa prefix (hal. "DUBE-%")

    //     $prefixPattern = $prefix ? strtoupper($prefix) . '-%' : '%';

    //     $prefixReplace = $prefix ? strtoupper($prefix) . '-'  : '';  

    //       // walang valid numeric input, huwag mag-query — balik sya empty set
    //      if (! $numFrom || ! $numTo) {
    //     $empty = new LengthAwarePaginator([], 0, 10);
    //     return view('exports.landmobile', [
    //         'records'      => $empty,
    //         'callsignFrom' => $rawFrom,
    //         'callsignTo'   => $rawTo,
    //     ]);
    // }
    //     // startExpr = number sa unahan (left side ng "TO" o yung after dash kung single lang)
    //     $startExpr = "CAST(
    //         REPLACE(
    //             CASE WHEN callsign LIKE '%TO%' 
    //                  THEN TRIM(SUBSTRING_INDEX(callsign, 'TO', 1))
    //                  ELSE SUBSTRING_INDEX(callsign, '-', -1)
    //             END, ?, ''
    //         ) AS UNSIGNED
    //     )";

    //     $endExpr = "CAST(
    //         REPLACE(
    //             CASE WHEN callsign LIKE '%TO%' 
    //                  THEN TRIM(SUBSTRING_INDEX(callsign, 'TO', -1))
    //                  ELSE SUBSTRING_INDEX(callsign, '-', -1)
    //             END, ?, ''
    //         ) AS UNSIGNED
    //     )";
 
    //     $whereSql = "UPPER(callsign) LIKE ?
    //         AND ({$startExpr}) >= ?
    //         AND ({$endExpr}) <= ?
    //         AND ({$endExpr}) >= ({$startExpr})
    //     ";

    //     // Bindings order MUST match the '?' order in $whereSql
    //     $bindings = [
    //         strtoupper($prefixPattern), 
    //         $prefixReplace,             
    //         $numFrom,                   
    //         $prefixReplace,             
    //         $numTo,                    
    //         $prefixReplace,           
    //         $prefixReplace,             
    //     ];

    //     $records = DB::table('ntc_land_mobile')
    //             ->whereRaw($whereSql, $bindings)
    //             ->orderByRaw($startExpr . ' ASC', [$prefixReplace])
    //             ->orderByRaw($endExpr . ' ASC', [$prefixReplace])
    //             ->paginate(10);

    //     return view('exports.landmobile', [
    //         'records' => $records,
    //         'callsignFrom' => $rawFrom,
    //         'callsignTo'   => $rawTo,
    //     ]);
    // }


    public function landmobile(Request $request)
{
    // ---- 1. Raw input galing form ----
    $rawFrom = trim($request->input('callsign_from')); // e.g. "DUBE-6008"
    $rawTo   = trim($request->input('callsign_to'));   // e.g. "6013"

    // ---- 2. Extract last digits from input ----
    preg_match('/(\d+)$/', $rawFrom, $m1);
    preg_match('/(\d+)$/', $rawTo, $m2);

    $numFrom = isset($m1[1]) ? (int)$m1[1] : null;
    $numTo   = isset($m2[1]) ? (int)$m2[1] : null;

    // ---- 3. Detect prefix (hal. "DUBE" sa "DUBE-6008") ----
    $prefix = null;
    if (preg_match('/^([A-Za-z0-9]+)-/', $rawFrom, $mp)) {
        $prefix = strtoupper($mp[1]);
    } elseif (preg_match('/^([A-Za-z0-9]+)-/', $rawTo, $mp2)) {
        $prefix = strtoupper($mp2[1]);
    }

    $prefixPattern = $prefix ? strtoupper($prefix) . '-%' : '%';

    // ---- 4. Walang valid number? Balik empty paginator ----
    if (! $numFrom || ! $numTo) {
        $empty = new LengthAwarePaginator([], 0, 10);
        return view('exports.landmobile', [
            'records'      => $empty,
            'callsignFrom' => $rawFrom,
            'callsignTo'   => $rawTo,
        ]);
    }

    // ---- 5. SQL Condition ----
    $whereSql = "UPPER(callsign) LIKE ?
        AND (
            (
              callsign LIKE '%TO%'
              AND CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(callsign, 'TO', 1), '-', -1)) AS UNSIGNED) BETWEEN ? AND ?
              AND CASE 
                    WHEN callsign LIKE '%TO%' 
                      THEN CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(callsign, 'TO', -1), '-', -1)) AS UNSIGNED)
                    ELSE CAST(TRIM(SUBSTRING_INDEX(callsign, '-', -1)) AS UNSIGNED)
                  END BETWEEN ? AND ?
            )
            OR
            (
              callsign NOT LIKE '%TO%'
              AND CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(callsign, 'TO', 1), '-', -1)) AS UNSIGNED) BETWEEN ? AND ?
            )
        )";

    $bindings = [
        $prefixPattern,
        $numFrom, $numTo,
        $numFrom, $numTo,
        $numFrom, $numTo,
    ];

    // ---- 6. Execute Query ----
    $records = DB::table('ntc_land_mobile')
        ->select('*')
        ->whereRaw($whereSql, $bindings)
        ->orderByRaw("CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(callsign, 'TO', 1), '-', -1)) AS UNSIGNED) ASC")
        ->paginate(10);

    // ---- 7. Return to view ----
    return view('exports.landmobile', [
        'records'      => $records,
        'callsignFrom' => $rawFrom,
        'callsignTo'   => $rawTo,
    ]);
}






    public function exportLandMobile(Request $request)
    {
        $callsignFrom = $request->input('callsign_from');
        $callsignTo   = $request->input('callsign_to');

        return Excel::download(new LandMobileExport($callsignFrom, $callsignTo), 'land_mobile.xlsx');
    }
}