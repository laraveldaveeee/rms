<?php

namespace App;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class Rlm 
{ 
    
    public function getSoaNoAttribute($value = null)
    {
        // if ($value) {
        //     return $this->soa_prefix . '-' . $value;
        // }
        if ($value) {
            $pieces  = explode('-', $value);
            $year    = $pieces[0];
            $counter = $pieces[1];
            return 'SOA-' . $counter . '-' . $year; 
        }
    }
   
}
