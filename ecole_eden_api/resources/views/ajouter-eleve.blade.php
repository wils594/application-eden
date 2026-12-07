<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un élève - École Eden</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #1a2a3a; /* Bleu nuit profond */
            color: #e2e8f0;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Arrière-plan avec effet brumeux et dégradé sombre */
        .bg-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(56, 189, 248, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(251, 146, 60, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            z-index: -1;
        }

        /* ── Header (Glassmorphism) ── */
        .eden-header {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 20px 30px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .eden-header-logo {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eden-header-logo svg { width: 24px; height: 24px; stroke: #fb923c; }

        .eden-header h1 {
            margin: 0 0 4px;
            font-size: 22px;
            letter-spacing: -0.4px;
            font-weight: 600;
            color: #ffffff;
        }

        .eden-header p {
            margin: 0;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 400;
        }

        /* Bouton retour */
        .eden-back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
            flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .eden-back-btn svg { width: 22px; height: 22px; stroke: currentColor; }

        .eden-back-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(-2px);
            color: #ffffff;
        }

        /* ── Carte formulaire en verre ── */
        .eden-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* ── Champs avec icône ── */
        .eden-input-wrap {
            position: relative;
        }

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

        .eden-input-wrap:focus-within > svg.icon-left {
            stroke: #fb923c;
        }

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

        .eden-input-wrap .form-control::placeholder {
            color: #64748b;
        }

        /* Select : chevron personnalisé */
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

        /* ── Labels ── */
        .eden-card .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── Bandeau d'erreurs ── */
        .eden-alert-error {
            background: rgba(248, 113, 113, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.2);
            padding: 18px 20px;
            border-radius: 20px;
            font-size: 13.5px;
        }

        .eden-alert-error svg {
            width: 22px;
            height: 22px;
            stroke: #f87171;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .eden-alert-error strong {
            display: block;
            margin-bottom: 6px;
            color: #fca5a5;
            font-weight: 600;
        }

        .eden-alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .eden-alert-error li { margin-bottom: 3px; }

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
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s ease;
            text-decoration: none;
        }

        .btn-eden-outline:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .btn-eden-outline svg { width: 18px; height: 18px; stroke: currentColor; }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .eden-card { padding: 24px; border-radius: 30px; }
            .eden-header { padding: 16px; }
            .eden-header h1 { font-size: 18px; }
            .eden-header-logo { width: 40px; height: 40px; }
            .eden-back-btn { width: 40px; height: 40px; }
        }
    </style>
</head>

<body>
    <!-- Arrière-plan sombre avec effet brumeux -->
    <div class="bg-overlay"></div>

    <!-- Header -->
    <header class="eden-header">
        <div class="container-fluid" style="max-width: 1000px;">
            <div class="d-flex align-items-center gap-3">

                <!-- Bouton retour -->
                <a href="{{ url('/admin/eleves') }}" class="eden-back-btn" title="Retour à la liste des élèves">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                </a>

                <div class="eden-header-logo">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <h1>École Eden</h1>
                    <p>Administration — Gestion des élèves</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="container my-5" style="max-width: 900px;">

        <div class="mb-5">
            <h2 class="fw-light mb-2" style="color:#ffffff;font-size:32px;letter-spacing:-0.8px;">Ajouter un élève</h2>
            <p class="mb-0" style="color:#94a3b8;font-size:15px;">Renseignez les informations de l'élève pour l'enregistrer.</p>
        </div>

        <div class="eden-card">

            {{-- Bandeau d'erreurs --}}
            @if ($errors->any())
                <div class="eden-alert-error d-flex gap-3 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <div>
                        <strong>Vérifiez les informations saisies.</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Formulaire --}}
            <form action="{{ route('admin.eleves.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    {{-- Matricule (pleine largeur) --}}
                    <div class="col-12">
                        <label for="matricule" class="form-label">Matricule *</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <path d="M7 9h10"/>
                                <path d="M7 13h6"/>
                            </svg>
                            <input
                                type="text"
                                id="matricule"
                                name="matricule"
                                value="{{ old('matricule') }}"
                                placeholder="Ex. EDEN-2026-001"
                                class="form-control @error('matricule') is-invalid @enderror"
                                required
                            >
                        </div>
                        @error('matricule')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nom --}}
                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Nom *</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                placeholder="Nom de famille"
                                class="form-control @error('last_name') is-invalid @enderror"
                                required
                            >
                        </div>
                        @error('last_name')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-6">
                        <label for="first_name" class="form-label">Prénom *</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                placeholder="Prénom de l'élève"
                                class="form-control @error('first_name') is-invalid @enderror"
                                required
                            >
                        </div>
                        @error('first_name')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Date de naissance --}}
                    <div class="col-md-6">
                        <label for="date_of_birth" class="form-label">Date de naissance</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <input
                                type="date"
                                id="date_of_birth"
                                name="date_of_birth"
                                value="{{ old('date_of_birth') }}"
                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                style="color-scheme: dark;"
                            >
                        </div>
                        @error('date_of_birth')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Classe --}}
                    <div class="col-md-6">
                        <label for="class_name" class="form-label">Classe *</label>
                        <div class="eden-input-wrap">
                            <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                            <select
                                id="class_name"
                                name="class_name"
                                class="form-select @error('class_name') is-invalid @enderror"
                                required
                            >
                                <option value="">Choisir une classe</option>
                                @foreach (['6e', '5e', '4e', '3e'] as $classe)
                                    <option value="{{ $classe }}" @selected(old('class_name') === $classe)>
                                        {{ $classe }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </div>
                        @error('class_name')
                            <div class="text-danger mt-2" style="font-size:12.5px;color:#f87171 !important;">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end flex-wrap gap-3 mt-5">
                    <a href="{{ url('/admin/eleves') }}" class="btn-eden-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/>
                            <polyline points="12 19 5 12 12 5"/>
                        </svg>
                        Annuler
                    </a>

                    <button type="submit" class="btn-eden">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Enregistrer l'élève
                    </button>
                </div>

            </form>
        </div>
    </main>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>