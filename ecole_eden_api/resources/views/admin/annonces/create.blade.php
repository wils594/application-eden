<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle annonce - École Eden</title>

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
            max-width: 800px;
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

        /* ── Conteneur principal ── */
        .eden-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        /* ── Carte formulaire en verre ── */
        .eden-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* ── Bandeau d'erreurs ── */
        .eden-error {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: rgba(248, 113, 113, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.2);
            padding: 16px 20px;
            border-radius: 20px;
            font-size: 13.5px;
            margin-bottom: 24px;
        }

        .eden-error svg { width: 22px; height: 22px; stroke: #f87171; flex-shrink: 0; margin-top: 2px; }
        .eden-error strong { display: block; margin-bottom: 6px; color: #fca5a5; font-weight: 600; }
        .eden-error ul { margin: 0; padding-left: 20px; }
        .eden-error li { margin-bottom: 3px; }

        /* ── Labels ── */
        .eden-card .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── Inputs avec icône ── */
        .eden-input-wrap { position: relative; }

        .eden-input-wrap > svg.icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: #64748b;
            pointer-events: none;
            transition: stroke 0.2s ease;
            z-index: 2;
        }

        .eden-input-wrap.textarea > svg.icon-left {
            top: 18px;
            transform: none;
        }

        .eden-input-wrap:focus-within > svg.icon-left { stroke: #fb923c; }

        .eden-input-wrap .form-control,
        .eden-input-wrap .form-select {
            padding-left: 46px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            font-size: 14px;
            color: #ffffff;
            padding-top: 14px;
            padding-bottom: 14px;
            box-shadow: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .eden-input-wrap .form-control:focus,
        .eden-input-wrap .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #fb923c;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.1);
            color: #ffffff;
        }

        .eden-input-wrap .form-control::placeholder { color: #64748b; }

        .eden-input-wrap textarea.form-control {
            min-height: 180px;
            resize: vertical;
            line-height: 1.6;
        }

        .eden-input-wrap .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 46px;
            cursor: pointer;
            background-image: none;
        }

        .eden-input-wrap .form-select option {
            background: #1e293b;
            color: #ffffff;
        }

        .eden-input-wrap svg.chevron {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            stroke: #64748b;
            pointer-events: none;
            z-index: 2;
        }

        /* ── Fichier ── */
        .eden-input-wrap input[type="file"] {
            padding: 12px 16px 12px 46px;
            font-size: 13px;
            color: #94a3b8;
            cursor: pointer;
        }

        .eden-input-wrap input[type="file"]::file-selector-button {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border: 1px solid rgba(251, 146, 60, 0.3);
            padding: 7px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12.5px;
            margin-right: 12px;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s ease;
        }

        .eden-input-wrap input[type="file"]::file-selector-button:hover {
            background: rgba(251, 146, 60, 0.25);
        }

        /* ── Bloc checkbox ── */
        .eden-check {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            cursor: pointer;
        }

        .eden-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #fb923c;
            cursor: pointer;
            flex-shrink: 0;
            margin: 0;
        }

        .eden-check label {
            margin: 0;
            font-weight: 500;
            font-size: 14px;
            color: #e2e8f0;
            cursor: pointer;
        }

        /* ── Aide ── */
        .eden-help {
            color: #64748b;
            font-size: 12.5px;
            line-height: 1.5;
            margin: 10px 0 0;
            padding-left: 4px;
            font-style: italic;
        }

        .eden-help.first { margin-top: 12px; }

        /* ── Barre d'actions ── */
        .eden-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            flex-wrap: wrap;
        }

        /* ── Boutons ── */
        .btn-eden {
            background: #fb923c;
            border: none;
            color: #0f172a;
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        .btn-eden-outline {
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden-outline:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-eden-outline svg { width: 18px; height: 18px; stroke: currentColor; }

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
                justify-content: flex-end;
            }
        }

        @media (max-width: 600px) {
            .eden-nav { margin: 12px; padding: 14px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
            .eden-nav-logo { width: 38px; height: 38px; }
            .eden-back-btn { width: 38px; height: 38px; }
            .eden-content { padding: 0 12px 30px; }
            .eden-card { padding: 24px; border-radius: 24px; }
            .eden-actions { flex-direction: column-reverse; }
            .eden-actions .btn-eden,
            .eden-actions .btn-eden-outline { width: 100%; justify-content: center; }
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
                <h1>Créer une annonce</h1>
                <p>École Eden — Administration</p>
            </div>
        </div>

        <div class="eden-nav-right">
            <a href="{{ route('admin.annonces.index') }}" class="eden-back-btn" title="Retour aux annonces">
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
    <div class="eden-content">

        {{-- Erreurs --}}
        @if($errors->any())
            <div class="eden-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    <strong>Vérifie les informations :</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Formulaire --}}
        <div class="eden-card">
            <form method="POST" action="{{ route('admin.annonces.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- Titre --}}
                <div class="mb-4">
                    <label for="title" class="form-label">Titre de l'annonce</label>
                    <div class="eden-input-wrap">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 7V4h16v3"/>
                            <path d="M9 20h6"/>
                            <path d="M12 4v16"/>
                        </svg>
                        <input id="title" name="title" type="text"
                               value="{{ old('title') }}"
                               placeholder="Ex. Réunion parents-professeurs"
                               class="form-control @error('title') is-invalid @enderror"
                               required maxlength="255">
                    </div>
                    @error('title')
                        <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Catégorie --}}
                <div class="mb-4">
                    <label for="category" class="form-label">Catégorie</label>
                    <div class="eden-input-wrap">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                        </svg>
                        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="information" @selected(old('category', 'information') === 'information')>Information</option>
                            <option value="activite"    @selected(old('category') === 'activite')>Activité</option>
                            <option value="evenement"   @selected(old('category') === 'evenement')>Événement</option>
                            <option value="urgent"      @selected(old('category') === 'urgent')>Urgent</option>
                        </select>
                        <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                    @error('category')
                        <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Contenu --}}
                <div class="mb-4">
                    <label for="content" class="form-label">Contenu</label>
                    <div class="eden-input-wrap textarea">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="17" y1="10" x2="3" y2="10"/>
                            <line x1="21" y1="6" x2="3" y2="6"/>
                            <line x1="21" y1="14" x2="3" y2="14"/>
                            <line x1="17" y1="18" x2="3" y2="18"/>
                        </svg>
                        <textarea id="content" name="content"
                                  placeholder="Rédigez le contenu de l'annonce..."
                                  class="form-control @error('content') is-invalid @enderror"
                                  required>{{ old('content') }}</textarea>
                    </div>
                    @error('content')
                        <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pièce jointe --}}
                <div class="mb-4">
                    <label for="attachment" class="form-label">Pièce jointe (facultatif)</label>
                    <div class="eden-input-wrap">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                        </svg>
                        <input id="attachment" type="file" name="attachment"
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                               class="form-control @error('attachment') is-invalid @enderror">
                    </div>
                    @error('attachment')
                        <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                    @enderror

                    <p class="eden-help first">
                        Formats acceptés : PDF, JPG, PNG, DOC, DOCX — 10 Mo maximum.
                    </p>
                </div>

                {{-- Checkbox --}}
                <div class="eden-check">
                    <input type="checkbox" id="target_all_parents" name="target_all_parents" value="1"
                           @checked(old('target_all_parents', '1'))>
                    <label for="target_all_parents">Envoyer à tous les parents</label>
                </div>

                <p class="eden-help">
                    Si cette option est décochée, le ciblage par classe sera configuré après vérification
                    des identifiants de tes classes.
                </p>

                {{-- Actions --}}
                <div class="eden-actions">

                    {{-- Brouillon --}}
                    <button class="btn-eden-outline" type="submit" name="action" value="draft">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Enregistrer comme brouillon
                    </button>

                    {{-- Publier --}}
                    <button class="btn-eden" type="submit" name="action" value="publish">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        Publier l'annonce
                    </button>

                </div>

            </form>
        </div>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>