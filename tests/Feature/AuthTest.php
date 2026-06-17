<?php

namespace Tests\Feature;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_otp_request_and_verify_flow(): void
    {
        $phone = '09123456789';

        $this->postJson('/api/v1/auth/otp/request', ['phone' => $phone])
            ->assertOk()
            ->assertJsonStructure(['message', 'expires_in']);

        $otp = OtpCode::query()->where('phone', $phone)->latest('id')->first();
        $this->assertNotNull($otp);

        $code = '12345';
        $otp->update(['code_hash' => Hash::make($code)]);

        $response = $this->postJson('/api/v1/auth/otp/verify', [
            'phone' => $phone,
            'code' => $code,
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'phone', 'name', 'role']]);

        $token = $response->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.phone', $phone);

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertNoContent();

        $this->assertDatabaseCount('users', 1);
        $this->assertInstanceOf(User::class, User::query()->where('phone', $phone)->first());
    }
}
