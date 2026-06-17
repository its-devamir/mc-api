<?php

namespace App\Services;

use App\Exceptions\ApiException;

class PhoneNormalizer
{
    public function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '98') && strlen($digits) === 12) {
            $digits = '0'.substr($digits, 2);
        }

        if (str_starts_with($digits, '9') && strlen($digits) === 10) {
            $digits = '0'.$digits;
        }

        if (! preg_match('/^09\d{9}$/', $digits)) {
            throw new ApiException(
                'VALIDATION_ERROR',
                'شماره موبایل معتبر نیست.',
                422,
                [['field' => 'phone', 'message' => 'شماره موبایل باید ۱۱ رقم و با ۰۹ شروع شود.']],
            );
        }

        return $digits;
    }
}
