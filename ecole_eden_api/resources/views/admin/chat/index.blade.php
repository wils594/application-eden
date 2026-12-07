<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie | École Eden</title>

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

        /* Arrière-plan brumeux */
        .bg-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(251, 146, 60, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            z-index: -1;
        }

        /* ── Navigation flottante ── */
        .eden-nav {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 16px 28px;
            margin: 20px auto;
            max-width: 1000px;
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

        /* Bouton retour */
        .eden-back-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 44px; height: 44px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff; text-decoration: none; flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }
        .eden-back-btn:hover { background: rgba(255, 255, 255, 0.15); transform: translateX(-2px); color: #ffffff; }

        /* ── Conteneur principal ── */
        .eden-content { max-width: 1000px; margin: 0 auto; padding: 0 20px 40px; }

        /* ── Panneau (BLANC) ── */
        .panel {
            background: #ffffff;
            padding: 32px;
            border-radius: 32px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .panel-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .panel-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .panel-icon svg { width: 26px; height: 26px; stroke: #fb923c; }

        .panel-header-text h1 {
            margin: 0 0 4px;
            font-size: 22px;
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.4px;
        }

        .panel-header-text p {
            margin: 0;
            color: #64748b;
            font-size: 13.5px;
            font-weight: 500;
        }

        /* ── Conversation Row ── */
        .conversation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px;
            border-radius: 20px;
            margin-bottom: 10px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .conversation:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            transform: translateX(3px);
        }

        .conversation:last-child { margin-bottom: 0; }

        /* Côté gauche : avatar + infos */
        .conversation-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
            flex: 1;
        }

        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c2410c;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.3px;
            flex-shrink: 0;
        }

        .details {
            min-width: 0;
            flex: 1;
        }

        .details strong {
            display: block;
            color: #0f172a; /* Noir */
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 6px;
            letter-spacing: -0.2px;
        }

        .detail-row {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 3px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .detail-row svg {
            width: 14px;
            height: 14px;
            stroke: #94a3b8;
            flex-shrink: 0;
        }

        .detail-row.messages {
            color: #c2410c;
        }

        .detail-row.messages svg {
            stroke: #fb923c;
        }

        /* ── Bouton "Ouvrir" ── */
        .btn-ouvrir {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fb923c;
            color: #0f172a;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 16px;
            white-space: nowrap;
            font-size: 13.5px;
            font-weight: 600;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-ouvrir svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            transition: transform 0.2s ease;
        }

        .btn-ouvrir:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-ouvrir:hover svg {
            transform: translateX(3px);
        }

        /* ── État vide ── */
        .empty {
            padding: 50px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .empty-illustration {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 6px;
        }

        .empty-illustration svg {
            width: 40px;
            height: 40px;
            stroke: #fb923c;
        }

        .empty h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.2px;
        }

        .empty p {
            margin: 0;
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.6;
            font-weight: 500;
            max-width: 380px;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .eden-nav { flex-direction: column; border-radius: 30px; padding: 16px; top: 10px; }
            .eden-nav-right { width: 100%; justify-content: flex-end; }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .panel { padding: 24px; border-radius: 24px; }
            .panel-header { gap: 12px; }
            .panel-icon { width: 44px; height: 44px; }
            .panel-icon svg { width: 22px; height: 22px; }
            .panel-header-text h1 { font-size: 18px; }
            .conversation { flex-direction: column; align-items: stretch; padding: 16px; }
            .conversation-left { width: 100%; }
            .btn-ouvrir { justify-content: center; width: 100%; }
        }
    </style>
</head>
<body>
    <!-- Arrière-plan brumeux -->
    <div class="bg-overlay"></div>

    <!-- ═══════════════════════════════════════════
         NAVIGATION FLOTTANTE
         ═══════════════════════════════════════════ -->
    <nav class="eden-nav">
        <div class="eden-nav-left">
            <div class="eden-nav-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/>
                </svg>
            </div>
            <div class="eden-nav-title">
                <h1>Messagerie interne</h1>
                <p>École Eden — Administration</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ url('/admin') }}" class="eden-back-btn" title="Retour au tableau de bord">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
         ═══════════════════════════════════════════ -->
    <main class="eden-content">

        <section class="panel">

            <div class="panel-header">
                <div class="panel-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <div class="panel-header-text">
                    <h1>Messagerie des parents</h1>
                    <p>Conversations privées avec les parents d’élèves.</p>
                </div>
            </div>

            {{-- Liste des conversations --}}
            @forelse ($conversations as $conversation)
                <div class="conversation">

                    <div class="conversation-left">

                        {{-- Avatar avec initiales --}}
                        <div class="avatar">
                            @php
                                $nom = $conversation->parent?->name ?? 'Parent inconnu';
                                $initiales = collect(explode(' ', $nom))
                                    ->map(fn($mot) => mb_substr($mot, 0, 1))
                                    ->take(2)
                                    ->join('');
                            @endphp
                            {{ mb_strtoupper($initiales) }}
                        </div>

                        {{-- Détails --}}
                        <div class="details">
                            <strong>{{ $conversation->parent?->name ?? 'Parent inconnu' }}</strong>

                            <div class="detail-row">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-10 6L2 7"/>
                                </svg>
                                {{ $conversation->parent?->email ?? 'Aucun e-mail' }}
                            </div>

                            <div class="detail-row messages">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                </svg>
                                {{ $conversation->messages_count }} message(s)
                            </div>

                            <div class="detail-row">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                Dernière activité : {{ $conversation->last_message_at?->format('d/m/Y H:i') ?? 'Aucune' }}
                            </div>
                        </div>
                    </div>

                    {{-- Bouton "Ouvrir" --}}
                    <a class="btn-ouvrir" href="{{ url('/admin/messages/' . $conversation->id) }}">
                        Ouvrir
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            @empty
                <div class="empty">
                    <div class="empty-illustration">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <h3>Aucune conversation</h3>
                    <p>Aucune conversation enregistrée pour le moment.</p>
                </div>
            @endforelse

        </section>
    </main>

</body>
</html>