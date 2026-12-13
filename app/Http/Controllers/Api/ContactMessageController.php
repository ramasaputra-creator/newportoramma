<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\ContactMessage;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContactMessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $message = ContactMessage::create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]));

        return response()->json([
            'message' => 'Pesan berhasil dikirim.',
            'id' => $message->id,
        ], Response::HTTP_CREATED);
    }

    public function storeMessage(StoreMessageRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $message = Message::query()->create([
            'sender_name' => strip_tags($validated['sender_name']),
            'sender_email' => filter_var($validated['sender_email'], FILTER_SANITIZE_EMAIL),
            'subject' => strip_tags($validated['subject']),
            'body' => strip_tags($validated['body']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            'data' => [
                'id' => $message->id,
                'sender_name' => $message->sender_name,
                'sender_email' => $message->sender_email,
                'subject' => $message->subject,
                'body' => $message->body,
                'created_at' => $message->created_at->toIso8601String(),
            ],
        ], Response::HTTP_CREATED);
    }
}
