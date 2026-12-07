<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des annonces - École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a;
            color: #e2e8f0;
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
            max-width: 1100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: sticky;
            top: 20px;
            z-index: 100;
        }

        .eden-nav-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .eden-nav-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eden-nav-logo svg { width: 24px; height: 24px; fill: #fb923c; }

        .eden-nav-title h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.3px;
            color: #ffffff;
        }

        .eden-nav-title p {
            margin: 0;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 400;
        }

        .eden-nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Bouton retour */
        .eden-back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
            flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }
        .eden-back-btn:hover { background: rgba(255, 255, 255, 0.15); transform: translateX(-2px); color: #ffffff; }

        /* Bouton principal (Orange) */
        .btn-eden {
            background: #fb923c;
            border: none;
            color: #0f172a;
            border-radius: 16px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        /* ── Conteneur principal ── */
        .eden-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        /* Bandeau succès */
        .eden-success {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(34, 197, 94, 0.1);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.2);
            padding: 16px 20px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .eden-success svg { width: 22px; height: 22px; stroke: #4ade80; flex-shrink: 0; }

        /* Séparateur de section */
        .eden-section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin: 24px 0 16px;
            padding-left: 4px;
        }

        .eden-section-label::before {
            content: "";
            width: 4px;
            height: 16px;
            border-radius: 4px;
            background: #fb923c;
        }

        .eden-section-label.draft::before { background: #fb923c; }
        .eden-section-label.published::before { background: #4ade80; }

        .eden-section-label span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 20px;
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-left: 6px;
            border: 1px solid rgba(251, 146, 60, 0.2);
        }

        .eden-section-label.published span {
            background: rgba(74, 222, 128, 0.15);
            color: #4ade80;
            border-color: rgba(74, 222, 128, 0.2);
        }

        /* ── Cartes en verre ── */
        .eden-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 16px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .eden-card:hover {
            transform: translateY(-2px);
            border-color: rgba(251, 146, 60, 0.3);
        }

        /* Carte brouillon : bordure gauche orange */
        .eden-card.draft {
            border-left: 4px solid #fb923c;
        }

        /* Carte publiée : bordure gauche verte */
        .eden-card.published {
            border-left: 4px solid #4ade80;
        }

        .eden-card-title {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: -0.2px;
        }

        /* ── Badges ── */
        .badge-eden {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .badge-eden::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .badge-category {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border-color: rgba(251, 146, 60, 0.2);
        }
        .badge-category::before { background: #fb923c; }

        .badge-published {
            background: rgba(74, 222, 128, 0.15);
            color: #4ade80;
            border-color: rgba(74, 222, 128, 0.2);
        }
        .badge-published::before { background: #4ade80; }

        .badge-draft {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border-color: rgba(251, 146, 60, 0.2);
        }
        .badge-draft::before { background: #fb923c; }

        /* ── Contenu ── */
        .eden-content {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 16px;
        }

        /* ── Meta ── */
        .eden-meta {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 14px;
        }

        .eden-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #94a3b8;
            font-size: 12.5px;
            font-weight: 500;
        }

        .eden-meta-item svg { width: 15px; height: 15px; stroke: #64748b; flex-shrink: 0; }

        /* ── Bouton supprimer ── */
        .btn-eden-danger {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 12px;
            background: rgba(248, 113, 113, 0.1);
            color: #f87171;
            border: 1px solid rgba(248, 113, 113, 0.2);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .btn-eden-danger:hover {
            background: rgba(248, 113, 113, 0.2);
            border-color: rgba(248, 113, 113, 0.4);
            color: #fca5a5;
        }

        .btn-eden-danger svg { width: 15px; height: 15px; stroke: currentColor; }

        /* ── État vide ── */
        .eden-empty {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 50px 24px;
            text-align: center;
        }

        .eden-empty-icon {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .eden-empty-icon svg { width: 40px; height: 40px; stroke: #fb923c; }

        .eden-empty-title {
            margin: 0 0 10px;
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
        }

        .eden-empty-text {
            margin: 0 auto;
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.5;
            max-width: 400px;
        }

        /* ── Pagination ── */
        .eden-pagination {
            display: flex;
            justify-content: center;
            margin-top: 24px;
        }

        .eden-pagination .pagination {
            --bs-pagination-bg: rgba(255, 255, 255, 0.05);
            --bs-pagination-border-color: rgba(255, 255, 255, 0.1);
            --bs-pagination-color: #e2e8f0;
            --bs-pagination-hover-bg: rgba(255, 255, 255, 0.1);
            --bs-pagination-hover-color: #ffffff;
            --bs-pagination-active-bg: #fb923c;
            --bs-pagination-active-border-color: #fb923c;
            --bs-pagination-active-color: #0f172a;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .eden-nav {
                flex-direction: column;
                border-radius: 30px;
                padding: 16px;
                top: 10px;
            }
            .eden-nav-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-card { padding: 18px; border-radius: 20px; }
            .eden-meta { gap: 10px; }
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
                <h1>Annonces et activités</h1>
                <p>Administration de l'École Eden</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ url('/admin') }}" class="eden-back-btn" title="Retour au tableau de bord">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
            </a>

            <a class="btn-eden" href="{{ route('admin.annonces.create') }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Nouvelle annonce
            </a>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
         ═══════════════════════════════════════════ -->
    <div class="eden-content">

        {{-- Succès --}}
        @if(session('success'))
            <div class="eden-success">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Séparation brouillons / publiées --}}
        @php
            $drafts    = $announcements->where('status', '!=', 'published');
            $published = $announcements->where('status', '==', 'published');
        @endphp

        @if($announcements->isEmpty())

            {{-- État vide global --}}
            <div class="eden-empty">
                <div class="eden-empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 11 18-5v12L3 14v-3z"/>
                        <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                    </svg>
                </div>
                <p class="eden-empty-title">Aucune annonce pour le moment</p>
                <p class="eden-empty-text">
                    Créez votre première annonce pour informer les parents et les élèves.
                </p>
            </div>

        @else

            {{-- SECTION 1 : BROUILLONS --}}
            @if($drafts->isNotEmpty())
                <div class="eden-section-label draft">
                    Brouillons
                    <span>{{ $drafts->count() }}</span>
                </div>

                @foreach($drafts as $announcement)
                    <div class="eden-card draft">

                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3 flex-wrap">
                            <h2 class="eden-card-title flex-grow-1">{{ $announcement->title }}</h2>

                            <div class="d-flex gap-2 flex-wrap flex-shrink-0">
                                <span class="badge-eden badge-category">
                                    {{ $announcement->category }}
                                </span>
                                <span class="badge-eden badge-draft">Brouillon</span>
                            </div>
                        </div>

                        <p class="eden-content">{{ $announcement->content }}</p>

                        <div class="eden-meta">
                            <div class="eden-meta-item">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                Créée le {{ $announcement->created_at?->format('d/m/Y à H:i') }}
                            </div>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <form method="POST"
                                  action="{{ route('admin.annonces.destroy', $announcement) }}"
                                  onsubmit="return confirm('Supprimer cette annonce ?')"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn-eden-danger" type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        <line x1="10" y1="11" x2="10" y2="17"/>
                                        <line x1="14" y1="11" x2="14" y2="17"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach
            @endif

            {{-- SECTION 2 : PUBLIÉES --}}
            @if($published->isNotEmpty())
                <div class="eden-section-label published">
                    Publiées
                    <span>{{ $published->count() }}</span>
                </div>

                @foreach($published as $announcement)
                    <div class="eden-card published">

                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3 flex-wrap">
                            <h2 class="eden-card-title flex-grow-1">{{ $announcement->title }}</h2>

                            <div class="d-flex gap-2 flex-wrap flex-shrink-0">
                                <span class="badge-eden badge-category">
                                    {{ $announcement->category }}
                                </span>
                                <span class="badge-eden badge-published">Publiée</span>
                            </div>
                        </div>

                        <p class="eden-content">{{ $announcement->content }}</p>

                        <div class="eden-meta">
                            <div class="eden-meta-item">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                Créée le {{ $announcement->created_at?->format('d/m/Y à H:i') }}
                            </div>

                            @if($announcement->published_at)
                                <div class="eden-meta-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                        <polyline points="22 4 12 14.01 9 11.01"/>
                                    </svg>
                                    Publiée le {{ $announcement->published_at->format('d/m/Y à H:i') }}
                                </div>
                            @endif
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <form method="POST"
                                  action="{{ route('admin.annonces.destroy', $announcement) }}"
                                  onsubmit="return confirm('Supprimer cette annonce ?')"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn-eden-danger" type="submit">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        <line x1="10" y1="11" x2="10" y2="17"/>
                                        <line x1="14" y1="11" x2="14" y2="17"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach
            @endif

        @endif

        {{-- Pagination --}}
        @if($announcements->hasPages())
            <div class="eden-pagination">
                {{ $announcements->links() }}
            </div>
        @endif

    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>