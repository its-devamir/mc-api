<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\ChatSenderRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\StoreChatMessageRequest;
use App\Http\Resources\Api\V1\ChatMessageResource;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChatController extends Controller
{
    public function index(string $userId): AnonymousResourceCollection
    {
        User::query()->findOrFail($userId);

        $messages = ChatMessage::query()
            ->where('user_id', $userId)
            ->orderBy('created_at')
            ->get();

        return ChatMessageResource::collection($messages);
    }

    public function store(StoreChatMessageRequest $request, string $userId): JsonResponse
    {
        User::query()->findOrFail($userId);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store("chat/{$userId}", 'public');
        }

        $message = ChatMessage::query()->create([
            'user_id' => $userId,
            'sender_role' => ChatSenderRole::Teacher,
            'text' => $request->validated('text'),
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);

        return (new ChatMessageResource($message))->response()->setStatusCode(201);
    }
}
