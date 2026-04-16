<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LandMobileExport implements FromCollection, WithHeadings
    {
        protected $callsignFrom;
        protected $callsignTo;

        public function __construct($callsignFrom = null, $callsignTo = null)
        {
            $this->callsignFrom = $callsignFrom;
            $this->callsignTo   = $callsignTo;
        }

        public function collection()
        {
            return DB::table('ntc_land_mobile')
                ->when($this->callsignFrom && $this->callsignTo, function ($query) {
                    $query->whereBetween('callsign', [$this->callsignFrom, $this->callsignTo]);
                })
                ->get();
        }

        public function headings(): array
        {
            return [
                'land_id',
                'callsign',
                'controlno',
                'name_of_company',
                'mailing_address',
                'freq_duplex',
                'emission',
                'service_area',
                'station',
                'class',
                'service',
                'status',
                'note',
                'possess',
                'date_issued',
                'effectivity_from',
                'effectivity_to',
                'remarks',
                'equipment',
                'serialno',
                'freq_range',
                'directivity',
                'hq',
                'gain',
                'antenna',
                'power_output',
                'location_of_station',
                'Elong1',
                'Elong2',
                'Elong3',
                'Nlong1',
            ];
        }
    }