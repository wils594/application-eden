<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'parent', 403);

        $conversation = Conversation::firstOrCreate([
            'parent_id' => $user->id,
        ]);

        $messages = $conversation->messages()
            ->with('sender:id,name,role')
            ->orderBy('created_at')
            ->get()
            ->map(function ($message) use ($conversation) {
                return $this->formatMessage($message, $conversation);
            });

        return response()->json([
            'conversation_id' => $conversation->id,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'parent', 403);

        $validated = $request->validate([
            'body' => [
                'nullable',
                'string',
                'max:5000',
                'required_without:audio',
            ],
            'audio' => [
                'nullable',
                'file',
                'max:20480',
                'mimes:mp3,wav,ogg,webm,m4a,aac,mp4',
                'required_without:body',
            ],
            'audio_duration' => [
                'nullable',
                'integer',
                'min:1',
                'max:3600',
            ],
        ]);

        $conversation = Conversation::firstOrCreate([
            'parent_id' => $user->id,
        ]);

        $audioPath = null;

        if ($request->hasFile('audio')) {
            $audioPath = $request->file('audio')
                ->store('chat-audios', 'local');
        }

        try {
            $message = $conversation->messages()->create([
                'sender_id' => $user->id,
                'body' => $validated['body'] ?? '',
                'type' => $audioPath ? 'audio' : 'text',
                'audio_path' => $audioPath,
                'audio_duration' => $validated['audio_duration'] ?? null,
            ]);

            $conversation->update([
                'last_message_at' => $message->created_at,
            ]);
        } catch (\Throwable $e) {
            if ($audioPath) {
                Storage::disk('local')->delete($audioPath);
            }

            throw $e;
        }

        $message->load('sender:id,name,role');

        return response()->json([
            'message' => 'Message envoyé à l’administration.',
            'data' => $this->formatMessage($message, $conversation),
        ], 201);
    }

    public function audio(
        Request $request,
        Conversation $conversation,
        Message $message
    ) {
        $user = $request->user();

        abort_unless($user->role === 'parent', 403);
        abort_unless($conversation->parent_id === $user->id, 403);
        abort_unless($message->conversation_id === $conversation->id, 404);
        abort_unless($message->type === 'audio' && $message->audio_path, 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($message->audio_path), 404);

        return $disk->response(
            $message->audio_path,
            null,
            ['X-Content-Type-Options' => 'nosniff'],
            'inline'
        );
    }

    private function formatMessage(
        Message $message,
        Conversation $conversation
    ): array {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'type' => $message->type,
            'audio_duration' => $message->audio_duration,
            'audio_url' => $message->type === 'audio'
                ? route('api.chat.audio', [
                    $conversation,
                    $message,
                ])
                : null,
            'created_at' => $message->created_at,
            'sender' => [
                'id' => $message->sender?->id,
                'name' => $message->sender?->name ?? 'Utilisateur',
                'role' => $message->sender?->role ?? '',
            ],
        ];
    }
}
