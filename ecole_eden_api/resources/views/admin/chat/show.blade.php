<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discussion | École Eden</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .bg-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(251, 146, 60, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            z-index: -1;
        }

        .eden-nav {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 16px 28px;
            margin: 20px auto;
            max-width: 900px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: sticky;
            top: 20px;
            z-index: 100;
        }

        .eden-nav-left { display: flex; align-items: center; gap: 14px; }

        .eden-nav-logo {
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .eden-nav-logo svg { width: 24px; height: 24px; fill: #fb923c; }

        .eden-nav-title h1 {
            margin: 0; font-size: 18px; font-weight: 600;
            letter-spacing: -0.3px; color: #ffffff;
        }

        .eden-nav-title p {
            margin: 0; color: #94a3b8; font-size: 12px; font-weight: 400;
        }

        .eden-nav-right { display: flex; align-items: center; gap: 12px; }

        .eden-back-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff; text-decoration: none; flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }
        .eden-back-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(-2px);
            color: #ffffff;
        }

        .eden-content { max-width: 900px; margin: 0 auto; padding: 0 20px 40px; }

        .panel {
            background: #ffffff;
            border-radius: 32px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            max-height: calc(100vh - 220px);
        }

        .parent-info {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
            flex-shrink: 0;
        }

        .parent-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c2410c;
            font-weight: 700;
            font-size: 17px;
            letter-spacing: 0.5px;
            flex-shrink: 0;
        }

        .parent-info-text { min-width: 0; flex: 1; }

        .parent-info-text h1 {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.3px;
        }

        .parent-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
        }

        .meta-item svg {
            width: 13px;
            height: 13px;
            stroke: #94a3b8;
            flex-shrink: 0;
        }

        .success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            margin: 14px 24px 0;
            border-radius: 12px;
            background: rgba(34, 197, 94, 0.1);
            color: #166534;
            border: 1px solid rgba(34, 197, 94, 0.2);
            font-size: 13.5px;
            font-weight: 500;
            flex-shrink: 0;
        }

        .success svg {
            width: 20px;
            height: 20px;
            stroke: #16a34a;
            flex-shrink: 0;
        }

        .messages {
            flex: 1;
            padding: 20px 24px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            overflow-y: auto;
            scroll-behavior: smooth;
            background: #ffffff;
        }

        .messages::-webkit-scrollbar { width: 6px; }
        .messages::-webkit-scrollbar-thumb { background: #dce4f0; border-radius: 10px; }
        .messages::-webkit-scrollbar-thumb:hover { background: #b6c4d9; }

        .message {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            max-width: 85%;
            margin-bottom: 4px;
        }

        .message.grouped { margin-bottom: 0; }
        .parent-message { align-self: flex-start; }
        .admin-message { align-self: flex-end; flex-direction: row-reverse; }

        .bubble-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
            letter-spacing: 0.3px;
        }

        .parent-message .bubble-avatar { background: #64748b; }

        .admin-message .bubble-avatar {
            background: #fb923c;
            color: #0f172a;
        }

        .message.grouped .bubble-avatar { visibility: hidden; }

        .bubble {
            padding: 10px 14px;
            border-radius: 16px;
            overflow-wrap: anywhere;
            max-width: 100%;
            position: relative;
        }

        .parent-message .bubble {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 4px;
        }

        .admin-message .bubble {
            background: #fb923c;
            color: #0f172a;
            border-bottom-right-radius: 4px;
        }

        .message.grouped.parent-message .bubble { border-top-left-radius: 4px; }
        .message.grouped.admin-message .bubble { border-top-right-radius: 4px; }

        .sender {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: 0.2px;
        }

        .parent-message .sender { color: #334155; }
        .admin-message .sender { color: #0f172a; opacity: 0.7; }
        .message.grouped .sender { display: none; }

        .bubble p {
            margin: 0;
            white-space: pre-wrap;
            font-size: 13.5px;
            line-height: 1.5;
            font-weight: 500;
        }

        .date {
            display: block;
            font-size: 10px;
            margin-top: 5px;
            font-weight: 500;
            opacity: 0.85;
        }

        .parent-message .date { color: #94a3b8; }
        .admin-message .date { color: #0f172a; opacity: 0.6; }

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.6;
            font-weight: 500;
            background: #f8fafc;
            border-radius: 16px;
            border: 1px dashed #e2e8f0;
            margin: auto;
        }

        .reply-section {
            padding: 16px 24px 20px;
            border-top: 1px solid #f1f5f9;
            background: #ffffff;
            flex-shrink: 0;
        }

        .reply-section form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: stretch;
        }

        .reply-section textarea {
            width: 100%;
            min-height: 44px;
            max-height: 120px;
            padding: 12px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            font: inherit;
            font-size: 14px;
            resize: none;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
            background: #f8fafc;
            overflow-y: auto;
            line-height: 1.4;
        }

        .reply-section textarea::placeholder { color: #94a3b8; }

        .reply-section textarea:focus {
            border-color: #fb923c;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
        }

        .error {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #991b1b;
            font-size: 13px;
            font-weight: 500;
            margin-top: 8px;
        }

        .send-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border: none;
            border-radius: 50%;
            background: #fb923c;
            color: #0f172a;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
            flex-shrink: 0;
        }

        .send-btn svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            transform: translateX(1px);
        }

        .send-btn:hover {
            background: #f97316;
            transform: translateY(-2px) scale(1.05);
        }

        .send-btn:active { transform: translateY(0) scale(0.98); }

        /* Messagerie vocale */
        .voice-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .voice-btn {
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background: #f1f5f9;
            color: #0f172a;
            flex-shrink: 0;
        }

        .voice-btn.record { background: #fb923c; }
        .voice-btn.stop { background: #fee2e2; color: #991b1b; }

        .voice-btn:disabled,
        .send-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .voice-btn svg { width: 20px; height: 20px; }

        .voice-status {
            color: #64748b;
            font-size: 12px;
            flex: 1;
            min-width: 150px;
        }

        .voice-preview {
            display: none;
            width: 100%;
            margin-top: 10px;
        }

        .voice-preview audio,
        .message-audio {
            display: block;
            width: 100%;
            max-width: 320px;
            height: 40px;
        }

        .message-audio { margin: 8px 0; }

        .voice-duration {
            display: block;
            margin-top: 4px;
            font-size: 10px;
            opacity: .8;
        }

        @media (max-width: 900px) {
            .eden-nav {
                flex-direction: column;
                border-radius: 30px;
                padding: 16px;
                top: 10px;
            }
            .eden-nav-right { width: 100%; justify-content: flex-end; }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .panel { max-height: calc(100vh - 180px); border-radius: 24px; }
            .parent-info { padding: 14px 18px; gap: 12px; }
            .parent-avatar { width: 44px; height: 44px; font-size: 15px; }
            .parent-info-text h1 { font-size: 15px; }
            .messages { padding: 16px 16px 10px; }
            .message { max-width: 95%; }
            .bubble { padding: 9px 12px; }
            .bubble p { font-size: 13px; }
            .reply-section { padding: 12px 16px 14px; }
            .reply-section textarea { font-size: 13.5px; }
            .send-btn { width: 42px; height: 42px; }
        }
    </style>
</head>

<body>
    <div class="bg-overlay"></div>

    <nav class="eden-nav">
        <div class="eden-nav-left">
            <div class="eden-nav-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </div>
            <div class="eden-nav-title">
                <h1>Discussion avec un parent</h1>
                <p>École Eden — Administration</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ route('admin.messages.index') }}" class="eden-back-btn" title="Retour aux conversations">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>
        </div>
    </nav>

    <main class="eden-content">
        <section class="panel">

            <div class="parent-info">
                <div class="parent-avatar">
                    @php
                        $nomParent = $conversation->parent?->name ?? 'Parent inconnu';
                        $initParent = collect(explode(' ', $nomParent))
                            ->map(fn($mot) => mb_substr($mot, 0, 1))
                            ->take(2)
                            ->join('');
                    @endphp
                    {{ mb_strtoupper($initParent) }}
                </div>

                <div class="parent-info-text">
                    <h1>Discussion avec {{ $conversation->parent?->name ?? 'Parent inconnu' }}</h1>

                    <div class="parent-meta">
                        <span class="meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="m22 7-10 6L2 7"/>
                            </svg>
                            {{ $conversation->parent?->email ?? 'Aucun e-mail' }}
                        </span>

                        <span class="meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            {{ $conversation->parent?->phone ?? 'Non renseigné' }}
                        </span>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="success">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="messages" id="messagesContainer"
                data-fetch-url="{{ route('admin.messages.fetch', $conversation) }}">

                @php $previousRole = null; @endphp

                @forelse ($conversation->messages as $message)
                    @php
                        $isAdmin = $message->sender?->role === 'admin';
                        $currentRole = $isAdmin ? 'admin' : 'parent';
                        $isGrouped = ($currentRole === $previousRole);
                        $previousRole = $currentRole;

                        $senderName = $message->sender?->name ?? 'Utilisateur';
                        $senderInit = collect(explode(' ', $senderName))
                            ->map(fn($mot) => mb_substr($mot, 0, 1))
                            ->take(2)
                            ->join('');
                    @endphp

                    <div class="message {{ $isAdmin ? 'admin-message' : 'parent-message' }} {{ $isGrouped ? 'grouped' : '' }}"
                        data-message-id="{{ $message->id }}">

                        <div class="bubble-avatar">
                            {{ mb_strtoupper($senderInit) }}
                        </div>

                        <div class="bubble">
                            <span class="sender">
                                {{ $senderName }} ({{ $isAdmin ? 'Administration' : 'Parent' }})
                            </span>

                            @if ($message->type === 'audio' && $message->audio_path)
                                <audio class="message-audio" controls preload="metadata"
                                    src="{{ route('admin.messages.audio', [$conversation, $message]) }}">
                                </audio>

                                @if ($message->audio_duration)
                                    <span class="voice-duration">
                                        {{ $message->audio_duration }} seconde(s)
                                    </span>
                                @endif
                            @elseif (filled($message->body))
                                <p>{{ $message->body }}</p>
                            @endif

                            <span class="date">
                                {{ $message->created_at?->format('d/m/Y à H:i') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        Aucun message dans cette conversation.<br>
                        Vous pouvez envoyer le premier message ci-dessous.
                    </div>
                @endforelse
            </div>

            <div class="reply-section">
                <form id="replyForm" method="POST" enctype="multipart/form-data"
                    action="{{ route('admin.messages.reply', $conversation) }}">

                    @csrf

                    <textarea name="body" id="messageBody"
                        placeholder="Écrivez votre réponse ici..."
                        maxlength="5000">{{ old('body') }}</textarea>

                    <div class="voice-controls">

                        <button type="button" id="recordBtn"
                            class="voice-btn record"
                            title="Enregistrer un vocal"
                            aria-label="Enregistrer un vocal">

                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <rect x="9" y="2" width="6" height="12" rx="3"/>
                                <path d="M5 10v2a7 7 0 0 0 14 0v-2"/>
                                <line x1="12" y1="19" x2="12" y2="23"/>
                                <line x1="8" y1="23" x2="16" y2="23"/>
                            </svg>
                        </button>

                        <button type="button" id="stopBtn"
                            class="voice-btn stop"
                            disabled
                            title="Arrêter l'enregistrement"
                            aria-label="Arrêter l'enregistrement">

                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <rect x="6" y="6" width="12" height="12" rx="2"/>
                            </svg>
                        </button>

                        <span id="voiceStatus" class="voice-status" aria-live="polite">
                            Enregistrer un message vocal
                        </span>

                        <button type="submit" class="send-btn"
                            title="Envoyer" aria-label="Envoyer">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </button>
                    </div>

                    <div class="voice-preview" id="voicePreview">
                        <audio id="previewAudio" controls></audio>
                    </div>
                </form>

                @if ($errors->any())
                    <div class="error">
                        {{ $errors->first() }}
                    </div>
                @endif
            </div>

        </section>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // ── Sélection des éléments ──
        const container = document.getElementById('messagesContainer');
        const form = document.getElementById('replyForm');

        if (!container) return;

        const fetchUrl = container.dataset.fetchUrl;

        const recordBtn = document.getElementById('recordBtn');
        const stopBtn = document.getElementById('stopBtn');
        const voiceStatus = document.getElementById('voiceStatus');
        const voicePreview = document.getElementById('voicePreview');
        const previewAudio = document.getElementById('previewAudio');
        const textarea = document.getElementById('messageBody');

        // ── Variables d'état ──
        let isFetching = false;
        let mediaRecorder = null;
        let audioStream = null;
        let audioChunks = [];
        let recordedBlob = null;
        let recordingStartedAt = 0;
        let recordingDuration = 0;
        let previewUrl = null;

        // ── Fonctions utilitaires ──
        function scrollToBottom(smooth = true) {
            if (smooth) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            } else {
                container.scrollTop = container.scrollHeight;
            }
        }

        function buildMessageRow(message, grouped, isAdmin) {

            const row = document.createElement('div');

            row.className = 'message ' +
                (isAdmin ? 'admin-message' : 'parent-message') +
                (grouped ? ' grouped' : '');

            row.dataset.messageId = String(message.id);

            const name = message.sender?.name || 'Utilisateur';

            const avatar = document.createElement('div');
            avatar.className = 'bubble-avatar';

            avatar.textContent = name.trim()
                .split(/\s+/)
                .slice(0, 2)
                .map(x => x[0])
                .join('')
                .toUpperCase();

            const bubble = document.createElement('div');
            bubble.className = 'bubble';

            const sender = document.createElement('span');
            sender.className = 'sender';
            sender.textContent = name + ' (' +
                (isAdmin ? 'Administration' : 'Parent') + ')';

            bubble.appendChild(sender);

            if (message.type === 'audio' && message.audio_url) {

                const audio = document.createElement('audio');

                audio.className = 'message-audio';
                audio.controls = true;
                audio.preload = 'metadata';
                audio.src = message.audio_url;

                bubble.appendChild(audio);

                if (message.audio_duration) {
                    const duration = document.createElement('span');
                    duration.className = 'voice-duration';
                    duration.textContent = message.audio_duration + ' seconde(s)';
                    bubble.appendChild(duration);
                }

            } else if (message.body) {

                const body = document.createElement('p');
                body.textContent = message.body;
                bubble.appendChild(body);
            }

            const date = document.createElement('span');
            date.className = 'date';
            date.textContent = message.created_at || '';

            bubble.appendChild(date);
            row.append(avatar, bubble);

            return row;
        }

        // ── Rafraîchissement des messages ──
        async function refreshMessages() {

            if (!fetchUrl || isFetching) return;

            isFetching = true;

            try {

                const response = await fetch(fetchUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });

                if (!response.ok) {
                    throw new Error('Erreur HTTP : ' + response.status);
                }

                const data = await response.json();
                const messages = data.messages || [];

                const currentIds = Array.from(
                    container.querySelectorAll('.message')
                ).map(row => row.dataset.messageId);

                const newIds = messages.map(
                    message => String(message.id)
                );

                if (
                    currentIds.length === newIds.length &&
                    currentIds.every((id, index) => id === newIds[index])
                ) {
                    return;
                }

                const nearBottom =
                    container.scrollHeight -
                    container.scrollTop -
                    container.clientHeight < 120;

                const appendOnly =
                    currentIds.length <= newIds.length &&
                    currentIds.every((id, index) => id === newIds[index]);

                if (appendOnly && currentIds.length > 0) {

                    let previousRole =
                        messages[currentIds.length - 1]?.sender?.role === 'admin'
                            ? 'admin'
                            : 'parent';

                    messages.slice(currentIds.length).forEach(message => {

                        const isAdmin = message.sender?.role === 'admin';
                        const role = isAdmin ? 'admin' : 'parent';

                        container.appendChild(
                            buildMessageRow(
                                message,
                                role === previousRole,
                                isAdmin
                            )
                        );

                        previousRole = role;
                    });

                } else {

                    container.replaceChildren();

                    if (!messages.length) {

                        const empty = document.createElement('div');
                        empty.className = 'empty';

                        empty.textContent =
                            'Aucun message dans cette conversation. Vous pouvez envoyer le premier message ci-dessous.';

                        container.appendChild(empty);

                    } else {

                        let previousRole = null;

                        messages.forEach(message => {

                            const isAdmin = message.sender?.role === 'admin';
                            const role = isAdmin ? 'admin' : 'parent';

                            container.appendChild(
                                buildMessageRow(
                                    message,
                                    role === previousRole,
                                    isAdmin
                                )
                            );

                            previousRole = role;
                        });
                    }
                }

                if (nearBottom || !currentIds.length) {
                    scrollToBottom(true);
                }

            } catch (error) {

                console.error('Actualisation de la messagerie :', error);

            } finally {

                isFetching = false;
            }
        }

        // ── Enregistrement vocal ──
        if (form && recordBtn && stopBtn) {

            recordBtn.addEventListener('click', async function () {

                if (
                    !navigator.mediaDevices?.getUserMedia ||
                    !window.MediaRecorder
                ) {
                    alert("Ce navigateur ne prend pas en charge l'enregistrement vocal.");
                    return;
                }

                try {

                    audioStream =
                        await navigator.mediaDevices.getUserMedia({
                            audio: true
                        });

                    let options = {};

                    if (MediaRecorder.isTypeSupported('audio/webm;codecs=opus')) {
                        options.mimeType = 'audio/webm;codecs=opus';
                    } else if (MediaRecorder.isTypeSupported('audio/webm')) {
                        options.mimeType = 'audio/webm';
                    } else if (MediaRecorder.isTypeSupported('audio/ogg;codecs=opus')) {
                        options.mimeType = 'audio/ogg;codecs=opus';
                    }

                    mediaRecorder = new MediaRecorder(audioStream, options);
                    audioChunks = [];
                    recordedBlob = null;

                    mediaRecorder.ondataavailable = function (event) {
                        if (event.data && event.data.size > 0) {
                            audioChunks.push(event.data);
                        }
                    };

                    mediaRecorder.onstop = function () {

                        recordedBlob = new Blob(audioChunks, {
                            type: mediaRecorder.mimeType || 'audio/webm'
                        });

                        recordingDuration = Math.max(
                            1,
                            Math.round(
                                (Date.now() - recordingStartedAt) / 1000
                            )
                        );

                        if (previewUrl) {
                            URL.revokeObjectURL(previewUrl);
                        }

                        previewUrl = URL.createObjectURL(recordedBlob);
                        previewAudio.src = previewUrl;
                        voicePreview.style.display = 'block';

                        voiceStatus.textContent =
                            'Vocal prêt : ' + recordingDuration + ' seconde(s)';

                        recordBtn.disabled = false;
                        stopBtn.disabled = true;

                        if (audioStream) {
                            audioStream.getTracks().forEach(track => track.stop());
                            audioStream = null;
                        }
                    };

                    recordingStartedAt = Date.now();
                    mediaRecorder.start();

                    recordBtn.disabled = true;
                    stopBtn.disabled = false;

                    voicePreview.style.display = 'none';
                    voiceStatus.textContent = 'Enregistrement en cours...';

                } catch (error) {

                    console.error(error);

                    if (audioStream) {
                        audioStream.getTracks().forEach(track => track.stop());
                        audioStream = null;
                    }

                    voiceStatus.textContent = 'Microphone indisponible';

                    alert(
                        "Accès au microphone impossible. Vérifiez les autorisations et utilisez HTTPS ou localhost."
                    );
                }
            });

            // Arrêter l'enregistrement
            stopBtn.addEventListener('click', function () {

                if (
                    mediaRecorder &&
                    mediaRecorder.state === 'recording'
                ) {
                    mediaRecorder.stop();
                }
            });

            // Envoyer le message écrit ou vocal
            form.addEventListener('submit', async function (event) {

                event.preventDefault();

                const body = textarea.value.trim();

                if (!body && !recordedBlob) {
                    alert('Écrivez un message ou enregistrez un vocal.');
                    return;
                }

                if (
                    mediaRecorder &&
                    mediaRecorder.state === 'recording'
                ) {
                    alert("Arrêtez l'enregistrement avant l'envoi.");
                    return;
                }

                const data = new FormData(form);

                if (recordedBlob) {

                    let extension = 'webm';

                    if (recordedBlob.type.includes('ogg')) {
                        extension = 'ogg';
                    } else if (recordedBlob.type.includes('mp4')) {
                        extension = 'm4a';
                    }

                    const audioFile = new File(
                        [recordedBlob],
                        'message.' + extension,
                        { type: recordedBlob.type }
                    );

                    data.append('audio', audioFile);
                    data.append('audio_duration', String(recordingDuration));
                }

                const sendButton = form.querySelector('.send-btn');

                sendButton.disabled = true;
                voiceStatus.textContent = 'Envoi en cours...';

                try {

                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: data,
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {

                        let message = "L'envoi a échoué.";

                        try {
                            const result = await response.json();

                            if (result.errors) {
                                message = Object.values(result.errors)
                                    .flat()
                                    .join('\n');
                            } else if (result.message) {
                                message = result.message;
                            }

                        } catch (_) {}

                        throw new Error(message);
                    }

                    window.location.assign(
                        response.url || window.location.href
                    );

                } catch (error) {

                    console.error(error);

                    alert(error.message || "L'envoi a échoué. Réessayez.");

                    sendButton.disabled = false;
                    voiceStatus.textContent = 'Vous pouvez réessayer.';
                }
            });
        }

        // ── Ajustement automatique de la zone de texte ──
        if (textarea) {

            textarea.addEventListener('input', function () {

                this.style.height = 'auto';

                this.style.height =
                    Math.min(this.scrollHeight, 120) + 'px';
            });
        }

        // ── Démarrage ──
        scrollToBottom(false);
        refreshMessages();

        // Actualisation toutes les trois secondes
        window.setInterval(refreshMessages, 3000);
    });
    </script>

</body>
</html>