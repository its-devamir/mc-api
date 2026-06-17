<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\OtpRequestRequest;
use App\Http\Requests\Api\V1\Auth\OtpVerifyRequest;
use App\Http\Resources\Api\V1\AuthUserResource;
use App\Http\Resources\Api\V1\MeResource;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly OtpService $otpService) {}

    public function requestOtp(OtpRequestRequest $request): JsonResponse
    {
        return response()->json($this->otpService->request($request->validated('phone')));
    }

    public function verifyOtp(OtpVerifyRequest $request): JsonResponse
    {
        $result = $this->otpService->verify(
            $request->validated('phone'),
            $request->validated('code'),
        );

        return response()->json([
            'token' => $result['token'],
            'user' => new AuthUserResource($result['user']),
        ]);
    }

    public function me(Request $request): MeResource
    {
        return new MeResource($request->user()->load('profile'));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(null, 204);
    }
}
