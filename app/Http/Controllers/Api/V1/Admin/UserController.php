<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\UpsertUserRequest;
use App\Http\Resources\Api\V1\AdminUserResource;
use App\Models\User;
use App\Services\PhoneNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function __construct(private readonly PhoneNormalizer $phoneNormalizer) {}

    public function index(): AnonymousResourceCollection
    {
        return AdminUserResource::collection(
            User::query()->with('profile')->orderByDesc('created_at')->get(),
        );
    }

    public function store(UpsertUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $phone = $this->phoneNormalizer->normalize($data['phone']);

        $user = User::query()->create([
            'phone' => $phone,
            'name' => $data['name'],
            'role' => $data['role'] ?? UserRole::Student,
        ]);

        $user->profile()->create([
            'grade' => $data['grade'] ?? null,
            'school_name' => $data['school_name'] ?? null,
        ]);

        return (new AdminUserResource($user->load('profile')))->response()->setStatusCode(201);
    }

    public function update(UpsertUserRequest $request, string $id): AdminUserResource
    {
        $user = User::query()->findOrFail($id);
        $data = $request->validated();

        $user->update([
            'name' => $data['name'],
            'phone' => $this->phoneNormalizer->normalize($data['phone']),
            'role' => $data['role'] ?? $user->role,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'grade' => $data['grade'] ?? null,
                'school_name' => $data['school_name'] ?? null,
            ],
        );

        return new AdminUserResource($user->fresh('profile'));
    }

    public function destroy(string $id): JsonResponse
    {
        User::query()->findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
