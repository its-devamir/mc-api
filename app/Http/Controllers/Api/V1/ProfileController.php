<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Student\UpdateProfileRequest;
use App\Http\Resources\Api\V1\MeResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): MeResource
    {
        return new MeResource($request->user()->load('profile'));
    }

    public function update(UpdateProfileRequest $request): MeResource
    {
        $user = $request->user();
        $data = $request->validated();

        if (array_key_exists('name', $data)) {
            $user->update(['name' => $data['name']]);
        }

        $profileData = [];
        if (array_key_exists('grade', $data)) {
            $profileData['grade'] = $data['grade'];
        }
        if (array_key_exists('school_name', $data)) {
            $profileData['school_name'] = $data['school_name'];
        }

        if ($profileData !== []) {
            $user->profile()->updateOrCreate(['user_id' => $user->id], $profileData);
        }

        return new MeResource($user->fresh('profile'));
    }
}
