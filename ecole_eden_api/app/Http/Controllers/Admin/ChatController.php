<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with('parent:id,name,email,phone')
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->get();

        return view('admin.chat.index', compact('conversations'));
    }

    public function fetchMessages(Conversation $conversation)
    {
        $conversation->load([
            'messages' => function ($query) {
                $query->with('sender:id,name,role')
                    ->orderBy('created_at', 'asc');
            },
        ]);

        return response()->json([
            'messages' => $conversation->messages->map(
                fn ($message) => $this->formatMessage($message, $conversation)
            ),
        ]);
    }

    public function show(Conversation $conversation)
    {
        $conversation->load([
            'parent:id,name,email,phone',
            'messages' => function ($query) {
                $query->with('sender:id,name,role')
                    ->orderBy('created_at', 'asc');
            },
        ]);

        return view('admin.chat.show', compact('conversation'));
    }

    public function reply(Request $request, Conversation $conversation)
    {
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

        $admin = $request->user();

        abort_unless($admin && $admin->role === 'admin', 403);

        $audioPath = null;

        if ($request->hasFile('audio')) {
            $audioPath = $request->file('audio')
                ->store('chat-audios', 'local');
        }

        try {
            $message = $conversation->messages()->create([
                'sender_id' => $admin->id,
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

        return redirect()
            ->route('admin.messages.show', $conversation)
            ->with('success', 'Votre message a été envoyé.');
    }

    public function audio(
        Conversation $conversation,
        Message $message
    ) {
        abort_unless(
            $message->conversation_id === $conversation->id,
            404
        );

        abort_unless(
            $message->type === 'audio' && $message->audio_path,
            404
        );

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
                ? route('admin.messages.audio', [
                    $conversation,
                    $message,
                ])
                : null,
            'created_at' => $message->created_at?->format('d/m/Y à H:i'),
            'sender' => [
                'name' => $message->sender?->name ?? 'Utilisateur',
                'role' => $message->sender?->role ?? '',
            ],
        ];
    }
}
