<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bulletins - École Eden</title>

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

        /* ── Conteneur principal ── */
        .eden-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        /* ── Cartes en verre ── */
        .eden-section {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* ── Sous-cartes (formulaires) ── */
        .eden-subcard {
            padding: 24px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.03);
            margin-bottom: 24px;
        }

        .eden-subcard:last-child { margin-bottom: 0; }

        .eden-subcard-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .eden-subcard-header .icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eden-subcard-header .icon svg { width: 20px; height: 20px; stroke: #fb923c; }

        .eden-subcard-header h2 {
            margin: 0;
            font-size: 18px;
            letter-spacing: -0.3px;
            color: #ffffff;
            font-weight: 500;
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

        /* Fichier */
        .eden-input-wrap input[type="file"] {
            padding: 12px 16px 12px 46px;
            font-size: 13px;
            color: #94a3b8;
        }

        .eden-input-wrap input[type="file"]::file-selector-button {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border: 1px solid rgba(251, 146, 60, 0.3);
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12.5px;
            margin-right: 12px;
            cursor: pointer;
            font-family: inherit;
        }

        /* Labels */
        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── Bandeaux ── */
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
            width: 100%;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden:hover {
            background: #f97316;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .btn-eden svg { width: 18px; height: 18px; stroke: currentColor; }

        .btn-eden-preview {
            background: rgba(255, 255, 255, 0.06);
            color: #fb923c;
            border: 1px solid rgba(251, 146, 60, 0.3);
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-eden-preview:hover {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            transform: translateY(-2px);
        }

        .btn-eden-preview svg { width: 18px; height: 18px; stroke: currentColor; }

        /* ── Bouton valider ── */
        .btn-validate {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
            border-radius: 12px;
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 600;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .btn-validate:hover {
            background: rgba(34, 197, 94, 0.25);
            color: #86efac;
            transform: translateY(-1px);
        }

        .btn-validate svg { width: 14px; height: 14px; stroke: currentColor; }

        /* ── Table header ── */
        .eden-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .eden-table-header .title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .eden-table-header h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: -0.3px;
            color: #ffffff;
            font-weight: 500;
        }

        .eden-table-header .icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(251, 146, 60, 0.15);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .eden-table-header .icon svg { width: 20px; height: 20px; stroke: #fb923c; }

        .eden-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            border: 1px solid rgba(251, 146, 60, 0.2);
        }

        .eden-count-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fb923c;
        }

        /* ── Tableau en verre ── */
        .eden-table-wrap {
            overflow-x: auto;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .eden-table-wrap table {
            width: 100%;
            border-collapse: collapse;
        }

        .eden-table-wrap thead th {
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            white-space: nowrap;
        }

        .eden-table-wrap tbody td {
            padding: 16px 18px;
            font-size: 13.5px;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            vertical-align: middle;
        }

        .eden-table-wrap tbody tr:last-child td { border-bottom: none; }
        .eden-table-wrap tbody tr:hover { background: rgba(255, 255, 255, 0.04); }

        /* ── Badges statut ── */
        .badge-eden {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .badge-eden::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .badge-eden.published {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border-color: rgba(34, 197, 94, 0.2);
        }
        .badge-eden.published::before { background: #4ade80; }

        .badge-eden.pending {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border-color: rgba(251, 146, 60, 0.2);
        }
        .badge-eden.pending::before { background: #fb923c; }

        /* ── État vide ── */
        .eden-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding: 45px 20px;
            color: #64748b;
        }

        .eden-empty .empty-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(251, 146, 60, 0.1);
            border: 1px solid rgba(251, 146, 60, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .eden-empty .empty-icon svg { width: 34px; height: 34px; stroke: #fb923c; }
        .eden-empty p { margin: 0; font-size: 14px; font-weight: 500; color: #94a3b8; }

        /* ── Pagination ── */
        .eden-pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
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
                justify-content: flex-end;
            }
        }

        @media (max-width: 700px) {
            .eden-content { padding: 0 12px 30px; }
            .eden-section { padding: 20px; border-radius: 24px; }
            .eden-subcard { padding: 16px; border-radius: 20px; }
            .eden-nav-title h1 { font-size: 16px; }
            .eden-nav-title p { font-size: 11px; }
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
                <h1>Bulletins scolaires</h1>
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

        {{-- Erreurs --}}
        @if($errors->any())
            <div class="eden-error">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    <strong>Vérifiez les informations :</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════
             SECTION : Formulaires
             ═══════════════════════════════════════════ --}}
        <section class="eden-section">

            {{-- Générer un bulletin --}}
            <div class="eden-subcard">
                <div class="eden-subcard-header">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M2 12h20"/>
                        </svg>
                    </div>
                    <h2>Générer un bulletin PDF</h2>
                </div>

                <form method="POST" action="{{ route('admin.bulletins.generate') }}">
                    @csrf

                    <div class="row g-3">

                        {{-- Élève --}}
                        <div class="col-md-4">
                            <label for="student_id" class="form-label">Élève</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <select id="student_id" name="student_id" class="form-select" required>
                                    <option value="">Choisir un élève</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}">
                                            {{ $student->last_name }} {{ $student->first_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Trimestre --}}
                        <div class="col-md-4">
                            <label for="term" class="form-label">Trimestre</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <select id="term" name="term" class="form-select" required>
                                    <option value="1er trimestre">1er trimestre</option>
                                    <option value="2e trimestre">2e trimestre</option>
                                    <option value="3e trimestre">3e trimestre</option>
                                </select>
                                <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Année scolaire --}}
                        <div class="col-md-4">
                            <label for="school_year" class="form-label">Année scolaire</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <input id="school_year" name="school_year" type="text" value="2026-2027" class="form-control" required>
                            </div>
                        </div>

                        {{-- Boutons --}}
                        <div class="col-12">
                            <div class="row g-2 justify-content-end">
                                <div class="col-md-5">
                                    <button type="submit" class="btn-eden-preview" formaction="{{ route('admin.bulletins.preview') }}" formtarget="_blank">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        Prévisualiser le bulletin
                                    </button>
                                </div>
                                <div class="col-md-5">
                                    <button type="submit" class="btn-eden">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                            <polyline points="17 21 17 13 7 13 7 21"/>
                                            <polyline points="7 3 7 8 15 8"/>
                                        </svg>
                                        Générer et enregistrer
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            {{-- Importer un bulletin --}}
            <div class="eden-subcard">
                <div class="eden-subcard-header">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                    </div>
                    <h2>Importer un bulletin existant</h2>
                </div>

                <form method="POST" action="{{ route('admin.bulletins.upload') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">

                        {{-- Élève --}}
                        <div class="col-md-6">
                            <label for="import_student_id" class="form-label">Élève</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <select id="import_student_id" name="student_id" class="form-select" required>
                                    <option value="">Choisir un élève</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}">
                                            {{ $student->last_name }} {{ $student->first_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Trimestre --}}
                        <div class="col-md-3">
                            <label for="import_term" class="form-label">Trimestre</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <select id="import_term" name="term" class="form-select" required>
                                    <option value="1er trimestre">1er trimestre</option>
                                    <option value="2e trimestre">2e trimestre</option>
                                    <option value="3e trimestre">3e trimestre</option>
                                </select>
                                <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Année scolaire --}}
                        <div class="col-md-3">
                            <label for="import_year" class="form-label">Année scolaire</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <input id="import_year" name="school_year" type="text" value="2026-2027" class="form-control" required>
                            </div>
                        </div>

                        {{-- Fichier PDF --}}
                        <div class="col-12">
                            <label for="pdf" class="form-label">Fichier PDF (10 Mo maximum)</label>
                            <div class="eden-input-wrap">
                                <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                                <input id="pdf" type="file" name="pdf" accept=".pdf,application/pdf" class="form-control" required>
                            </div>
                        </div>

                        {{-- Bouton submit --}}
                        <div class="col-12 d-flex justify-content-end">
                            <div style="max-width: 320px; width: 100%;">
                                <button type="submit" class="btn-eden">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                        <polyline points="17 8 12 3 7 8"/>
                                        <line x1="12" y1="3" x2="12" y2="15"/>
                                    </svg>
                                    Importer le PDF
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

        </section>

        {{-- ═══════════════════════════════════════════
             SECTION : Bulletins enregistrés
             ═══════════════════════════════════════════ --}}
        <section class="eden-section">

            <div class="eden-table-header">
                <div class="title-wrap">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </div>
                    <h2>Bulletins enregistrés</h2>
                </div>
                <span class="eden-count-badge">{{ $bulletins->total() }} au total</span>
            </div>

            <div class="eden-table-wrap table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Élève</th>
                            <th>Trimestre</th>
                            <th>Année</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bulletins as $bulletin)
                            <tr>
                                <td>{{ $bulletin->student->last_name }} {{ $bulletin->student->first_name }}</td>
                                <td>{{ $bulletin->term }}</td>
                                <td>{{ $bulletin->school_year }}</td>
                                <td>
                                    @if($bulletin->status === 'published')
                                        <span class="badge-eden published">{{ $bulletin->status }}</span>
                                    @else
                                        <span class="badge-eden pending">{{ $bulletin->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($bulletin->status !== 'published')
                                        <form method="POST" action="{{ route('admin.bulletins.validate', $bulletin) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-validate">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"/>
                                                </svg>
                                                Valider et publier
                                            </button>
                                        </form>
                                    @else
                                        <span class="d-inline-flex align-items-center gap-2" style="font-size:12.5px;color:#4ade80;font-weight:600;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Publié
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="eden-empty">
                                        <div class="empty-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <polyline points="14 2 14 8 20 8"/>
                                            </svg>
                                        </div>
                                        <p>Aucun bulletin enregistré pour le moment.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($bulletins->hasPages())
                <div class="eden-pagination">
                    {{ $bulletins->links() }}
                </div>
            @endif
        </section>

    </main>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>