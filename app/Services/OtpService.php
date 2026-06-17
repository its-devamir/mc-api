<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Exceptions\ApiException;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\Sms\SmsSender;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function __construct(
        private readonly PhoneNormalizer $phoneNormalizer,
        private readonly SmsSender $smsSender,
    ) {}

    /**
     * @return array{message: string, expires_in: int}
     */
    public function request(string $phone): array
    {
        $normalized = $this->phoneNormalizer->normalize($phone);
        $this->assertRateLimit($normalized);

        $length = (int) config('milad_chem.otp.length');
        $ttl = (int) config('milad_chem.otp.ttl_minutes');
        $code = str_pad((string) random_int(0, 10 ** $length - 1), $length, '0', STR_PAD_LEFT);

        OtpCode::query()->create([
            'phone' => $normalized,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($ttl),
        ]);

        $this->smsSender->send($normalized, "کد ورود شما: {$code}");

        return [
            'message' => 'کد تأیید ارسال شد.',
            'expires_in' => $ttl * 60,
        ];
    }

    /**
     * @return array{token: string, user: User}
     */
    public function verify(string $phone, string $code): array
    {
        $normalized = $this->phoneNormalizer->normalize($phone);

        $otp = OtpCode::query()
            ->where('phone', $normalized)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $otp || ! Hash::check($code, $otp->code_hash)) {
            throw new ApiException('VALIDATION_ERROR', 'کد تأیید نامعتبر یا منقضی شده است.', 422, [
                ['field' => 'code', 'message' => 'کد تأیید نامعتبر یا منقضی شده است.'],
            ]);
        }

        return DB::transaction(function () use ($otp, $normalized) {
            $otp->update(['used_at' => now()]);

            $user = User::query()->firstOrCreate(
                ['phone' => $normalized],
                ['name' => '', 'role' => UserRole::Student],
            );

            if (! $user->profile) {
                $user->profile()->create();
            }

            $token = $user->createToken('api')->plainTextToken;

            return ['token' => $token, 'user' => $user->fresh(['profile'])];
        });
    }

    private function assertRateLimit(string $phone): void
    {
        $limit = (int) config('milad_chem.otp.rate_limit');
        $window = (int) config('milad_chem.otp.rate_limit_window_minutes');

        $count = OtpCode::query()
            ->where('phone', $phone)
            ->where('created_at', '>=', now()->subMinutes($window))
            ->count();

        if ($count >= $limit) {
            throw new ApiException(
                'RATE_LIMIT_EXCEEDED',
                'تعداد درخواست‌های کد تأیید بیش از حد مجاز است.',
                422,
            );
        }
    }
}
