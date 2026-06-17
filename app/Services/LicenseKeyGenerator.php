<?php

namespace App\Services;

use Illuminate\Support\Str;

class LicenseKeyGenerator
{
    public function generate(bool $isFree): string
    {
        if ($isFree) {
            return 'FREE';
        }

        return 'SP-'.strtoupper(Str::random(4)).'-'.strtoupper(Str::random(6));
    }
}
