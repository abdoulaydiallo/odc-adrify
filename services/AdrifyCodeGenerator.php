<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Models\Address;

class AdrifyCodeGenerator
{
    public static function generate(): string
    {
        do {
            $code = strtoupper(Str::random(8)); // ex: "AB12CD34"
        } while (Address::where('adrify_code', $code)->exists());

        return $code;
    }
}
