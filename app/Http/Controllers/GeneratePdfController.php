<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class GeneratePdfController extends Controller
{

    //RSL
    public function rsl($rsl)
    {
    	$rsl = DB::table('ntc_land_mobile')
				->where('land_id', $rsl)
				->first(); 
        $serialNumbersArray = explode("\r\n", trim($rsl->serialno));
        $serialNumbersCollection = collect($serialNumbersArray); 

    	$pdf = \PDF::loadView('pdf.mobile-pdf', [
    		'rsl'	=> $rsl, 
            'serialNumbersCollection'   => $serialNumbersCollection
    	]);
    	//$pdf->setPaper('8.5x13', 'potrait');
        $pdf->setPaper('legal','portrait');
		return $pdf->stream();
    }

    //MobilePhone

    public function mobilePhone($mobilePhone) 
    {
        $mobilePhone =  DB::table('ntc_mobile')
                ->where('mobile_id', $mobilePhone)
                ->first();

        $pdf = \PDF::loadView('pdf.mobile-phones-pdf', [
            'mobilePhone'   => $mobilePhone
        ]); 

       $pdf->setPaper('legal', 'portrait');
        return $pdf->stream();

    }

    //Mobile Phone Print Back
    public function mobilePhonePrintBack()
    {
        $pdf = \PDF::loadView('pdf.back-pdf'); 

        $pdf->setPaper('legal','portrait');
        return $pdf->stream();
    }

    //Ship

    public function shipPdf($ship)
    {
        $ship =  DB::table('ntc_tupa')
                ->where('shipid', $ship)
                ->first();

        $pdf = \PDF::loadView('pdf.ship-pdf', [
            'ship'   => $ship
        ]); 

        $pdf->setPaper('a4','portrait');
        return $pdf->stream();
    }

    public function rlmL120Pdf($rlm)
    {
        $rlm = DB::table('ntc_rlm')->where('rlm_id', $rlm)
                  ->first();

        $pdf = \PDF::loadView('pdf.rlm-L120-pdf', [
                'rlm'   => $rlm
        ]);

        $pdf->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function rlmL360Pdf($rlm)
    {
        $rlm = DB::table('ntc_rlm')->where('rlm_id', $rlm)
                  ->first();

        $pdf = \PDF::loadView('pdf.rlm-L360-pdf', [
                'rlm'   => $rlm
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function rlmL3110Pdf($rlm)
    {


        $rlm = DB::table('ntc_rlm')
                  
                  ->where('rlm_id', $rlm)
                  ->first();

        $pdf = \PDF::loadView('pdf.rlm-L3110-pdf', [
                'rlm'   => $rlm
        ]);

        $pdf->setPaper('a4', 'landscape');
        return $pdf->stream();
    }


    public function rlmG3020Pdf($rlm) 
    {
        $rlm = DB::table('ntc_rlm')->where('rlm_id', $rlm)
                  ->first();

        $pdf = \PDF::loadView('pdf.rlm-g3020-pdf', [
                'rlm'   => $rlm
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    } 


    public function rlmL3210Pdf($rlm)
    {
        $rlm = DB::table('ntc_rlm')->where('rlm_id', $rlm)
                  ->first();

        $pdf = \PDF::loadView('pdf.rlm-L3210-pdf', [
                'rlm'   => $rlm
        ]);

        $pdf->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function amateurPrinting($amateur)
    {
        $amateur = DB::table('ntc_amateur')->where('amateur_id', $amateur)
                  ->first();

        $pdf = \PDF::loadView('pdf.amateur-printing-pdf', [
                'amateur'   => $amateur
        ])
    ->setOption('enable-local-file-access', true)  // ensure local CSS/JS files are loaded
    ->setOption('no-outline', false)  // no outline to fix weird borders
    ->setOption('disable-smart-shrinking', false);  // avoid auto-resizing issues;

        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream();
    }


    //ROC SROP 
    public function rocSropL360Pdf($roc) 
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                  ->first();

        $pdf = \PDF::loadView('pdf.roc-srop-fb-l360-pdf', [
                'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }  

    public function rocSropl3110Pdf($roc) 
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                  ->first();

        $pdf = \PDF::loadView('pdf.roc-srop-fb-l3110-pdf', [
                'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    } 

    public function rocSropL120Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                  ->first();

        $pdf = \PDF::loadView('pdf.roc-srop-fb-l120-pdf', [
                'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function rocSropL13210Pdf($roc) 
    {
         $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                  ->first();

        $pdf = \PDF::loadView('pdf.roc-srop-fb-l3210-pdf', [
                'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    } 


    public function rocL13210Pdf($roc) 
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
          ->first();

        $pdf = \PDF::loadView('pdf.roc-l3210-pdf', [
        'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    } 

    //ROC SROP WITH RMAP 
    public function rocSropg3020Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-srop-fb-g3020-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    //ROC RMAP 

    public function rocRmapL360Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rmap-pdf-l360', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function rocRmapL120Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rmap-l120-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function rocRmapL13210Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rmap-l3210-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

        //1RTG
    public function roc1RTGL13210Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rtg1-l3210-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }   
    public function rocRTGG3020Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rtg-g3020', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }   

    public function rocRTGL13110Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rtg-l3110-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }  

    public function rocRTGL360Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rtg-l360-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }
    public function rocRTGL121Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rtg-l121-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }


    //PHN 121

    public function rocPhnl121Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-phn-l121-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }
    
     public function rocPhng3020Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-phn-g3020-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    //PHN L360
    public function rocPhnl360Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-phn-l360-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }
    
    public function rocPhnl3110Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-phn-l3110-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    
    }

    public function rocRmapL13110Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rmap-l3110-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function rocRmapG3020Pdf($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-rmap-g3020-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function purchase($purchase)
    {
        $purchase = DB::table('ntc_purchase')->where('purchase_id', $purchase)
                 ->first();

        $pdf = \PDF::loadView('pdf.purchase-pdf', [
            'purchase'   => $purchase
        ]);

        $pdf->setPaper('legal', 'portrait');

        return $pdf->stream();
    }
    
    public function wdn($wdn)
    {   
        $wdn = DB::table('ntc_wdn')->where('wdn_id', $wdn)
                 ->first();

        $pdf = \PDF::loadView('pdf.wdn-pdf', [
            'wdn'   => $wdn
        ])->setOption('margin-top', 5)->setOrientation('landscape')->setPaper('a4');

        //$pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    //GROC

    public function grocL3210($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-groc-l3210-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function grocG3020($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-groc-g3020-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function grocL360($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-groc-l360-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    } 

    public function grocL121($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-groc-l121-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }

    public function grocl3110($roc)
    {
        $roc = DB::table('ntc_roccom')->where('roccom_id', $roc)
                 ->first();

        $pdf = \PDF::loadView('pdf.roc-groc-l3110-pdf', [
            'roc'   => $roc
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream();
    }



    public function aircraftPdf($aircraft)
    {
         $aircraft = DB::table('ntc_aircraft')->where('aircraft_id', $aircraft)->first();

        $pdf = \PDF::loadView('pdf.aircraft-pdf', [
            'aircraft'   => $aircraft
        ]);

        $pdf->setPaper('legal', 'portrait');

        return $pdf->stream();
    }


    public function amateurPurchase($purchase)
    {
        $purchase = DB::table('ntc_purchase')->where('purchase_id', $purchase)
                 ->first();

        $pdf = \PDF::loadView('pdf.purchase-amateur', [
            'purchase'   => $purchase
        ]);

        $pdf->setPaper('legal', 'portrait');

        return $pdf->stream();
    }
    
 
}
