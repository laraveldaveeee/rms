<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class DashboardController extends Controller
{
    public function index()
    {
        $rlms = DB::table('ntc_rlm')->count();
        $fxLandMobile = DB::table('ntc_land_mobile')->count();
        $purchases = DB::table('ntc_purchase')->count();
        $users = DB::table('ntc_users_login')->count();
        $amateurs = DB::table('ntc_amateur')->count();
        $mobilePhones = DB::table('ntc_mobile')->count();
        $aircrafts = DB::table('ntc_aircraft')->count();
        $wdns = DB::table('ntc_wdn')->count();

        return view('dashboard.index', compact('rlms', 'fxLandMobile', 'purchases', 'users', 'amateurs', 'mobilePhones', 'aircrafts', 'wdns'));
    }
}
