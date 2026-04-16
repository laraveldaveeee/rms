<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UniqueNormalizedCallsign implements Rule
{
    public function passes($attribute, $value)
    {
        // Normalize input: remove dashes, make uppercase
        $normalized = strtoupper(str_replace('-', '', $value));

        // Extract the last 3 characters (suffix)
        $inputSuffix = substr($normalized, -3);

        // Query existing callsigns from database
        $callsigns = DB::table('ntc_amateur')
            ->select('callsign')
            ->get();

        // Check if any existing callsign has the same suffix
        foreach ($callsigns as $record) {
            $existingNormalized = strtoupper(str_replace('-', '', $record->callsign));
            $existingSuffix = substr($existingNormalized, -3);

            if ($existingSuffix === $inputSuffix) {
                return false;
            }
        }

        return true;
    }

    public function message()
    {
        return 'A callsign with the same suffix already exists, even if the prefix is different.';
    }
}